@php
    $biodata = $biodata ?? null;
    $prodi = $prodi ?? null;

    $nim = $biodata?->nim ?? '2413231001';
    $nama = $biodata?->nama ?? 'Gede Adi Pramana';
    $ttl = $biodata?->{'tempat/tanggal lahir'} ?? 'Denpasar/11 Maret 2005';
    $alamat = $biodata?->alamat ?? 'Gianyar, Bali, Indonesia';
    $kontak = $biodata?->kontak ?? '+6281333222000';
    $email = $biodata?->email ?? 'gedeemail@.mailtest';

    $kontakClean = preg_replace('/[^+\d]/', '', $kontak);
    $kompetensiList = array_filter(
        array_map('trim', explode(',', $prodi?->kompetensi ?? ''))
    );

    $websiteUrl = null;
    if (!empty($prodi?->website)) {
        $scheme = strtolower((string) parse_url($prodi->website, PHP_URL_SCHEME));
        if (in_array($scheme, ['http', 'https'], true)) {
            $websiteUrl = $prodi->website;
        }
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Gede — Profil &amp; {{ $prodi?->nama_prodi ?? 'Informatika' }}</title>
    <style>
        :root {
            --bg: #f4f6fa;
            --surface: #ffffff;
            --surface-muted: #f8fafc;
            --text: #111827;
            --text-secondary: #4b5563;
            --text-muted: #6b7280;
            --border: #e5e7eb;
            --accent: #1d4ed8;
            --accent-hover: #1e40af;
            --accent-soft: #eff6ff;
            --accent-text: #1e3a8a;
            --shadow: 0 4px 16px rgba(17, 24, 39, 0.05);
            --radius: 14px;
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #0f172a;
                --surface: #1e293b;
                --surface-muted: #0f172a;
                --text: #f1f5f9;
                --text-secondary: #cbd5e1;
                --text-muted: #94a3b8;
                --border: #334155;
                --accent: #60a5fa;
                --accent-hover: #93c5fd;
                --accent-soft: rgba(59, 130, 246, 0.14);
                --accent-text: #bfdbfe;
                --shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
            }
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
        }

        .container {
            width: 100%;
            max-width: 1040px;
            margin: 0 auto;
            padding: 2rem 1.25rem 3.5rem;
        }

        /* Hero Section */
        .hero {
            background-color: var(--surface);
            border: 1px solid var(--border);
            border-top: 4px solid var(--accent);
            border-radius: var(--radius);
            padding: 2.25rem 2rem;
            box-shadow: var(--shadow);
            margin-bottom: 1.75rem;
        }

        .hero-greeting {
            display: inline-block;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--accent);
            background-color: var(--accent-soft);
            padding: 0.3rem 0.75rem;
            border-radius: 999px;
            margin-bottom: 0.9rem;
        }

        .hero h1 {
            margin: 0 0 0.65rem;
            font-size: clamp(1.5rem, 3vw, 2.05rem);
            line-height: 1.25;
            letter-spacing: -0.02em;
        }

        .hero-subtitle {
            margin: 0 0 1.25rem;
            color: var(--text-secondary);
            font-size: 1.05rem;
        }

        .meta-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .pill {
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text-secondary);
            background-color: var(--surface-muted);
            border: 1px solid var(--border);
            padding: 0.35rem 0.8rem;
            border-radius: 999px;
        }

        /* Main Layout Grid */
        .grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
            align-items: start;
        }

        @media (min-width: 860px) {
            .grid {
                grid-template-columns: minmax(0, 1fr) minmax(0, 1.4fr);
            }
        }

        /* Cards */
        .card {
            background-color: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.75rem;
            box-shadow: var(--shadow);
        }

        .card-title {
            margin: 0 0 1.25rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--border);
            font-size: 1.2rem;
            font-weight: 700;
            letter-spacing: -0.01em;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .card-title::before {
            content: "";
            width: 4px;
            height: 1.15em;
            border-radius: 4px;
            background-color: var(--accent);
            flex-shrink: 0;
        }

        /* Biodata List */
        .data-list {
            margin: 0;
        }

        .data-row {
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--border);
        }

        .data-row:first-child {
            padding-top: 0;
        }

        .data-row:last-child {
            padding-bottom: 0;
            border-bottom: none;
        }

        .data-row dt {
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--text-muted);
            margin-bottom: 0.15rem;
        }

        .data-row dd {
            margin: 0;
            font-size: 0.96rem;
            font-weight: 500;
            color: var(--text);
            overflow-wrap: anywhere;
        }

        .inline-link {
            color: var(--accent);
            text-decoration: none;
        }

        .inline-link:hover {
            text-decoration: underline;
        }

        /* Program Studi Section */
        .prodi-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 0.85rem;
        }

        .prodi-name {
            margin: 0;
            font-size: 1.3rem;
            font-weight: 700;
        }

        .degree-badge {
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--accent-text);
            background-color: var(--accent-soft);
            padding: 0.3rem 0.7rem;
            border-radius: 8px;
        }

        .prodi-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem 1.25rem;
            font-size: 0.9rem;
            color: var(--text-secondary);
            margin-bottom: 1.25rem;
        }

        .section-block {
            margin-top: 1.3rem;
        }

        .section-label {
            margin: 0 0 0.45rem;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
        }

        .prodi-text {
            margin: 0;
            font-size: 0.96rem;
            color: var(--text-secondary);
        }

        .vision-box {
            margin: 0;
            padding: 0.9rem 1.1rem;
            border-left: 3px solid var(--accent);
            background-color: var(--accent-soft);
            border-radius: 0 10px 10px 0;
            font-size: 0.95rem;
            color: var(--text);
        }

        .tag-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .tag {
            font-size: 0.84rem;
            font-weight: 500;
            color: var(--text);
            background-color: var(--surface-muted);
            border: 1px solid var(--border);
            padding: 0.35rem 0.75rem;
            border-radius: 8px;
        }

        .link-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            margin-top: 0.25rem;
            padding: 0.55rem 1rem;
            border-radius: 8px;
            background-color: var(--accent);
            color: #ffffff;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: background-color 0.2s ease, transform 0.15s ease;
        }

        @media (prefers-color-scheme: dark) {
            .link-btn {
                color: #0f172a;
            }
        }

        .link-btn:hover {
            background-color: var(--accent-hover);
            transform: translateY(-1px);
        }

        .empty-state {
            margin: 0;
            padding: 1rem 1.15rem;
            border: 1px dashed var(--border);
            border-radius: 10px;
            background-color: var(--surface-muted);
            color: var(--text-muted);
            font-size: 0.94rem;
        }

        .empty-state code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.86rem;
            color: var(--text);
        }

        /* Footer */
        .site-footer {
            margin-top: 2rem;
            text-align: center;
            font-size: 0.86rem;
            color: var(--text-muted);
        }

        @media (max-width: 520px) {
            .container {
                padding: 1.25rem 1rem 2.5rem;
            }

            .hero,
            .card {
                padding: 1.35rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="hero">
            <span class="hero-greeting">Halo rek! Namaku Gede</span>
            <h1>Mahasiswa Jurusan {{ $prodi?->nama_prodi ?? 'Informatika' }} di UHN IGBS Denpasar</h1>
            <p class="hero-subtitle">Aku suka mengembangkan web dan belajar hal baru.</p>
            <div class="meta-pills">
                <span class="pill">Universitas Hindu Negeri I Gusti Bagus Sugriwa Denpasar</span>
                <span class="pill">{{ $prodi?->jenjang ?? 'S1' }} {{ $prodi?->nama_prodi ?? 'Informatika' }}</span>
                <span class="pill">{{ $prodi?->fakultas ?? 'Fakultas Sains dan Teknologi' }}</span>
            </div>
        </header>

        <main class="grid">
            <section class="card" aria-labelledby="heading-biodata">
                <h2 id="heading-biodata" class="card-title">Biodata Diri</h2>
                <dl class="data-list">
                    <div class="data-row">
                        <dt>NIM</dt>
                        <dd>{{ $nim }}</dd>
                    </div>
                    <div class="data-row">
                        <dt>Nama</dt>
                        <dd>{{ $nama }}</dd>
                    </div>
                    <div class="data-row">
                        <dt>Tempat / Tanggal Lahir</dt>
                        <dd>{{ $ttl }}</dd>
                    </div>
                    <div class="data-row">
                        <dt>Alamat</dt>
                        <dd>{{ $alamat }}</dd>
                    </div>
                    <div class="data-row">
                        <dt>Kontak</dt>
                        <dd><a class="inline-link" href="tel:{{ $kontakClean }}">{{ $kontak }}</a></dd>
                    </div>
                    <div class="data-row">
                        <dt>Email</dt>
                        <dd><a class="inline-link" href="mailto:{{ $email }}">{{ $email }}</a></dd>
                    </div>
                </dl>
            </section>

            <section class="card" aria-labelledby="heading-prodi">
                <h2 id="heading-prodi" class="card-title">
                    Profil {{ $prodi?->nama_prodi ?? 'Program Studi' }}
                </h2>

                @if ($prodi)
                    <div class="prodi-header">
                        <h3 class="prodi-name">{{ $prodi->jenjang }} {{ $prodi->nama_prodi }}</h3>
                        <span class="degree-badge">Gelar: {{ $prodi->gelar }}</span>
                    </div>

                    <div class="prodi-meta">
                        <span>{{ $prodi->fakultas }}</span>
                        @if (!empty($prodi->periode_akreditasi))
                            <span>Akreditasi: <strong>{{ $prodi->periode_akreditasi }}</strong></span>
                        @endif
                    </div>

                    @if (!empty($prodi->deskripsi))
                        <div class="section-block">
                            <h4 class="section-label">Deskripsi</h4>
                            <p class="prodi-text">{{ $prodi->deskripsi }}</p>
                        </div>
                    @endif

                    @if (!empty($prodi->visi))
                        <div class="section-block">
                            <h4 class="section-label">Visi</h4>
                            <blockquote class="vision-box">{{ $prodi->visi }}</blockquote>
                        </div>
                    @endif

                    @if (count($kompetensiList) > 0)
                        <div class="section-block">
                            <h4 class="section-label">Fokus Kompetensi</h4>
                            <ul class="tag-list">
                                @foreach ($kompetensiList as $item)
                                    <li class="tag">{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($websiteUrl)
                        <div class="section-block">
                            <h4 class="section-label">Situs Resmi</h4>
                            <a href="{{ $websiteUrl }}" target="_blank" rel="noopener noreferrer" class="link-btn">
                                {{ parse_url($websiteUrl, PHP_URL_HOST) ?? $websiteUrl }}
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    @endif
                @else
                    <p class="empty-state">
                        Data program studi belum dimuat dari database. Pastikan data sudah masuk melalui
                        <code>php artisan db:seed --class=ProdiSeeder</code> dan dikirim ke view ini.
                    </p>
                @endif
            </section>
        </main>

        <footer class="site-footer">
            &copy; {{ date('Y') }} {{ $nama }} &mdash; {{ $prodi?->fakultas ?? 'Fakultas Sains dan Teknologi' }}, UHN IGBS Denpasar
        </footer>
    </div>
</body>
</html>