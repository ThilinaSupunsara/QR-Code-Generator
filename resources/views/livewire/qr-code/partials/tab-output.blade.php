<div x-show="activeTool === 'output'" x-cloak class="space-y-4">
    <div>
        <label for="qr-size" class="ps-label">Export Resolution</label>
        <select id="qr-size" wire:model.live="size" class="ps-select">
            <option value="300">300 &times; 300 px (Web)</option>
            <option value="600">600 &times; 600 px (Medium)</option>
            <option value="1000">1000 &times; 1000 px (Recommended)</option>
            <option value="1500">1500 &times; 1500 px (Print Ready)</option>
            <option value="2000">2000 &times; 2000 px (Ultra HD)</option>
        </select>
    </div>

    <div>
        <label for="qr-ec" class="ps-label">Error Correction Level</label>
        <select id="qr-ec" wire:model.live="errorCorrection" class="ps-select">
            <option value="low">Low &mdash; 7% recovery</option>
            <option value="medium">Medium &mdash; 15% recovery</option>
            <option value="quartile">Quartile &mdash; 25% recovery</option>
            <option value="high">High &mdash; 30% (Best for Logos)</option>
        </select>
    </div>

    <div>
        <div class="mb-1.5 flex items-center justify-between">
            <label for="qr-margin" class="ps-label !mb-0">Quiet Zone Margin</label>
            <span class="rounded px-1.5 py-0.5 font-mono text-[11px] font-bold {{ $margin < 10 ? 'bg-amber-500/20 text-amber-300' : 'bg-indigo-500/20 text-indigo-300' }}">{{ $margin }}px</span>
        </div>
        <input id="qr-margin" type="range" min="0" max="80" step="2" wire:model.live="margin" class="ps-range" />
        <div class="mt-1 flex items-center justify-between text-[10px] text-slate-500">
            <span>0px</span>
            <span class="font-medium text-emerald-400/90">Recommended: 16&ndash;30px</span>
            <span>80px</span>
        </div>
    </div>

    <div>
        <label for="qr-round" class="ps-label">Block Rounding Mode</label>
        <select id="qr-round" wire:model.live="roundBlockSizeMode" class="ps-select">
            <option value="margin">Margin (Balanced)</option>
            <option value="enlarge">Enlarge</option>
            <option value="shrink">Shrink</option>
            <option value="none">None (Exact Pixels)</option>
        </select>
    </div>
</div>
