<div class="max-w-6xl mx-auto">
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
            QR Code Generator
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Choose a content type, customize colors, logo, label &amp; size, and download a high-resolution QR code.
        </p>
    </div>

    <!-- Content Type Selector Tabs -->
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
        <!-- Left Column: Content Form + Design & Customization -->
        <div class="lg:col-span-7 space-y-6">
            <!-- Card 1: Content Input Form -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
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
                                rows="4"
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
                            Reset Content
                        </button>
                    </div>
                </form>
            </div>

            <!-- Card 2: Design & Customization -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden" x-data="{ designTab: 'colors' }">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                        </svg>
                        <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">
                            Design &amp; Customization
                        </h2>
                    </div>
                    <button
                        type="button"
                        wire:click="resetDesign"
                        class="text-xs font-medium text-slate-400 hover:text-indigo-600 transition-colors"
                    >
                        Reset Style
                    </button>
                </div>

                <!-- Sub-tabs -->
                <div class="px-6 pt-3 border-b border-slate-100 flex flex-wrap gap-1">
                    <button type="button" @click="designTab = 'colors'"
                        :class="designTab === 'colors' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-slate-500 hover:text-slate-800'"
                        class="px-3 py-2 text-xs sm:text-sm font-semibold border-b-2 transition-colors">
                        Colors
                    </button>
                    <button type="button" @click="designTab = 'pattern'"
                        :class="designTab === 'pattern' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-slate-500 hover:text-slate-800'"
                        class="px-3 py-2 text-xs sm:text-sm font-semibold border-b-2 transition-colors inline-flex items-center gap-1.5">
                        Pattern
                        @if ($patternStyle !== 'square')
                            <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                        @endif
                    </button>
                    <button type="button" @click="designTab = 'corners'"
                        :class="designTab === 'corners' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-slate-500 hover:text-slate-800'"
                        class="px-3 py-2 text-xs sm:text-sm font-semibold border-b-2 transition-colors inline-flex items-center gap-1.5">
                        Corners
                        @if ($cornerSquareStyle !== 'square' || $cornerDotStyle !== 'square' || $useCustomCornerColors)
                            <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                        @endif
                    </button>
                    <button type="button" @click="designTab = 'frames'"
                        :class="designTab === 'frames' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-slate-500 hover:text-slate-800'"
                        class="px-3 py-2 text-xs sm:text-sm font-semibold border-b-2 transition-colors inline-flex items-center gap-1.5">
                        Frames
                        @if ($frameStyle !== 'none')
                            <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                        @endif
                    </button>
                    <button type="button" @click="designTab = 'bgimage'"
                        :class="designTab === 'bgimage' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-slate-500 hover:text-slate-800'"
                        class="px-3 py-2 text-xs sm:text-sm font-semibold border-b-2 transition-colors inline-flex items-center gap-1.5">
                        BG Image
                        @if ($bgImageFile)
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        @endif
                    </button>
                    <button type="button" @click="designTab = 'logo'"
                        :class="designTab === 'logo' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-slate-500 hover:text-slate-800'"
                        class="px-3 py-2 text-xs sm:text-sm font-semibold border-b-2 transition-colors inline-flex items-center gap-1.5">
                        Center Logo
                        @if ($logoFile)
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        @endif
                    </button>
                    <button type="button" @click="designTab = 'label'"
                        :class="designTab === 'label' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-slate-500 hover:text-slate-800'"
                        class="px-3 py-2 text-xs sm:text-sm font-semibold border-b-2 transition-colors inline-flex items-center gap-1.5">
                        Bottom Label
                        @if (trim($labelText) !== '')
                            <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                        @endif
                    </button>
                    <button type="button" @click="designTab = 'advanced'"
                        :class="designTab === 'advanced' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-slate-500 hover:text-slate-800'"
                        class="px-3 py-2 text-xs sm:text-sm font-semibold border-b-2 transition-colors">
                        Size &amp; Quality
                    </button>
                </div>

                <div class="p-6">
                    <!-- Tab 1: Colors -->
                    <div x-show="designTab === 'colors'" class="space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-2">
                                    QR Foreground Color
                                </label>
                                <div class="flex items-center gap-2.5">
                                    <input type="color" wire:model.live="foregroundColor"
                                        class="h-10 w-12 rounded-lg border border-slate-200 cursor-pointer bg-white p-0.5" />
                                    <input type="text" wire:model.live.debounce.300ms="foregroundColor"
                                        class="block w-full px-3 py-2 text-sm font-mono uppercase text-slate-800 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20" />
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-2">
                                    Background Color
                                </label>
                                <div class="flex items-center gap-2.5 {{ $transparentBackground ? 'opacity-40 pointer-events-none' : '' }}">
                                    <input type="color" wire:model.live="backgroundColor"
                                        class="h-10 w-12 rounded-lg border border-slate-200 cursor-pointer bg-white p-0.5" />
                                    <input type="text" wire:model.live.debounce.300ms="backgroundColor"
                                        class="block w-full px-3 py-2 text-sm font-mono uppercase text-slate-800 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20" />
                                </div>
                            </div>
                        </div>

                        <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                            <input type="checkbox" wire:model.live="transparentBackground"
                                class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500/30" />
                            <span class="text-sm text-slate-600">Transparent background (PNG alpha)</span>
                        </label>

                        <!-- Quick Color Presets -->
                        <div>
                            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Quick Presets</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($presets as $preset)
                                    <button
                                        type="button"
                                        wire:click="applyColorPreset('{{ $preset['fg'] }}', '{{ $preset['bg'] }}')"
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-slate-200 hover:border-indigo-400 bg-white text-xs font-medium text-slate-700 transition-all"
                                    >
                                        <span class="w-3.5 h-3.5 rounded-full border border-slate-300" style="background-color: {{ $preset['fg'] }}"></span>
                                        <span>{{ $preset['name'] }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Tab 2: Pattern Style -->
                    <div x-show="designTab === 'pattern'" x-cloak class="space-y-4">
                        <p class="text-xs font-semibold text-slate-600 uppercase tracking-wide">
                            QR Data Dots Pattern
                        </p>
                        <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5">
                            @foreach ($patternStyles as $pKey => $pLabel)
                                <button
                                    type="button"
                                    wire:click="$set('patternStyle', '{{ $pKey }}')"
                                    class="flex flex-col items-center justify-center gap-2 p-3 rounded-xl border transition-all {{ $patternStyle === $pKey ? 'border-indigo-600 bg-indigo-50/70 text-indigo-700 ring-2 ring-indigo-500/20' : 'border-slate-200 bg-slate-50/50 text-slate-600 hover:border-slate-300 hover:bg-slate-50' }}"
                                >
                                    <svg class="w-8 h-8" viewBox="0 0 32 32" fill="currentColor">
                                        @if ($pKey === 'square')
                                            <rect x="3" y="3" width="8" height="8"/><rect x="13" y="3" width="8" height="8"/><rect x="23" y="13" width="6" height="8"/><rect x="3" y="13" width="8" height="8"/><rect x="13" y="23" width="8" height="6"/><rect x="23" y="23" width="6" height="6"/>
                                        @elseif ($pKey === 'rounded')
                                            <rect x="3" y="3" width="8" height="8" rx="2.5"/><rect x="13" y="3" width="8" height="8" rx="2.5"/><rect x="23" y="13" width="6" height="8" rx="2"/><rect x="3" y="13" width="8" height="8" rx="2.5"/><rect x="13" y="23" width="8" height="6" rx="2"/><rect x="23" y="23" width="6" height="6" rx="2"/>
                                        @elseif ($pKey === 'dots')
                                            <circle cx="7" cy="7" r="4"/><circle cx="17" cy="7" r="4"/><circle cx="26" cy="17" r="3.5"/><circle cx="7" cy="17" r="4"/><circle cx="17" cy="26" r="3.5"/><circle cx="26" cy="26" r="3.5"/>
                                        @elseif ($pKey === 'diamond')
                                            <polygon points="7,3 11,7 7,11 3,7"/><polygon points="17,3 21,7 17,11 13,7"/><polygon points="26,13 30,17 26,21 22,17"/><polygon points="7,13 11,17 7,21 3,17"/><polygon points="17,22 21,26 17,30 13,26"/><polygon points="26,22 30,26 26,30 22,26"/>
                                        @else
                                            <path d="M7 3 H11 V7 Q11 11 7 11 H3 V7 Q3 3 7 3 Z"/><path d="M17 3 H21 V7 Q21 11 17 11 H13 V7 Q13 3 17 3 Z"/><path d="M7 13 H11 V17 Q11 21 7 21 H3 V17 Q3 13 7 13 Z"/><path d="M17 21 H21 V25 Q21 29 17 29 H13 V25 Q13 21 17 21 Z"/><path d="M26 13 H30 V17 Q30 21 26 21 H22 V17 Q22 13 26 13 Z"/>
                                        @endif
                                    </svg>
                                    <span class="text-xs font-semibold">{{ $pLabel }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Tab 3: Corners Style -->
                    <div x-show="designTab === 'corners'" x-cloak class="space-y-5">
                        <!-- Outer Corner Square Style -->
                        <div>
                            <p class="text-xs font-semibold text-slate-600 uppercase tracking-wide mb-2.5">
                                Corner Frame (Outer Eye)
                            </p>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                @foreach ($cornerSquareStyles as $csKey => $csLabel)
                                    <button
                                        type="button"
                                        wire:click="$set('cornerSquareStyle', '{{ $csKey }}')"
                                        class="flex flex-col items-center justify-center gap-2 p-3 rounded-xl border transition-all {{ $cornerSquareStyle === $csKey ? 'border-indigo-600 bg-indigo-50/70 text-indigo-700 ring-2 ring-indigo-500/20' : 'border-slate-200 bg-slate-50/50 text-slate-600 hover:border-slate-300 hover:bg-slate-50' }}"
                                    >
                                        <svg class="w-8 h-8" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="3.5">
                                            @if ($csKey === 'square')
                                                <rect x="4" y="4" width="24" height="24"/>
                                            @elseif ($csKey === 'rounded')
                                                <rect x="4" y="4" width="24" height="24" rx="6"/>
                                            @elseif ($csKey === 'circle')
                                                <circle cx="16" cy="16" r="12"/>
                                            @else
                                                <path d="M12 4 H20 Q28 4 28 12 V28 H12 Q4 28 4 20 V12 Q4 4 12 4 Z"/>
                                            @endif
                                        </svg>
                                        <span class="text-xs font-semibold">{{ $csLabel }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- Inner Corner Dot Style -->
                        <div>
                            <p class="text-xs font-semibold text-slate-600 uppercase tracking-wide mb-2.5">
                                Corner Center (Inner Dot)
                            </p>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                @foreach ($cornerDotStyles as $cdKey => $cdLabel)
                                    <button
                                        type="button"
                                        wire:click="$set('cornerDotStyle', '{{ $cdKey }}')"
                                        class="flex flex-col items-center justify-center gap-2 p-3 rounded-xl border transition-all {{ $cornerDotStyle === $cdKey ? 'border-indigo-600 bg-indigo-50/70 text-indigo-700 ring-2 ring-indigo-500/20' : 'border-slate-200 bg-slate-50/50 text-slate-600 hover:border-slate-300 hover:bg-slate-50' }}"
                                    >
                                        <svg class="w-8 h-8" viewBox="0 0 32 32" fill="currentColor">
                                            @if ($cdKey === 'square')
                                                <rect x="8" y="8" width="16" height="16"/>
                                            @elseif ($cdKey === 'rounded')
                                                <rect x="8" y="8" width="16" height="16" rx="5"/>
                                            @elseif ($cdKey === 'dot')
                                                <circle cx="16" cy="16" r="8"/>
                                            @else
                                                <polygon points="16,6 26,16 16,26 6,16"/>
                                            @endif
                                        </svg>
                                        <span class="text-xs font-semibold">{{ $cdLabel }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- Optional Custom Corner Colors -->
                        <div class="pt-1 border-t border-slate-100 space-y-3">
                            <label class="inline-flex items-center gap-2.5 cursor-pointer select-none pt-2">
                                <input type="checkbox" wire:model.live="useCustomCornerColors"
                                    class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500/30" />
                                <span class="text-sm font-medium text-slate-700">Use custom colors for corners</span>
                            </label>

                            @if ($useCustomCornerColors)
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-1.5">
                                            Outer Corner Color
                                        </label>
                                        <div class="flex items-center gap-2">
                                            <input type="color" wire:model.live="cornerSquareColor"
                                                class="h-10 w-11 rounded-lg border border-slate-200 cursor-pointer bg-white p-0.5" />
                                            <input type="text" wire:model.live.debounce.300ms="cornerSquareColor"
                                                class="block w-full px-3 py-2 text-xs font-mono uppercase text-slate-800 bg-slate-50 border border-slate-200 rounded-xl" />
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-1.5">
                                            Inner Dot Color
                                        </label>
                                        <div class="flex items-center gap-2">
                                            <input type="color" wire:model.live="cornerDotColor"
                                                class="h-10 w-11 rounded-lg border border-slate-200 cursor-pointer bg-white p-0.5" />
                                            <input type="text" wire:model.live.debounce.300ms="cornerDotColor"
                                                class="block w-full px-3 py-2 text-xs font-mono uppercase text-slate-800 bg-slate-50 border border-slate-200 rounded-xl" />
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Tab 4: Predefined Frames -->
                    <div x-show="designTab === 'frames'" x-cloak class="space-y-5">
                        <div>
                            <p class="text-xs font-semibold text-slate-600 uppercase tracking-wide mb-2.5">
                                Choose a Frame Template
                            </p>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                @foreach ($frameStyles as $fKey => $fLabel)
                                    <button
                                        type="button"
                                        wire:click="$set('frameStyle', '{{ $fKey }}')"
                                        class="flex flex-col items-center justify-center gap-1.5 p-2.5 rounded-xl border transition-all {{ $frameStyle === $fKey ? 'border-indigo-600 bg-indigo-50/70 text-indigo-700 ring-2 ring-indigo-500/20' : 'border-slate-200 bg-slate-50/50 text-slate-600 hover:border-slate-300 hover:bg-slate-50' }}"
                                    >
                                        <svg class="w-10 h-12" viewBox="0 0 40 48" fill="none">
                                            @if ($fKey === 'none')
                                                <rect x="6" y="10" width="28" height="28" rx="4" stroke="currentColor" stroke-width="1.8" stroke-dasharray="3 3"/>
                                                <line x1="11" y1="15" x2="29" y2="33" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                            @elseif ($fKey === 'bottom_banner')
                                                <rect x="4" y="4" width="32" height="40" rx="5" fill="currentColor"/>
                                                <rect x="6.5" y="6.5" width="27" height="26" rx="3" fill="#FFFFFF"/>
                                                <rect x="11" y="11" width="18" height="17" rx="1.5" fill="currentColor" opacity="0.25"/>
                                                <rect x="12" y="36.5" width="16" height="3.5" rx="1.5" fill="#FFFFFF"/>
                                            @elseif ($fKey === 'top_banner')
                                                <rect x="4" y="4" width="32" height="40" rx="5" fill="currentColor"/>
                                                <rect x="12" y="8" width="16" height="3.5" rx="1.5" fill="#FFFFFF"/>
                                                <rect x="6.5" y="15.5" width="27" height="26" rx="3" fill="#FFFFFF"/>
                                                <rect x="11" y="20" width="18" height="17" rx="1.5" fill="currentColor" opacity="0.25"/>
                                            @elseif ($fKey === 'badge')
                                                <rect x="4" y="4" width="32" height="34" rx="5" stroke="currentColor" stroke-width="2.5" fill="#FFFFFF"/>
                                                <rect x="11" y="10" width="18" height="18" rx="1.5" fill="currentColor" opacity="0.25"/>
                                                <rect x="9" y="33" width="22" height="10" rx="5" fill="currentColor"/>
                                                <rect x="14" y="36.8" width="12" height="2.4" rx="1" fill="#FFFFFF"/>
                                            @elseif ($fKey === 'polaroid')
                                                <rect x="4" y="4" width="32" height="40" rx="5" stroke="currentColor" stroke-width="1.6" fill="#FFFFFF"/>
                                                <rect x="9" y="9" width="22" height="22" rx="1.5" fill="currentColor" opacity="0.25"/>
                                                <rect x="12" y="36" width="16" height="3" rx="1.5" fill="currentColor"/>
                                            @elseif ($fKey === 'bracket')
                                                <path d="M12 6 H6 V12 M28 6 H34 V12 M6 28 V34 H12 M34 28 V34 H28" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                                                <rect x="11" y="11" width="18" height="18" rx="1.5" fill="currentColor" opacity="0.25"/>
                                                <rect x="9" y="37" width="22" height="8" rx="4" fill="currentColor"/>
                                            @elseif ($fKey === 'tooltip_top')
                                                <rect x="5" y="3" width="30" height="10" rx="4" fill="currentColor"/>
                                                <polygon points="16,13 24,13 20,17" fill="currentColor"/>
                                                <rect x="5" y="18" width="30" height="26" rx="4" stroke="currentColor" stroke-width="2" fill="#FFFFFF"/>
                                                <rect x="12" y="23" width="16" height="16" rx="1.5" fill="currentColor" opacity="0.25"/>
                                            @elseif ($fKey === 'tooltip_bottom')
                                                <rect x="5" y="4" width="30" height="26" rx="4" stroke="currentColor" stroke-width="2" fill="#FFFFFF"/>
                                                <rect x="12" y="9" width="16" height="16" rx="1.5" fill="currentColor" opacity="0.25"/>
                                                <polygon points="16,35 24,35 20,31" fill="currentColor"/>
                                                <rect x="5" y="35" width="30" height="10" rx="4" fill="currentColor"/>
                                            @elseif ($fKey === 'ribbon')
                                                <rect x="7" y="4" width="26" height="30" rx="4" stroke="currentColor" stroke-width="2" fill="#FFFFFF"/>
                                                <rect x="12" y="10" width="16" height="17" rx="1.5" fill="currentColor" opacity="0.25"/>
                                                <polygon points="2,32 38,32 34,37.5 38,43 2,43 6,37.5" fill="currentColor"/>
                                            @elseif ($fKey === 'ticket')
                                                <rect x="5" y="4" width="30" height="40" rx="4" fill="currentColor"/>
                                                <rect x="7.5" y="6.5" width="25" height="24" rx="2.5" fill="#FFFFFF"/>
                                                <rect x="12" y="10" width="16" height="16" rx="1.5" fill="currentColor" opacity="0.25"/>
                                                <line x1="9" y1="33" x2="31" y2="33" stroke="#FFFFFF" stroke-width="1.5" stroke-dasharray="3 2"/>
                                                <circle cx="5" cy="33" r="3" fill="#F8FAFC"/><circle cx="35" cy="33" r="3" fill="#F8FAFC"/>
                                            @elseif ($fKey === 'phone')
                                                <rect x="6" y="3" width="28" height="42" rx="6" fill="currentColor"/>
                                                <rect x="16" y="6" width="8" height="2" rx="1" fill="#FFFFFF"/>
                                                <rect x="9" y="10" width="22" height="26" rx="3" fill="#FFFFFF"/>
                                                <rect x="12" y="14" width="16" height="17" rx="1.5" fill="currentColor" opacity="0.25"/>
                                                <rect x="14" y="39" width="12" height="2.5" rx="1" fill="#FFFFFF"/>
                                            @elseif ($fKey === 'luxury')
                                                <rect x="4" y="4" width="32" height="40" rx="4" stroke="currentColor" stroke-width="2.2" fill="#FFFFFF"/>
                                                <rect x="7.5" y="7.5" width="25" height="33" rx="2.5" stroke="currentColor" stroke-width="0.9" fill="none"/>
                                                <rect x="12" y="12" width="16" height="17" rx="1.5" fill="currentColor" opacity="0.25"/>
                                                <rect x="13" y="33.5" width="14" height="2.5" rx="1" fill="currentColor"/>
                                            @elseif ($fKey === 'dashed')
                                                <rect x="5" y="5" width="30" height="32" rx="5" stroke="currentColor" stroke-width="2" stroke-dasharray="4 3" fill="#FFFFFF"/>
                                                <rect x="12" y="12" width="16" height="17" rx="1.5" fill="currentColor" opacity="0.25"/>
                                                <rect x="9" y="33" width="22" height="9" rx="4.5" fill="currentColor"/>
                                            @elseif ($fKey === 'bag')
                                                <path d="M13 13 A7 7 0 0 1 27 13" stroke="currentColor" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                                                <rect x="5" y="12" width="30" height="32" rx="4" fill="currentColor"/>
                                                <rect x="7.5" y="14.5" width="25" height="20" rx="2.5" fill="#FFFFFF"/>
                                                <rect x="12.5" y="17.5" width="15" height="14" rx="1.5" fill="currentColor" opacity="0.25"/>
                                            @elseif ($fKey === 'menu_card')
                                                <rect x="5" y="4" width="30" height="40" rx="5" stroke="currentColor" stroke-width="2" fill="#FFFFFF"/>
                                                <path d="M9 4 H31 Q35 4 35 8 V15 H5 V8 Q5 4 9 4 Z" fill="currentColor"/>
                                                <rect x="14" y="11" width="12" height="2" rx="1" fill="#FFFFFF"/>
                                                <rect x="11" y="20" width="18" height="18" rx="1.5" fill="currentColor" opacity="0.25"/>
                                            @else
                                                <rect x="2" y="9" width="36" height="30" rx="5" fill="currentColor"/>
                                                <rect x="13" y="11.5" width="22.5" height="25" rx="3" fill="#FFFFFF"/>
                                                <rect x="16.5" y="15.5" width="15.5" height="17" rx="1.5" fill="currentColor" opacity="0.25"/>
                                                <rect x="6" y="18" width="3" height="12" rx="1.5" fill="#FFFFFF"/>
                                            @endif
                                        </svg>
                                        <span class="text-[11px] font-semibold">{{ $fLabel }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        @if ($frameStyle !== 'none')
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 border-t border-slate-100">
                                <div>
                                    <label for="frame-text" class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-1.5">
                                        Frame Text
                                    </label>
                                    <input
                                        id="frame-text"
                                        type="text"
                                        wire:model.live.debounce.300ms="frameText"
                                        placeholder="SCAN ME"
                                        maxlength="30"
                                        class="block w-full px-3 py-2 text-sm text-slate-900 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20"
                                    />
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-1.5">
                                        Frame Color
                                    </label>
                                    <div class="flex items-center gap-2">
                                        <input type="color" wire:model.live="frameColor"
                                            class="h-10 w-11 rounded-lg border border-slate-200 cursor-pointer bg-white p-0.5" />
                                        <input type="text" wire:model.live.debounce.300ms="frameColor"
                                            class="block w-full px-2.5 py-2 text-xs font-mono uppercase text-slate-800 bg-slate-50 border border-slate-200 rounded-xl" />
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-1.5">
                                        Text Color
                                    </label>
                                    <div class="flex items-center gap-2">
                                        <input type="color" wire:model.live="frameTextColor"
                                            class="h-10 w-11 rounded-lg border border-slate-200 cursor-pointer bg-white p-0.5" />
                                        <input type="text" wire:model.live.debounce.300ms="frameTextColor"
                                            class="block w-full px-2.5 py-2 text-xs font-mono uppercase text-slate-800 bg-slate-50 border border-slate-200 rounded-xl" />
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Tab 5: Background Image Overlay -->
                    <div x-show="designTab === 'bgimage'" x-cloak class="space-y-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-2">
                                Upload Background Image (Poster / Flyer / Card — max 4MB)
                            </label>
                            <div class="flex flex-wrap items-center gap-4">
                                <label class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-dashed border-indigo-300 bg-indigo-50/50 hover:bg-indigo-50 text-xs sm:text-sm font-semibold text-indigo-700 cursor-pointer transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span>{{ $bgImageFile ? 'Change Background Image' : 'Upload Background Image' }}</span>
                                    <input type="file" wire:model="bgImageFile" accept="image/png,image/jpeg,image/webp" class="hidden" />
                                </label>

                                @if ($bgImageFile)
                                    <div class="flex items-center gap-3 px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200">
                                        <img src="{{ $bgImageFile->temporaryUrl() }}" alt="Background preview" class="w-10 h-10 object-cover rounded" />
                                        <button type="button" wire:click="removeBgImage" class="text-xs font-semibold text-red-600 hover:text-red-700">
                                            Remove
                                        </button>
                                    </div>
                                @endif

                                <span wire:loading wire:target="bgImageFile" class="text-xs text-indigo-600 font-medium">
                                    Uploading background...
                                </span>
                            </div>
                            @error('bgImageFile')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="bg-qr-scale" class="text-xs font-semibold text-slate-600 uppercase tracking-wide">
                                        QR Size on Image
                                    </label>
                                    <span class="text-xs font-bold text-indigo-600">{{ $bgQrScale }}%</span>
                                </div>
                                <input
                                    id="bg-qr-scale"
                                    type="range"
                                    min="20"
                                    max="85"
                                    wire:model.live="bgQrScale"
                                    class="w-full accent-indigo-600 cursor-pointer mt-2"
                                />
                            </div>

                            <div>
                                <label for="bg-qr-pos" class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-1.5">
                                    QR Position
                                </label>
                                <select
                                    id="bg-qr-pos"
                                    wire:model.live="bgQrPosition"
                                    class="block w-full px-3.5 py-2.5 text-sm text-slate-900 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20"
                                >
                                    @foreach ($bgPositions as $posKey => $posLabel)
                                        <option value="{{ $posKey }}">{{ $posLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                            <input type="checkbox" wire:model.live="bgQrCardBackdrop"
                                class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500/30" />
                            <span class="text-sm text-slate-600">Add clean rounded white card behind QR (recommended for busy backgrounds)</span>
                        </label>
                    </div>

                    <!-- Tab 6: Center Logo -->
                    <div x-show="designTab === 'logo'" x-cloak class="space-y-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-2">
                                Upload Brand Logo (PNG / JPG / WEBP, max 2MB)
                            </label>
                            <div class="flex flex-wrap items-center gap-4">
                                <label class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-dashed border-indigo-300 bg-indigo-50/50 hover:bg-indigo-50 text-xs sm:text-sm font-semibold text-indigo-700 cursor-pointer transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                    </svg>
                                    <span>{{ $logoFile ? 'Change Logo' : 'Choose Logo Image' }}</span>
                                    <input type="file" wire:model="logoFile" accept="image/png,image/jpeg,image/webp" class="hidden" />
                                </label>

                                @if ($logoFile)
                                    <div class="flex items-center gap-3 px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200">
                                        <img src="{{ $logoFile->temporaryUrl() }}" alt="Logo preview" class="w-8 h-8 object-contain rounded" />
                                        <button type="button" wire:click="removeLogo" class="text-xs font-semibold text-red-600 hover:text-red-700">
                                            Remove
                                        </button>
                                    </div>
                                @endif

                                <span wire:loading wire:target="logoFile" class="text-xs text-indigo-600 font-medium">
                                    Uploading logo...
                                </span>
                            </div>
                            @error('logoFile')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="logo-size" class="text-xs font-semibold text-slate-600 uppercase tracking-wide">
                                    Logo Size
                                </label>
                                <span class="text-xs font-bold text-indigo-600">{{ $logoSizePercent }}%</span>
                            </div>
                            <input
                                id="logo-size"
                                type="range"
                                min="15"
                                max="35"
                                wire:model.live="logoSizePercent"
                                class="w-full accent-indigo-600 cursor-pointer"
                            />
                            <p class="mt-1 text-[11px] text-slate-400">
                                Recommended: 20% – 28% with High error correction for reliable scanning.
                            </p>
                        </div>

                        <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                            <input type="checkbox" wire:model.live="logoWhitePadding"
                                class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500/30" />
                            <span class="text-sm text-slate-600">Add clean white padded frame behind logo</span>
                        </label>
                    </div>

                    <!-- Tab 3: Bottom Label -->
                    <div x-show="designTab === 'label'" x-cloak class="space-y-4">
                        <div>
                            <label for="label-text" class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-1.5">
                                Label Text <span class="text-slate-400 font-normal normal-case">(optional)</span>
                            </label>
                            <input
                                id="label-text"
                                type="text"
                                wire:model.live.debounce.300ms="labelText"
                                placeholder="e.g. Scan Me, Visit Website, Wi-Fi Access"
                                maxlength="60"
                                class="block w-full px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                            />
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="label-size" class="text-xs font-semibold text-slate-600 uppercase tracking-wide">
                                        Font Size
                                    </label>
                                    <span class="text-xs font-bold text-indigo-600">{{ $labelFontSize }}px</span>
                                </div>
                                <input
                                    id="label-size"
                                    type="range"
                                    min="12"
                                    max="36"
                                    wire:model.live="labelFontSize"
                                    class="w-full accent-indigo-600 cursor-pointer mt-2"
                                />
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-1.5">
                                    Label Color
                                </label>
                                <div class="flex items-center gap-2">
                                    <input type="color" wire:model.live="labelColor"
                                        class="h-10 w-11 rounded-lg border border-slate-200 cursor-pointer bg-white p-0.5" />
                                    <input type="text" wire:model.live.debounce.300ms="labelColor"
                                        class="block w-full px-2.5 py-2 text-xs font-mono uppercase text-slate-800 bg-slate-50 border border-slate-200 rounded-xl" />
                                </div>
                            </div>

                            <div>
                                <label for="label-align" class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-1.5">
                                    Alignment
                                </label>
                                <select
                                    id="label-align"
                                    wire:model.live="labelAlignment"
                                    class="block w-full px-3 py-2.5 text-sm text-slate-900 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20"
                                >
                                    <option value="left">Left</option>
                                    <option value="center">Center</option>
                                    <option value="right">Right</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Tab 4: Size & Quality -->
                    <div x-show="designTab === 'advanced'" x-cloak class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="qr-size" class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-1.5">
                                    Download Resolution
                                </label>
                                <select
                                    id="qr-size"
                                    wire:model.live="size"
                                    class="block w-full px-3.5 py-2.5 text-sm text-slate-900 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20"
                                >
                                    <option value="300">300 &times; 300 px (Small / Web)</option>
                                    <option value="600">600 &times; 600 px (Medium)</option>
                                    <option value="1000">1000 &times; 1000 px (High — Recommended)</option>
                                    <option value="1500">1500 &times; 1500 px (Print Ready)</option>
                                    <option value="2000">2000 &times; 2000 px (Ultra HD / Banner)</option>
                                </select>
                            </div>

                            <div>
                                <label for="qr-ec" class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-1.5">
                                    Error Correction Level
                                </label>
                                <select
                                    id="qr-ec"
                                    wire:model.live="errorCorrection"
                                    class="block w-full px-3.5 py-2.5 text-sm text-slate-900 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20"
                                >
                                    <option value="low">Low (7% recovery)</option>
                                    <option value="medium">Medium (15% recovery)</option>
                                    <option value="quartile">Quartile (25% recovery)</option>
                                    <option value="high">High (30% — Best for Logos)</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="qr-margin" class="text-xs font-semibold text-slate-600 uppercase tracking-wide">
                                        Quiet Zone Margin
                                    </label>
                                    <span class="text-xs font-bold text-indigo-600">{{ $margin }}px</span>
                                </div>
                                <input
                                    id="qr-margin"
                                    type="range"
                                    min="0"
                                    max="60"
                                    step="2"
                                    wire:model.live="margin"
                                    class="w-full accent-indigo-600 cursor-pointer mt-2"
                                />
                            </div>

                            <div>
                                <label for="qr-round" class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-1.5">
                                    Block Rounding Mode
                                </label>
                                <select
                                    id="qr-round"
                                    wire:model.live="roundBlockSizeMode"
                                    class="block w-full px-3.5 py-2.5 text-sm text-slate-900 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20"
                                >
                                    <option value="margin">Margin (Crisp + Balanced)</option>
                                    <option value="enlarge">Enlarge</option>
                                    <option value="shrink">Shrink</option>
                                    <option value="none">None (Exact Pixels)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Sticky QR Code Preview -->
        <div class="lg:col-span-5 lg:sticky lg:top-6 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 flex flex-col items-center text-center">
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
                <div
                    class="p-4 rounded-2xl border-2 border-slate-100 shadow-inner mb-5 w-full flex items-center justify-center {{ $transparentBackground ? 'bg-[length:16px_16px] bg-[linear-gradient(45deg,#e2e8f0_25%,transparent_25%,transparent_75%,#e2e8f0_75%,#e2e8f0),linear-gradient(45deg,#e2e8f0_25%,transparent_25%,transparent_75%,#e2e8f0_75%,#e2e8f0)] bg-[position:0_0,8px_8px] bg-white' : 'bg-white' }}"
                >
                    <img
                        src="{{ $qrDataUri }}"
                        alt="Generated QR Code"
                        class="w-60 h-auto max-h-72 object-contain mx-auto"
                    />
                </div>

                <div class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-200/70 mb-5">
                    <p class="text-xs text-slate-600 truncate" title="{{ $generatedLabel }}">
                        {{ $generatedLabel }}
                    </p>
                </div>

                <div class="w-full space-y-3" x-data="{
                    copied: false,
                    copyFailed: false,
                    async copyQrImage() {
                        try {
                            const res = await fetch('{{ $qrDataUri }}');
                            const blob = await res.blob();
                            await navigator.clipboard.write([new ClipboardItem({ 'image/png': blob })]);
                            this.copied = true;
                            this.copyFailed = false;
                            setTimeout(() => this.copied = false, 2200);
                        } catch (e) {
                            this.copyFailed = true;
                            setTimeout(() => this.copyFailed = false, 2500);
                        }
                    }
                }">
                    <!-- Primary PNG Download -->
                    <button
                        type="button"
                        wire:click="download('png')"
                        wire:loading.attr="disabled"
                        wire:target="download('png')"
                        class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold text-white bg-slate-900 hover:bg-slate-800 shadow-sm focus:outline-none focus:ring-2 focus:ring-slate-900 focus:ring-offset-2 transition-all disabled:opacity-70"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        <span wire:loading.remove wire:target="download('png')">Download PNG ({{ $size }}&times;{{ $size }})</span>
                        <span wire:loading wire:target="download('png')">Preparing PNG...</span>
                    </button>

                    <!-- Additional Export Formats -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                        @foreach ($exportFormats as $fmtKey => $fmtMeta)
                            <button
                                type="button"
                                wire:click="download('{{ $fmtKey }}')"
                                wire:loading.attr="disabled"
                                wire:target="download('{{ $fmtKey }}')"
                                class="flex flex-col items-center justify-center px-2.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-indigo-50 hover:border-indigo-300 hover:text-indigo-700 text-slate-700 transition-all disabled:opacity-60"
                            >
                                <span class="text-xs font-bold tracking-wide" wire:loading.remove wire:target="download('{{ $fmtKey }}')">{{ $fmtMeta['label'] }}</span>
                                <span class="text-[10px] text-slate-400" wire:loading.remove wire:target="download('{{ $fmtKey }}')">{{ $fmtMeta['hint'] }}</span>
                                <span class="text-[11px] font-medium text-indigo-600" wire:loading wire:target="download('{{ $fmtKey }}')">...</span>
                            </button>
                        @endforeach
                    </div>

                    <!-- Copy QR Image to Clipboard -->
                    <button
                        type="button"
                        @click="copyQrImage()"
                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 transition-all"
                    >
                        <svg x-show="!copied" class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>
                        <svg x-show="copied" x-cloak class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span x-show="!copied && !copyFailed">Copy QR Image to Clipboard</span>
                        <span x-show="copied" x-cloak class="text-emerald-600">Copied to Clipboard!</span>
                        <span x-show="copyFailed" x-cloak class="text-red-600">Clipboard copy not supported in this browser</span>
                    </button>
                </div>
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
