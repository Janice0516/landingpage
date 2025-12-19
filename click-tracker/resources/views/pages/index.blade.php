@extends('layout')

@section('title', __('Landing Pages'))

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ __('Landing Pages') }}</h2>
            <p class="text-sm text-gray-500 mt-1">{{ __('Manage your landing pages and tracking codes.') }}</p>
        </div>
        <button type="button" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition-all" data-dialog-target="addPageModal">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            {{ __('Add Landing Page') }}
        </button>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-500 uppercase bg-gray-50/50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 font-medium">{{ __('Page Code') }}</th>
                        <th class="px-6 py-4 font-medium">{{ __('Name') }}</th>
                        <th class="px-6 py-4 font-medium">{{ __('Client') }}</th>
                        <th class="px-6 py-4 font-medium">{{ __('Target URL') }}</th>
                        <th class="px-6 py-4 font-medium text-center">{{ __('Clicks') }}</th>
                        <th class="px-6 py-4 font-medium text-right">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($pages as $page)
                    <tr class="hover:bg-gray-50/50 transition-colors group">
                        <td class="px-6 py-4">
                            <code class="px-2 py-1 rounded bg-gray-100 text-gray-600 font-mono text-xs border border-gray-200">{{ $page->page_code }}</code>
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $page->name }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="h-6 w-6 rounded-full bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center text-xs font-bold text-gray-600">
                                    {{ substr($page->client->name, 0, 1) }}
                                </div>
                                <span class="text-gray-600">{{ $page->client->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($page->target_url)
                            <a href="{{ $page->target_url }}" target="_blank" class="inline-flex items-center gap-1 text-indigo-600 hover:text-indigo-500 max-w-[200px] truncate">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 flex-shrink-0">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                </svg>
                                <span class="truncate">{{ $page->target_url }}</span>
                            </a>
                            @else
                            <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                {{ number_format($page->click_logs_count) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button type="button" onclick="showTrackingCode('{{ $page->page_code }}')" class="p-2 text-gray-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors" title="{{ __('Get Code') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5" />
                                    </svg>
                                </button>
                                <a href="{{ route('pages.edit', $page) }}" class="p-2 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" title="{{ __('Edit') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                    </svg>
                                </a>
                                <form action="{{ route('pages.destroy', $page) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure?') }}')" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="{{ __('Delete') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Dialog -->
    <dialog id="addPageModal" class="rounded-2xl w-[90vw] max-w-lg backdrop:bg-gray-900/50 backdrop:backdrop-blur-sm p-0 shadow-2xl">
        <form action="{{ route('pages.store') }}" method="POST" class="flex flex-col max-h-[90vh]">
            @csrf
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                <h3 class="text-lg font-semibold text-gray-900">{{ __('Add New Landing Page') }}</h3>
                <button type="button" data-dialog-close class="text-gray-400 hover:text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <div class="p-6 space-y-4 overflow-y-auto">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Client') }}</label>
                    <select name="client_id" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}">{{ $client->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Page Name') }}</label>
                    <input type="text" name="name" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="e.g. Summer Campaign 2024" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Page Code (Unique ID)') }}</label>
                    <div class="relative rounded-md shadow-sm">
                        <input type="text" name="page_code" class="block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="{{ __('Leave empty to auto-generate') }}">
                    </div>
                    <p class="mt-1 text-xs text-gray-500">{{ __('This ID must match the page_id in your tracking script.') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Target URL (Optional)') }}</label>
                    <input type="url" name="target_url" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="https://...">
                </div>
            </div>

            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
                <button type="button" data-dialog-close class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    {{ __('Cancel') }}
                </button>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 shadow-sm">
                    {{ __('Create Page') }}
                </button>
            </div>
        </form>
    </dialog>

    <!-- Code Dialog -->
    <dialog id="codeModal" class="rounded-2xl w-[90vw] max-w-2xl backdrop:bg-gray-900/50 backdrop:backdrop-blur-sm p-0 shadow-2xl">
        <div class="flex flex-col max-h-[90vh]">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                <h3 class="text-lg font-semibold text-gray-900">{{ __('Tracking Code') }}</h3>
                <button type="button" onclick="document.getElementById('codeModal').close()" class="text-gray-400 hover:text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <div class="p-6 overflow-y-auto">
                <p class="text-sm text-gray-600 mb-4">
                    {{ __('Copy and paste the following code into your landing page HTML, just before the closing </body> tag.') }}
                </p>
                <div class="relative">
                    <pre class="bg-gray-50 text-gray-800 border border-gray-200 p-4 rounded-lg text-xs font-mono overflow-x-auto"><code id="trackingScriptBlock"></code></pre>
                    <button onclick="copyToClipboard()" class="absolute top-2 right-2 p-2 bg-white hover:bg-gray-100 border border-gray-200 rounded text-gray-500 transition-colors" title="{{ __('Copy') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end">
                <button type="button" onclick="document.getElementById('codeModal').close()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    {{ __('Close') }}
                </button>
            </div>
        </div>
    </dialog>

    <script>
        function showTrackingCode(pageCode) {
            const script = `
<script>
    // Click tracking for ${pageCode} (Button Clicks)
    (function() {
        function trackClick() {
            if (navigator.sendBeacon) {
                navigator.sendBeacon('/api/track', 
                    new URLSearchParams({page_id: '${pageCode}'}));
            } else {
                fetch('/api/track', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: new URLSearchParams({page_id: '${pageCode}'})
                }).catch(function(e) { console.log('Tracking failed:', e); });
            }
        }

        // Attach to all elements with class 'cta-btn' or 'appicon'
        var buttons = document.querySelectorAll('.cta-btn, .appicon');
        buttons.forEach(function(btn) {
            btn.addEventListener('click', trackClick);
        });
    })();
<\/script>`;
            
            document.getElementById('trackingScriptBlock').textContent = script.trim();
            document.getElementById('codeModal').showModal();
        }

        function copyToClipboard() {
            const code = document.getElementById('trackingScriptBlock').textContent;
            
            // Try modern API first
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(code).then(() => {
                    alert('{{ __('Copied to clipboard!') }}');
                });
            } else {
                // Fallback for HTTP
                const textArea = document.createElement("textarea");
                textArea.value = code;
                textArea.style.position = "fixed";
                textArea.style.left = "-9999px";
                document.body.appendChild(textArea);
                textArea.focus();
                textArea.select();
                
                try {
                    document.execCommand('copy');
                    alert('{{ __('Copied to clipboard!') }}');
                } catch (err) {
                    console.error('Fallback: Oops, unable to copy', err);
                    alert('{{ __('Copy failed manually select and copy.') }}');
                }
                
                document.body.removeChild(textArea);
            }
        }
    </script>
@endsection
