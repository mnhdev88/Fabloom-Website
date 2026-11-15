<?php
/**
 * collection.php — Linen and Bhagalpur Silk collection pages.
 *
 * Serves both hubs and every product-type page under them:
 *   /linen                              ?hub=linen
 *   /linen/pure-linen-fabric            ?hub=linen&sub=pure-linen-fabric
 *   /bhagalpur-silk/ghicha-silk-fabric  ?hub=bhagalpur-silk&sub=ghicha-silk-fabric
 * (rewritten in .htaccess). Structure comes from includes/catalogue.php and
 * the copy from includes/catalogue-content.php.
 *
 * Each page lists the products in its category. A page with no products yet
 * still renders its copy and a made-to-order enquiry panel, so the page can go
 * live before the catalogue rows and photographs are ready.
 */
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/catalogue-content.php';
require_once __DIR__ . '/includes/product-card.php';
require_once __DIR__ . '/includes/faq.php';

$hub_key = (string)($_GET['hub'] ?? '');
$sub_key = (string)($_GET['sub'] ?? '');
$hubs    = catalogue_hubs();
$hub     = $hubs[$hub_key] ?? null;
$page    = $sub_key !== '' ? catalogue_page($sub_key) : null;

// ── Resolve, or 404 ────────────────────────────────────────────────────────
// A draft page ('live' => false) is visible to a logged-in admin for review,
// and to nobody else.
$is_draft = $page !== null && !$page['live'];
$found    = $hub !== null
    && ($sub_key === '' || ($page !== null && $page['hub'] === $hub_key && (!$is_draft || is_admin())));

if (!$found) {
    http_response_code(404);
    $page_title  = 'Page Not Found | Fabloom';
    $page_desc   = 'The page you are looking for could not be found.';
    $page_robots = 'noindex, follow';
    require_once __DIR__ . '/includes/header.php';
    ?>
    <section class="section" aria-label="Page not found">
      <div class="container">
        <div class="not-found">
          <h1 class="not-found__title">Page Not Found</h1>
          <p class="not-found__text">This collection page is not available. Browse our linen and silk collections instead.</p>
          <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
            <a href="<?= h(hub_url('linen')) ?>" class="btn btn-primary">Linen Fabrics</a>
            <a href="<?= h(hub_url('bhagalpur-silk')) ?>" class="btn btn-primary">Bhagalpur Silk</a>
          </div>
        </div>
      </div>
    </section>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$is_hub    = $sub_key === '';
$key       = $is_hub ? $hub_key : $sub_key;
$c         = catalogue_content($key);
$canonical = $is_hub ? hub_url($hub_key) : collection_url($sub_key);
$is_piece  = !$is_hub && $page['group'] === 'wear';

// One address per page: /collection?hub=linen, /linen/ and the like all move
// to the canonical form.
$_req_path   = strtok($_SERVER['REQUEST_URI'] ?? '', '?');
$_canon_path = parse_url($canonical, PHP_URL_PATH);
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && $_req_path !== $_canon_path) {
    header('Location: ' . $canonical, true, 301);
    exit;
}

// ── Products ───────────────────────────────────────────────────────────────
// A hub lists everything in its own category and in every product-type
// category under it (drafts included: their products still need a home).
$cat_slugs = $is_hub
    ? array_merge([$hub['db_slug']], array_keys(array_filter(catalogue_pages(), static fn(array $p): bool => $p['hub'] === $hub_key)))
    : [$sub_key];

// Plus any product filed elsewhere that belongs here too, e.g. the block
// printed Kota Doria (category: block print) on the Kota Doria pages.
$extra = $c['extra_products'] ?? [];
$_in   = implode(',', array_fill(0, count($cat_slugs), '?'));
$_x    = $extra ? ' OR p.slug IN (' . implode(',', array_fill(0, count($extra), '?')) . ')' : '';
$_stmt = db()->prepare("
    SELECT p.id, p.name, p.slug, p.price, p.sale_price, p.image,
           p.short_desc, p.stock, p.is_featured, p.width_inches,
           c.name AS category_name, c.slug AS category_slug
    FROM products p
    JOIN categories c ON c.id = p.category_id
    WHERE p.status = 'active' AND (c.slug IN ($_in)$_x)
    ORDER BY p.is_featured DESC, p.created_at DESC
    LIMIT 48
");
$_stmt->execute(array_merge($cat_slugs, $extra));
$products = $_stmt->fetchAll();

// ── Page meta ──────────────────────────────────────────────────────────────
$page_title     = $c['title'];
$page_desc      = $c['desc'];
$page_canonical = $canonical;
$page_extra_css = ['css/collection.css'];
if (!empty($c['image'])) {
    $page_og_image = SITE_URL . '/assets/images/' . $c['image'];
}
if ($is_draft) {
    $page_robots = 'noindex, nofollow';
}

$hub_name = $hub['name'];
$enquiry  = SITE_URL . '/enquiry#' . $hub['enquiry'];
$wa       = 'https://wa.me/919760058796?text=' . rawurlencode($c['wa']);

// Product-type cards on a hub: live pages only, fabrics first.
$type_cards = [];
if ($is_hub) {
    foreach (['fabric' => 'Fabric by the Metre', 'wear' => 'Sarees, Suits & Dupattas'] as $_g => $_label) {
        $_pages = catalogue_live_pages($hub_key, $_g);
        if ($_pages) {
            $type_cards[$_label] = $_pages;
        }
    }
}

// Related pages: only live ones are linked.
$related = array_values(array_filter(
    $c['related'] ?? [],
    static fn(string $s): bool => (catalogue_page($s)['live'] ?? false)
));

// ── FAQ ────────────────────────────────────────────────────────────────────
// The page's own questions, then the mill-level ones that apply to any buyer:
// does Fabloom manufacture, swatches, delivery. The manufacture answer names
// the Bhagalpur unit, so it only goes on collections woven there.
$_general = faq_general();
$faqs = array_merge(
    $c['faqs'],
    !empty($hub['bhagalpur']) ? [$_general[1]] : [],
    [$_general[2], $_general[4]]
);

// ── Structured data ────────────────────────────────────────────────────────
$crumbs = [
    ['name' => 'Home',     'item' => SITE_URL . '/'],
    ['name' => 'Products', 'item' => SITE_URL . '/products'],
    ['name' => $hub_name,  'item' => hub_url($hub_key)],
];
if (!$is_hub) {
    $crumbs[] = ['name' => $page['name'], 'item' => $canonical];
}

$_items = [];
foreach ($products as $_i => $_p) {
    $_items[] = [
        '@type'    => 'ListItem',
        'position' => $_i + 1,
        'item'     => [
            '@type'  => 'Product',
            'name'   => $_p['name'],
            'url'    => product_url($_p),
            'image'  => SITE_URL . '/assets/images/' . ltrim((string)$_p['image'], '/'),
            'offers' => [
                '@type'         => 'Offer',
                'price'         => number_format(product_price($_p), 2, '.', ''),
                'priceCurrency' => 'INR',
                'availability'  => 'https://schema.org/InStock',
            ],
        ],
    ];
}

$_collection = [
    '@type'       => 'CollectionPage',
    '@id'         => $canonical,
    'name'        => $c['h1'],
    'url'         => $canonical,
    'description' => $c['desc'],
    'isPartOf'    => ['@type' => 'WebSite', '@id' => SITE_URL . '/#website'],
    'about'       => ['@type' => 'Organization', '@id' => SITE_URL . '/#organization'],
];
if (!empty($c['image'])) {
    $_collection['primaryImageOfPage'] = SITE_URL . '/assets/images/' . $c['image'];
}
if ($_items) {
    $_collection['mainEntity'] = [
        '@type'           => 'ItemList',
        'numberOfItems'   => count($_items),
        'itemListElement' => $_items,
    ];
}
if ($is_hub) {
    $_collection['hasPart'] = array_values(array_map(
        static fn(string $s, array $p): array => ['@type' => 'CollectionPage', 'name' => $p['name'], 'url' => collection_url($s)],
        array_keys(catalogue_live_pages($hub_key)),
        catalogue_live_pages($hub_key)
    ));
}

$page_schema = json_encode([
    '@context' => 'https://schema.org',
    '@graph'   => [
        $_collection,
        [
            '@type'           => 'BreadcrumbList',
            'itemListElement' => array_map(
                static fn(int $i, array $cr): array => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $cr['name'], 'item' => $cr['item']],
                array_keys($crumbs),
                $crumbs
            ),
        ],
        faq_schema_node($faqs, $canonical),
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

require_once __DIR__ . '/includes/header.php';
?>

<?php if ($is_draft): ?>
  <div class="collection-draft" role="status">
    <strong>Draft, visible to admins only.</strong>
    This page is not public, not in the menu and not in the sitemap. Replace every "CONFIRM" note, then set
    <code>'live' => true</code> for <code><?= h($sub_key) ?></code> in includes/catalogue.php.
  </div>
<?php endif; ?>

<!-- ═══════════════════════════════════════════════════════════════════
     HERO
════════════════════════════════════════════════════════════════════ -->
<section class="page-hero collection-hero" aria-label="Page header">
  <div class="container">
    <div class="page-hero__content">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <ol class="breadcrumb__list">
          <?php foreach ($crumbs as $_i => $_cr): ?>
            <?php if ($_i > 0): ?><li class="breadcrumb__sep" aria-hidden="true">/</li><?php endif; ?>
            <?php if ($_i === count($crumbs) - 1): ?>
              <li class="breadcrumb__item breadcrumb__item--active" aria-current="page"><?= h($_cr['name']) ?></li>
            <?php else: ?>
              <li class="breadcrumb__item"><a href="<?= h($_cr['item']) ?>"><?= h($_cr['name']) ?></a></li>
            <?php endif; ?>
          <?php endforeach; ?>
        </ol>
      </nav>
      <span class="collection-hero__kicker"><?= h($c['kicker']) ?></span>
      <h1 class="page-hero__title"><?= h($c['h1']) ?></h1>
      <p class="page-hero__subtitle"><?= h($c['tagline']) ?></p>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════════
     INTRO: the answer, then the facts
════════════════════════════════════════════════════════════════════ -->
<section class="section bg-white" aria-labelledby="intro-heading">
  <div class="container">
    <div class="collection-intro<?= empty($c['image']) ? ' collection-intro--no-image' : '' ?>">
      <div class="collection-intro__text">
        <span class="section-label">At a Glance</span>
        <h2 class="section-title" id="intro-heading">
          <?= $is_hub ? 'About Our ' . h($hub_name) : 'What Is ' . h($page['name']) . '?' ?>
        </h2>
        <div class="gold-divider"></div>
        <p class="collection-lead"><?= h($c['lead']) ?></p>

        <div class="collection-specs">
          <h3 class="collection-specs__title">Specifications</h3>
          <dl class="collection-specs__list">
            <?php foreach ($c['specs'] as $_label => $_value): ?>
              <div class="collection-specs__row">
                <dt><?= h($_label) ?></dt>
                <dd><?= h($_value) ?></dd>
              </div>
            <?php endforeach; ?>
          </dl>
        </div>

        <div class="collection-intro__actions">
          <a href="<?= h($enquiry) ?>" class="btn btn-primary">Get a Quotation</a>
          <a href="<?= h($wa) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline">Ask on WhatsApp</a>
        </div>
      </div>

      <?php if (!empty($c['image'])): ?>
        <div class="collection-intro__media">
          <img src="<?= SITE_URL ?>/assets/images/<?= h($c['image']) ?>"
               alt="<?= h($c['image_alt'] ?? $c['h1']) ?>"
               fetchpriority="high" decoding="async">
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php if ($type_cards): ?>
<!-- ═══════════════════════════════════════════════════════════════════
     HUB: SHOP BY TYPE
════════════════════════════════════════════════════════════════════ -->
<section class="section bg-cream" aria-labelledby="types-heading">
  <div class="container">
    <div class="text-center">
      <span class="section-label">Shop by Type</span>
      <h2 class="section-title" id="types-heading">Explore <?= h($hub_name) ?></h2>
      <div class="gold-divider"></div>
    </div>

    <?php foreach ($type_cards as $_label => $_pages): ?>
      <h3 class="collection-types__group"><?= h($_label) ?></h3>
      <ul class="collection-types" role="list">
        <?php foreach ($_pages as $_slug => $_pg): $_pc = catalogue_content($_slug); ?>
          <li>
            <a href="<?= h(collection_url($_slug)) ?>" class="collection-type-card">
              <span class="collection-type-card__name"><?= h($_pg['name']) ?></span>
              <span class="collection-type-card__desc"><?= h($_pc['tagline'] ?? '') ?></span>
              <span class="collection-type-card__more" aria-hidden="true">Explore &rarr;</span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- ═══════════════════════════════════════════════════════════════════
     PRODUCTS, or the made-to-order panel
════════════════════════════════════════════════════════════════════ -->
<section class="section <?= $type_cards ? 'bg-white' : 'bg-cream' ?>" aria-labelledby="products-heading">
  <div class="container">
    <div class="text-center">
      <span class="section-label"><?= $products ? 'Available Now' : 'Made to Order' ?></span>
      <h2 class="section-title" id="products-heading">
        <?= $products ? 'Shop ' . h($is_hub ? $hub_name : $page['name']) : 'Order ' . h($is_hub ? $hub_name : $page['name']) ?>
      </h2>
      <div class="gold-divider"></div>
    </div>

    <?php if ($products): ?>
      <ul class="product-grid collection-grid" role="list">
        <?php foreach ($products as $_i => $_p) { product_card($_p, $_i, $canonical, 'h3'); } ?>
      </ul>
    <?php endif; ?>

    <div class="collection-order">
      <p>
        <?php if ($is_piece): ?>
          Tell us the colours, designs and number of pieces you need. Boutiques, retailers and individual buyers are all welcome, and our team will reply with availability, photographs and a quotation.
        <?php elseif ($products): ?>
          Need a different shade, width or quantity? Fabric is woven and dyed in our own unit, from <?= (int)MIN_ORDER_METRES ?> metres per colour.
        <?php else: ?>
          Woven and dyed to order in our own unit, from <?= (int)MIN_ORDER_METRES ?> metres per colour. Send the quantity, shade and end use, and our team will reply with a swatch plan and a quotation.
        <?php endif; ?>
      </p>
      <div class="collection-order__actions">
        <a href="<?= h($enquiry) ?>" class="btn btn-primary">Send an Enquiry</a>
        <a href="<?= h($wa) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="background:#12803F;border-color:#12803F;">WhatsApp Us</a>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════════
     LONG-FORM SECTIONS
════════════════════════════════════════════════════════════════════ -->
<section class="section bg-white" aria-label="About <?= h($c['h1']) ?>">
  <div class="container">
    <div class="collection-prose">
      <?php foreach ($c['sections'] as $_s): ?>
        <h2><?= h($_s['h']) ?></h2>
        <?php foreach ($_s['p'] as $_para): ?>
          <p><?= h($_para) ?></p>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </div>

    <?php if (!empty($c['compare'])): ?>
      <div class="collection-compare">
        <table>
          <caption><?= h($c['compare']['caption']) ?></caption>
          <thead>
            <tr>
              <?php foreach ($c['compare']['head'] as $_th): ?>
                <th scope="col"><?= h($_th) ?></th>
              <?php endforeach; ?>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($c['compare']['rows'] as $_row): ?>
              <tr>
                <?php foreach ($_row as $_ci => $_cell): ?>
                  <?php if ($_ci === 0): ?>
                    <th scope="row"><?= h($_cell) ?></th>
                  <?php else: ?>
                    <td><?= h($_cell) ?></td>
                  <?php endif; ?>
                <?php endforeach; ?>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════════
     USES, CARE, BEFORE YOU ORDER
════════════════════════════════════════════════════════════════════ -->
<section class="section bg-cream" aria-label="Uses and care">
  <div class="container">
    <div class="collection-facts">
      <div class="collection-facts__card">
        <h2>Best Used For</h2>
        <ul class="collection-uses" role="list">
          <?php foreach ($c['uses'] as $_u): ?>
            <li><?= h($_u) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="collection-facts__card">
        <h2>Care</h2>
        <p><?= h($c['care']) ?></p>
      </div>
      <div class="collection-facts__card">
        <h2>Before You Order</h2>
        <p><?= h($c['swatch']) ?></p>
        <p><?= h($c['dispatch']) ?></p>
      </div>
    </div>

    <?php if ($related): ?>
      <nav class="collection-related" aria-label="Related collections">
        <h2>You May Also Need</h2>
        <ul role="list">
          <?php foreach ($related as $_r): ?>
            <li><a href="<?= h(collection_url($_r)) ?>"><?= h(catalogue_page($_r)['name']) ?></a></li>
          <?php endforeach; ?>
          <li><a href="<?= h(hub_url($hub_key)) ?>">All <?= h($hub_name) ?></a></li>
        </ul>
      </nav>
    <?php endif; ?>
  </div>
</section>

<?php
faq_render(
    $faqs,
    ($is_hub ? $hub_name : $page['name']) . ': Questions & Answers',
    'What buyers ask most often, answered by our team at the mill.'
);
?>

<!-- CTA -->
<section class="section bg-white" aria-labelledby="cta-heading">
  <div class="container">
    <div class="cta-banner">
      <h2 id="cta-heading"><?= $is_piece ? 'Stock Your Boutique' : 'Get a Quotation from the Mill' ?></h2>
      <p>Send your requirement and our team will reply with availability, swatches and pricing.</p>
      <div style="display:flex;gap:1rem;flex-wrap:wrap;justify-content:center;">
        <a href="<?= h($enquiry) ?>" class="btn btn-primary">Send an Enquiry</a>
        <a href="<?= h($wa) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="background:#12803F;border-color:#12803F;">Share on WhatsApp</a>
        <a href="<?= SITE_URL ?>/products" class="btn btn-outline-white">Browse All Products</a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
