<?php

declare(strict_types=1);

header('Content-Type: text/html; charset=UTF-8');

?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Apache + PHP siap</title>
    <style>
        :root { color-scheme: light dark; font-family: system-ui, sans-serif; }
        body { max-width: 42rem; margin: 12vh auto; padding: 0 1.25rem; line-height: 1.6; }
        main { border: 1px solid #8885; border-radius: 1rem; padding: 1.5rem 2rem; }
        code { background: #8882; border-radius: .25rem; padding: .1rem .35rem; }
    </style>
</head>
<body>
<main>
    <h1>Apache + PHP berjalan</h1>
    <p>Container siap menerima trafik HTTP pada port <code>80</code>.</p>
    <p>Ganti <code>src/index.php</code> dengan aplikasi Anda, lalu push perubahan ke GitHub.</p>
</main>
</body>
</html>
