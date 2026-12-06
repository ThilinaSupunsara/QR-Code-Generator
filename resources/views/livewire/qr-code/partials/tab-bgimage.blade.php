<div x-show="activeTool === 'bgimage'" x-cloak class="space-y-5">
    {{-- 3-Way Background Mode Selector --}}
    <div>
        <p class="ps-label">Background Mode</p>
        <div class="grid grid-cols-3 gap-1 rounded-xl border border-white/10 bg-[#13141a] p-1">
            <button
                type="button"
                wire:click="$set('bgMode', 'none')"
                class="rounded-lg py-1.5 text-[11px] font-semibold transition {{ $bgMode === 'none' ? 'bg-indigo-600 text-white shadow' : 'text-slate-400 hover:text-slate-200' }}"
            >
                None
            </button>
            <button
                type="button"
                wire:click="$set('bgMode', 'canvas')"
                class="rounded-lg py-1.5 text-[11px] font-semibold transition {{ $bgMode === 'canvas' ? 'bg-indigo-600 text-white shadow' : 'text-slate-400 hover:text-slate-200' }}"
            >
                Canvas
            </button>
            <button
                type="button"
                wire:click="$set('bgMode', 'image')"
                class="rounded-lg py-1.5 text-[11px] font-semibold transition {{ $bgMode === 'image' ? 'bg-indigo-600 text-white shadow' : 'text-slate-400 hover:text-slate-200' }}"
            >
                Image
            </button>
        </div>
    </div>

    {{-- MODE 1: CUSTOM CANVAS (Photoshop New Document style) --}}
    @if ($bgMode === 'canvas')
        <div class="space-y-4">
            {{-- Quick Size Presets --}}
            <div>
                <p class="ps-label">Canvas Presets</p>
                <div class="grid grid-cols-2 gap-1.5">
                    @foreach ($canvasPresets as $cp)
                        <button
                            type="button"
                            wire:click="applyCanvasPreset({{ $cp['w'] }}, {{ $cp['h'] }})"
                            class="flex flex-col items-start rounded-xl border px-2.5 py-2 text-left transition {{ $canvasWidth === $cp['w'] && $canvasHeight === $cp['h'] ? 'border-indigo-500 bg-indigo-500/15 text-indigo-300' : 'border-white/10 bg-[#14151c] text-slate-300 hover:border-indigo-400/50 hover:bg-[#1e202b]' }}"
                        >
                            <span class="text-[11px] font-semibold leading-tight">{{ $cp['name'] }}</span>
                            <span class="font-mono text-[9.5px] text-slate-400">{{ $cp['w'] }}&times;{{ $cp['h'] }} px</span>
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Custom Width x Height --}}
            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label for="canvas-w" class="ps-label">Width (px)</label>
                    <input id="canvas-w" type="number" min="300" max="2500" step="10" wire:model.live.debounce.400ms="canvasWidth" class="ps-input font-mono" />
                </div>
                <div>
                    <label for="canvas-h" class="ps-label">Height (px)</label>
                    <input id="canvas-h" type="number" min="300" max="2500" step="10" wire:model.live.debounce.400ms="canvasHeight" class="ps-input font-mono" />
                </div>
            </div>

            {{-- Solid vs Gradient vs Image Fill --}}
            <div>
                <p class="ps-label">Canvas Fill</p>
                <div class="grid grid-cols-3 gap-1 rounded-xl border border-white/10 bg-[#13141a] p-1">
                    <button
                        type="button"
                        wire:click="$set('canvasFillType', 'solid')"
                        class="rounded-lg py-1.5 text-[11px] font-semibold transition {{ $canvasFillType === 'solid' ? 'bg-white/15 text-white' : 'text-slate-400 hover:text-slate-200' }}"
                    >
                        Solid
                    </button>
                    <button
                        type="button"
                        wire:click="$set('canvasFillType', 'gradient')"
                        class="rounded-lg py-1.5 text-[11px] font-semibold transition {{ $canvasFillType === 'gradient' ? 'bg-white/15 text-white' : 'text-slate-400 hover:text-slate-200' }}"
                    >
                        Gradient
                    </button>
                    <button
                        type="button"
                        wire:click="$set('canvasFillType', 'image')"
                        class="rounded-lg py-1.5 text-[11px] font-semibold transition {{ $canvasFillType === 'image' ? 'bg-white/15 text-white' : 'text-slate-400 hover:text-slate-200' }}"
                    >
                        Image
                    </button>
                </div>
            </div>

            @if ($canvasFillType === 'image')
                <div>
                    <p class="ps-label">Canvas Background Image</p>

                    @if ($bgImageFile)
                        <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-[#13141a] p-2.5">
                            <img src="{{ $bgImageFile->temporaryUrl() }}" alt="Canvas background" class="h-12 w-16 rounded-lg border border-white/10 object-cover" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-semibold text-slate-200">{{ $bgImageFile->getClientOriginalName() }}</p>
                                <p class="text-[10px] text-slate-400">Fitted to {{ $canvasWidth }}&times;{{ $canvasHeight }} px</p>
                            </div>
                            <button type="button" wire:click="removeBgImage" class="rounded-lg bg-rose-500/15 px-2.5 py-1.5 text-[11px] font-semibold text-rose-400 transition hover:bg-rose-500/25">Remove</button>
                        </div>
                    @else
                        <label class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border border-dashed border-white/20 bg-[#13141a] px-4 py-6 text-center transition hover:border-indigo-400 hover:bg-indigo-500/10">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-indigo-500/20 text-indigo-300">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            </span>
                            <span class="text-xs font-semibold text-slate-200">Upload image into Canvas</span>
                            <span class="text-[10px] text-slate-500">Auto-cropped to {{ $canvasWidth }}&times;{{ $canvasHeight }} px</span>
                            <input type="file" wire:model="bgImageFile" accept="image/png,image/jpeg,image/webp" class="hidden" />
                        </label>
                    @endif

                    <div wire:loading wire:target="bgImageFile" class="mt-2 text-xs font-medium text-indigo-400">Uploading image&hellip;</div>
                    @error('bgImageFile') <p class="ps-error">{{ $message }}</p> @enderror
                </div>
            @else
                <div class="grid grid-cols-1 gap-3 {{ $canvasFillType === 'gradient' ? 'sm:grid-cols-2' : '' }}">
                    <div>
                        <label class="ps-label">{{ $canvasFillType === 'gradient' ? 'Top Color' : 'Canvas Color' }}</label>
                        <div class="flex items-center gap-1.5">
                            <input type="color" wire:model.live="canvasColor1" class="ps-color" />
                            <input type="text" wire:model.live.debounce.300ms="canvasColor1" class="ps-hex" maxlength="7" />
                        </div>
                    </div>
                    @if ($canvasFillType === 'gradient')
                        <div>
                            <label class="ps-label">Bottom Color</label>
                            <div class="flex items-center gap-1.5">
                                <input type="color" wire:model.live="canvasColor2" class="ps-color" />
                                <input type="text" wire:model.live.debounce.300ms="canvasColor2" class="ps-hex" maxlength="7" />
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>

    {{-- MODE 2: BACKGROUND IMAGE UPLOAD --}}
    @elseif ($bgMode === 'image')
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
    @else
        <p class="rounded-xl border border-white/5 bg-[#13141a] p-3 text-[11px] leading-relaxed text-slate-400">
            Select <strong class="text-slate-200">Canvas</strong> to create a custom-sized poster/card background (e.g. 1080&times;1080, Story, Business Card), or <strong class="text-slate-200">Image</strong> to place your QR on a photo.
        </p>
    @endif

    {{-- SHARED PLACEMENT CONTROLS (when Canvas OR uploaded Image is active) --}}
    @if ($bgMode === 'canvas' || ($bgMode === 'image' && $bgImageFile))
        <div class="space-y-4 border-t border-white/10 pt-4">
            <div>
                <div class="mb-1.5 flex items-center justify-between">
                    <label for="bg-qr-scale" class="ps-label !mb-0">QR Size on Background</label>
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

            {{-- Background Image Adjustments (Opacity, Dark Overlay, Blur) --}}
            @if ($bgImageFile && ($bgMode === 'image' || ($bgMode === 'canvas' && $canvasFillType === 'image')))
                <div class="space-y-3.5 border-t border-white/10 pt-4">
                    <p class="ps-label !mb-0 text-sky-400">Image Adjustments</p>

                    <div>
                        <div class="mb-1 flex items-center justify-between">
                            <label for="bg-img-opacity" class="ps-label !mb-0">Image Opacity</label>
                            <span class="rounded bg-indigo-500/20 px-1.5 py-0.5 font-mono text-[11px] font-bold text-indigo-300">{{ $bgImgOpacity }}%</span>
                        </div>
                        <input id="bg-img-opacity" type="range" min="10" max="100" step="5" wire:model.live="bgImgOpacity" class="ps-range" />
                    </div>

                    <div>
                        <div class="mb-1 flex items-center justify-between">
                            <label for="bg-img-overlay" class="ps-label !mb-0">Dark Overlay</label>
                            <span class="rounded bg-indigo-500/20 px-1.5 py-0.5 font-mono text-[11px] font-bold text-indigo-300">{{ $bgImgOverlay }}%</span>
                        </div>
                        <input id="bg-img-overlay" type="range" min="0" max="80" step="5" wire:model.live="bgImgOverlay" class="ps-range" />
                    </div>

                    <div>
                        <div class="mb-1 flex items-center justify-between">
                            <label for="bg-img-blur" class="ps-label !mb-0">Background Blur</label>
                            <span class="rounded bg-indigo-500/20 px-1.5 py-0.5 font-mono text-[11px] font-bold text-indigo-300">{{ $bgImgBlur }}px</span>
                        </div>
                        <input id="bg-img-blur" type="range" min="0" max="12" step="1" wire:model.live="bgImgBlur" class="ps-range" />
                    </div>

                    <div class="{{ $bgImgTransparentBase ? 'pointer-events-none opacity-40' : '' }} transition">
                        <label class="ps-label">Base Color Behind Image</label>
                        <div class="flex items-center gap-2">
                            <input type="color" wire:model.live="bgImgBaseColor" class="ps-color" />
                            <input type="text" wire:model.live.debounce.300ms="bgImgBaseColor" class="ps-hex" maxlength="7" />
                        </div>
                    </div>

                    <label class="flex cursor-pointer select-none items-center gap-2.5 rounded-xl border border-white/10 bg-[#13141a] px-3 py-2">
                        <input type="checkbox" wire:model.live="bgImgTransparentBase" class="ps-check" />
                        <span class="text-xs font-medium text-slate-300">Transparent base (true PNG alpha)</span>
                    </label>
                </div>
            @endif
        </div>
    @endif
</div>
