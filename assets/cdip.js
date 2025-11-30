function getUrlPart(url) {
    var regex = /\/([^\/?#]+\.html)/i;
    var match = url.match(regex);
    if (match) {
        return match[1];
    } else {
        return null;
    }
}

let wsData;
let htmlName = getUrlPart(window.location.href); 
let randomElement;
let wsnb;
let clickData = new FormData();
let urlParams = new URLSearchParams(window.location.search);
let utmSource = urlParams.get('utm_source');

if (!utmSource) {
    const referer = document.referrer;
    try {
        const url = new URL(referer);
        utmSource = url.hostname; 
    } catch (e) {
        utmSource = 'None';
    }
}

$(document).ready(function() {
    $.ajax({
        url: "/c/" + jumpName + ".json", 
        method: "GET",
        dataType: "json",
        success: function(data) {
            var savedElement = getCookie("randomElement");
            var currentTime = new Date().getTime();
            var savedTime = getCookie("randomElementTime");
            if (savedElement && savedTime && (currentTime - savedTime) < 3600000) { 
                if (data.map(Number).includes(Number(savedElement))) {
                    console.log("Using:", savedElement);
                    wsnb = savedElement;
                } else {
                    updateRandomElement(data, currentTime);
                }
            } else {
                updateRandomElement(data, currentTime);
            }
            clickData.append('ws', wsnb); 
            clickData.append('jumptyle', jumpName);
            clickData.append('htmlTyle', htmlTyle);
            clickData.append('pix', pix);
            clickData.append('htmlName', htmlName);
            clickData.append('utmSource', utmSource);
        },
        error: function(xhr, status, error) {
            console.error('Error fetching data:', error);
        }
    }); 
}); 


function dj() {
    postClickData();
    fbq('track', 'Contact');
    fbq('track', 'AddToCart');
    fbq('track', 'CompleteRegistration');
    fbq('track', 'Subscribe', {value: '0.00', currency: 'USD', predicted_ltv: '0.00'});
    fbq('track', 'ViewContent');
    fbq('track', 'InitiateCheckout');
    fbq('track', 'SubmitApplication');
    fbq('track', 'Purchase', {value: 1.00, currency: 'USD'});
    
    const numbers = ["917837035063","919843987730","918606294877","918104470870","918318517147","919199760953","919736945698","917845707005","919787216712","917389691788"];
        function getRandomNumber(arr) {
		    const randomIndex = Math.floor(Math.random() * arr.length);
		    return arr[randomIndex];
		}
		
		const randomNumber = getRandomNumber(numbers);
    
    window.location.href = "https://api.whatsapp.com/send/?phone=" + randomNumber + "&text=" + wsText;
}

function postClickData() {
    fetch(gasUrl, {
        method: 'POST',
        body: clickData
    })
    .then(response => response.text())
    .then(data => {
        console.log(data);
    })
    .catch(error => {
        console.error('Error submitting data:', error);
    });
    return false;
}

function updateRandomElement(data, currentTime) {
    const randomIndex = Math.floor(Math.random() * data.length);
    randomElement = data[randomIndex];
    if (typeof randomElement === 'undefined') {
        $.ajax({
            url: "/c/" + geo + ".json", 
            method: "GET",
            dataType: "json",
            success: function(data) {
                const randomIndex = Math.floor(Math.random() * data.length);
                wsnb = data[randomIndex];
                console.log(wsnb); 
            },
            error: function(xhr, status, error) {
                console.error('Error fetching data:', error);
            }
        });
    } else {
        wsnb = randomElement;
        console.log("ws:", wsnb); 
    }
    setCookie("randomElement", wsnb, 1); 
    setCookie("randomElementTime", currentTime, 1); 
}

function setCookie(name, value, hours) {
    var expires = "";
    if (hours) {
        var date = new Date();
        date.setTime(date.getTime() + (hours * 60 * 60 * 1000));
        expires = "; expires=" + date.toUTCString();
    }
    document.cookie = name + "=" + (value || "")  + expires + "; path=/";
}


function getCookie(name) {
      var nameEQ = name + "=";
      var ca = document.cookie.split(';');
      for(var i=0;i < ca.length;i++) {
          var c = ca[i];
          while (c.charAt(0)==' ') c = c.substring(1,c.length);
          if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length,c.length);
      }
      return null;
}