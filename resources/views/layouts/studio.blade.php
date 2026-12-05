<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>QR Studio — {{ config('app.name', 'QR Code Generator') }}</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            [x-cloak] { display: none !important; }

            .ps-label {
                display: block;
                margin-bottom: 0.375rem;
                font-size: 11px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                color: #94a3b8;
            }

            .ps-input,
            .ps-select {
                display: block;
                width: 100%;
                border-radius: 0.5rem;
                border: 1px solid rgba(255, 255, 255, 0.1);
                background-color: #13141a;
                padding: 0.5rem 0.75rem;
                font-size: 0.75rem;
                line-height: 1rem;
                color: #f1f5f9;
                transition: border-color 150ms, background-color 150ms, box-shadow 150ms;
            }
            .ps-input::placeholder { color: #64748b; }
            .ps-input:focus,
            .ps-select:focus {
                outline: none;
                border-color: #6366f1;
                background-color: #0f1015;
                box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.25);
            }

            .ps-color {
                height: 2.25rem;
                width: 2.5rem;
                flex-shrink: 0;
                cursor: pointer;
                border-radius: 0.5rem;
                border: 1px solid rgba(255, 255, 255, 0.15);
                background-color: #13141a;
                padding: 0.125rem;
            }

            .ps-hex {
                display: block;
                width: 100%;
                border-radius: 0.5rem;
                border: 1px solid rgba(255, 255, 255, 0.1);
                background-color: #13141a;
                padding: 0.5rem 0.625rem;
                font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
                font-size: 11px;
                text-transform: uppercase;
                color: #e2e8f0;
            }
            .ps-hex:focus {
                outline: none;
                border-color: #6366f1;
                box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.25);
            }

            .ps-check {
                height: 1rem;
                width: 1rem;
                border-radius: 0.25rem;
                border: 1px solid rgba(255, 255, 255, 0.2);
                background-color: #13141a;
                accent-color: #6366f1;
            }

            .ps-range {
                height: 0.375rem;
                width: 100%;
                cursor: pointer;
                border-radius: 9999px;
                background-color: rgba(255, 255, 255, 0.1);
                accent-color: #6366f1;
            }

            .ps-tile {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 0.375rem;
                border-radius: 0.75rem;
                border: 1px solid rgba(255, 255, 255, 0.1);
                background-color: #16171e;
                padding: 0.5rem;
                color: #94a3b8;
                transition: all 150ms ease;
            }
            .ps-tile:hover {
                border-color: rgba(129, 140, 248, 0.5);
                background-color: #1e202b;
                color: #f1f5f9;
            }
            .ps-tile-active {
                border-color: #6366f1;
                background-color: rgba(99, 102, 241, 0.15);
                color: #a5b4fc;
                box-shadow: 0 0 0 1px rgba(99, 102, 241, 0.4);
            }

            .ps-error {
                margin-top: 0.25rem;
                font-size: 11px;
                font-weight: 500;
                color: #fb7185;
            }

            .ps-hint {
                margin-top: 0.25rem;
                font-size: 11px;
                color: #64748b;
            }

            .ps-canvas-grid {
                background-color: #111217;
                background-image: radial-gradient(rgba(148, 163, 184, 0.14) 1px, transparent 1px);
                background-size: 20px 20px;
            }

            .ps-checker-dark {
                background-color: #1c1d24;
                background-image: linear-gradient(45deg, #262832 25%, transparent 25%, transparent 75%, #262832 75%),
                    linear-gradient(45deg, #262832 25%, transparent 25%, transparent 75%, #262832 75%);
                background-size: 16px 16px;
                background-position: 0 0, 8px 8px;
            }

            .ps-checker-light {
                background-color: #ffffff;
                background-image: linear-gradient(45deg, #e2e8f0 25%, transparent 25%, transparent 75%, #e2e8f0 75%),
                    linear-gradient(45deg, #e2e8f0 25%, transparent 25%, transparent 75%, #e2e8f0 75%);
                background-size: 16px 16px;
                background-position: 0 0, 8px 8px;
            }

            .ps-scroll::-webkit-scrollbar { width: 5px; height: 5px; }
            .ps-scroll::-webkit-scrollbar-track { background: transparent; }
            .ps-scroll::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.2); border-radius: 999px; }
            .ps-scroll::-webkit-scrollbar-thumb:hover { background: rgba(148, 163, 184, 0.35); }
        </style>
    </head>
    <body class="font-sans antialiased bg-[#111217] text-slate-100 overflow-hidden selection:bg-indigo-500/40 selection:text-white">
        {{ $slot }}
    </body>
</html>
