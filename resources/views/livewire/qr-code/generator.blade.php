<div class="max-w-5xl mx-auto">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
            QR Code Generator
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Enter any website link below to instantly generate and download a high-resolution QR code.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Panel: Link Input Form -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <form wire:submit="generate" class="space-y-6">
                <div>
                    <label for="qr-url" class="block text-sm font-semibold text-slate-700 mb-2">
                        Website Link / URL
                    </label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                            </svg>
                        </div>
                        <input
                            id="qr-url"
                            type="text"
                            wire:model="url"
                            placeholder="https://example.com"
                            class="block w-full pl-11 pr-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                        />
                    </div>
                    @error('url')
                        <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-2 text-xs text-slate-400">
                        Tip: You can paste a full URL like <span class="font-medium text-slate-500">https://google.com</span> or just <span class="font-medium text-slate-500">google.com</span>.
                    </p>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        wire:target="generate"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-indigo-600 to-sky-500 hover:from-indigo-700 hover:to-sky-600 shadow-md shadow-indigo-500/25 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all disabled:opacity-70"
                    >
                        <svg wire:loading.remove wire:target="generate" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                        </svg>
                        <svg wire:loading wire:target="generate" class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span wire:loading.remove wire:target="generate">Generate QR Code</span>
                        <span wire:loading wire:target="generate">Generating...</span>
                    </button>

                    @if ($qrDataUri || $url)
                        <button
                            type="button"
                            wire:click="clear"
                            class="inline-flex items-center justify-center gap-1.5 px-4 py-3 rounded-xl text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200/80 transition-colors"
                        >
                            Clear
                        </button>
                    @endif
                </div>
            </form>
        </div>

        <!-- Right Panel: QR Code Preview -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 flex flex-col items-center text-center">
            <h2 class="text-sm font-semibold text-slate-700 uppercase tracking-wider mb-5">
                QR Code Preview
            </h2>

            @if ($qrDataUri)
                <div class="p-4 bg-white rounded-2xl border-2 border-slate-100 shadow-inner mb-5">
                    <img
                        src="{{ $qrDataUri }}"
                        alt="Generated QR Code"
                        class="w-56 h-56 sm:w-64 sm:h-64 object-contain mx-auto"
                    />
                </div>

                <div class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-200/70 mb-5">
                    <p class="text-xs text-slate-500 truncate" title="{{ $generatedUrl }}">
                        {{ $generatedUrl }}
                    </p>
                </div>

                <button
                    type="button"
                    wire:click="downloadPng"
                    wire:loading.attr="disabled"
                    wire:target="downloadPng"
                    class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold text-white bg-slate-900 hover:bg-slate-800 shadow-sm focus:outline-none focus:ring-2 focus:ring-slate-900 focus:ring-offset-2 transition-all disabled:opacity-70"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    <span wire:loading.remove wire:target="downloadPng">Download PNG (1000&times;1000)</span>
                    <span wire:loading wire:target="downloadPng">Preparing PNG...</span>
                </button>
            @else
                <div class="w-56 h-56 sm:w-64 sm:h-64 rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/60 flex flex-col items-center justify-center p-6 text-slate-400">
                    <svg class="w-14 h-14 mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.3" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.3" d="M6.75 6.75h.75v.75h-.75v-.75zM6.75 16.5h.75v.75h-.75v-.75zM16.5 6.75h.75v.75h-.75v-.75zM13.5 13.5h.75v.75h-.75v-.75zM13.5 19.5h.75v.75h-.75v-.75zM19.5 13.5h.75v.75h-.75v-.75zM19.5 19.5h.75v.75h-.75v-.75zM16.5 16.5h.75v.75h-.75v-.75z" />
                    </svg>
                    <p class="text-xs font-medium text-slate-500">No QR Code Yet</p>
                    <p class="mt-1 text-[11px] text-slate-400">Enter a link and click Generate to preview your QR code here.</p>
                </div>
            @endif
        </div>
    </div>
</div>
