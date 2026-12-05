<div x-show="activeTool === 'colors'" x-cloak class="space-y-5">
    <div class="space-y-4">
        <div>
            <label class="ps-label">Foreground Color (Dots)</label>
            <div class="flex items-center gap-2">
                <input type="color" wire:model.live="foregroundColor" class="ps-color" aria-label="QR color" />
                <input type="text" wire:model.live.debounce.300ms="foregroundColor" class="ps-hex" maxlength="7" />
            </div>
        </div>

        <div class="{{ $transparentBackground ? 'pointer-events-none opacity-40' : '' }} transition">
            <label class="ps-label">Background Color</label>
            <div class="flex items-center gap-2">
                <input type="color" wire:model.live="backgroundColor" class="ps-color" aria-label="Background color" />
                <input type="text" wire:model.live.debounce.300ms="backgroundColor" class="ps-hex" maxlength="7" />
            </div>
        </div>
    </div>

    <label class="flex cursor-pointer select-none items-center gap-2.5 rounded-xl border border-white/10 bg-[#13141a] px-3 py-2.5">
        <input type="checkbox" wire:model.live="transparentBackground" class="ps-check" />
        <span class="text-xs font-medium text-slate-300">Transparent background (PNG Alpha)</span>
    </label>

    <div>
        <div class="mb-1.5 flex items-center justify-between">
            <label for="qr-opacity" class="ps-label !mb-0">QR Opacity</label>
            <span class="rounded px-1.5 py-0.5 font-mono text-[11px] font-bold {{ $qrOpacity < 75 ? 'bg-amber-500/20 text-amber-300' : 'bg-indigo-500/20 text-indigo-300' }}">{{ $qrOpacity }}%</span>
        </div>
        <input id="qr-opacity" type="range" min="20" max="100" step="5" wire:model.live="qrOpacity" class="ps-range" />
        <div class="mt-1 flex items-center justify-between text-[10px] text-slate-500">
            <span>20%</span>
            <span class="font-medium text-emerald-400/90">Recommended: 85&ndash;100%</span>
            <span>100%</span>
        </div>
    </div>

    <div>
        <p class="ps-label">Color Swatches</p>
        <div class="grid grid-cols-2 gap-2">
            @foreach ($presets as $preset)
                <button
                    type="button"
                    wire:click="applyColorPreset('{{ $preset['fg'] }}', '{{ $preset['bg'] }}')"
                    class="flex items-center gap-2.5 rounded-xl border border-white/10 bg-[#14151c] px-2.5 py-2 text-xs font-medium text-slate-300 transition hover:border-indigo-400/50 hover:bg-[#1e202b] hover:text-white"
                >
                    <span class="relative h-5 w-5 shrink-0 rounded-full ring-1 ring-white/20" style="background-color: {{ $preset['bg'] }}">
                        <span class="absolute inset-[4px] rounded-full" style="background-color: {{ $preset['fg'] }}"></span>
                    </span>
                    <span class="truncate">{{ $preset['name'] }}</span>
                </button>
            @endforeach
        </div>
    </div>
</div>
