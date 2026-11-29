<x-app-layout>
    <x-slot name="header">
        <div style="display:flex; align-items:center; gap:12px;">
            <span style="display:flex; width:36px; height:36px; align-items:center; justify-content:center; border-radius:12px; background:#fce7f3; color:#db2777;">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-8 9 8M5 10v10h5v-6h4v6h5V10" />
                </svg>
            </span>
            <h2 class="font-semibold text-xl leading-tight" style="color:#881337; margin:0;">
                {{ __('Dashboard') }}
            </h2>
        </div>
    </x-slot>

    <style>
        .pk-page { padding: 40px 0 48px; background: linear-gradient(180deg, #fdf2f8 0%, #fff1f2 55%, #ffffff 100%); }
        .pk-wrap { max-width: 80rem; margin: 0 auto; padding: 0 16px; }
        @media (min-width: 640px) { .pk-wrap { padding: 0 24px; } }
        @media (min-width: 1024px) { .pk-wrap { padding: 0 32px; } }

        /* Kartu sambutan */
        .pk-welcome { position: relative; overflow: hidden; border-radius: 24px; padding: 28px; display: flex; align-items: center; gap: 18px;
            background: linear-gradient(135deg, #f472b6 0%, #fb7185 55%, #d946ef 100%); box-shadow: 0 10px 25px -8px rgba(236, 72, 153, .45); }
        .pk-welcome::before { content: ""; position: absolute; right: -50px; top: -50px; width: 190px; height: 190px; border-radius: 50%; background: rgba(255,255,255,.16); }
        .pk-welcome::after { content: ""; position: absolute; right: 120px; bottom: -70px; width: 150px; height: 150px; border-radius: 50%; background: rgba(255,255,255,.10); }
        .pk-welcome-icon { position: relative; z-index: 1; flex-shrink: 0; display: flex; width: 56px; height: 56px; align-items: center; justify-content: center;
            border-radius: 16px; background: rgba(255,255,255,.25); border: 1px solid rgba(255,255,255,.5); color: #ffffff; }
        .pk-welcome-text { position: relative; z-index: 1; }
        .pk-welcome-title { margin: 0; font-size: 22px; font-weight: 700; line-height: 1.3; color: #ffffff; text-shadow: 0 1px 2px rgba(136, 19, 55, .35); }
        .pk-welcome-sub { margin: 4px 0 0; font-size: 15px; color: #fff1f2; text-shadow: 0 1px 2px rgba(136, 19, 55, .30); }

        /* Grid statistik */
        .pk-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 20px; margin-top: 32px; }

        .pk-card { position: relative; overflow: hidden; background: #ffffff; border: 1px solid var(--soft); border-radius: 18px; padding: 22px 20px 20px;
            box-shadow: 0 1px 3px rgba(190, 24, 93, .08); transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease; }
        .pk-card::before { content: ""; position: absolute; left: 0; right: 0; top: 0; height: 4px; background: var(--main); }
        .pk-card:hover { transform: translateY(-4px); border-color: var(--main); box-shadow: 0 12px 24px -10px var(--main); }
        .pk-card-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
        .pk-label { margin: 0; font-size: 14px; font-weight: 600; color: #6b2140; }
        .pk-icon { flex-shrink: 0; display: flex; width: 42px; height: 42px; align-items: center; justify-content: center; border-radius: 12px;
            background: var(--soft); color: var(--dark); transition: background .2s ease, color .2s ease; }
        .pk-card:hover .pk-icon { background: var(--main); color: #ffffff; }
        .pk-number { margin: 14px 0 0; font-size: 40px; font-weight: 800; line-height: 1; letter-spacing: -0.02em; color: var(--dark); }
        .pk-badge { display: inline-block; margin-top: 14px; padding: 3px 11px; border-radius: 999px; font-size: 12px; font-weight: 600; background: var(--soft); color: var(--dark); }

        .pk-pink    { --main: #ec4899; --dark: #be185d; --soft: #fce7f3; }
        .pk-rose    { --main: #f43f5e; --dark: #be123c; --soft: #ffe4e6; }
        .pk-fuchsia { --main: #d946ef; --dark: #a21caf; --soft: #fae8ff; }

        /* Kartu "Sedang Dipinjam" dibuat paling tegas */
        .pk-strong { --main: #db2777; --dark: #9d174d; --soft: #fbcfe8; background: #fdf2f8; border-color: #f9a8d4; }
        .pk-strong::before { background: linear-gradient(90deg, #ec4899, #e11d48); }
        .pk-strong .pk-icon { background: #db2777; color: #ffffff; }
        .pk-strong .pk-badge { background: #db2777; color: #ffffff; }

        @media (max-width: 480px) {
            .pk-welcome { padding: 20px; }
            .pk-welcome-icon { display: none; }
            .pk-welcome-title { font-size: 19px; }
        }
    </style>

    <div class="pk-page">
        <div class="pk-wrap">

            {{-- Kartu sambutan --}}
            <div class="pk-welcome">
                <span class="pk-welcome-icon">
                    <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.25v13m0-13C10.83 5.48 9.25 5 7.5 5S4.17 5.48 3 6.25v13C4.17 18.48 5.75 18 7.5 18s3.33.48 4.5 1.25m0-13C13.17 5.48 14.75 5 16.5 5c1.75 0 3.33.48 4.5 1.25v13C19.83 18.48 18.25 18 16.5 18c-1.75 0-3.33.48-4.5 1.25" />
                    </svg>
                </span>
                <div class="pk-welcome-text">
                    <p class="pk-welcome-title">{{ __('You are logged in!') }}</p>
                    <p class="pk-welcome-sub">Ringkasan koleksi buku, member, dan peminjaman perpustakaan kamu.</p>
                </div>
            </div>

            {{-- Kartu statistik --}}
            <div class="pk-grid">

                <div class="pk-card pk-pink">
                    <div class="pk-card-top">
                        <h4 class="pk-label">Total Judul Buku</h4>
                        <span class="pk-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.25v13m0-13C10.83 5.48 9.25 5 7.5 5S4.17 5.48 3 6.25v13C4.17 18.48 5.75 18 7.5 18s3.33.48 4.5 1.25m0-13C13.17 5.48 14.75 5 16.5 5c1.75 0 3.33.48 4.5 1.25v13C19.83 18.48 18.25 18 16.5 18c-1.75 0-3.33.48-4.5 1.25" />
                            </svg>
                        </span>
                    </div>
                    <p class="pk-number">{{ $totalBooks ?? 0 }}</p>
                    <span class="pk-badge">Koleksi</span>
                </div>

                <div class="pk-card pk-rose">
                    <div class="pk-card-top">
                        <h4 class="pk-label">Total Stok Buku</h4>
                        <span class="pk-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.63a2.25 2.25 0 01-2.25 2.12H6.62a2.25 2.25 0 01-2.25-2.12L3.75 7.5m6 4.13h4.5M3.38 7.5h17.25c.62 0 1.12-.5 1.12-1.13V4.88c0-.62-.5-1.13-1.12-1.13H3.38c-.62 0-1.13.5-1.13 1.13v1.5c0 .62.5 1.12 1.13 1.12z" />
                            </svg>
                        </span>
                    </div>
                    <p class="pk-number">{{ $totalStock ?? 0 }}</p>
                    <span class="pk-badge">Eksemplar</span>
                </div>

                <div class="pk-card pk-fuchsia">
                    <div class="pk-card-top">
                        <h4 class="pk-label">Total Member</h4>
                        <span class="pk-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.13a9.37 9.37 0 002.63.37 9.34 9.34 0 004.12-.95 4.13 4.13 0 00-7.53-2.5M15 19.13v-.01c0-1.14-.29-2.2-.8-3.13M15 19.13v.1A12.32 12.32 0 018.62 21c-2.33 0-4.51-.65-6.37-1.78v-.11a6.38 6.38 0 0111.96-3.12M12 6.38a3.38 3.38 0 11-6.75 0 3.38 3.38 0 016.75 0zm8.25 2.25a2.62 2.62 0 11-5.25 0 2.62 2.62 0 015.25 0z" />
                            </svg>
                        </span>
                    </div>
                    <p class="pk-number">{{ $totalMembers ?? 0 }}</p>
                    <span class="pk-badge">Terdaftar</span>
                </div>

                <div class="pk-card pk-strong">
                    <div class="pk-card-top">
                        <h4 class="pk-label">Sedang Dipinjam</h4>
                        <span class="pk-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m5-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                    </div>
                    <p class="pk-number">{{ $activeBorrowings ?? 0 }}</p>
                    <span class="pk-badge">Aktif</span>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>