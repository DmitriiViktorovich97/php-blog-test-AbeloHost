{include file="partials/header.tpl"}
<section class="page-heading">
    <a class="breadcrumb-link" href="/">← На главную</a>
    <h1>{$category->name|escape}</h1>
    <p>{$category->description|escape}</p>
</section>
<div class="listing-toolbar">
    <span>Статей: {$pagination.total}</span>
    <form method="get" class="sort-form">
        <label for="sort">Сортировка:</label>
        <select id="sort" name="sort">
            <option value="date" {if $sort === 'date'}selected{/if}>Сначала новые</option>
            <option value="views" {if $sort === 'views'}selected{/if}>По просмотрам</option>
        </select>
        <button type="submit" class="btn btn-sm btn-outline-secondary">Применить</button>
    </form>
</div>
<div class="row g-4">
    {foreach $articles as $article}
        {include file="partials/article-card.tpl" article=$article}
    {/foreach}
</div>
{if !$articles}
    <p class="empty-state">В этой категории пока нет статей.</p>
{/if}
{if $pagination.pages > 1}
<nav class="pagination-wrap" aria-label="Страницы">
    {if $pagination.currentPage > 1}
        <a class="page-link" href="?sort={$sort|escape}&page={$pagination.currentPage - 1}">← Назад</a>
    {/if}
    {for $number=1 to $pagination.pages}
        <a class="page-link {if $number === $pagination.currentPage}active{/if}" href="?sort={$sort|escape}&page={$number}">{$number}</a>
    {/for}
    {if $pagination.currentPage < $pagination.pages}
        <a class="page-link" href="?sort={$sort|escape}&page={$pagination.currentPage + 1}">Вперёд →</a>
    {/if}
</nav>
{/if}
{include file="partials/footer.tpl"}
