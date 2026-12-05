<div class="space-y-3.5">
    {{-- URL --}}
    @if ($type === 'url')
        <div>
            <label for="qr-url" class="ps-label">Website Link</label>
            <input id="qr-url" type="text" wire:model="url" placeholder="https://example.com" autocomplete="url" class="ps-input" />
            @error('url') <p class="ps-error">{{ $message }}</p> @enderror
            <p class="ps-hint">Press Enter to render directly onto the canvas.</p>
        </div>

    {{-- Plain text --}}
    @elseif ($type === 'text')
        <div>
            <label for="qr-text" class="ps-label">Text Message</label>
            <textarea id="qr-text" rows="4" wire:model="text" placeholder="Type any text, note, or code&hellip;" class="ps-input"></textarea>
            @error('text') <p class="ps-error">{{ $message }}</p> @enderror
        </div>

    {{-- Wi-Fi --}}
    @elseif ($type === 'wifi')
        <div>
            <label for="wifi-ssid" class="ps-label">Network Name (SSID)</label>
            <input id="wifi-ssid" type="text" wire:model="wifiSsid" placeholder="MyOfficeWiFi" class="ps-input" />
            @error('wifiSsid') <p class="ps-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="wifi-enc" class="ps-label">Security</label>
            <select id="wifi-enc" wire:model.live="wifiEncryption" class="ps-select">
                <option value="WPA">WPA / WPA2 / WPA3</option>
                <option value="WEP">WEP</option>
                <option value="nopass">None (Open)</option>
            </select>
        </div>
        @if ($wifiEncryption !== 'nopass')
            <div>
                <label for="wifi-pass" class="ps-label">Password</label>
                <input id="wifi-pass" type="text" wire:model="wifiPassword" placeholder="Wi-Fi password" class="ps-input" />
                @error('wifiPassword') <p class="ps-error">{{ $message }}</p> @enderror
            </div>
        @endif
        <label class="inline-flex cursor-pointer select-none items-center gap-2 pt-1">
            <input type="checkbox" wire:model="wifiHidden" class="ps-check" />
            <span class="text-xs text-slate-300">Hidden network</span>
        </label>

    {{-- WhatsApp --}}
    @elseif ($type === 'whatsapp')
        <div>
            <label for="wa-phone" class="ps-label">WhatsApp Number</label>
            <input id="wa-phone" type="text" wire:model="whatsappPhone" placeholder="94771234567" inputmode="tel" class="ps-input" />
            @error('whatsappPhone') <p class="ps-error">{{ $message }}</p> @enderror
            <p class="ps-hint">Include country code (e.g. 94 for Sri Lanka).</p>
        </div>
        <div>
            <label for="wa-msg" class="ps-label">Pre-filled Message</label>
            <textarea id="wa-msg" rows="3" wire:model="whatsappMessage" placeholder="Hello! I would like to know more&hellip;" class="ps-input"></textarea>
        </div>

    {{-- Phone --}}
    @elseif ($type === 'phone')
        <div>
            <label for="qr-phone" class="ps-label">Phone Number</label>
            <input id="qr-phone" type="text" wire:model="phone" placeholder="+94 77 123 4567" inputmode="tel" class="ps-input" />
            @error('phone') <p class="ps-error">{{ $message }}</p> @enderror
        </div>

    {{-- SMS --}}
    @elseif ($type === 'sms')
        <div>
            <label for="sms-phone" class="ps-label">Recipient Number</label>
            <input id="sms-phone" type="text" wire:model="smsPhone" placeholder="+94 77 123 4567" inputmode="tel" class="ps-input" />
            @error('smsPhone') <p class="ps-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="sms-msg" class="ps-label">SMS Message</label>
            <textarea id="sms-msg" rows="3" wire:model="smsMessage" placeholder="Enter your text message&hellip;" class="ps-input"></textarea>
        </div>

    {{-- Email --}}
    @elseif ($type === 'email')
        <div>
            <label for="email-to" class="ps-label">Recipient Email</label>
            <input id="email-to" type="email" wire:model="emailTo" placeholder="contact@example.com" class="ps-input" />
            @error('emailTo') <p class="ps-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="email-subject" class="ps-label">Subject</label>
            <input id="email-subject" type="text" wire:model="emailSubject" placeholder="Inquiry" class="ps-input" />
        </div>
        <div>
            <label for="email-body" class="ps-label">Message Body</label>
            <textarea id="email-body" rows="3" wire:model="emailBody" placeholder="Write your email message&hellip;" class="ps-input"></textarea>
        </div>

    {{-- vCard --}}
    @elseif ($type === 'vcard')
        <div>
            <label for="vc-name" class="ps-label">Full Name</label>
            <input id="vc-name" type="text" wire:model="vcardName" placeholder="John Doe" class="ps-input" />
            @error('vcardName') <p class="ps-error">{{ $message }}</p> @enderror
        </div>
        <div class="grid grid-cols-2 gap-2.5">
            <div>
                <label for="vc-phone" class="ps-label">Phone</label>
                <input id="vc-phone" type="text" wire:model="vcardPhone" placeholder="+94 77..." class="ps-input" />
            </div>
            <div>
                <label for="vc-email" class="ps-label">Email</label>
                <input id="vc-email" type="email" wire:model="vcardEmail" placeholder="john@..." class="ps-input" />
                @error('vcardEmail') <p class="ps-error">{{ $message }}</p> @enderror
            </div>
        </div>
        <div class="grid grid-cols-2 gap-2.5">
            <div>
                <label for="vc-company" class="ps-label">Company</label>
                <input id="vc-company" type="text" wire:model="vcardCompany" placeholder="Acme Corp" class="ps-input" />
            </div>
            <div>
                <label for="vc-title" class="ps-label">Job Title</label>
                <input id="vc-title" type="text" wire:model="vcardTitle" placeholder="Director" class="ps-input" />
            </div>
        </div>
        <div>
            <label for="vc-web" class="ps-label">Website</label>
            <input id="vc-web" type="text" wire:model="vcardWebsite" placeholder="https://company.com" class="ps-input" />
            @error('vcardWebsite') <p class="ps-error">{{ $message }}</p> @enderror
        </div>

    {{-- Location --}}
    @elseif ($type === 'location')
        <div class="grid grid-cols-2 gap-2.5">
            <div>
                <label for="loc-lat" class="ps-label">Latitude</label>
                <input id="loc-lat" type="text" wire:model="latitude" placeholder="6.9271" inputmode="decimal" class="ps-input" />
                @error('latitude') <p class="ps-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="loc-lng" class="ps-label">Longitude</label>
                <input id="loc-lng" type="text" wire:model="longitude" placeholder="79.8612" inputmode="decimal" class="ps-input" />
                @error('longitude') <p class="ps-error">{{ $message }}</p> @enderror
            </div>
        </div>
        <p class="ps-hint">Opens exact pin in Google Maps / Apple Maps.</p>
    @endif
</div>
