<div x-show="activeTool === 'frames'" x-cloak class="space-y-5">
    <div>
        <p class="ps-label">Frame Templates (15)</p>
        <div class="grid grid-cols-3 gap-2">
            @foreach ($frameStyles as $fKey => $fLabel)
                <button
                    type="button"
                    wire:click="$set('frameStyle', '{{ $fKey }}')"
                    aria-pressed="{{ $frameStyle === $fKey ? 'true' : 'false' }}"
                    class="ps-tile py-2 {{ $frameStyle === $fKey ? 'ps-tile-active' : '' }}"
                >
                    <svg class="h-11 w-9" viewBox="0 0 40 48" fill="none">
                        @if ($fKey === 'none')
                            <rect x="6" y="10" width="28" height="28" rx="4" stroke="currentColor" stroke-width="1.8" stroke-dasharray="3 3"/>
                            <line x1="11" y1="15" x2="29" y2="33" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        @elseif ($fKey === 'bottom_banner')
                            <rect x="4" y="4" width="32" height="40" rx="5" fill="currentColor"/>
                            <rect x="6.5" y="6.5" width="27" height="26" rx="3" fill="#16171e"/>
                            <rect x="11" y="11" width="18" height="17" rx="1.5" fill="currentColor" opacity="0.35"/>
                            <rect x="12" y="36.5" width="16" height="3.5" rx="1.5" fill="#16171e"/>
                        @elseif ($fKey === 'top_banner')
                            <rect x="4" y="4" width="32" height="40" rx="5" fill="currentColor"/>
                            <rect x="12" y="8" width="16" height="3.5" rx="1.5" fill="#16171e"/>
                            <rect x="6.5" y="15.5" width="27" height="26" rx="3" fill="#16171e"/>
                            <rect x="11" y="20" width="18" height="17" rx="1.5" fill="currentColor" opacity="0.35"/>
                        @elseif ($fKey === 'badge')
                            <rect x="4" y="4" width="32" height="34" rx="5" stroke="currentColor" stroke-width="2.5" fill="#16171e"/>
                            <rect x="11" y="10" width="18" height="18" rx="1.5" fill="currentColor" opacity="0.35"/>
                            <rect x="9" y="33" width="22" height="10" rx="5" fill="currentColor"/>
                            <rect x="14" y="36.8" width="12" height="2.4" rx="1" fill="#16171e"/>
                        @elseif ($fKey === 'polaroid')
                            <rect x="4" y="4" width="32" height="40" rx="5" stroke="currentColor" stroke-width="1.6" fill="#16171e"/>
                            <rect x="9" y="9" width="22" height="22" rx="1.5" fill="currentColor" opacity="0.35"/>
                            <rect x="12" y="36" width="16" height="3" rx="1.5" fill="currentColor"/>
                        @elseif ($fKey === 'bracket')
                            <path d="M12 6 H6 V12 M28 6 H34 V12 M6 28 V34 H12 M34 28 V34 H28" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                            <rect x="11" y="11" width="18" height="18" rx="1.5" fill="currentColor" opacity="0.35"/>
                            <rect x="9" y="37" width="22" height="8" rx="4" fill="currentColor"/>
                        @elseif ($fKey === 'tooltip_top')
                            <rect x="5" y="3" width="30" height="10" rx="4" fill="currentColor"/>
                            <polygon points="16,13 24,13 20,17" fill="currentColor"/>
                            <rect x="5" y="18" width="30" height="26" rx="4" stroke="currentColor" stroke-width="2" fill="#16171e"/>
                            <rect x="12" y="23" width="16" height="16" rx="1.5" fill="currentColor" opacity="0.35"/>
                        @elseif ($fKey === 'tooltip_bottom')
                            <rect x="5" y="4" width="30" height="26" rx="4" stroke="currentColor" stroke-width="2" fill="#16171e"/>
                            <rect x="12" y="9" width="16" height="16" rx="1.5" fill="currentColor" opacity="0.35"/>
                            <polygon points="16,35 24,35 20,31" fill="currentColor"/>
                            <rect x="5" y="35" width="30" height="10" rx="4" fill="currentColor"/>
                        @elseif ($fKey === 'ribbon')
                            <rect x="7" y="4" width="26" height="30" rx="4" stroke="currentColor" stroke-width="2" fill="#16171e"/>
                            <rect x="12" y="10" width="16" height="17" rx="1.5" fill="currentColor" opacity="0.35"/>
                            <polygon points="2,32 38,32 34,37.5 38,43 2,43 6,37.5" fill="currentColor"/>
                        @elseif ($fKey === 'ticket')
                            <rect x="5" y="4" width="30" height="40" rx="4" fill="currentColor"/>
                            <rect x="7.5" y="6.5" width="25" height="24" rx="2.5" fill="#16171e"/>
                            <rect x="12" y="10" width="16" height="16" rx="1.5" fill="currentColor" opacity="0.35"/>
                            <line x1="9" y1="33" x2="31" y2="33" stroke="#16171e" stroke-width="1.5" stroke-dasharray="3 2"/>
                            <circle cx="5" cy="33" r="3" fill="#16171e"/><circle cx="35" cy="33" r="3" fill="#16171e"/>
                        @elseif ($fKey === 'phone')
                            <rect x="6" y="3" width="28" height="42" rx="6" fill="currentColor"/>
                            <rect x="16" y="6" width="8" height="2" rx="1" fill="#16171e"/>
                            <rect x="9" y="10" width="22" height="26" rx="3" fill="#16171e"/>
                            <rect x="12" y="14" width="16" height="17" rx="1.5" fill="currentColor" opacity="0.35"/>
                            <rect x="14" y="39" width="12" height="2.5" rx="1" fill="#16171e"/>
                        @elseif ($fKey === 'luxury')
                            <rect x="4" y="4" width="32" height="40" rx="4" stroke="currentColor" stroke-width="2.2" fill="#16171e"/>
                            <rect x="7.5" y="7.5" width="25" height="33" rx="2.5" stroke="currentColor" stroke-width="0.9" fill="none"/>
                            <rect x="12" y="12" width="16" height="17" rx="1.5" fill="currentColor" opacity="0.35"/>
                            <rect x="13" y="33.5" width="14" height="2.5" rx="1" fill="currentColor"/>
                        @elseif ($fKey === 'dashed')
                            <rect x="5" y="5" width="30" height="32" rx="5" stroke="currentColor" stroke-width="2" stroke-dasharray="4 3" fill="#16171e"/>
                            <rect x="12" y="12" width="16" height="17" rx="1.5" fill="currentColor" opacity="0.35"/>
                            <rect x="9" y="33" width="22" height="9" rx="4.5" fill="currentColor"/>
                        @elseif ($fKey === 'bag')
                            <path d="M13 13 A7 7 0 0 1 27 13" stroke="currentColor" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                            <rect x="5" y="12" width="30" height="32" rx="4" fill="currentColor"/>
                            <rect x="7.5" y="14.5" width="25" height="20" rx="2.5" fill="#16171e"/>
                            <rect x="12.5" y="17.5" width="15" height="14" rx="1.5" fill="currentColor" opacity="0.35"/>
                        @elseif ($fKey === 'menu_card')
                            <rect x="5" y="4" width="30" height="40" rx="5" stroke="currentColor" stroke-width="2" fill="#16171e"/>
                            <path d="M9 4 H31 Q35 4 35 8 V15 H5 V8 Q5 4 9 4 Z" fill="currentColor"/>
                            <rect x="14" y="11" width="12" height="2" rx="1" fill="#16171e"/>
                            <rect x="11" y="20" width="18" height="18" rx="1.5" fill="currentColor" opacity="0.35"/>
                        @else
                            <rect x="2" y="9" width="36" height="30" rx="5" fill="currentColor"/>
                            <rect x="13" y="11.5" width="22.5" height="25" rx="3" fill="#16171e"/>
                            <rect x="16.5" y="15.5" width="15.5" height="17" rx="1.5" fill="currentColor" opacity="0.35"/>
                            <rect x="6" y="18" width="3" height="12" rx="1.5" fill="#16171e"/>
                        @endif
                    </svg>
                    <span class="text-[10px] font-semibold leading-tight">{{ $fLabel }}</span>
                </button>
            @endforeach
        </div>
    </div>

    @if ($frameStyle !== 'none')
        <div class="space-y-3.5 border-t border-white/10 pt-4">
            <div>
                <label for="frame-text" class="ps-label">Frame Caption</label>
                <input id="frame-text" type="text" wire:model.live.debounce.300ms="frameText" placeholder="SCAN ME" maxlength="30" class="ps-input" />
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="ps-label">Frame Color</label>
                    <div class="flex items-center gap-1.5">
                        <input type="color" wire:model.live="frameColor" class="ps-color" />
                        <input type="text" wire:model.live.debounce.300ms="frameColor" class="ps-hex" maxlength="7" />
                    </div>
                </div>
                <div>
                    <label class="ps-label">Text Color</label>
                    <div class="flex items-center gap-1.5">
                        <input type="color" wire:model.live="frameTextColor" class="ps-color" />
                        <input type="text" wire:model.live.debounce.300ms="frameTextColor" class="ps-hex" maxlength="7" />
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
