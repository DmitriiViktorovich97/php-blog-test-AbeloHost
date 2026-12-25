{include file="partials/header.tpl"}
{foreach $categories as $category}
    <section class="category-section" aria-labelledby="category-{$category.id}">
        <div class="section-heading">
            <div>
                <h2 id="category-{$category.id}">{$category.name|escape}</h2>
                <p class="category-description">{$category.description|escape}</p>
            </div>
            <a href="/category/{$category.slug|escape}" class="view-all">Все статьи <span aria-hidden="true">→</span></a>
        </div>
        <div class="row g-4">
            {foreach $category.articles as $article}
                {include file="partials/article-card.tpl" article=$article}
            {/foreach}
        </div>
    </section>
{/foreach}
{if !$categories}
    <p class="empty-state">Пока нет опубликованных статей.</p>
{/if}
{include file="partials/footer.tpl"}
