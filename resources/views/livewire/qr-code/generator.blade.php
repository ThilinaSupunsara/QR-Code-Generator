<div
    class="flex h-screen w-screen flex-col overflow-hidden bg-[#111217] text-slate-100"
    x-data="{
        activeTool: 'content',
        leftOpen: true,
        rightOpen: window.innerWidth >= 1280,
        zoom: 100,
        canvasBg: 'grid',
        exportMenu: false,
        toast: null,
        toastTimer: null,
        selectTool(tool) {
            if (this.activeTool === tool && this.leftOpen) {
                this.leftOpen = false;
            } else {
                this.activeTool = tool;
                this.leftOpen = true;
            }
        },
        openTool(tool) {
            this.activeTool = tool;
            this.leftOpen = true;
        },
        zoomIn() { this.zoom = Math.min(400, this.zoom + 25); },
        zoomOut() { this.zoom = Math.max(25, this.zoom - 25); },
        zoomReset() { this.zoom = 100; },
        onCanvasWheel(e) {
            if (!e.ctrlKey) return;
            e.preventDefault();
            this.zoom = Math.min(400, Math.max(25, this.zoom + (e.deltaY < 0 ? 15 : -15)));
        },
        notify(message) {
            this.toast = message;
            clearTimeout(this.toastTimer);
            this.toastTimer = setTimeout(() => this.toast = null, 2600);
        },
        async copyQrImage(dataUri) {
            if (!dataUri) return;
            try {
                const res = await fetch(dataUri);
                const blob = await res.blob();
                await navigator.clipboard.write([new ClipboardItem({ 'image/png': blob })]);
                this.notify('QR image copied to clipboard');
            } catch (e) {
                this.notify('Clipboard copy not supported in this browser');
            }
        }
    }"
    @qr-generated.window="notify($event.detail.message)"
>
    {{-- ===================================================================== --}}
    {{-- TOP PHOTOSHOP STUDIO MENU & ACTION BAR                                --}}
    {{-- ===================================================================== --}}
    <header class="z-30 flex h-14 shrink-0 items-center justify-between gap-3 border-b border-white/10 bg-[#181920] px-3 sm:px-4">
        {{-- Left: Back to Dashboard + Studio Brand + Left Panel Toggle --}}
        <div class="flex items-center gap-2 sm:gap-3 min-w-0">
            <a
                href="{{ route('dashboard') }}"
                wire:navigate
                title="Back to Dashboard"
                class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-white/10 bg-white/5 text-slate-300 transition hover:bg-white/10 hover:text-white"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>

            <div class="flex items-center gap-2.5 min-w-0">
                <img src="{{ asset('favicon.svg') }}" alt="QR Studio" class="h-7 w-7 shrink-0 rounded-lg shadow-sm" />
                <div class="min-w-0 hidden sm:block">
                    <div class="flex items-center gap-2">
                        <span class="truncate text-sm font-bold tracking-tight text-white">QR Studio</span>
                        <span class="rounded bg-indigo-500/20 px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-indigo-300 ring-1 ring-indigo-500/30">
                            {{ $types[$type]['label'] ?? $type }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="hidden h-5 w-px bg-white/10 sm:block"></div>

            <button
                type="button"
                @click="leftOpen = !leftOpen"
                :class="leftOpen ? 'bg-white/10 text-white' : 'text-slate-400 hover:bg-white/5 hover:text-white'"
                class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-medium transition"
                title="Toggle Properties Panel"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h10M4 18h16" />
                </svg>
                <span class="hidden md:inline">Panel</span>
            </button>
        </div>

        {{-- Center: Canvas Zoom & Surface Controls --}}
        <div class="hidden items-center gap-2 lg:flex">
            {{-- Zoom Pill --}}
            <div class="inline-flex items-center rounded-lg border border-white/10 bg-[#121318] p-0.5">
                <button type="button" @click="zoomOut()" class="flex h-7 w-7 items-center justify-center rounded-md text-slate-400 transition hover:bg-white/10 hover:text-white" title="Zoom Out">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M20 12H4" /></svg>
                </button>
                <button type="button" @click="zoomReset()" class="min-w-[3.2rem] px-1.5 text-center font-mono text-[11px] font-semibold text-slate-200 hover:text-indigo-300" title="Reset to 100%" x-text="zoom + '%'"></button>
                <button type="button" @click="zoomIn()" class="flex h-7 w-7 items-center justify-center rounded-md text-slate-400 transition hover:bg-white/10 hover:text-white" title="Zoom In">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4" /></svg>
                </button>
            </div>

            {{-- Canvas Surface Toggle --}}
            <div class="inline-flex items-center rounded-lg border border-white/10 bg-[#121318] p-0.5 text-[11px] font-medium">
                <button type="button" @click="canvasBg = 'grid'" :class="canvasBg === 'grid' ? 'bg-white/15 text-white' : 'text-slate-400 hover:text-slate-200'" class="rounded-md px-2.5 py-1 transition">Grid</button>
                <button type="button" @click="canvasBg = 'checker'" :class="canvasBg === 'checker' ? 'bg-white/15 text-white' : 'text-slate-400 hover:text-slate-200'" class="rounded-md px-2.5 py-1 transition">Alpha</button>
                <button type="button" @click="canvasBg = 'light'" :class="canvasBg === 'light' ? 'bg-white/15 text-white' : 'text-slate-400 hover:text-slate-200'" class="rounded-md px-2.5 py-1 transition">Light</button>
            </div>
        </div>

        {{-- Right: Layers Toggle + Reset + Copy + Export --}}
        <div class="flex items-center gap-2">
            <button
                type="button"
                wire:click="resetDesign"
                title="Reset Design Styles"
                class="hidden items-center gap-1.5 rounded-lg border border-white/10 bg-white/5 px-2.5 py-1.5 text-xs font-medium text-slate-300 transition hover:bg-white/10 hover:text-white sm:inline-flex"
            >
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                <span>Reset</span>
            </button>

            <button
                type="button"
                @click="rightOpen = !rightOpen"
                :class="rightOpen ? 'bg-white/10 text-white' : 'text-slate-400 hover:bg-white/5 hover:text-white'"
                class="inline-flex items-center gap-1.5 rounded-lg border border-white/10 px-2.5 py-1.5 text-xs font-medium transition"
                title="Toggle Layers & Export Panel"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" /></svg>
                <span class="hidden md:inline">Layers</span>
            </button>

            @if ($qrDataUri)
                <button
                    type="button"
                    @click="copyQrImage('{{ $qrDataUri }}')"
                    title="Copy PNG to Clipboard"
                    class="hidden h-9 w-9 items-center justify-center rounded-lg border border-white/10 bg-white/5 text-slate-300 transition hover:bg-white/10 hover:text-white sm:inline-flex"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" /></svg>
                </button>

                {{-- Export Dropdown --}}
                <div class="relative" @click.outside="exportMenu = false">
                    <div class="inline-flex rounded-lg shadow-lg shadow-indigo-500/20">
                        <button
                            type="button"
                            wire:click="download('png')"
                            wire:loading.attr="disabled"
                            wire:target="download('png')"
                            class="inline-flex items-center gap-1.5 rounded-l-lg bg-gradient-to-r from-indigo-600 to-sky-500 px-3.5 py-2 text-xs font-semibold text-white transition hover:from-indigo-500 hover:to-sky-400 disabled:opacity-60"
                        >
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                            <span wire:loading.remove wire:target="download('png')">Export PNG</span>
                            <span wire:loading wire:target="download('png')">Exporting&hellip;</span>
                        </button>
                        <button
                            type="button"
                            @click="exportMenu = !exportMenu"
                            class="inline-flex items-center rounded-r-lg border-l border-white/20 bg-sky-500 px-2 py-2 text-white transition hover:bg-sky-400"
                            aria-label="More export formats"
                        >
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M19 9l-7 7-7-7" /></svg>
                        </button>
                    </div>

                    <div
                        x-show="exportMenu"
                        x-cloak
                        x-transition
                        class="absolute right-0 mt-2 w-48 rounded-xl border border-white/10 bg-[#1e2029] p-1.5 shadow-2xl"
                    >
                        <p class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Export Format ({{ $size }}px)</p>
                        <button type="button" wire:click="download('png')" @click="exportMenu = false" class="flex w-full items-center justify-between rounded-lg px-2.5 py-2 text-xs font-medium text-slate-200 hover:bg-white/10">
                            <span>PNG Image</span><span class="text-[10px] text-slate-400">High-Res</span>
                        </button>
                        @foreach ($exportFormats as $fmtKey => $fmtMeta)
                            <button type="button" wire:click="download('{{ $fmtKey }}')" @click="exportMenu = false" class="flex w-full items-center justify-between rounded-lg px-2.5 py-2 text-xs font-medium text-slate-200 hover:bg-white/10">
                                <span>{{ $fmtMeta['label'] }}</span><span class="text-[10px] text-slate-400">{{ $fmtMeta['hint'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </header>

    {{-- ===================================================================== --}}
    {{-- MAIN STUDIO BODY: TOOL RAIL | OPTIONS DRAWER | CANVAS | LAYERS PANEL  --}}
    {{-- ===================================================================== --}}
    <div class="relative flex flex-1 overflow-hidden">

        {{-- 1. FAR-LEFT PHOTOSHOP VERTICAL TOOL RAIL --}}
        <aside class="ps-scroll z-20 flex w-[66px] shrink-0 flex-col items-center gap-1 overflow-y-auto border-r border-white/10 bg-[#14151b] py-2.5">
            @foreach ($studioTools as $tKey => $tMeta)
                <button
                    type="button"
                    @click="selectTool('{{ $tKey }}')"
                    :class="activeTool === '{{ $tKey }}' && leftOpen ? 'bg-indigo-500/20 text-indigo-300 ring-1 ring-indigo-500/40' : 'text-slate-400 hover:bg-white/5 hover:text-slate-100'"
                    class="group relative flex w-[52px] flex-col items-center justify-center gap-1 rounded-xl py-2 transition"
                    title="{{ $tMeta['title'] }}"
                >
                    <span
                        x-show="activeTool === '{{ $tKey }}' && leftOpen"
                        class="absolute -left-[7px] top-1/2 h-6 w-1 -translate-y-1/2 rounded-r-full bg-indigo-500"
                    ></span>

                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="{{ $tMeta['icon'] }}" />
                    </svg>
                    <span class="text-[9.5px] font-semibold leading-none tracking-tight">{{ $tMeta['label'] }}</span>

                    @if (! empty($tabBadges[$tKey]))
                        <span class="absolute right-1.5 top-1.5 h-1.5 w-1.5 rounded-full bg-sky-400"></span>
                    @endif
                </button>
            @endforeach
        </aside>

        {{-- 2. LEFT TOOL PROPERTIES DRAWER --}}
        <aside
            x-show="leftOpen"
            x-cloak
            class="z-20 flex w-72 shrink-0 flex-col border-r border-white/10 bg-[#1a1b23] sm:w-80 xl:w-[340px]"
        >
            {{-- Drawer Header --}}
            <div class="flex h-11 shrink-0 items-center justify-between border-b border-white/10 px-4">
                <div class="flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-indigo-400"></span>
                    @foreach ($studioTools as $tKey => $tMeta)
                        <h2 x-show="activeTool === '{{ $tKey }}'" class="text-xs font-bold uppercase tracking-wider text-slate-200">
                            {{ $tMeta['title'] }}
                        </h2>
                    @endforeach
                </div>
                <button
                    type="button"
                    @click="leftOpen = false"
                    class="rounded-md p-1 text-slate-400 transition hover:bg-white/10 hover:text-white"
                    title="Collapse Panel"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                </button>
            </div>

            {{-- Drawer Body (Scrollable) --}}
            <div class="ps-scroll flex-1 overflow-y-auto p-4">
                {{-- Tool: Content --}}
                <div x-show="activeTool === 'content'" class="space-y-5">
                    @include('livewire.qr-code.partials.type-picker')

                    <form wire:submit="generate" class="space-y-4">
                        @include('livewire.qr-code.partials.content-fields')

                        <div class="flex items-center gap-2 pt-2">
                            <button
                                type="submit"
                                wire:loading.attr="disabled"
                                wire:target="generate"
                                class="flex-1 inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-sky-500 px-4 py-2.5 text-xs font-bold text-white shadow-lg shadow-indigo-500/25 transition hover:from-indigo-500 hover:to-sky-400 disabled:opacity-60"
                            >
                                <svg wire:loading.remove wire:target="generate" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                                <svg wire:loading wire:target="generate" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                                <span wire:loading.remove wire:target="generate">{{ $generatedPayload ? 'Update Canvas' : 'Generate QR' }}</span>
                                <span wire:loading wire:target="generate">Rendering&hellip;</span>
                            </button>

                            <button
                                type="button"
                                wire:click="clear"
                                class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs font-semibold text-slate-300 transition hover:bg-white/10 hover:text-white"
                            >
                                Clear
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Design Tools --}}
                @include('livewire.qr-code.partials.tab-colors')
                @include('livewire.qr-code.partials.tab-pattern')
                @include('livewire.qr-code.partials.tab-corners')
                @include('livewire.qr-code.partials.tab-frames')
                @include('livewire.qr-code.partials.tab-logo')
                @include('livewire.qr-code.partials.tab-label')
                @include('livewire.qr-code.partials.tab-bgimage')
                @include('livewire.qr-code.partials.tab-output')
            </div>
        </aside>

        {{-- 3. CENTER PHOTOSHOP ARTBOARD CANVAS --}}
        <main
            :class="{
                'ps-canvas-grid': canvasBg === 'grid',
                'ps-checker-dark': canvasBg === 'checker',
                'bg-slate-200': canvasBg === 'light'
            }"
            class="relative flex flex-1 flex-col overflow-hidden transition-colors duration-200"
        >
            {{-- Top Live Rendering Progress Bar --}}
            <div wire:loading class="absolute inset-x-0 top-0 z-20 h-0.5 animate-pulse bg-gradient-to-r from-indigo-500 via-sky-400 to-indigo-500"></div>

            {{-- Artboard Viewport --}}
            <div @wheel="onCanvasWheel($event)" class="ps-scroll flex flex-1 items-center justify-center overflow-auto p-6 sm:p-10">
                @if ($qrDataUri)
                    <div
                        class="flex flex-col items-center transition-transform duration-150 ease-out origin-center"
                        :style="'transform: scale(' + (zoom / 100) + ')'"
                    >
                        {{-- Artboard Dimension Tag (like Figma/Photoshop Artboard label) --}}
                        <div class="mb-2.5 flex w-full items-center justify-between px-1 text-[11px] font-mono">
                            <span :class="canvasBg === 'light' ? 'text-slate-600' : 'text-slate-400'">
                                Artboard &middot; {{ $types[$generatedType]['label'] ?? 'QR' }}
                            </span>
                            <span :class="canvasBg === 'light' ? 'text-slate-500' : 'text-slate-500'">
                                {{ $bgMode === 'canvas' ? "{$canvasWidth} × {$canvasHeight}" : "{$size} × {$size}" }} px
                            </span>
                        </div>

                        {{-- Rendered QR Canvas (Interactive Free-Transform when Canvas or BG Image active) --}}
                        @if ($bgMode === 'canvas' || ($bgMode === 'image' && $bgImageFile))
                            @include('livewire.qr-code.partials.interactive-stage')
                        @else
                            <div
                                class="relative rounded-2xl p-4 shadow-[0_25px_70px_-15px_rgba(0,0,0,0.65)] ring-1 {{ $transparentBackground ? 'ps-checker-light ring-white/20' : 'bg-white ring-black/10' }}"
                            >
                                <img
                                    src="{{ $qrDataUri }}"
                                    alt="QR Code Artboard"
                                    wire:loading.class="opacity-55 scale-[0.99]"
                                    class="max-h-[60vh] w-auto max-w-[380px] sm:max-w-[440px] object-contain transition-all duration-150"
                                />
                            </div>
                        @endif

                        {{-- Encoded Data Pill Below Artboard --}}
                        <div class="mt-4 max-w-md rounded-full border border-white/10 bg-[#181920]/90 px-4 py-1.5 text-center backdrop-blur">
                            <p class="truncate text-xs text-slate-300" title="{{ $generatedLabel }}">
                                {{ $generatedLabel }}
                            </p>
                        </div>
                    </div>
                @else
                    {{-- Empty Studio Artboard --}}
                    <div class="flex max-w-sm flex-col items-center rounded-3xl border border-dashed border-white/15 bg-[#181920]/80 p-8 text-center shadow-2xl backdrop-blur">
                        <div class="mb-5 flex h-20 w-20 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500/20 to-sky-500/20 ring-1 ring-indigo-500/30">
                            <svg class="h-10 w-10 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.4" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.4" d="M6.75 6.75h.75v.75h-.75v-.75zM6.75 16.5h.75v.75h-.75v-.75zM16.5 6.75h.75v.75h-.75v-.75zM13.5 13.5h.75v.75h-.75v-.75zM13.5 19.5h.75v.75h-.75v-.75zM19.5 13.5h.75v.75h-.75v-.75zM19.5 19.5h.75v.75h-.75v-.75zM16.5 16.5h.75v.75h-.75v-.75z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-white">Start Designing Your QR Code</h3>
                        <p class="mt-2 text-xs leading-relaxed text-slate-400">
                            Enter your link or content in the left panel, or load a sample QR right now to explore patterns, corners, frames &amp; layers.
                        </p>
                        <div class="mt-6 flex flex-wrap items-center justify-center gap-2.5">
                            <button
                                type="button"
                                wire:click="loadSample"
                                class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-sky-500 px-4 py-2.5 text-xs font-bold text-white shadow-lg shadow-indigo-500/25 transition hover:from-indigo-500 hover:to-sky-400"
                            >
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                                Load Sample QR
                            </button>
                            <button
                                type="button"
                                @click="openTool('content')"
                                class="rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-xs font-semibold text-slate-200 transition hover:bg-white/10"
                            >
                                Enter Content
                            </button>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Bottom Studio Status Bar --}}
            <footer class="flex h-8 shrink-0 items-center justify-between border-t border-white/10 bg-[#14151b] px-4 text-[11px] text-slate-500">
                <div class="flex items-center gap-4">
                    <span>EC: <strong class="text-slate-300 uppercase">{{ $errorCorrection }}</strong></span>
                    <span>Margin: <strong class="text-slate-300">{{ $margin }}px</strong></span>
                    <span class="hidden sm:inline">Pattern: <strong class="text-slate-300 capitalize">{{ $patternStyle }}</strong></span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-1.5 w-1.5 rounded-full {{ $scannability['tone'] === 'emerald' ? 'bg-emerald-400' : ($scannability['tone'] === 'amber' ? 'bg-amber-400' : 'bg-rose-400') }}"></span>
                        <span>Scan: <strong class="{{ $scannability['tone'] === 'emerald' ? 'text-emerald-300' : ($scannability['tone'] === 'amber' ? 'text-amber-300' : 'text-rose-300') }}">{{ $scannability['level'] }} ({{ $scannability['score'] }}%)</strong></span>
                    </span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="h-1.5 w-1.5 rounded-full {{ $qrDataUri ? 'bg-emerald-400' : 'bg-slate-600' }}"></span>
                    <span>{{ $qrDataUri ? 'Live Sync Ready' : 'Waiting for Content' }}</span>
                </div>
            </footer>
        </main>

        {{-- 4. RIGHT INSPECTOR: PHOTOSHOP LAYERS & QUICK EXPORT --}}
        <aside
            x-show="rightOpen"
            x-cloak
            class="z-20 flex w-64 shrink-0 flex-col border-l border-white/10 bg-[#1a1b23] xl:w-72"
        >
            {{-- Layers Header --}}
            <div class="flex h-11 shrink-0 items-center justify-between border-b border-white/10 px-4">
                <div class="flex items-center gap-2">
                    <svg class="h-3.5 w-3.5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" /></svg>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-200">Layers</h2>
                </div>
                <button type="button" @click="rightOpen = false" class="rounded-md p-1 text-slate-400 hover:bg-white/10 hover:text-white" title="Close Layers">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            {{-- Scannability Meter & One-Click Test Scan --}}
            <div class="shrink-0 border-b border-white/10 bg-[#15161d] p-3.5 space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Scannability</span>
                    <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide {{ $scannability['tone'] === 'emerald' ? 'bg-emerald-500/15 text-emerald-300 ring-1 ring-emerald-500/30' : ($scannability['tone'] === 'amber' ? 'bg-amber-500/15 text-amber-300 ring-1 ring-amber-500/30' : 'bg-rose-500/15 text-rose-300 ring-1 ring-rose-500/30') }}">
                        {{ $scannability['level'] }} &middot; {{ $scannability['score'] }}%
                    </span>
                </div>

                {{-- Score Progress Bar --}}
                <div class="h-1.5 w-full overflow-hidden rounded-full bg-white/10">
                    <div
                        class="h-full rounded-full transition-all duration-300 {{ $scannability['tone'] === 'emerald' ? 'bg-emerald-400' : ($scannability['tone'] === 'amber' ? 'bg-amber-400' : 'bg-rose-500') }}"
                        style="width: {{ $scannability['score'] }}%"
                    ></div>
                </div>

                <div class="flex items-center justify-between text-[10px] text-slate-500">
                    <span>Contrast: <strong class="text-slate-300">{{ $scannability['contrast'] }}:1</strong></span>
                    <span>EC: <strong class="text-slate-300 uppercase">{{ $errorCorrection }}</strong></span>
                </div>

                @if (! empty($scannability['tips']))
                    <ul class="space-y-1 pt-0.5">
                        @foreach ($scannability['tips'] as $tip)
                            <li class="flex items-start gap-1.5 text-[10.5px] leading-snug text-amber-300/90">
                                <span class="mt-0.5 shrink-0">&bull;</span>
                                <span>{{ $tip }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            {{-- Layers Stack --}}
            <div class="ps-scroll flex-1 space-y-1.5 overflow-y-auto p-3">
                @foreach ($studioLayers as $layer)
                    <div
                        class="group flex items-center gap-2.5 rounded-xl border px-3 py-2.5 transition {{ $layer['active'] ? 'border-white/10 bg-[#22242f]' : 'border-white/5 bg-[#15161d] opacity-65 hover:opacity-100' }}"
                    >
                        <button
                            type="button"
                            @click="openTool('{{ $layer['tool'] }}')"
                            class="flex min-w-0 flex-1 items-center gap-2.5 text-left"
                        >
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg {{ $layer['active'] ? 'bg-indigo-500/20 text-indigo-300' : 'bg-white/5 text-slate-500' }}">
                                <span class="h-2 w-2 rounded-full {{ $layer['active'] ? 'bg-indigo-400' : 'bg-slate-600' }}"></span>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-semibold text-slate-200 group-hover:text-white">{{ $layer['name'] }}</p>
                                <p class="truncate text-[10px] text-slate-400">{{ $layer['detail'] }}</p>
                            </div>
                        </button>

                        @if ($layer['clearable'])
                            <button
                                type="button"
                                wire:click="clearLayer('{{ $layer['id'] }}')"
                                title="Remove {{ $layer['name'] }}"
                                class="rounded-md p-1 text-slate-500 opacity-0 transition hover:bg-rose-500/15 hover:text-rose-400 group-hover:opacity-100"
                            >
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- Quick Export Dock --}}
            <div class="shrink-0 border-t border-white/10 bg-[#15161d] p-4 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Quick Export</span>
                    <select wire:model.live="size" class="rounded-md border border-white/10 bg-[#1e2029] px-2 py-1 text-[11px] font-semibold text-slate-200 focus:border-indigo-500">
                        <option value="300">300 px</option>
                        <option value="600">600 px</option>
                        <option value="1000">1000 px</option>
                        <option value="1500">1500 px</option>
                        <option value="2000">2000 px</option>
                    </select>
                </div>

                @if ($qrDataUri)
                    <button
                        type="button"
                        wire:click="download('png')"
                        wire:loading.attr="disabled"
                        wire:target="download('png')"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-sky-500 py-2.5 text-xs font-bold text-white shadow-lg shadow-indigo-500/20 transition hover:from-indigo-500 hover:to-sky-400 disabled:opacity-60"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                        <span>Download PNG</span>
                    </button>

                    <div class="grid grid-cols-2 gap-1.5">
                        @foreach ($exportFormats as $fmtKey => $fmtMeta)
                            <button
                                type="button"
                                wire:click="download('{{ $fmtKey }}')"
                                wire:loading.attr="disabled"
                                wire:target="download('{{ $fmtKey }}')"
                                class="flex items-center justify-between rounded-lg border border-white/10 bg-white/5 px-2.5 py-2 text-[11px] font-semibold text-slate-200 transition hover:border-indigo-400/50 hover:bg-indigo-500/15 hover:text-white"
                            >
                                <span>{{ $fmtMeta['label'] }}</span>
                                <span class="text-[9px] text-slate-400">{{ $fmtMeta['hint'] }}</span>
                            </button>
                        @endforeach
                    </div>
                @else
                    <p class="rounded-lg border border-white/5 bg-white/[0.02] p-2.5 text-center text-[11px] text-slate-500">
                        Generate a QR code to enable exports.
                    </p>
                @endif
            </div>
        </aside>
    </div>

    {{-- Floating Studio Toast --}}
    <div class="pointer-events-none fixed inset-x-0 bottom-10 z-50 flex justify-center px-4">
        <div
            x-show="toast"
            x-cloak
            x-transition
            class="pointer-events-auto inline-flex items-center gap-2 rounded-xl border border-white/10 bg-[#1e202b] px-4 py-2.5 text-xs font-semibold text-white shadow-2xl"
        >
            <span class="flex h-4 w-4 items-center justify-center rounded-full bg-emerald-500 text-white">
                <svg class="h-2.5 w-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
            </span>
            <span x-text="toast"></span>
        </div>
    </div>
</div>
