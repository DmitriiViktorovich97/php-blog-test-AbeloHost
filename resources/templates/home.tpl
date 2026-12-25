<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{$pageTitle|escape}</title>
    <meta name="description" content="Блог AbeloHost — статьи, заметки и полезные материалы.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/css/app.css" rel="stylesheet">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <a class="brand" href="/" aria-label="На главную">Blog<span>.</span></a>
        </div>
    </header>

    <main class="container blog-content">
        {foreach $categories as $category}
            <section class="category-section" aria-labelledby="category-{$category.id}">
                <div class="section-heading">
                    <h2 id="category-{$category.id}">{$category.name|escape}</h2>
                    <a href="/category/{$category.slug|escape}" class="view-all">Все статьи <span aria-hidden="true">→</span></a>
                </div>

                <div class="row g-4">
                    {foreach $category.posts as $post}
                        <article class="col-12 col-md-6 col-lg-4">
                            <div class="post-card">
                                <a class="post-image-link" href="/post/{$post.slug|escape}">
                                    <img
                                        class="post-image"
                                        src="{$post.image|escape}"
                                        alt="{$post.imageAlt|escape}"
                                        loading="lazy"
                                    >
                                </a>
                                <div class="post-body">
                                    <div class="post-meta">{$post.date|escape}</div>
                                    <h3 class="post-title">
                                        <a href="/post/{$post.slug|escape}">{$post.title|escape}</a>
                                    </h3>
                                    <p class="post-excerpt">{$post.excerpt|escape}</p>
                                    <a class="read-more" href="/post/{$post.slug|escape}">Читать статью <span aria-hidden="true">→</span></a>
                                </div>
                            </div>
                        </article>
                    {/foreach}
                </div>
            </section>
        {/foreach}
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <a class="footer-brand" href="/">Blog<span>.</span></a>
            <p>© {$currentYear} AbeloHost. Все права защищены.</p>
            <a class="back-to-top" href="#">Наверх ↑</a>
        </div>
    </footer>
</body>
</html>
