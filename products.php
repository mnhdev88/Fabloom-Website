<?php
/**
 * products.php — Fabloom Product Catalogue
 * Sidebar filter (category, price range, sort) + 3-column grid + pagination
 */

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/product-card.php';

// ── Constants ──────────────────────────────────────────────────────────────
const PER_PAGE = 12;

// ── Sanitise GET params ────────────────────────────────────────────────────
$cat_slug   = trim($_GET['cat']       ?? '');
$min_price  = isset($_GET['min_price']) && is_numeric($_GET['min_price']) ? (float)$_GET['min_price'] : '';
$max_price  = isset($_GET['max_price']) && is_numeric($_GET['max_price']) ? (float)$_GET['max_price'] : '';
$sort       = $_GET['sort'] ?? 'newest';
$page       = max(1, (int)($_GET['page'] ?? 1));

$allowed_sorts = ['newest', 'price_asc', 'price_desc', 'name_asc'];
if (!in_array($sort, $allowed_sorts, true)) {
    $sort = 'newest';
}

// ── Load categories for sidebar ────────────────────────────────────────────
$categories = db()
    ->query('SELECT id, name, slug FROM categories ORDER BY name ASC')
    ->fetchAll();

// ── Resolve active category ────────────────────────────────────────────────
$active_cat = null;
if ($cat_slug !== '') {
    foreach ($categories as $c) {
        if ($c['slug'] === $cat_slug) {
            $active_cat = $c;
            break;
        }
    }
    // If slug doesn't match any category, clear it
    if ($active_cat === null) {
        $cat_slug = '';
    }
}

// Linen and silk categories have their own collection pages now
// (/linen, /bhagalpur-silk/tussar-silk-fabric, ...). Their old ?cat= views are
// in search indexes and external links, so they move permanently.
if ($active_cat !== null) {
    $_dest = category_url($cat_slug);
    if (!str_contains($_dest, '/products?cat=')) {
        header('Location: ' . $_dest, true, 301);
        exit;
    }
}

// ── Build WHERE clause + bindings ──────────────────────────────────────────
$where    = ["p.status = 'active'"];
$bindings = [];

if ($active_cat !== null) {
    $where[]    = 'p.category_id = :cat_id';
    $bindings[':cat_id'] = (int)$active_cat['id'];
}

if ($min_price !== '') {
    $where[]    = 'COALESCE(NULLIF(p.sale_price, 0), p.price) >= :min_price';
    $bindings[':min_price'] = $min_price;
}

if ($max_price !== '') {
    $where[]    = 'COALESCE(NULLIF(p.sale_price, 0), p.price) <= :max_price';
    $bindings[':max_price'] = $max_price;
}

$where_sql = 'WHERE ' . implode(' AND ', $where);

// ── Sort clause ────────────────────────────────────────────────────────────
$order_sql = match ($sort) {
    'price_asc'  => 'ORDER BY COALESCE(NULLIF(p.sale_price, 0), p.price) ASC',
    'price_desc' => 'ORDER BY COALESCE(NULLIF(p.sale_price, 0), p.price) DESC',
    'name_asc'   => 'ORDER BY p.name ASC',
    default      => 'ORDER BY p.created_at DESC',
};

// ── Count total matching products ──────────────────────────────────────────
$count_sql  = "SELECT COUNT(*) FROM products p $where_sql";
$count_stmt = db()->prepare($count_sql);
$count_stmt->execute($bindings);
$total_products = (int)$count_stmt->fetchColumn();

// ── Pagination ─────────────────────────────────────────────────────────────
$pag    = paginate($total_products, PER_PAGE, $page);
$offset = $pag['offset'];

// ── Fetch products for current page ───────────────────────────────────────
$products_sql = "
    SELECT p.id, p.name, p.slug, p.price, p.sale_price, p.image,
           p.short_desc, p.stock, p.is_featured,
           c.name AS category_name, c.slug AS category_slug
    FROM products p
    LEFT JOIN categories c ON c.id = p.category_id
    $where_sql
    $order_sql
    LIMIT :limit OFFSET :offset
";

$prod_stmt = db()->prepare($products_sql);
foreach ($bindings as $key => $val) {
    $prod_stmt->bindValue($key, $val);
}
$prod_stmt->bindValue(':limit',  PER_PAGE, PDO::PARAM_INT);
$prod_stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
$prod_stmt->execute();
$products = $prod_stmt->fetchAll();

// ── Build pagination URL helper ────────────────────────────────────────────
function products_url(array $params = []): string {
    $defaults = [
        'cat'       => $_GET['cat']       ?? '',
        'min_price' => $_GET['min_price'] ?? '',
        'max_price' => $_GET['max_price'] ?? '',
        'sort'      => $_GET['sort']      ?? '',
        'page'      => '',
    ];
    $merged = array_merge($defaults, $params);
    $qs     = array_filter($merged, fn($v) => $v !== '');
    return SITE_URL . '/products' . ($qs ? '?' . http_build_query($qs) : '');
}

// ── Page meta ──────────────────────────────────────────────────────────────
$hero_title = $active_cat ? h($active_cat['name']) : 'Our Products';
// header.php escapes $page_title itself, so the raw name goes in here — h()
// twice turns an "&" in a category name into "&amp;amp;".
$page_title = ($active_cat ? $active_cat['name'] . ' — ' : '') . 'Products | Fabloom';
$page_desc  = $active_cat
    ? $active_cat['name'] . ' fabric direct from our Bhagalpur mill — woven, dyed and finished in house, supplied by the metre to designers, boutiques and exporters.'
    : 'Explore our premium collection of silk, linen and handwoven fabrics from Bhagalpur, Bihar.';

// header.php strips the query string when it builds a canonical, which is right
// for sort/page/price permutations but wrong for ?cat=: all six category views
// were pointing at /products, telling Google to drop the very URLs listed in
// sitemap.xml. A valid category self-canonicalises; everything else does not.
$_canon = $active_cat !== null
    ? SITE_URL . '/products?cat=' . rawurlencode($active_cat['slug'])
    : SITE_URL . '/products';
if ($active_cat !== null) {
    $page_canonical = $_canon;
}
// Sorted, paged and price-filtered views keep the canonical above: they are
// duplicates of the category (or of /products) and consolidate into it. No
// noindex here — noindex plus a canonical pointing elsewhere are contradictory
// instructions, and robots.txt already keeps crawlers off those permutations.

// ── Structured data ────────────────────────────────────────────────────────
// The catalogue and the six category views were the only page types on the
// site emitting no structured data at all: no breadcrumb trail, and nothing
// telling a crawler that the page is a list of specific, priced products.
require_once __DIR__ . '/includes/faq.php';

$_crumbs = [['name' => 'Home', 'item' => SITE_URL . '/'], ['name' => 'Products', 'item' => SITE_URL . '/products']];
if ($active_cat !== null) {
    $_crumbs[] = ['name' => $active_cat['name'], 'item' => $_canon];
}

// ItemList carries the products actually rendered on this page, in the order
// they appear, each with its price — enough for an answer engine to name and
// cost a product without fetching every product page.
$_list = [];
foreach ($products as $i => $_p) {
    $_eff = ($_p['sale_price'] !== null && $_p['sale_price'] > 0) ? $_p['sale_price'] : $_p['price'];
    $_list[] = [
        '@type'    => 'ListItem',
        'position' => $i + 1,
        'item'     => [
            '@type'  => 'Product',
            'name'   => $_p['name'],
            'url'    => SITE_URL . '/product/' . rawurlencode((string)$_p['slug']),
            'image'  => SITE_URL . '/assets/images/' . ltrim((string)$_p['image'], '/'),
            'offers' => [
                '@type'         => 'Offer',
                'price'         => number_format((float)$_eff, 2, '.', ''),
                'priceCurrency' => 'INR',
                'availability'  => 'https://schema.org/InStock',
            ],
        ],
    ];
}

$_faqs = $active_cat !== null
    ? array_merge(faq_for_category((string)$active_cat['slug']), array_slice(faq_general(), 0, 5))
    : faq_general();

$page_schema = json_encode([
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type'       => 'CollectionPage',
            '@id'         => $_canon,
            'name'        => $active_cat ? $active_cat['name'] . ' Fabric' : 'Fabric Products',
            'url'         => $_canon,
            'description' => $page_desc,
            'isPartOf'    => ['@type' => 'WebSite', '@id' => SITE_URL . '/#website'],
            'about'       => ['@type' => 'Organization', '@id' => SITE_URL . '/#organization'],
            'mainEntity'  => [
                '@type'           => 'ItemList',
                'numberOfItems'   => count($_list),
                'itemListOrder'   => 'https://schema.org/ItemListOrderAscending',
                'itemListElement' => $_list,
            ],
        ],
        [
            '@type'           => 'BreadcrumbList',
            'itemListElement' => array_map(
                static fn(int $i, array $c): array => [
                    '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c['name'], 'item' => $c['item'],
                ],
                array_keys($_crumbs),
                $_crumbs
            ),
        ],
        faq_schema_node($_faqs, $_canon),
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

require_once __DIR__ . '/includes/header.php';
?>

<!-- ═══════════════════════════════════════════════════════════════════
     PAGE HERO
════════════════════════════════════════════════════════════════════ -->
<section class="page-hero page-hero--products" aria-label="Products catalogue header">
  <div class="page-hero__overlay" aria-hidden="true"></div>
  <div class="container">
    <div class="page-hero__content">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <ol class="breadcrumb__list">
          <li class="breadcrumb__item"><a href="<?= SITE_URL ?>/">Home</a></li>
          <li class="breadcrumb__sep" aria-hidden="true">/</li>
          <?php if ($active_cat): ?>
            <li class="breadcrumb__item"><a href="<?= SITE_URL ?>/products">Products</a></li>
            <li class="breadcrumb__sep" aria-hidden="true">/</li>
            <li class="breadcrumb__item breadcrumb__item--active" aria-current="page"><?= h($active_cat['name']) ?></li>
          <?php else: ?>
            <li class="breadcrumb__item breadcrumb__item--active" aria-current="page">Products</li>
          <?php endif; ?>
        </ol>
      </nav>
      <h1 class="page-hero__title"><?= $hero_title ?></h1>
      <p class="page-hero__subtitle">
        <?php if ($active_cat): ?>
          Browse our <?= h($active_cat['name']) ?> collection — premium fabrics crafted in Bhagalpur.
        <?php else: ?>
          Discover premium silk, linen &amp; handwoven fabrics from the looms of Bhagalpur, Bihar.
        <?php endif; ?>
      </p>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════════
     SHOP LAYOUT
════════════════════════════════════════════════════════════════════ -->
<section class="section section--shop" aria-label="Product catalogue">
  <div class="container">
    <div class="shop-layout">

      <!-- ── SIDEBAR ─────────────────────────────────────────────── -->
      <aside class="shop-sidebar" aria-label="Filter products">

        <!-- Mobile: toggle button -->
        <button class="sidebar-toggle" id="sidebarToggle" aria-expanded="false" aria-controls="shopFilters">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="18" x2="20" y2="18"/></svg>
          Filters
          <span class="sidebar-toggle__arrow" aria-hidden="true"></span>
        </button>

        <div class="sidebar-body" id="shopFilters">
          <form class="filter-form" method="GET" action="<?= SITE_URL ?>/products" id="filterForm" aria-label="Filter and sort products">

            <!-- ── Category ───────────────────── -->
            <div class="filter-section">
              <h3 class="filter-section__title">Category</h3>
              <ul class="filter-category-list" role="list">
                <li>
                  <a href="<?= products_url(['cat' => '', 'page' => '']) ?>"
                     class="filter-cat-link <?= $cat_slug === '' ? 'filter-cat-link--active' : '' ?>"
                     aria-current="<?= $cat_slug === '' ? 'true' : 'false' ?>">
                    All Products
                  </a>
                </li>
                <?php foreach (catalogue_hubs() as $_hk => $_hub): ?>
                  <li>
                    <a href="<?= h(hub_url($_hk)) ?>" class="filter-cat-link"><?= h($_hub['name']) ?></a>
                    <ul class="filter-subcat-list" role="list">
                      <?php foreach (catalogue_live_pages($_hk) as $_ps => $_pg): ?>
                        <li><a href="<?= h(collection_url($_ps)) ?>" class="filter-cat-link filter-cat-link--sub"><?= h($_pg['name']) ?></a></li>
                      <?php endforeach; ?>
                    </ul>
                  </li>
                <?php endforeach; ?>
                <?php foreach ($categories as $cat):
                  // Linen and silk categories are listed above, under their collection.
                  if (catalogue_hub_for_db_slug($cat['slug']) !== null || catalogue_page($cat['slug']) !== null) continue;
                ?>
                  <li>
                    <a href="<?= products_url(['cat' => h($cat['slug']), 'page' => '']) ?>"
                       class="filter-cat-link <?= $cat_slug === $cat['slug'] ? 'filter-cat-link--active' : '' ?>"
                       aria-current="<?= $cat_slug === $cat['slug'] ? 'true' : 'false' ?>">
                      <?= h($cat['name']) ?>
                    </a>
                  </li>
                <?php endforeach; ?>
              </ul>
              <?php if ($cat_slug !== ''): ?>
                <input type="hidden" name="cat" value="<?= h($cat_slug) ?>">
              <?php endif; ?>
            </div>

            <!-- ── Price Range ────────────────── -->
            <div class="filter-section">
              <h3 class="filter-section__title">Price Range</h3>
              <div class="filter-price-inputs">
                <div class="filter-price-field">
                  <label for="min_price" class="filter-label">Min (<?= CURRENCY ?>)</label>
                  <input
                    type="number"
                    id="min_price"
                    name="min_price"
                    class="filter-input"
                    min="0"
                    step="1"
                    placeholder="0"
                    value="<?= $min_price !== '' ? h((string)$min_price) : '' ?>"
                  >
                </div>
                <span class="filter-price-sep" aria-hidden="true">—</span>
                <div class="filter-price-field">
                  <label for="max_price" class="filter-label">Max (<?= CURRENCY ?>)</label>
                  <input
                    type="number"
                    id="max_price"
                    name="max_price"
                    class="filter-input"
                    min="0"
                    step="1"
                    placeholder="Any"
                    value="<?= $max_price !== '' ? h((string)$max_price) : '' ?>"
                  >
                </div>
              </div>
            </div>

            <!-- ── Sort ───────────────────────── -->
            <div class="filter-section">
              <h3 class="filter-section__title">Sort By</h3>
              <select name="sort" id="sortSelect" class="filter-select" aria-label="Sort products by">
                <option value="newest"     <?= $sort === 'newest'     ? 'selected' : '' ?>>Newest First</option>
                <option value="price_asc"  <?= $sort === 'price_asc'  ? 'selected' : '' ?>>Price: Low to High</option>
                <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                <option value="name_asc"   <?= $sort === 'name_asc'   ? 'selected' : '' ?>>Name: A–Z</option>
              </select>
            </div>

            <!-- ── Buttons ────────────────────── -->
            <div class="filter-actions">
              <button type="submit" class="btn btn-primary filter-submit">Apply Filters</button>
              <a href="<?= SITE_URL ?>/products" class="btn btn-outline filter-reset">Clear All</a>
            </div>

          </form>
        </div><!-- /.sidebar-body -->
      </aside><!-- /.shop-sidebar -->

      <!-- ── MAIN CONTENT ────────────────────────────────────────── -->
      <div class="shop-main">

        <!-- Results bar -->
        <div class="shop-results-bar" role="status" aria-live="polite">
          <p class="shop-results-count">
            <?php if ($total_products === 0): ?>
              No products found
            <?php elseif ($total_products === 1): ?>
              1 product found
            <?php else: ?>
              <?= number_format($total_products) ?> products found
              <?php if ($pag['total_pages'] > 1): ?>
                &nbsp;&mdash;&nbsp; Page <?= $page ?> of <?= $pag['total_pages'] ?>
              <?php endif; ?>
            <?php endif; ?>
          </p>

          <!-- Inline sort (mirrors sidebar — updates form & submits) -->
          <div class="shop-sort-inline">
            <label for="sortInline" class="sr-only">Sort by</label>
            <select id="sortInline" class="filter-select filter-select--inline" aria-label="Sort products">
              <option value="newest"     <?= $sort === 'newest'     ? 'selected' : '' ?>>Newest</option>
              <option value="price_asc"  <?= $sort === 'price_asc'  ? 'selected' : '' ?>>Price ↑</option>
              <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price ↓</option>
              <option value="name_asc"   <?= $sort === 'name_asc'   ? 'selected' : '' ?>>A–Z</option>
            </select>
          </div>
        </div>

        <!-- Product grid -->
        <?php if (empty($products)): ?>
          <div class="shop-empty" role="alert">
            <div class="shop-empty__icon" aria-hidden="true">
              <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </div>
            <h2 class="shop-empty__title">No products found</h2>
            <p class="shop-empty__text">Try adjusting your filters or browse our full collection.</p>
            <a href="<?= SITE_URL ?>/products" class="btn btn-primary">View All Products</a>
          </div>

        <?php else: ?>
          <ul class="product-grid" role="list">
            <?php
            $_redirect = SITE_URL . '/products?' . http_build_query(array_filter([
                'cat'       => $cat_slug,
                'min_price' => $min_price !== '' ? $min_price : null,
                'max_price' => $max_price !== '' ? $max_price : null,
                'sort'      => $sort !== 'newest' ? $sort : null,
                'page'      => $page > 1 ? $page : null,
            ]));
            foreach ($products as $_i => $p) {
                product_card($p, $_i, $_redirect);
            }
            ?>
          </ul>

          <!-- ── Pagination ──────────────────────────────────────── -->
          <?php if ($pag['total_pages'] > 1): ?>
            <nav class="pagination" aria-label="Products pagination">
              <ul class="pagination__list">

                <!-- Prev -->
                <?php if ($pag['has_prev']): ?>
                  <li>
                    <a href="<?= products_url(['page' => $page - 1]) ?>"
                       class="pagination__btn pagination__btn--prev"
                       rel="prev"
                       aria-label="Previous page">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
                      Prev
                    </a>
                  </li>
                <?php else: ?>
                  <li><span class="pagination__btn pagination__btn--disabled" aria-disabled="true">Prev</span></li>
                <?php endif; ?>

                <!-- Numbered pages -->
                <?php
                $start = max(1, $page - 2);
                $end   = min($pag['total_pages'], $page + 2);
                if ($start > 1):
                ?>
                  <li><a href="<?= products_url(['page' => 1]) ?>" class="pagination__btn">1</a></li>
                  <?php if ($start > 2): ?>
                    <li><span class="pagination__ellipsis" aria-hidden="true">&hellip;</span></li>
                  <?php endif; ?>
                <?php endif; ?>

                <?php for ($i = $start; $i <= $end; $i++): ?>
                  <li>
                    <?php if ($i === $page): ?>
                      <span class="pagination__btn pagination__btn--active" aria-current="page"><?= $i ?></span>
                    <?php else: ?>
                      <a href="<?= products_url(['page' => $i]) ?>" class="pagination__btn"><?= $i ?></a>
                    <?php endif; ?>
                  </li>
                <?php endfor; ?>

                <?php if ($end < $pag['total_pages']): ?>
                  <?php if ($end < $pag['total_pages'] - 1): ?>
                    <li><span class="pagination__ellipsis" aria-hidden="true">&hellip;</span></li>
                  <?php endif; ?>
                  <li><a href="<?= products_url(['page' => $pag['total_pages']]) ?>" class="pagination__btn"><?= $pag['total_pages'] ?></a></li>
                <?php endif; ?>

                <!-- Next -->
                <?php if ($pag['has_next']): ?>
                  <li>
                    <a href="<?= products_url(['page' => $page + 1]) ?>"
                       class="pagination__btn pagination__btn--next"
                       rel="next"
                       aria-label="Next page">
                      Next
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                    </a>
                  </li>
                <?php else: ?>
                  <li><span class="pagination__btn pagination__btn--disabled" aria-disabled="true">Next</span></li>
                <?php endif; ?>

              </ul>
            </nav>
          <?php endif; ?>
        <?php endif; ?>

      </div><!-- /.shop-main -->
    </div><!-- /.shop-layout -->
  </div><!-- /.container -->
</section>

<!-- Inline sort sync script (keeps sidebar and inline selects in sync) -->
<script>
(function () {
  'use strict';
  var form     = document.getElementById('filterForm');
  var sidebar  = document.getElementById('sortSelect');
  var inline   = document.getElementById('sortInline');
  var toggle   = document.getElementById('sidebarToggle');
  var filtersEl= document.getElementById('shopFilters');

  if (inline && sidebar && form) {
    inline.addEventListener('change', function () {
      sidebar.value = this.value;
      form.submit();
    });
    sidebar.addEventListener('change', function () {
      inline.value = this.value;
    });
  }

  if (toggle && filtersEl) {
    toggle.addEventListener('click', function () {
      var open = this.getAttribute('aria-expanded') === 'true';
      this.setAttribute('aria-expanded', open ? 'false' : 'true');
      filtersEl.classList.toggle('sidebar-body--open', !open);
    });
  }
}());
</script>

<?php
faq_render(
    $_faqs,
    $active_cat ? 'About ' . $active_cat['name'] . ' Fabric' : 'Buying Fabric from Fabloom',
    $active_cat
        ? 'What buyers ask most often before ordering ' . strtolower($active_cat['name']) . ' from our Bhagalpur unit.'
        : 'Minimum quantities, custom dyeing, delivery and payment — answered by our team at the mill.'
);
?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
