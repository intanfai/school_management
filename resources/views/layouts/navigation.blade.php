
@php
    $user = auth()->user();
@endphp

<style>
    .school-navbar {
        background: linear-gradient(110deg, #172554, #1e3a8a);
        color: white;
        position: relative;
        z-index: 100;
        box-shadow: 0 4px 18px rgba(23, 37, 84, .18);
    }

    .school-nav-inner {
        max-width: 1440px;
        margin: 0 auto;
        padding: 14px 30px;
        min-height: 76px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        box-sizing: border-box;
    }

    .school-brand {
        display: flex;
        align-items: center;
        gap: 14px;
        text-decoration: none;
        color: white;
    }

    .school-brand-logo {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: rgba(255,255,255,.14);
        border: 1px solid rgba(255,255,255,.25);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .school-brand-logo img {
        width: 38px;
        height: 38px;
        object-fit: contain;
    }

    .school-brand-name {
        font-size: 21px;
        font-weight: 800;
        letter-spacing: -.5px;
        line-height: 1.3;
        color: #fff;
    }

    .school-brand-sub {
        font-size: 12px;
        color: #bfdbfe;
        margin-top: 3px;
    }

    .school-nav-right {
        display: flex;
        align-items: center;
        gap: 22px;
    }

    .school-dashboard-link {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #e0e7ff;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        padding: 10px 16px;
        border-radius: 10px;
        transition: .2s;
    }

    .school-dashboard-link:hover {
        background: rgba(255,255,255,.12);
        color: white;
    }

    .school-account {
        position: relative;
    }

    .school-account-btn {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 7px 12px;
        background: rgba(255,255,255,.1);
        border: 1px solid rgba(255,255,255,.22);
        border-radius: 13px;
        color: white;
        cursor: pointer;
        transition: .2s;
    }

    .school-account-btn:hover {
        background: rgba(255,255,255,.2);
    }

    .school-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #dbeafe;
        color: #1e40af;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        font-weight: 700;
    }

    .school-account-info {
        text-align: left;
    }

    .school-account-name {
        font-size: 14px;
        font-weight: 700;
        color: white;
    }

    .school-account-role {
        font-size: 11px;
        color: #bfdbfe;
        text-transform: capitalize;
    }

    .school-dropdown {
        position: absolute;
        right: 0;
        top: calc(100% + 10px);
        width: 190px;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 8px;
        box-shadow: 0 12px 30px rgba(15,23,42,.18);
        z-index: 110;
    }

    .school-dropdown a,
    .school-dropdown button {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        padding: 11px 13px;
        border: 0;
        border-radius: 8px;
        background: transparent;
        color: #334155;
        text-align: left;
        text-decoration: none;
        font-size: 14px;
        cursor: pointer;
    }

    .school-dropdown a:hover {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .school-dropdown button {
        color: #dc2626;
    }

    .school-dropdown button:hover {
        background: #fef2f2;
    }

    .school-dropdown hr {
        border: 0;
        border-top: 1px solid #e2e8f0;
        margin: 5px 0;
    }

    @media (max-width: 640px) {
        .school-nav-inner {
            padding: 12px 15px;
        }

        .school-brand-name {
            font-size: 16px;
        }

        .school-brand-sub {
            font-size: 10px;
        }

        .school-brand-logo {
            width: 40px;
            height: 40px;
        }

        .school-dashboard-link,
        .school-account-info {
            display: none;
        }

        .school-account-btn {
            padding: 5px 8px;
        }
    }
</style>

<nav class="school-navbar" x-data="{ open: false }"
     @keydown.escape.window="open = false">

    <div class="school-nav-inner">

        {{-- LOGO DAN NAMA SISTEM --}}
        <a href="{{ route('dashboard') }}" class="school-brand">

            <div class="school-brand-logo">
                <svg width="30" height="30" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="1.7" stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="M3 21h18M5 21V8l7-5 7 5v13"/>
                    <path d="M9 10h2m2 0h2M9 14h2m2 0h2"/>
                    <path d="M10 21v-4h4v4"/>
                </svg>
            </div>

            <div>
                <div class="school-brand-name">
                    School Management
                </div>
                <div class="school-brand-sub">
                    Sistem Informasi Sekolah
                </div>
            </div>

        </a>

        <div class="school-nav-right">

            <a href="{{ route('dashboard') }}"
               class="school-dashboard-link">
                <svg width="19" height="19" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="1.8">
                    <rect x="3" y="3" width="7" height="7" rx="2"/>
                    <rect x="14" y="3" width="7" height="7" rx="2"/>
                    <rect x="3" y="14" width="7" height="7" rx="2"/>
                    <rect x="14" y="14" width="7" height="7" rx="2"/>
                </svg>
                Dashboard
            </a>

            {{-- DROPDOWN AKUN --}}
            <div class="school-account"
                 @click.outside="open = false">

                <button type="button"
                        class="school-account-btn"
                        @click="open = !open"
                        :aria-expanded="open">

                    <div class="school-avatar">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>

                    <div class="school-account-info">
                        <div class="school-account-name">
                            {{ $user->name }}
                        </div>

                        <div class="school-account-role">
                            {{ $user->role }}
                        </div>
                    </div>

                    <svg width="16" height="16" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="2">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>

                </button>

                <div class="school-dropdown"
                     x-show="open"
                     style="display: none;">

                    <a href="{{ route('profile.edit') }}">
                        <svg width="18" height="18" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="1.8">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
                        </svg>
                        Profile
                    </a>

                    <hr>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit">
                            <svg width="18" height="18" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor"
                                 stroke-width="1.8">
                                <path d="M9 21H5V3h4"/>
                                <path d="M9 12h12m-5-5 5 5-5 5"/>
                            </svg>
                            Logout
                        </button>
                    </form>

                </div>

            </div>

        </div>

    </div>

</nav>
