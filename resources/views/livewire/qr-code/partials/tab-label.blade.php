<div x-show="activeTool === 'label'" x-cloak class="space-y-4">
    <div>
        <label for="label-text" class="ps-label">Caption Below QR</label>
        <input id="label-text" type="text" wire:model.live.debounce.300ms="labelText" placeholder="e.g. Scan Me, Visit Website" maxlength="60" class="ps-input" />
    </div>

    <div>
        <div class="mb-1.5 flex items-center justify-between">
            <label for="label-size" class="ps-label !mb-0">Font Size</label>
            <span class="rounded bg-indigo-500/20 px-1.5 py-0.5 font-mono text-[11px] font-bold text-indigo-300">{{ $labelFontSize }}px</span>
        </div>
        <input id="label-size" type="range" min="10" max="48" wire:model.live="labelFontSize" class="ps-range" />
        <div class="mt-1 flex items-center justify-between text-[10px] text-slate-500">
            <span>10px</span>
            <span class="font-medium text-emerald-400/90">Recommended: 16&ndash;26px</span>
            <span>48px</span>
        </div>
    </div>

    <div>
        <label class="ps-label">Text Color</label>
        <div class="flex items-center gap-2">
            <input type="color" wire:model.live="labelColor" class="ps-color" />
            <input type="text" wire:model.live.debounce.300ms="labelColor" class="ps-hex" maxlength="7" />
        </div>
    </div>

    <div>
        <label for="label-align" class="ps-label">Alignment</label>
        <select id="label-align" wire:model.live="labelAlignment" class="ps-select">
            <option value="left">Left</option>
            <option value="center">Center</option>
            <option value="right">Right</option>
        </select>
    </div>
</div>
