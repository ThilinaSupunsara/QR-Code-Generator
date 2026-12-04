<div class="max-w-6xl mx-auto">
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
            QR Code Generator
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Choose a content type, fill in the details, and instantly generate a high-resolution QR code.
        </p>
    </div>

    <!-- Content Type Selector Tabs -->
    @php
        $types = [
            'url' => ['label' => 'URL', 'icon' => 'M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1'],
            'text' => ['label' => 'Text', 'icon' => 'M4 6h16M4 12h16M4 18h10'],
            'wifi' => ['label' => 'Wi-Fi', 'icon' => 'M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0'],
            'whatsapp' => ['label' => 'WhatsApp', 'icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z'],
            'phone' => ['label' => 'Phone', 'icon' => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z'],
            'sms' => ['label' => 'SMS', 'icon' => 'M7 8h10M7 12h6m-2 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z'],
            'email' => ['label' => 'Email', 'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
            'vcard' => ['label' => 'vCard', 'icon' => 'M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2'],
            'location' => ['label' => 'Location', 'icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z'],
        ];
    @endphp

    <div class="mb-6 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-2.5">
        <div class="flex flex-wrap gap-1.5">
            @foreach ($types as $key => $meta)
                <button
                    type="button"
                    wire:click="setType('{{ $key }}')"
                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all {{ $type === $key ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-500/30' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                >
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $meta['icon'] }}" />
                    </svg>
                    <span>{{ $meta['label'] }}</span>
                </button>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Panel: Dynamic Content Form -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <form wire:submit="generate" class="space-y-5">

                {{-- URL --}}
                @if ($type === 'url')
                    <div>
                        <label for="qr-url" class="block text-sm font-semibold text-slate-700 mb-2">
                            Website Link / URL
                        </label>
                        <input
                            id="qr-url"
                            type="text"
                            wire:model="url"
                            placeholder="https://example.com"
                            class="block w-full px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                        />
                        @error('url')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-2 text-xs text-slate-400">
                            Paste a full URL like <span class="font-medium text-slate-500">https://google.com</span> or just <span class="font-medium text-slate-500">google.com</span>.
                        </p>
                    </div>

                {{-- Plain Text --}}
                @elseif ($type === 'text')
                    <div>
                        <label for="qr-text" class="block text-sm font-semibold text-slate-700 mb-2">
                            Plain Text Message
                        </label>
                        <textarea
                            id="qr-text"
                            rows="5"
                            wire:model="text"
                            placeholder="Type any text, note, or code to encode into the QR code..."
                            class="block w-full px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                        ></textarea>
                        @error('text')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                {{-- Wi-Fi --}}
                @elseif ($type === 'wifi')
                    <div class="space-y-4">
                        <div>
                            <label for="wifi-ssid" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Network Name (SSID)
                            </label>
                            <input
                                id="wifi-ssid"
                                type="text"
                                wire:model="wifiSsid"
                                placeholder="MyOfficeWiFi"
                                class="block w-full px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                            />
                            @error('wifiSsid')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="wifi-enc" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    Security Type
                                </label>
                                <select
                                    id="wifi-enc"
                                    wire:model.live="wifiEncryption"
                                    class="block w-full px-4 py-2.5 text-sm text-slate-900 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                                >
                                    <option value="WPA">WPA / WPA2 / WPA3</option>
                                    <option value="WEP">WEP</option>
                                    <option value="nopass">None (Open Network)</option>
                                </select>
                            </div>

                            @if ($wifiEncryption !== 'nopass')
                                <div>
                                    <label for="wifi-pass" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        Password
                                    </label>
                                    <input
                                        id="wifi-pass"
                                        type="text"
                                        wire:model="wifiPassword"
                                        placeholder="Enter Wi-Fi password"
                                        class="block w-full px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                                    />
                                    @error('wifiPassword')
                                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endif
                        </div>

                        <label class="inline-flex items-center gap-2 cursor-pointer select-none pt-1">
                            <input type="checkbox" wire:model="wifiHidden" class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500/30" />
                            <span class="text-sm text-slate-600">Hidden network (SSID not broadcast)</span>
                        </label>
                    </div>

                {{-- WhatsApp --}}
                @elseif ($type === 'whatsapp')
                    <div class="space-y-4">
                        <div>
                            <label for="wa-phone" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                WhatsApp Number (with country code)
                            </label>
                            <input
                                id="wa-phone"
                                type="text"
                                wire:model="whatsappPhone"
                                placeholder="94771234567"
                                class="block w-full px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                            />
                            @error('whatsappPhone')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="wa-msg" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Pre-filled Message <span class="text-slate-400 font-normal">(optional)</span>
                            </label>
                            <textarea
                                id="wa-msg"
                                rows="3"
                                wire:model="whatsappMessage"
                                placeholder="Hello! I would like to know more..."
                                class="block w-full px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                            ></textarea>
                        </div>
                    </div>

                {{-- Phone --}}
                @elseif ($type === 'phone')
                    <div>
                        <label for="qr-phone" class="block text-sm font-semibold text-slate-700 mb-2">
                            Phone Number
                        </label>
                        <input
                            id="qr-phone"
                            type="text"
                            wire:model="phone"
                            placeholder="+94 77 123 4567"
                            class="block w-full px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                        />
                        @error('phone')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                {{-- SMS --}}
                @elseif ($type === 'sms')
                    <div class="space-y-4">
                        <div>
                            <label for="sms-phone" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Recipient Phone Number
                            </label>
                            <input
                                id="sms-phone"
                                type="text"
                                wire:model="smsPhone"
                                placeholder="+94 77 123 4567"
                                class="block w-full px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                            />
                            @error('smsPhone')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="sms-msg" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                SMS Message <span class="text-slate-400 font-normal">(optional)</span>
                            </label>
                            <textarea
                                id="sms-msg"
                                rows="3"
                                wire:model="smsMessage"
                                placeholder="Enter your text message..."
                                class="block w-full px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                            ></textarea>
                        </div>
                    </div>

                {{-- Email --}}
                @elseif ($type === 'email')
                    <div class="space-y-4">
                        <div>
                            <label for="email-to" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Recipient Email
                            </label>
                            <input
                                id="email-to"
                                type="email"
                                wire:model="emailTo"
                                placeholder="contact@example.com"
                                class="block w-full px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                            />
                            @error('emailTo')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email-subject" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Subject <span class="text-slate-400 font-normal">(optional)</span>
                            </label>
                            <input
                                id="email-subject"
                                type="text"
                                wire:model="emailSubject"
                                placeholder="Inquiry"
                                class="block w-full px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                            />
                        </div>

                        <div>
                            <label for="email-body" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Message Body <span class="text-slate-400 font-normal">(optional)</span>
                            </label>
                            <textarea
                                id="email-body"
                                rows="3"
                                wire:model="emailBody"
                                placeholder="Write your email message..."
                                class="block w-full px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                            ></textarea>
                        </div>
                    </div>

                {{-- vCard --}}
                @elseif ($type === 'vcard')
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label for="vc-name" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Full Name
                            </label>
                            <input
                                id="vc-name"
                                type="text"
                                wire:model="vcardName"
                                placeholder="John Doe"
                                class="block w-full px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                            />
                            @error('vcardName')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="vc-phone" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Phone
                            </label>
                            <input
                                id="vc-phone"
                                type="text"
                                wire:model="vcardPhone"
                                placeholder="+94 77 123 4567"
                                class="block w-full px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                            />
                        </div>

                        <div>
                            <label for="vc-email" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Email
                            </label>
                            <input
                                id="vc-email"
                                type="email"
                                wire:model="vcardEmail"
                                placeholder="john@company.com"
                                class="block w-full px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                            />
                            @error('vcardEmail')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="vc-company" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Company
                            </label>
                            <input
                                id="vc-company"
                                type="text"
                                wire:model="vcardCompany"
                                placeholder="Acme Corp"
                                class="block w-full px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                            />
                        </div>

                        <div>
                            <label for="vc-title" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Job Title
                            </label>
                            <input
                                id="vc-title"
                                type="text"
                                wire:model="vcardTitle"
                                placeholder="Managing Director"
                                class="block w-full px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                            />
                        </div>

                        <div class="sm:col-span-2">
                            <label for="vc-web" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Website
                            </label>
                            <input
                                id="vc-web"
                                type="text"
                                wire:model="vcardWebsite"
                                placeholder="https://company.com"
                                class="block w-full px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                            />
                            @error('vcardWebsite')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                {{-- Location --}}
                @elseif ($type === 'location')
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="loc-lat" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Latitude
                            </label>
                            <input
                                id="loc-lat"
                                type="text"
                                wire:model="latitude"
                                placeholder="6.9271"
                                class="block w-full px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                            />
                            @error('latitude')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="loc-lng" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Longitude
                            </label>
                            <input
                                id="loc-lng"
                                type="text"
                                wire:model="longitude"
                                placeholder="79.8612"
                                class="block w-full px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                            />
                            @error('longitude')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <p class="text-xs text-slate-400">
                        Scanning this QR code opens the exact coordinates in Google Maps / Apple Maps.
                    </p>
                @endif

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center gap-3 pt-2">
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

                    <button
                        type="button"
                        wire:click="clear"
                        class="inline-flex items-center justify-center gap-1.5 px-4 py-3 rounded-xl text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200/80 transition-colors"
                    >
                        Reset
                    </button>
                </div>
            </form>
        </div>

        <!-- Right Panel: QR Code Preview -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 flex flex-col items-center text-center">
            <div class="w-full flex items-center justify-between mb-5">
                <h2 class="text-sm font-semibold text-slate-700 uppercase tracking-wider">
                    QR Code Preview
                </h2>
                @if ($generatedType)
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold uppercase tracking-wide bg-indigo-50 text-indigo-700 border border-indigo-100">
                        {{ $types[$generatedType]['label'] ?? $generatedType }}
                    </span>
                @endif
            </div>

            @if ($qrDataUri)
                <div class="p-4 bg-white rounded-2xl border-2 border-slate-100 shadow-inner mb-5">
                    <img
                        src="{{ $qrDataUri }}"
                        alt="Generated QR Code"
                        class="w-56 h-56 sm:w-64 sm:h-64 object-contain mx-auto"
                    />
                </div>

                <div class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-200/70 mb-5">
                    <p class="text-xs text-slate-600 truncate" title="{{ $generatedLabel }}">
                        {{ $generatedLabel }}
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
                    <p class="mt-1 text-[11px] text-slate-400">Select a type, enter details, and click Generate.</p>
                </div>
            @endif
        </div>
    </div>
</div>
