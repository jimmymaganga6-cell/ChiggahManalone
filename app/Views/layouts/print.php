<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> — Invoice</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=Outfit:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body style="background:#e8e2d6;padding:24px;">
<div class="no-print" style="max-width:800px;margin:0 auto 12px;display:flex;gap:8px;">
    <button class="btn btn-ink" onclick="window.print()">Print / PDF</button>
    <a class="btn btn-ghost" href="javascript:history.back()">Back</a>
</div>
<?= $content ?>
</body>
</html>
