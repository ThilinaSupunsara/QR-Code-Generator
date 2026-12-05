<div x-show="activeTool === 'bgimage'" x-cloak class="space-y-5">
    <div>
        <p class="ps-label">Poster / Flyer / Card Image</p>

        @if ($bgImageFile)
            <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-[#13141a] p-2.5">
                <img src="{{ $bgImageFile->temporaryUrl() }}" alt="Background preview" class="h-12 w-16 rounded-lg border border-white/10 object-cover" />
                <div class="min-w-0 flex-1">
                    <p class="truncate text-xs font-semibold text-slate-200">{{ $bgImageFile->getClientOriginalName() }}</p>
                    <p class="text-[10px] text-slate-400">Active background layer</p>
                </div>
                <button type="button" wire:click="removeBgImage" class="rounded-lg bg-rose-500/15 px-2.5 py-1.5 text-[11px] font-semibold text-rose-400 transition hover:bg-rose-500/25">Remove</button>
            </div>
        @else
            <label class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border border-dashed border-white/20 bg-[#13141a] px-4 py-7 text-center transition hover:border-indigo-400 hover:bg-indigo-500/10">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-500/20 text-indigo-300">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                </span>
                <span class="text-xs font-semibold text-slate-200">Upload background image</span>
                <span class="text-[10px] text-slate-500">PNG, JPG or WEBP &middot; max 4 MB</span>
                <input type="file" wire:model="bgImageFile" accept="image/png,image/jpeg,image/webp" class="hidden" />
            </label>
        @endif

        <div wire:loading wire:target="bgImageFile" class="mt-2 text-xs font-medium text-indigo-400">Uploading image&hellip;</div>
        @error('bgImageFile') <p class="ps-error">{{ $message }}</p> @enderror
    </div>

    @if ($bgImageFile)
        <div class="space-y-4 border-t border-white/10 pt-4">
            <div>
                <div class="mb-1.5 flex items-center justify-between">
                    <label for="bg-qr-scale" class="ps-label !mb-0">QR Size on Image</label>
                    <span class="rounded px-1.5 py-0.5 font-mono text-[11px] font-bold {{ $bgQrScale > 75 || $bgQrScale < 25 ? 'bg-amber-500/20 text-amber-300' : 'bg-indigo-500/20 text-indigo-300' }}">{{ $bgQrScale }}%</span>
                </div>
                <input id="bg-qr-scale" type="range" min="15" max="95" wire:model.live="bgQrScale" class="ps-range" />
                <div class="mt-1 flex items-center justify-between text-[10px] text-slate-500">
                    <span>15%</span>
                    <span class="font-medium text-emerald-400/90">Recommended: 35&ndash;65%</span>
                    <span>95%</span>
                </div>
            </div>

            <div>
                <label for="bg-qr-pos" class="ps-label">QR Position</label>
                <select id="bg-qr-pos" wire:model.live="bgQrPosition" class="ps-select">
                    @foreach ($bgPositions as $posKey => $posLabel)
                        <option value="{{ $posKey }}">{{ $posLabel }}</option>
                    @endforeach
                </select>
            </div>

            <label class="flex cursor-pointer select-none items-center gap-2.5 rounded-xl border border-white/10 bg-[#13141a] px-3 py-2.5">
                <input type="checkbox" wire:model.live="bgQrCardBackdrop" class="ps-check" />
                <span class="text-xs font-medium text-slate-300">Rounded white card behind QR</span>
            </label>
        </div>
    @endif
</div>
