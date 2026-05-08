<nav x-data="{ open: false }" style="
    background: #111110;
    border-bottom: 1px solid rgba(255,255,255,0.06);
    font-family: 'Figtree', sans-serif;
    position: sticky; top: 0; z-index: 50;
">
<link href="https://fonts.googleapis.com/css2?family=Figtree:wght@300;400;500;600&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
<style>
    .nav-wrap {
        max-width: 1280px; margin: 0 auto;
        padding: 0 32px;
        display: flex; align-items: center; justify-content: space-between;
        height: 60px;
    }

    .nav-left { display: flex; align-items: center; gap: 40px; }

    .nav-brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }

    .nav-brand-mark {
        width: 24px; height: 24px; background: white; flex-shrink: 0;
        clip-path: polygon(50% 0%, 100% 50%, 50% 100%, 0% 50%);
    }

    .nav-brand-name {
        font-family: 'Figtree', sans-serif; font-weight: 300;
        font-size: 14px; letter-spacing: 0.22em; text-transform: uppercase;
        color: rgba(255,255,255,0.85);
    }

    .nav-links { display: flex; align-items: center; gap: 4px; }

    .nav-link {
        font-size: 13px; font-weight: 400; color: rgba(255,255,255,0.4);
        text-decoration: none; padding: 6px 12px; border-radius: 6px;
        letter-spacing: 0.02em;
        transition: color 0.2s, background 0.2s;
    }

    .nav-link:hover { color: rgba(255,255,255,0.85); background: rgba(255,255,255,0.06); }

    .nav-link.active { color: white; background: rgba(255,255,255,0.08); }

    .nav-right { display: flex; align-items: center; gap: 8px; position: relative; }

    /* User dropdown trigger */
    .user-trigger {
        display: flex; align-items: center; gap: 8px;
        padding: 6px 12px 6px 6px;
        border-radius: 8px; cursor: pointer;
        transition: background 0.2s;
        background: transparent; border: none;
    }

    .user-trigger:hover { background: rgba(255,255,255,0.06); }

    .user-avatar {
        width: 28px; height: 28px; border-radius: 50%;
        background: rgba(255,255,255,0.12);
        display: flex; align-items: center; justify-content: center;
        font-size: 11px; font-weight: 500;
        color: rgba(255,255,255,0.7); flex-shrink: 0;
        letter-spacing: 0.04em;
    }

    .user-name {
        font-size: 13px; font-weight: 400; color: rgba(255,255,255,0.7);
        letter-spacing: 0.02em;
    }

    .user-chevron {
        color: rgba(255,255,255,0.3);
        transition: transform 0.2s;
    }

    .user-trigger[aria-expanded="true"] .user-chevron { transform: rotate(180deg); }

    /* Dropdown menu */
    .dropdown-menu {
        position: absolute; top: calc(100% + 8px); right: 0;
        min-width: 180px;
        background: #1a1a18;
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 10px;
        padding: 6px;
        display: none;
        box-shadow: 0 8px 32px rgba(0,0,0,0.4);
        animation: dropIn 0.18s ease both;
    }

    .dropdown-menu.open { display: block; }

    @keyframes dropIn {
        from { opacity: 0; transform: translateY(-6px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .dropdown-item {
        display: block; width: 100%; text-align: left;
        padding: 8px 12px; border-radius: 6px;
        font-size: 13px; color: rgba(255,255,255,0.55);
        text-decoration: none; background: none; border: none; cursor: pointer;
        font-family: 'Figtree', sans-serif; letter-spacing: 0.02em;
        transition: color 0.15s, background 0.15s;
        white-space: nowrap;
    }

    .dropdown-item:hover { color: white; background: rgba(255,255,255,0.07); }

    .dropdown-sep {
        height: 1px; background: rgba(255,255,255,0.06);
        margin: 4px 0;
    }

    .dropdown-item.danger { color: rgba(220, 80, 70, 0.7); }
    .dropdown-item.danger:hover { color: #e05555; background: rgba(220,80,70,0.08); }

    /* Hamburger button */
    .hamburger {
        display: none; background: none; border: none; cursor: pointer;
        color: rgba(255,255,255,0.5); padding: 8px; border-radius: 6px;
        transition: background 0.2s, color 0.2s;
    }
    .hamburger:hover { background: rgba(255,255,255,0.06); color: white; }

    /* Mobile menu */
    .mobile-menu {
        display: none;
        border-top: 1px solid rgba(255,255,255,0.06);
        padding: 12px 16px 16px;
    }

    .mobile-menu.open { display: block; }

    .mobile-nav-link {
        display: block; padding: 10px 12px; border-radius: 8px;
        font-size: 14px; color: rgba(255,255,255,0.45);
        text-decoration: none; transition: color 0.2s, background 0.2s;
        margin-bottom: 2px;
    }

    .mobile-nav-link:hover, .mobile-nav-link.active { color: white; background: rgba(255,255,255,0.06); }

    .mobile-sep { height: 1px; background: rgba(255,255,255,0.06); margin: 10px 0; }

    .mobile-user-info { padding: 4px 12px 10px; }
    .mobile-user-info .name { font-size: 14px; font-weight: 500; color: rgba(255,255,255,0.8); }
    .mobile-user-info .email { font-size: 12px; color: rgba(255,255,255,0.3); margin-top: 2px; }

    @media (max-width: 640px) {
        .nav-links { display: none; }
        .user-trigger { display: none; }
        .hamburger { display: flex; }
    }
</style>

<div class="nav-wrap">
    {{-- Brand --}}
    <div class="nav-left">
        <a href="{{ route('dashboard') }}" class="nav-brand">
            <div class="nav-brand-mark"></div>
            <span class="nav-brand-name">Atelier</span>
        </a>

        <div class="nav-links">
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>
            <a href="{{ route('items.index') }}"
               class="nav-link {{ request()->routeIs('item.*') ? 'active' : '' }}">
                Inventory
            </a>
        </div>
    </div>

    {{-- Right: user dropdown --}}
    <div class="nav-right">
        <button class="user-trigger" id="user-btn" onclick="toggleDropdown()" aria-expanded="false">
            <div class="user-avatar">
                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
            </div>
            <span class="user-name">{{ Auth::user()->name }}</span>
            <svg class="user-chevron" width="14" height="14" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
        </button>

        <div class="dropdown-menu" id="dropdown">
            <a href="{{ route('profile.edit') }}" class="dropdown-item">
                Profile
            </a>
            <div class="dropdown-sep"></div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item danger"
                    onclick="event.preventDefault(); this.closest('form').submit();">
                    Log Out
                </button>
            </form>
        </div>

        {{-- Hamburger --}}
        <button class="hamburger" id="hamburger-btn" onclick="toggleMobile()" aria-label="Menu">
            <svg id="icon-open" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                <path d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            <svg id="icon-close" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" style="display:none">
                <path d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
</div>

{{-- Mobile Menu --}}
<div class="mobile-menu" id="mobile-menu">
    <a href="{{ route('dashboard') }}" class="mobile-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
    <a href="{{ route('items.index') }}" class="mobile-nav-link {{ request()->routeIs('item.*') ? 'active' : '' }}">Inventory</a>
    <div class="mobile-sep"></div>
    <div class="mobile-user-info">
        <div class="name">{{ Auth::user()->name }}</div>
        <div class="email">{{ Auth::user()->email }}</div>
    </div>
    <a href="{{ route('profile.edit') }}" class="mobile-nav-link">Profile</a>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="mobile-nav-link danger" style="width:100%;text-align:left;cursor:pointer;background:none;border:none;color:rgba(220,80,70,0.7);font-family:'Figtree',sans-serif;"
            onclick="event.preventDefault(); this.closest('form').submit();">
            Log Out
        </button>
    </form>
</div>

<script>
function toggleDropdown() {
    const d = document.getElementById('dropdown');
    const btn = document.getElementById('user-btn');
    const isOpen = d.classList.toggle('open');
    btn.setAttribute('aria-expanded', isOpen);
}

function toggleMobile() {
    const m = document.getElementById('mobile-menu');
    const open = document.getElementById('icon-open');
    const close = document.getElementById('icon-close');
    const isOpen = m.classList.toggle('open');
    open.style.display = isOpen ? 'none' : 'block';
    close.style.display = isOpen ? 'block' : 'none';
}

document.addEventListener('click', function(e) {
    const btn = document.getElementById('user-btn');
    const drop = document.getElementById('dropdown');
    if (btn && drop && !btn.contains(e.target) && !drop.contains(e.target)) {
        drop.classList.remove('open');
        btn.setAttribute('aria-expanded', false);
    }
});
</script>
</nav>