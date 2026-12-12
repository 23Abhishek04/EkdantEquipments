<?php
require_once __DIR__ . '/ecommerce-data.php';

$key = isset($_GET['category']) && is_string($_GET['category']) ? trim($_GET['category']) : '';
if ($key === '' || !isset($eeplCollections[$key])) {
    http_response_code(404);
    $pageTitle = 'Collection Not Found';
    require __DIR__ . '/header.php';
    ?>
    <main class="eepl-collection-error container">
        <h1>Collection not found</h1>
        <p>Please choose one of the available EEPL product collections.</p>
        <a class="eepl-primary-btn" href="/products.php">Browse all collections</a>
    </main>
    <?php
    require __DIR__ . '/footer.php';
    exit;
}

$c = $eeplCollections[$key];
$products = $c['products'] ?? [];
$pageTitle = $c['name'] . ' | EEPL';
require __DIR__ . '/header.php';

function eeplCollectionEscape($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<!-- Collection hero -->
<section class="eepl-category-hero">
    <div class="eepl-category-hero__inner">
        <nav class="eepl-category-breadcrumb" aria-label="Breadcrumb">
            <a href="/index.php">Home</a><span>›</span>
            <a href="/products.php">Products</a><span>›</span>
            <strong><?= eeplCollectionEscape($c['name']) ?></strong>
        </nav>
        <div class="eepl-category-hero__title">
            <span class="eepl-category-hero__icon"><i class="fa <?= eeplCollectionEscape($c['icon'] ?? 'fa-cubes') ?>" aria-hidden="true"></i></span>
            <div>
                <h1><?= eeplCollectionEscape($c['name']) ?></h1>
                <p><?= eeplCollectionEscape($c['description']) ?></p>
            </div>
        </div>
    </div>
</section>

<main class="eepl-category-page">
    <div class="eepl-category-layout">
        <aside class="eepl-category-sidebar" aria-label="Product collections">
            <div class="eepl-category-menu">
                <h2><i class="fa fa-layer-group" aria-hidden="true"></i> Product Collections</h2>
                <ul>
                    <?php foreach ($eeplCollectionOrder as $collectionKey):
                        if (!isset($eeplCollections[$collectionKey])) continue;
                        $collection = $eeplCollections[$collectionKey];
                    ?>
                    <li>
                        <a class="<?= $collectionKey === $key ? 'is-active' : '' ?>" href="<?= '/Products/' . [ 'environmental-solutions' => 'Environmental-Solutions', 'cleaning-equipments' => 'Cleaning-Equipments', 'bio-degradable-natural-cleaning-agents' => 'Bio-Degradable-Natural-Cleaning-Agents', 'lawn-garden-equipments' => 'Lawn-Garden-Equipments', 'construction-technology' => 'Construction-Technology' ][$collectionKey] . '/index.php' ?>" <?= $collectionKey === $key ? 'aria-current="page"' : '' ?>>
                            <i class="fa <?= eeplCollectionEscape($collection['icon'] ?? 'fa-cubes') ?>" aria-hidden="true"></i>
                            <span><?= eeplCollectionEscape($collection['name']) ?></span>
                            <i class="fa fa-angle-right eepl-category-menu__arrow" aria-hidden="true"></i>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <a class="eepl-category-brochure" href="/assets/images/pdf/EEPL-Env.pdf" download>
                <i class="fa fa-download" aria-hidden="true"></i> Download Brochure
            </a>

            <div class="eepl-category-help">
                <i class="fa fa-headset" aria-hidden="true"></i>
                <h3>Need Help Choosing?</h3>
                <p>Our experts are here to assist you.</p>
                <a href="/components/Contact.php">Contact Us Today <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        </aside>

        <section class="eepl-category-results" aria-labelledby="eepl-category-heading">
            <div class="eepl-category-heading-row">
                <div>
                    <h2 id="eepl-category-heading"><?= eeplCollectionEscape($c['name']) ?></h2>
                    <span class="eepl-category-heading-underline"></span>
                    <p>Explore our range of <?= eeplCollectionEscape(strtolower($c['name'])) ?>.</p>
                </div>
            </div>

            <div class="eepl-category-toolbar">
                <strong>Showing <span id="eepl-visible-count"><?= count($products) ?></span> Products</strong>
                <div class="eepl-category-controls">
                    <label class="eepl-category-sort">
                        <span class="sr-only">Sort products</span>
                        <select id="eepl-product-sort">
                            <option value="featured">Sort By: Featured</option>
                            <option value="name-asc">Name: A to Z</option>
                            <option value="name-desc">Name: Z to A</option>
                        </select>
                    </label>
                    <button class="eepl-view-toggle is-active" type="button" data-view="grid" aria-label="Grid view" aria-pressed="true"><i class="fa fa-th-large"></i></button>
                    <button class="eepl-view-toggle" type="button" data-view="list" aria-label="List view" aria-pressed="false"><i class="fa fa-list"></i></button>
                </div>
            </div>

            <?php if (!empty($products)): ?>
            <div class="eepl-category-product-grid" id="eepl-category-product-grid">
                <?php foreach ($products as $index => $product): ?>
                <article class="eepl-category-product-card" data-product-name="<?= eeplCollectionEscape($product['name']) ?>">
                    <a class="eepl-category-product-image" href="/product-detail.php?slug=<?= rawurlencode($product['slug']) ?>" aria-label="View <?= eeplCollectionEscape($product['name']) ?>">
                        <img src="<?= eeplCollectionEscape($product['image']) ?>" alt="<?= eeplCollectionEscape($product['name']) ?>" loading="lazy">
                    </a>
                    <button class="eepl-category-wishlist" type="button" data-wishlist data-slug="<?= eeplCollectionEscape($product['slug']) ?>" data-name="<?= eeplCollectionEscape($product['name']) ?>" data-image="<?= eeplCollectionEscape($product['image']) ?>" aria-label="Add <?= eeplCollectionEscape($product['name']) ?> to wishlist"><i class="fa fa-heart-o" aria-hidden="true"></i></button>
                    <?php if ($index === 0 && $key === 'environmental-solutions'): ?><span class="eepl-category-bestseller">Featured</span><?php endif; ?>
                    <div class="eepl-category-product-info">
                        <h3><?= eeplCollectionEscape($product['name']) ?></h3>
                        <p><?= eeplCollectionEscape($product['description']) ?></p>
                        <div class="eepl-category-product-actions">
                            <a class="eepl-category-view-btn" href="/product-detail.php?slug=<?= rawurlencode($product['slug']) ?>">View Details <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
                            <button class="eepl-category-cart-btn" type="button" data-add-cart data-slug="<?= eeplCollectionEscape($product['slug']) ?>" data-name="<?= eeplCollectionEscape($product['name']) ?>" data-image="<?= eeplCollectionEscape($product['image']) ?>" data-description="<?= eeplCollectionEscape($product['description']) ?>"><i class="fa fa-shopping-cart" aria-hidden="true"></i> Add to Cart</button>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            <p class="eepl-category-no-results" id="eepl-category-no-results" hidden>No products match your search.</p>
            <?php else: ?>
                <p class="eepl-category-no-results">Products for this collection will be added soon.</p>
            <?php endif; ?>
        </section>
    </div>

    <section class="eepl-category-benefits" aria-label="EEPL customer benefits">
        <div><i class="fa fa-truck" aria-hidden="true"></i><span><b>Free Delivery</b><small>Across India*</small></span></div>
        <div><i class="fa fa-shield-alt" aria-hidden="true"></i><span><b>1 Year Warranty</b><small>On Major Parts*</small></span></div>
        <div><i class="fa fa-refresh" aria-hidden="true"></i><span><b>Easy Returns</b><small>Terms Apply</small></span></div>
        <div><i class="fa fa-headset" aria-hidden="true"></i><span><b>Expert Support</b><small>Technical Assistance</small></span></div>
    </section>
    <p class="eepl-category-disclaimer">*Delivery, warranty and return terms are subject to product and order confirmation by EEPL.</p>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const grid = document.getElementById('eepl-category-product-grid');
    if (!grid) return;
    const sort = document.getElementById('eepl-product-sort');
    const count = document.getElementById('eepl-visible-count');
    const noResults = document.getElementById('eepl-category-no-results');

    if (sort) sort.addEventListener('change', function () {
        const cards = Array.from(grid.querySelectorAll('.eepl-category-product-card'));
        if (this.value === 'name-asc') cards.sort((a, b) => a.dataset.productName.localeCompare(b.dataset.productName));
        if (this.value === 'name-desc') cards.sort((a, b) => b.dataset.productName.localeCompare(a.dataset.productName));
        if (this.value === 'featured') cards.sort((a, b) => Number(a.dataset.originalIndex || 0) - Number(b.dataset.originalIndex || 0));
        cards.forEach((card, index) => { card.dataset.originalIndex = index; grid.appendChild(card); });
    });

    grid.querySelectorAll('.eepl-category-product-card').forEach((card, index) => card.dataset.originalIndex = index);

    document.querySelectorAll('.eepl-view-toggle').forEach(button => button.addEventListener('click', function () {
        document.querySelectorAll('.eepl-view-toggle').forEach(item => {
            const active = item === button;
            item.classList.toggle('is-active', active);
            item.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
        grid.classList.toggle('is-list-view', button.dataset.view === 'list');
    }));
});
</script>

<?php require __DIR__ . '/footer.php'; ?>
