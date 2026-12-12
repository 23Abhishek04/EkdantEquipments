
<?php
// Load product collection data
require_once __DIR__ . '/../ecommerce-data.php';

// Load website header
require_once __DIR__ . '/../header.php';

// Safely retrieve search query
$q = isset($_GET['q']) && is_string($_GET['q'])
    ? trim($_GET['q'])
    : '';

// HTML escaping helper
function eeplEscape($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Filter collections based on search query
$visibleCollections = [];

foreach ($eeplCollectionOrder as $key) {

    if (!isset($eeplCollections[$key])) {
        continue;
    }

    $c = $eeplCollections[$key];

    $collectionName = $c['name'] ?? '';
    $collectionDescription = $c['description'] ?? '';
    $products = $c['products'] ?? [];

    $matches = ($q === '');

    if (!$matches) {
        $matches =
            stripos($collectionName, $q) !== false ||
            stripos($collectionDescription, $q) !== false;

        if (!$matches) {
            foreach ($products as $product) {
                if (
                    isset($product['name']) &&
                    stripos($product['name'], $q) !== false
                ) {
                    $matches = true;
                    break;
                }
            }
        }
    }

    if ($matches) {
        $visibleCollections[$key] = $c;
    }
}
?>

<!-- Products Hero Section -->
<section class="eepl-products-hero">
    <div class="eepl-products-hero__inner">

        <div class="eepl-crumb">
            <a href="index.php">Home</a>
            <span>›</span>
            <strong>Products</strong>
        </div>

        <div class="eepl-products-hero__copy">

            <span
                class="eepl-products-hero__slash"
                aria-hidden="true">
            </span>

            <div>
                <h1>Products</h1>

                <p>
                    A comprehensive range of environmental and industrial solutions
                    <br class="desktop-only">
                    designed for cleaner, safer and more efficient operations.
                </p>
            </div>

        </div>
    </div>
</section>


<!-- Product Collections Section -->
<section class="eepl-products-collections">

    <div class="eepl-products-container">

        <!-- Section Heading -->
        <header class="eepl-section-title eepl-products-title">

            <div class="eyebrow">
                <span></span>
                Our Products
                <span></span>
            </div>

            <h2>Our Product Collections</h2>

            <i aria-hidden="true"></i>

        </header>


        <!-- Collection Grid -->
        <div class="eepl-collection-grid" data-product-search>

            <?php if (!empty($visibleCollections)): ?>

                <?php foreach ($visibleCollections as $key => $c): ?>

                    <?php
                    $collectionFolders = [
                        'environmental-solutions' => 'Environmental-Solutions',
                        'cleaning-equipments' => 'Cleaning-Equipments',
                        'bio-degradable-natural-cleaning-agents' => 'Bio-Degradable-Natural-Cleaning-Agents',
                        'lawn-garden-equipments' => 'Lawn-Garden-Equipments',
                        'construction-technology' => 'Construction-Technology',
                    ];
                    $collectionFolder = $collectionFolders[$key] ?? '';
                    $collectionUrl = $collectionFolder !== ''
                        ? 'Products/' . $collectionFolder . '/index.php'
                        : 'collection.php?category=' . urlencode($key);
                    ?>

                    <article class="eepl-collection-card">

                        <!-- Collection Image -->
                        <a
                            class="eepl-collection-image"
                            href="<?= eeplEscape($collectionUrl) ?>"
                            aria-label="View <?= eeplEscape($c['name'] ?? 'Collection') ?>"
                        >

                            <img
                                src="<?= eeplEscape($c['image'] ?? '') ?>"
                                alt="<?= eeplEscape($c['name'] ?? '') ?>"
                                loading="lazy"
                            >

                        </a>


                        <!-- Collection Information -->
                        <div class="eepl-collection-body">

                            <div class="eepl-collection-heading">

                                <span class="eepl-collection-icon">

                                    <i
                                        class="fa <?= eeplEscape($c['icon'] ?? 'fa-leaf') ?>"
                                        aria-hidden="true">
                                    </i>

                                </span>

                                <h3>
                                    <?= eeplEscape($c['name'] ?? '') ?>
                                </h3>

                            </div>


                            <p>
                                <?= eeplEscape($c['description'] ?? '') ?>
                            </p>


                            <!-- View Collection Button -->
                            <a
                                class="eepl-outline-btn"
                                href="<?= eeplEscape($collectionUrl) ?>"
                            >

                                View Collection

                                <i
                                    class="fa fa-arrow-right"
                                    aria-hidden="true">
                                </i>

                            </a>

                        </div>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <!-- No Results -->
                <div class="eepl-no-collections">

                    <i class="fa fa-search" aria-hidden="true"></i>

                    <h3>No Products Found</h3>

                    <p>
                        No collections or products matched
                        "<?= eeplEscape($q) ?>".
                    </p>

                    <a href="products.php" class="eepl-outline-btn">
                        View All Collections
                    </a>

                </div>

            <?php endif; ?>

        </div>


        <!-- Benefits Section -->
        <div class="eepl-benefits eepl-products-benefits">

            <div>
                <i class="fa fa-truck" aria-hidden="true"></i>
                <b>Wide Product Range</b>
                <span>For Multiple Industries</span>
            </div>


            <div>
                <i class="fa fa-shield-alt" aria-hidden="true"></i>
                <b>Reliable &amp; Durable</b>
                <span>Industrial Grade Quality</span>
            </div>


            <div>
                <i class="fa fa-leaf" aria-hidden="true"></i>
                <b>Sustainable Solutions</b>
                <span>Eco-Friendly &amp; Efficient</span>
            </div>


            <div>
                <i class="fa fa-headset" aria-hidden="true"></i>
                <b>Expert Support</b>
                <span>Before &amp; After Purchase</span>
            </div>

        </div>

    </div>

</section>


<?php
// Load website footer
require_once __DIR__ . '/../footer.php';
?>
