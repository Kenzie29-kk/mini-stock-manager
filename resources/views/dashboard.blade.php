<x-app-layout>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@300;400;500;600&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">

    <x-slot name="header">
        <style>
            .dash-header-eyebrow {
                font-family: 'Figtree', sans-serif;
                font-size: 11px; font-weight: 500;
                letter-spacing: 0.22em; text-transform: uppercase;
                color: rgba(255,255,255,0.35);
                margin-bottom: 8px;
            }
            .dash-header-title {
                font-family: 'Instrument Serif', serif;
                font-size: clamp(28px, 4vw, 42px);
                font-weight: 400; line-height: 1.1;
                letter-spacing: -0.02em; color: white;
            }
            .dash-header-title em {
                font-style: italic;
                color: rgba(255,255,255,0.4);
            }
        </style>
        <p class="dash-header-eyebrow">Dashboard</p>
        <h2 class="dash-header-title">
            Welcome back,<br><em>{{ Auth::user()->name }}.</em>
        </h2>
    </x-slot>

    <style>
        .dash-body {
            font-family: 'Figtree', sans-serif;
            max-width: 1280px; margin: 0 auto;
            padding: 48px 32px;
        }

        /* Stats row */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            border: 1.5px solid #e2e0da;
            border-radius: 12px;
            padding: 24px 20px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(17,17,16,0.08);
        }

        .stat-label {
            font-size: 10px; font-weight: 500;
            letter-spacing: 0.18em; text-transform: uppercase;
            color: #9a9a96; margin-bottom: 12px;
        }

        .stat-value {
            font-family: 'Instrument Serif', serif;
            font-size: 48px; line-height: 1;
            font-weight: 400; color: #111110;
            letter-spacing: -0.03em;
        }

        .stat-sub {
            margin-top: 6px; font-size: 12px;
            color: #9a9a96;
        }

        /* Hero CTA card */
        .hero-card {
            background: #111110;
            border-radius: 16px;
            padding: 48px;
            display: flex; align-items: center; justify-content: space-between;
            gap: 32px; flex-wrap: wrap;
            margin-bottom: 32px;
            position: relative; overflow: hidden;
        }

        .hero-card::before {
            content: '';
            position: absolute; top: -100px; right: -100px;
            width: 320px; height: 320px; border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.05);
            pointer-events: none;
        }

        .hero-card::after {
            content: '';
            position: absolute; bottom: -80px; left: 30%;
            width: 240px; height: 240px; border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.04);
            pointer-events: none;
        }

        .hero-text { position: relative; z-index: 1; }

        .hero-eyebrow {
            font-size: 10px; font-weight: 500;
            letter-spacing: 0.22em; text-transform: uppercase;
            color: rgba(255,255,255,0.3); margin-bottom: 12px;
        }

        .hero-headline {
            font-family: 'Instrument Serif', serif;
            font-size: clamp(32px, 5vw, 56px);
            font-weight: 400; line-height: 1.05;
            letter-spacing: -0.02em; color: white;
            margin-bottom: 16px;
        }

        .hero-headline em {
            font-style: italic;
            color: rgba(255,255,255,0.35);
        }

        .hero-desc {
            font-size: 14px; font-weight: 300; line-height: 1.7;
            color: rgba(255,255,255,0.38); max-width: 360px;
        }

        .hero-action { position: relative; z-index: 1; flex-shrink: 0; }

        .btn-cta {
            display: inline-flex; align-items: center; gap: 10px;
            background: white; color: #111110;
            padding: 16px 28px; border-radius: 10px;
            font-family: 'Figtree', sans-serif;
            font-size: 13px; font-weight: 500; letter-spacing: 0.04em;
            text-decoration: none;
            transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
            box-shadow: 0 2px 12px rgba(0,0,0,0.3);
        }

        .btn-cta:hover {
            background: #f5f4f0;
            transform: translateY(-1px);
            box-shadow: 0 6px 24px rgba(0,0,0,0.4);
        }

        .btn-cta:active { transform: translateY(0); }

        .btn-cta svg { transition: transform 0.2s; }
        .btn-cta:hover svg { transform: translateX(4px); }

        /* Quick links row */
        .quick-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
        }

        .quick-card {
            background: white;
            border: 1.5px solid #e2e0da;
            border-radius: 12px;
            padding: 24px;
            text-decoration: none;
            display: flex; align-items: center; justify-content: space-between;
            transition: border-color 0.2s, transform 0.2s, box-shadow 0.2s;
        }

        .quick-card:hover {
            border-color: #111110;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(17,17,16,0.08);
        }

        .quick-card-left {}

        .quick-card-label {
            font-size: 10px; font-weight: 500;
            letter-spacing: 0.16em; text-transform: uppercase;
            color: #9a9a96; margin-bottom: 8px;
        }

        .quick-card-title {
            font-family: 'Instrument Serif', serif;
            font-size: 22px; font-weight: 400;
            color: #111110; line-height: 1.1;
        }

        .quick-card-arrow {
            color: #c8c6c0;
            transition: color 0.2s, transform 0.2s;
            flex-shrink: 0;
        }

        .quick-card:hover .quick-card-arrow {
            color: #111110; transform: translateX(4px);
        }

        .section-label {
            font-size: 10px; font-weight: 500;
            letter-spacing: 0.2em; text-transform: uppercase;
            color: #9a9a96; margin-bottom: 16px;
        }

        @media (max-width: 640px) {
            .dash-body { padding: 32px 20px; }
            .hero-card { padding: 32px 24px; }
            .hero-headline { font-size: 36px; }
            .stat-value { font-size: 36px; }
        }
    </style>

    <div class="dash-body">

        {{-- Stats Row --}}
        <p class="section-label">Overview</p>
        <div class="stats-grid">
            <div class="stat-card">
                <p class="stat-label">Total Items</p>
                <p class="stat-value">—</p>
                <p class="stat-sub">In inventory</p>
            </div>
            <div class="stat-card">
                <p class="stat-label">Low Stock</p>
                <p class="stat-value">—</p>
                <p class="stat-sub">Need restock</p>
            </div>
            <div class="stat-card">
                <p class="stat-label">Categories</p>
                <p class="stat-value">—</p>
                <p class="stat-sub">Active</p>
            </div>
            <div class="stat-card">
                <p class="stat-label">Last Updated</p>
                <p class="stat-value" style="font-size:28px; margin-top:6px;">{{ now()->format('d M') }}</p>
                <p class="stat-sub">{{ now()->format('Y') }}</p>
            </div>
        </div>

        {{-- Hero CTA --}}
        <div class="hero-card">
            <div class="hero-text">
                <p class="hero-eyebrow">Inventory System</p>
                <h3 class="hero-headline">
                    Kelola stok<br><em>dengan presisi.</em>
                </h3>
                <p class="hero-desc">
                    Pantau arus barang masuk dan keluar secara real-time. Semua terpusat, terorganisir, dan mudah diakses.
                </p>
            </div>
            <div class="hero-action">
                <a href="{{ route('items.index') }}" class="btn-cta">
                    Buka Inventaris
                    <svg width="16" height="16" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 10h12M11 4l6 6-6 6"/>
                    </svg>
                </a>
            </div>
        </div>

        {{-- Quick Links --}}
        <p class="section-label">Quick Access</p>
        <div class="quick-grid">
            <a href="{{ route('items.index') }}" class="quick-card">
                <div class="quick-card-left">
                    <p class="quick-card-label">Manage</p>
                    <p class="quick-card-title">Inventory</p>
                </div>
                <svg class="quick-card-arrow" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 10h12M11 4l6 6-6 6"/>
                </svg>
            </a>

            <a href="{{ route('profile.edit') }}" class="quick-card">
                <div class="quick-card-left">
                    <p class="quick-card-label">Account</p>
                    <p class="quick-card-title">My Profile</p>
                </div>
                <svg class="quick-card-arrow" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 10h12M11 4l6 6-6 6"/>
                </svg>
            </a>
        </div>

    </div>

</x-app-layout>x