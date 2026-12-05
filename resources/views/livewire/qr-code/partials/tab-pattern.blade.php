<div x-show="activeTool === 'pattern'" x-cloak class="space-y-4">
    <div>
        <p class="ps-label">Data Module Style</p>
        <div class="grid grid-cols-2 gap-2">
            @foreach ($patternStyles as $pKey => $pLabel)
                <button
                    type="button"
                    wire:click="$set('patternStyle', '{{ $pKey }}')"
                    aria-pressed="{{ $patternStyle === $pKey ? 'true' : 'false' }}"
                    class="ps-tile py-3 {{ $patternStyle === $pKey ? 'ps-tile-active' : '' }}"
                >
                    <svg class="h-8 w-8" viewBox="0 0 32 32" fill="currentColor">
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
                    <span class="text-[11px] font-semibold">{{ $pLabel }}</span>
                </button>
            @endforeach
        </div>
    </div>
</div>
