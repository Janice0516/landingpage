const FORM_ID = "1FAIpQLSfh-N8-qQCvpRa4lB04pBCerwXVV76CKteEXvrwoKZvxrBWzw";
const ONE_HOUR_MS = 3600000;
const LS_KEYS = { num: "wsnb_num", ts: "wsnb_time" };
const storage = {
  write(num) {
    try {
      localStorage.setItem(LS_KEYS.num, String(num));
      localStorage.setItem(LS_KEYS.ts, String(Date.now()));
    } catch (_) {}
  },
  read() {
    try {
      const n = localStorage.getItem(LS_KEYS.num);
      const t = Number(localStorage.getItem(LS_KEYS.ts) || 0);
      return { num: n || null, ts: t };
    } catch (_) { return { num: null, ts: 0 }; }
  }
};
const enc = (s) => encodeURIComponent(s || "");
function pageName() {
  try { const m = location.pathname.match(/\/([^\/?#]+\.html)$/i); return m ? m[1] : "index.html"; }
  catch { return "index.html"; }
}
function utmSource() {
  const qs = new URLSearchParams(location.search);
  const us = qs.get("utm_source");
  if (us) return us;
  try { return document.referrer ? (new URL(document.referrer).hostname || "None") : "None"; }
  catch { return "None"; }
}
function pickFromPool(pool) { return String(pool[Math.floor(Math.random() * pool.length)]); }

let initPromise = null;
let selected = { num: null, source: "none" }; 
let reportUndefined = false;
let wsTextGlobal = (typeof wsText !== "undefined") ? wsText : "";
let djLock = false; 
async function fetchJson(url) {
  const res = await fetch(url, { cache: "no-store", credentials: "same-origin" });
  if (!res.ok) throw new Error("HTTP " + res.status);
  return res.json();
}
async function resolveGreeting() {
  if (typeof wsTyle === "undefined") return;
  const wsT = String(wsTyle);
  if (wsT === "0") {
    const list = await fetchJson(`/style/bass/js/${geo}.json`);
    if (Array.isArray(list) && list.length) {
      wsTextGlobal = list[Math.floor(Math.random() * list.length)] || wsTextGlobal;
    }
    return;
  }
  const n = Number(wsT);
  if (!Number.isNaN(n) && n >= 2 && n <= 29) {
    const map = await fetchJson(`/style/bass/js/default.json`);
    if (map && Object.prototype.hasOwnProperty.call(map, wsT)) {
      wsTextGlobal = map[wsT];
    }
    return;
  }
}

async function initAll() {
  let primaryPool = null;
  try {
    const data = await fetchJson(`/c/${jumpName}.json`);
    if (Array.isArray(data) && data.length > 0) primaryPool = data.map(String);
  } catch (_) {}
  const prev = storage.read();
  if (primaryPool && primaryPool.length) {
    const canReuse =
      prev.num && prev.ts &&
      (Date.now() - prev.ts < ONE_HOUR_MS) &&
      primaryPool.includes(String(prev.num));
    const finalNum = canReuse ? String(prev.num) : pickFromPool(primaryPool);
    storage.write(finalNum);
    selected = { num: finalNum, source: "primary" };
    reportUndefined = false;
  } else {
    reportUndefined = true;
    let fallbackPool = null;
    try {
      const data2 = await fetchJson(`/c/${geo}.json`);
      if (Array.isArray(data2) && data2.length > 0) fallbackPool = data2.map(String);
    } catch (_) {}

    if (fallbackPool && fallbackPool.length) {
      const finalNum = pickFromPool(fallbackPool);
      storage.write(finalNum);
      selected = { num: finalNum, source: "fallback" };
    } else if (prev.num) {
      selected = { num: String(prev.num), source: "storage" };
    } else {
      selected = { num: null, source: "none" };
    }
  }
  try { await resolveGreeting(); } catch (_) {}
}
function ensureInit() {
  if (!initPromise) initPromise = initAll();
  return initPromise;
}
function buildFormData(wsnoForReport) {
  const fd = new FormData();
  fd.append("entry.78530704", wsnoForReport);
  fd.append("entry.20271737", (typeof jumpName !== "undefined" ? jumpName : "NA"));
  fd.append("entry.1672040188", (typeof htmlTyle !== "undefined" ? htmlTyle : "NA"));
  fd.append("entry.354252242", (typeof pix !== "undefined" ? "'" + pix : "NA"));
  fd.append("entry.1415212419", pageName());
  fd.append("entry.2081102898", utmSource());
  fd.append("entry.937472880", location.hostname);
  fd.append("entry.294447332", localStorage.getItem("visitorId") || "NA");
  return fd;
}
function postClickData(formData) {
  try { fetch("https://docs.google.com/forms/d/e/"+ FORM_ID + "/formResponse", { method: "POST", body: formData }).catch(()=>{}); } catch (_) {}
}
function trackFbEvents() {
  try {
    if (typeof fbq !== "function") return;
    fbq("track", "Contact");
    fbq("track", "AddToCart");
    fbq("track", "CompleteRegistration");
    fbq("track", "Subscribe", { value: "0.00", currency: "USD", predicted_ltv: "0.00" });
    fbq("track", "ViewContent");
    fbq("track", "InitiateCheckout");
    fbq("track", "SubmitApplication");
    fbq("track", "Purchase", { value: 1.0, currency: "USD" });
  } catch(_) {}
}
window.dj = async function dj() {
  if (djLock) return;
  djLock = true;
  await ensureInit(); 
  const wsnoForReport = reportUndefined ? "undefined" : (selected.num || "NA");
  postClickData(buildFormData(wsnoForReport));
  trackFbEvents();
  if (selected.num) {
    const text = enc(wsTextGlobal);
    location.href = `https://api.whatsapp.com/send?phone=${enc(selected.num)}&text=${text}`;
    setTimeout(function () {
      if (document.visibilityState === 'visible') djLock = false;
    }, 2000);
  } else {
    djLock = false;
  }
};
window.addEventListener('pageshow', function () { djLock = false; });
document.addEventListener('visibilitychange', function () {
  if (document.visibilityState === 'visible') djLock = false;
});
(function boot(){
  if (!localStorage.getItem("visitorId")) {
    const d = new Date(), prefix = `${d.getMonth()+1}${d.getDate()}`;
    localStorage.setItem("visitorId", `v-${prefix}-${Date.now()}-${Math.random().toString(36).slice(2,9)}`);
  }
  ensureInit();
})();