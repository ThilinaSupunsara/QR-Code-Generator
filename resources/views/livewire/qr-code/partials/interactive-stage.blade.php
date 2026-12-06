{{-- Interactive Photoshop-Style Free-Transform Artboard (Morph-Safe Alpine + Livewire 3) --}}
<div
    wire:key="interactive-stage-root"
    data-init-qrx="{{ (float) $qrPosX }}"
    data-init-qry="{{ (float) $qrPosY }}"
    data-init-qrscale="{{ (int) $bgQrScale }}"
    data-init-qrrot="{{ (float) $qrRotation }}"
    data-init-bgscale="{{ (float) $bgImgScale }}"
    data-init-bgox="{{ (float) $bgImgOffsetX }}"
    data-init-bgoy="{{ (float) $bgImgOffsetY }}"
    data-art-w="{{ $bgMode === 'canvas' ? (int) $canvasWidth : (int) $bgImageNaturalW }}"
    data-art-h="{{ $bgMode === 'canvas' ? (int) $canvasHeight : (int) $bgImageNaturalH }}"
    x-data="{
        selected: 'qr',
        qrX: 50,
        qrY: 50,
        qrScale: 45,
        qrRot: 0,
        bgScale: 100,
        bgOx: 0,
        bgOy: 0,
        dragMode: null,
        startX: 0,
        startY: 0,
        cachedRect: null,
        rafId: null,
        pendingEvt: null,
        initVal: {},
        snapX: false,
        snapY: false,
        init() {
            const ds = this.$el.dataset;
            this.qrX = parseFloat(ds.initQrx || 50);
            this.qrY = parseFloat(ds.initQry || 50);
            this.qrScale = parseInt(ds.initQrscale || 45, 10);
            this.qrRot = parseFloat(ds.initQrrot || 0);
            this.bgScale = parseFloat(ds.initBgscale || 100);
            this.bgOx = parseFloat(ds.initBgox || 0);
            this.bgOy = parseFloat(ds.initBgoy || 0);
        },
        getStageDims() {
            const artW = parseInt(this.$el.dataset.artW || 1080, 10);
            const artH = parseInt(this.$el.dataset.artH || 1080, 10);
            const maxW = 460;
            const maxH = 460;
            const ratio = Math.max(1, artW) / Math.max(1, artH);
            let w, h;
            if (ratio >= 1) {
                w = maxW;
                h = Math.round(maxW / ratio);
                if (h > maxH) { h = maxH; w = Math.round(maxH * ratio); }
            } else {
                h = maxH;
                w = Math.round(maxH * ratio);
                if (w > maxW) { w = maxW; h = Math.round(maxW / ratio); }
            }
            return { w, h };
        },
        stageSizeStyle() {
            const d = this.getStageDims();
            return 'width:' + d.w + 'px;height:' + d.h + 'px;';
        },
        qrWidthPx() {
            const d = this.getStageDims();
            return Math.max(40, Math.round(Math.min(d.w, d.h) * (this.qrScale / 100)));
        },
        beginDrag(mode, e) {
            e.preventDefault();
            e.stopPropagation();
            if (!this.$refs.stage) return;
            this.dragMode = mode;
            this.startX = e.clientX;
            this.startY = e.clientY;
            this.cachedRect = this.$refs.stage.getBoundingClientRect();
            this.initVal = {
                qrX: Number(this.qrX),
                qrY: Number(this.qrY),
                qrScale: Number(this.qrScale),
                qrRot: Number(this.qrRot),
                bgScale: Number(this.bgScale),
                bgOx: Number(this.bgOx),
                bgOy: Number(this.bgOy),
            };
        },
        onPointerMove(e) {
            if (!this.dragMode || !this.cachedRect) return;
            this.pendingEvt = { clientX: e.clientX, clientY: e.clientY };
            if (this.rafId) return;
            this.rafId = requestAnimationFrame(() => {
                this.rafId = null;
                if (!this.dragMode || !this.pendingEvt || !this.cachedRect) return;
                const rect = this.cachedRect;
                if (rect.width < 10 || rect.height < 10) return;

                const dx = this.pendingEvt.clientX - this.startX;
                const dy = this.pendingEvt.clientY - this.startY;

                if (this.dragMode === 'move-qr') {
                    let nx = this.initVal.qrX + (dx / rect.width) * 100;
                    let ny = this.initVal.qrY + (dy / rect.height) * 100;
                    this.snapX = Math.abs(nx - 50) < 1.6;
                    this.snapY = Math.abs(ny - 50) < 1.6;
                    if (this.snapX) nx = 50;
                    if (this.snapY) ny = 50;
                    this.qrX = Math.max(5, Math.min(95, Number(nx.toFixed(2))));
                    this.qrY = Math.max(5, Math.min(95, Number(ny.toFixed(2))));
                } else if (this.dragMode === 'resize-qr') {
                    const cx = rect.left + rect.width * (this.qrX / 100);
                    const cy = rect.top + rect.height * (this.qrY / 100);
                    const startDist = Math.max(20, Math.hypot(this.startX - cx, this.startY - cy));
                    const curDist = Math.max(20, Math.hypot(this.pendingEvt.clientX - cx, this.pendingEvt.clientY - cy));
                    const nextScale = Math.round(this.initVal.qrScale * (curDist / startDist));
                    this.qrScale = Math.max(15, Math.min(95, nextScale));
                } else if (this.dragMode === 'rotate-qr') {
                    const cx = rect.left + rect.width * (this.qrX / 100);
                    const cy = rect.top + rect.height * (this.qrY / 100);
                    let angle = Math.atan2(this.pendingEvt.clientY - cy, this.pendingEvt.clientX - cx) * (180 / Math.PI) + 90;
                    if (angle > 180) angle -= 360;
                    if (angle < -180) angle += 360;
                    for (const s of [-180, -90, -45, 0, 45, 90, 180]) {
                        if (Math.abs(angle - s) < 3.5) { angle = s; break; }
                    }
                    this.qrRot = Math.round(angle);
                } else if (this.dragMode === 'move-bg') {
                    let ox = this.initVal.bgOx + (dx / rect.width) * 100;
                    let oy = this.initVal.bgOy + (dy / rect.height) * 100;
                    this.bgOx = Math.max(-100, Math.min(100, Number(ox.toFixed(2))));
                    this.bgOy = Math.max(-100, Math.min(100, Number(oy.toFixed(2))));
                }
            });
        },
        onPointerUp() {
            if (!this.dragMode) return;
            if (this.rafId) { cancelAnimationFrame(this.rafId); this.rafId = null; }
            this.dragMode = null;
            this.cachedRect = null;
            this.pendingEvt = null;
            this.snapX = false;
            this.snapY = false;
            this.pushToServer();
        },
        pushToServer() {
            this.$wire.syncTransform(
                Number(this.qrX),
                Number(this.qrY),
                Math.round(Number(this.qrScale)),
                Number(this.qrRot),
                Number(this.bgScale),
                Number(this.bgOx),
                Number(this.bgOy)
            );
        },
        applyExternal(d) {
            if (d.qrPosX !== undefined) this.qrX = Number(d.qrPosX);
            if (d.qrPosY !== undefined) this.qrY = Number(d.qrPosY);
            if (d.bgQrScale !== undefined) this.qrScale = Number(d.bgQrScale);
            if (d.qrRotation !== undefined) this.qrRot = Number(d.qrRotation);
            if (d.bgImgScale !== undefined) this.bgScale = Number(d.bgImgScale);
            if (d.bgImgOffsetX !== undefined) this.bgOx = Number(d.bgImgOffsetX);
            if (d.bgImgOffsetY !== undefined) this.bgOy = Number(d.bgImgOffsetY);
        }
    }"
    @pointermove.window.passive="onPointerMove($event)"
    @pointerup.window="onPointerUp()"
    @pointercancel.window="onPointerUp()"
    @transform-updated.window="applyExternal($event.detail)"
    class="flex flex-col items-center select-none"
>
    {{-- Floating Interactive Transform Toolbar --}}
    <div class="mb-3 flex flex-wrap items-center justify-center gap-2 rounded-xl border border-white/10 bg-[#181920]/95 px-3 py-1.5 text-[11px] shadow-xl backdrop-blur">
        <button
            type="button"
            @click="selected = 'qr'"
            :class="selected === 'qr' ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-white/10 hover:text-white'"
            class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1 font-semibold transition"
        >
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V6a2 2 0 012-2h2M4 16v2a2 2 0 002 2h2m8-16h2a2 2 0 012 2v2m-4 12h2a2 2 0 002-2v-2" /></svg>
            Edit QR
        </button>

        @if ($bgImageFile && ($bgMode === 'image' || ($bgMode === 'canvas' && $canvasFillType === 'image')))
            <button
                type="button"
                @click="selected = 'bg'"
                :class="selected === 'bg' ? 'bg-sky-600 text-white' : 'text-slate-400 hover:bg-white/10 hover:text-white'"
                class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1 font-semibold transition"
            >
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14" /></svg>
                Move / Zoom BG
            </button>
        @endif

        <span class="h-4 w-px bg-white/10"></span>

        {{-- Live Transform Readout (x-show instead of template x-if so Livewire morph never breaks it!) --}}
        <div x-show="selected === 'qr'" class="flex items-center gap-2 font-mono text-[10.5px] text-slate-300">
            <span>Size: <strong class="text-indigo-300" x-text="qrScale + '%'"></strong></span>
            <span>Rot: <strong class="text-sky-300" x-text="qrRot + '°'"></strong></span>
        </div>

        <div x-show="selected === 'bg'" x-cloak class="flex items-center gap-2">
            <span class="text-[10px] font-semibold uppercase text-slate-400">BG Zoom</span>
            <input type="range" min="50" max="300" step="5" x-model.number="bgScale" @input="bgScale = Number($event.target.value)" @change="pushToServer()" class="ps-range w-24" />
            <span class="font-mono text-[10.5px] font-bold text-sky-300" x-text="Math.round(bgScale) + '%'"></span>
        </div>

        <span class="h-4 w-px bg-white/10"></span>

        <button
            type="button"
            wire:click="resetTransform"
            class="rounded-lg px-2 py-1 text-[10.5px] font-semibold text-slate-400 transition hover:bg-white/10 hover:text-white"
            title="Center QR & Reset Rotation/Zoom"
        >
            Reset
        </button>
    </div>

    {{-- Interactive Artboard Frame --}}
    <div
        x-ref="stage"
        :style="stageSizeStyle()"
        @pointerdown="if (selected === 'bg') beginDrag('move-bg', $event)"
        :class="selected === 'bg' ? 'cursor-grab active:cursor-grabbing ring-2 ring-sky-400/80' : 'ring-1 ring-white/15'"
        class="relative overflow-hidden rounded-xl shadow-[0_25px_70px_-15px_rgba(0,0,0,0.75)] touch-none"
    >
        {{-- LAYER 0: Solid / Gradient / Image Base Fill --}}
        @if ($bgMode === 'image' || ($bgMode === 'canvas' && $canvasFillType === 'image'))
            <div
                class="pointer-events-none absolute inset-0 {{ $bgImgTransparentBase ? 'ps-checker-light' : '' }}"
                @if (! $bgImgTransparentBase) style="background-color: {{ $bgImgBaseColor }};" @endif
            ></div>
        @else
            <div
                class="pointer-events-none absolute inset-0"
                style="{{ ($bgMode === 'canvas' && $canvasFillType === 'gradient') ? "background: linear-gradient(180deg, {$canvasColor1}, {$canvasColor2});" : "background-color: {$canvasColor1};" }}"
            ></div>
        @endif

        {{-- LAYER 1: Background Image (with live Opacity, Blur & Dark Overlay) --}}
        @if ($bgImageFile && ($bgMode === 'image' || ($bgMode === 'canvas' && $canvasFillType === 'image')))
            <img
                src="{{ $bgImageFile->temporaryUrl() }}"
                alt="Background Layer"
                draggable="false"
                class="pointer-events-none absolute inset-0 h-full w-full object-cover will-change-transform"
                :style="'transform: translate3d(' + bgOx + '%, ' + bgOy + '%, 0) scale(' + (bgScale / 100) + '); opacity: {{ $bgImgOpacity / 100 }}; filter: blur({{ $bgImgBlur }}px);'"
            />
            @if ($bgImgOverlay > 0)
                <div
                    class="pointer-events-none absolute inset-0"
                    style="background-color: rgba(0, 0, 0, {{ $bgImgOverlay / 100 }});"
                ></div>
            @endif
        @endif

        {{-- Center Snap Alignment Guides --}}
        <div x-show="snapX" x-cloak class="pointer-events-none absolute inset-y-0 left-1/2 z-10 w-px -translate-x-1/2 bg-sky-400/90 shadow-[0_0_6px_#38bdf8]"></div>
        <div x-show="snapY" x-cloak class="pointer-events-none absolute inset-x-0 top-1/2 z-10 h-px -translate-y-1/2 bg-sky-400/90 shadow-[0_0_6px_#38bdf8]"></div>

        {{-- LAYER 2: Interactive QR Free-Transform Object (pointer-events-none when editing BG!) --}}
        <div
            @pointerdown.stop="if (selected === 'qr') beginDrag('move-qr', $event)"
            :class="selected === 'bg' ? 'pointer-events-none opacity-85' : 'cursor-move'"
            class="absolute z-20 touch-none will-change-transform transition-opacity duration-150"
            :style="'left:' + qrX + '%; top:' + qrY + '%; width:' + qrWidthPx() + 'px; transform: translate3d(-50%, -50%, 0) rotate(' + qrRot + 'deg);'"
        >
            <div
                :class="selected === 'qr' ? 'ring-2 ring-indigo-500 shadow-[0_0_0_1px_rgba(255,255,255,0.6)]' : ''"
                class="relative rounded-xl"
            >
                <div class="{{ ($bgQrCardBackdrop && $frameStyle === 'none') ? 'rounded-xl bg-white/95 p-2.5 shadow-lg' : '' }}">
                    <img
                        src="{{ $qrLayerDataUri ?? $qrDataUri }}"
                        alt="Interactive QR Layer"
                        draggable="false"
                        class="block h-auto w-full select-none pointer-events-none"
                    />
                </div>

                {{-- Photoshop Free-Transform Handles (x-show instead of template x-if!) --}}
                <div x-show="selected === 'qr'">
                    <div class="absolute -top-8 left-1/2 flex -translate-x-1/2 flex-col items-center">
                        <button
                            type="button"
                            @pointerdown.stop="beginDrag('rotate-qr', $event)"
                            title="Drag to Rotate QR"
                            class="flex h-6 w-6 cursor-grab items-center justify-center rounded-full border-2 border-indigo-500 bg-white text-indigo-600 shadow-md active:cursor-grabbing"
                        >
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9" /></svg>
                        </button>
                        <div class="h-2.5 w-0.5 bg-indigo-500"></div>
                    </div>

                    <div @pointerdown.stop="beginDrag('resize-qr', $event)" title="Drag to Resize" class="absolute -left-2 -top-2 h-4 w-4 cursor-nwse-resize rounded-full border-2 border-indigo-500 bg-white shadow"></div>
                    <div @pointerdown.stop="beginDrag('resize-qr', $event)" title="Drag to Resize" class="absolute -right-2 -top-2 h-4 w-4 cursor-nesw-resize rounded-full border-2 border-indigo-500 bg-white shadow"></div>
                    <div @pointerdown.stop="beginDrag('resize-qr', $event)" title="Drag to Resize" class="absolute -bottom-2 -left-2 h-4 w-4 cursor-nesw-resize rounded-full border-2 border-indigo-500 bg-white shadow"></div>
                    <div @pointerdown.stop="beginDrag('resize-qr', $event)" title="Drag to Resize" class="absolute -bottom-2 -right-2 h-4 w-4 cursor-nwse-resize rounded-full border-2 border-indigo-500 bg-white shadow"></div>
                </div>
            </div>
        </div>
    </div>

    <p class="mt-2.5 text-[10.5px] text-slate-400">
        <span x-show="selected === 'qr'">Drag QR to move &middot; Drag corners to resize &middot; Drag top handle to rotate</span>
        <span x-show="selected === 'bg'" x-cloak>Drag anywhere on canvas to move background image &middot; Use BG Zoom slider to scale</span>
    </p>
</div>
