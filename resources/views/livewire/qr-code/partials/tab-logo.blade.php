<div x-show="activeTool === 'logo'" x-cloak class="space-y-5">
    <div>
        <p class="ps-label">Brand Logo Image</p>

        @if ($logoFile)
            <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-[#13141a] p-2.5">
                <img src="{{ $logoFile->temporaryUrl() }}" alt="Logo preview" class="h-12 w-12 rounded-lg border border-white/10 bg-white object-contain p-1" />
                <div class="min-w-0 flex-1">
                    <p class="truncate text-xs font-semibold text-slate-200">{{ $logoFile->getClientOriginalName() }}</p>
                    <p class="text-[10px] text-slate-400">Active center layer</p>
                </div>
                <button type="button" wire:click="removeLogo" class="rounded-lg bg-rose-500/15 px-2.5 py-1.5 text-[11px] font-semibold text-rose-400 transition hover:bg-rose-500/25">Remove</button>
            </div>
        @else
            <label class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border border-dashed border-white/20 bg-[#13141a] px-4 py-7 text-center transition hover:border-indigo-400 hover:bg-indigo-500/10">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-500/20 text-indigo-300">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                </span>
                <span class="text-xs font-semibold text-slate-200">Click to upload logo</span>
                <span class="text-[10px] text-slate-500">PNG, JPG or WEBP &middot; max 2 MB</span>
                <input type="file" wire:model="logoFile" accept="image/png,image/jpeg,image/webp" class="hidden" />
            </label>
        @endif

        <div wire:loading wire:target="logoFile" class="mt-2 text-xs font-medium text-indigo-400">Uploading logo&hellip;</div>
        @error('logoFile') <p class="ps-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <div class="mb-1.5 flex items-center justify-between">
            <label for="logo-size" class="ps-label !mb-0">Logo Scale</label>
            <span class="rounded px-1.5 py-0.5 font-mono text-[11px] font-bold {{ $logoSizePercent > 35 ? 'bg-amber-500/20 text-amber-300' : 'bg-indigo-500/20 text-indigo-300' }}">{{ $logoSizePercent }}%</span>
        </div>
        <input id="logo-size" type="range" min="10" max="50" wire:model.live="logoSizePercent" class="ps-range" />
        <div class="mt-1 flex items-center justify-between text-[10px] text-slate-500">
            <span>10%</span>
            <span class="font-medium text-emerald-400/90">Recommended: 20&ndash;30% (Max safe: 35%)</span>
            <span>50%</span>
        </div>
        @if ($logoSizePercent > 35)
            <p class="mt-1.5 rounded-lg border border-amber-500/30 bg-amber-500/10 px-2.5 py-1.5 text-[10.5px] text-amber-300">
                Above 35%: works best for wide logos. Test scan with a phone camera before printing.
            </p>
        @endif
    </div>

    <label class="flex cursor-pointer select-none items-center gap-2.5 rounded-xl border border-white/10 bg-[#13141a] px-3 py-2.5">
        <input type="checkbox" wire:model.live="logoWhitePadding" class="ps-check" />
        <span class="text-xs font-medium text-slate-300">Add white padded cutout behind logo</span>
    </label>
</div>
