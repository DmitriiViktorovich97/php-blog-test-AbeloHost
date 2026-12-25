{include file="partials/header.tpl"}
<article class="article-page">
    <a class="breadcrumb-link" href="/">← На главную</a>
    <div class="article-meta">{$article->published_at|date_format:"%d.%m.%Y"} · {$article->views} просмотров</div>
    <h1>{$article->title|escape}</h1>
    <p class="article-lead">{$article->description|escape}</p>
    <img class="article-cover" src="{$article->image|escape}" alt="{$article->title|escape}">
    <div class="article-categories">
        {foreach $categories as $category}
            <a href="/category/{$category->slug|escape}">{$category->name|escape}</a>
        {/foreach}
    </div>
    <div class="article-content">{$article->content|escape|nl2br}</div>
</article>
{if $relatedArticles}
<section class="related-section">
    <div class="section-heading"><h2>Похожие статьи</h2></div>
    <div class="row g-4">
        {foreach $relatedArticles as $article}
            {include file="partials/article-card.tpl" article=$article}
        {/foreach}
    </div>
</section>
{/if}
{include file="partials/footer.tpl"}
