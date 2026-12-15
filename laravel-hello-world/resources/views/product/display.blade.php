<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Product — Laravel TM13</title>
    <style>
        body {
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: #f8fafc;
            color: #0f172a;
            display: grid;
            place-items: center;
            min-height: 100vh;
        }
        .box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 28px 32px;
            max-width: 480px;
            text-align: center;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        }
        h1 { margin: 0 0 8px; color: #0284c7; }
        p { margin: 0 0 18px; color: #475569; font-size: 14px; }
        a {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 6px;
            background: #0f172a;
            color: #ffffff;
            text-decoration: none;
            font-size: 14px;
        }
        a:hover { background: #334155; }
    </style>
</head>
<body>
    <main class="box">
        <h1>View display product siap</h1>
        <p>Contoh MVC <code>Laravel-ppt.pptx</code> Slide 31 melalui <code>ProductController::display()</code> &rarr; <code>resources/views/product/display.blade.php</code>.</p>
        <a href="{{ route('home') }}">&larr; Kembali ke Beranda</a>
    </main>
</body>
</html>
