<article class="col-12 col-md-6 col-lg-4">
    <div class="post-card">
        <a class="post-image-link" href="/article/{$article->slug|escape}">
            <img class="post-image" src="{$article->image|escape}" alt="{$article->title|escape}" loading="lazy">
        </a>
        <div class="post-body">
            <div class="post-meta">{$article->published_at|date_format:"%d.%m.%Y"} · {$article->views|default:0} просмотров</div>
            <h3 class="post-title"><a href="/article/{$article->slug|escape}">{$article->title|escape}</a></h3>
            <p class="post-excerpt">{$article->description|escape}</p>
            <a class="read-more" href="/article/{$article->slug|escape}">Читать статью <span aria-hidden="true">→</span></a>
        </div>
    </div>
</article>
