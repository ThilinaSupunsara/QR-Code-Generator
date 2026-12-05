<div x-show="activeTool === 'corners'" x-cloak class="space-y-5">
    <div>
        <p class="ps-label">Outer Eye Frame</p>
        <div class="grid grid-cols-2 gap-2">
            @foreach ($cornerSquareStyles as $csKey => $csLabel)
                <button
                    type="button"
                    wire:click="$set('cornerSquareStyle', '{{ $csKey }}')"
                    aria-pressed="{{ $cornerSquareStyle === $csKey ? 'true' : 'false' }}"
                    class="ps-tile py-2.5 {{ $cornerSquareStyle === $csKey ? 'ps-tile-active' : '' }}"
                >
                    <svg class="h-7 w-7" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="3.5">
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
                    <span class="text-[11px] font-semibold">{{ $csLabel }}</span>
                </button>
            @endforeach
        </div>
    </div>

    <div>
        <p class="ps-label">Inner Eye Dot</p>
        <div class="grid grid-cols-2 gap-2">
            @foreach ($cornerDotStyles as $cdKey => $cdLabel)
                <button
                    type="button"
                    wire:click="$set('cornerDotStyle', '{{ $cdKey }}')"
                    aria-pressed="{{ $cornerDotStyle === $cdKey ? 'true' : 'false' }}"
                    class="ps-tile py-2.5 {{ $cornerDotStyle === $cdKey ? 'ps-tile-active' : '' }}"
                >
                    <svg class="h-7 w-7" viewBox="0 0 32 32" fill="currentColor">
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
                    <span class="text-[11px] font-semibold">{{ $cdLabel }}</span>
                </button>
            @endforeach
        </div>
    </div>

    <div class="space-y-3 rounded-xl border border-white/10 bg-[#13141a] p-3">
        <label class="flex cursor-pointer select-none items-center gap-2.5">
            <input type="checkbox" wire:model.live="useCustomCornerColors" class="ps-check" />
            <span class="text-xs font-medium text-slate-300">Custom corner colors</span>
        </label>

        @if ($useCustomCornerColors)
            <div class="space-y-3 pt-1">
                <div>
                    <label class="ps-label">Outer Frame Color</label>
                    <div class="flex items-center gap-2">
                        <input type="color" wire:model.live="cornerSquareColor" class="ps-color" />
                        <input type="text" wire:model.live.debounce.300ms="cornerSquareColor" class="ps-hex" maxlength="7" />
                    </div>
                </div>
                <div>
                    <label class="ps-label">Inner Dot Color</label>
                    <div class="flex items-center gap-2">
                        <input type="color" wire:model.live="cornerDotColor" class="ps-color" />
                        <input type="text" wire:model.live.debounce.300ms="cornerDotColor" class="ps-hex" maxlength="7" />
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
