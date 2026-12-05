<div>
    <p class="ps-label">Content Type</p>
    <div class="grid grid-cols-3 gap-1.5">
        @foreach ($types as $key => $meta)
            <button
                type="button"
                wire:click="setType('{{ $key }}')"
                aria-pressed="{{ $type === $key ? 'true' : 'false' }}"
                class="ps-tile py-2 {{ $type === $key ? 'ps-tile-active' : '' }}"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="{{ $meta['icon'] }}" />
                </svg>
                <span class="text-[10px] font-semibold leading-none">{{ $meta['label'] }}</span>
            </button>
        @endforeach
    </div>
</div>
