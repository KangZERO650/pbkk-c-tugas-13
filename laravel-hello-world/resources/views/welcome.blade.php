<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hello World Laravel — PBKK C TM13</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: #f8fafc;
            color: #0f172a;
            line-height: 1.5;
        }
        .container {
            max-width: 820px;
            margin: 48px auto;
            padding: 0 20px;
        }
        .header {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-left: 5px solid #ef4444;
            border-radius: 10px;
            padding: 24px 28px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
        }
        .badge {
            display: inline-block;
            font-size: 12px;
            font-weight: 600;
            background: #fee2e2;
            color: #b91c1c;
            padding: 3px 10px;
            border-radius: 999px;
            margin-bottom: 10px;
        }
        h1 { margin: 0 0 6px; font-size: 28px; }
        .meta { margin: 0; color: #475569; font-size: 14px; }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 16px;
        }
        .card {
            display: block;
            text-decoration: none;
            color: inherit;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 18px 20px;
            transition: border-color 0.15s ease, transform 0.15s ease;
        }
        .card:hover {
            border-color: #ef4444;
            transform: translateY(-2px);
        }
        .route-path {
            font-family: ui-monospace, SFMono-Regular, Consolas, monospace;
            font-weight: 700;
            font-size: 16px;
            color: #dc2626;
            margin-bottom: 6px;
        }
        .card-title { font-weight: 600; font-size: 15px; margin-bottom: 4px; }
        .card-desc { font-size: 13px; color: #64748b; margin: 0; }
        footer {
            margin-top: 28px;
            text-align: center;
            font-size: 13px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <main class="container">
        <section class="header">
            <span class="badge">PBKK C 2026 &bull; Pertemuan 13</span>
            <h1>Hello World Laravel</h1>
            <p class="meta">
                Aminudin Wijaya (NRP 5025241242) &mdash;
                Laravel v{{ app()->version() }} &bull; PHP v{{ PHP_VERSION }}
            </p>
        </section>

        <section class="grid">
            <a class="card" href="{{ route('helo') }}">
                <div class="route-path">GET /helo</div>
                <div class="card-title">Hello World (Closure)</div>
                <p class="card-desc">Laravel-ppt.pptx Slide 10 &mdash; rute closure langsung mengembalikan "Hello World".</p>
            </a>

            <a class="card" href="{{ route('hello') }}">
                <div class="route-path">GET /hello</div>
                <div class="card-title">Hello World (Controller)</div>
                <p class="card-desc">Laravel-ppt.pptx Slide 11 &mdash; WelcomeController::beriSalam().</p>
            </a>

            <a class="card" href="{{ route('halo') }}">
                <div class="route-path">GET /halo</div>
                <div class="card-title">Halo, bro (Closure)</div>
                <p class="card-desc">Tutorial id-laravel Step 1 &mdash; rute closure mengembalikan "Halo, bro".</p>
            </a>

            <a class="card" href="{{ route('halo.juga') }}">
                <div class="route-path">GET /halo-juga</div>
                <div class="card-title">Halo Juga (Controller + Blade)</div>
                <p class="card-desc">Tutorial id-laravel Steps 2&ndash;3 &mdash; SiteController::haloJuga() &rarr; site.halo_juga.</p>
            </a>

            <a class="card" href="{{ route('products.display') }}">
                <div class="route-path">GET /products</div>
                <div class="card-title">Display Product (MVC PPT)</div>
                <p class="card-desc">Laravel-ppt.pptx Slide 31 &mdash; ProductController::display() &rarr; product.display.</p>
            </a>
        </section>

        <footer>
            Dijalankan dalam Docker (<code>php:8.3-apache</code> + <code>php artisan serve</code>) tanpa database.
        </footer>
    </main>
</body>
</html>
