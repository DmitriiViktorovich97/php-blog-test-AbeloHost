<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{$pageTitle|escape}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/css/app.css" rel="stylesheet">
</head>
<body class="bg-light">
    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <section class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <span class="badge text-bg-success mb-3">Окружение запущено</span>
                        <h1 class="h3 mb-3">Тестовый блог AbeloHost</h1>
                        <p class="text-secondary mb-4">
                            Проект работает на PHP, Smarty и MySQL. Это стартовая страница,
                            на её основе будет реализована функциональность блога.
                        </p>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item px-0">PHP: {$phpVersion|escape}</li>
                            <li class="list-group-item px-0">Smarty: {$smartyVersion|escape}</li>
                        </ul>
                    </div>
                </section>
            </div>
        </div>
    </main>
</body>
</html>
