<?php
/**
 * process.php — process pages in the Services menu (shibori, dyeing, chikan
 * work, enzyme wash, hand work), served at /<slug> via .htaccess.
 *
 * Structure comes from catalogue_services() in includes/catalogue.php and the
 * copy from includes/process-content.php. Styles reuse css/collection.css and
 * the site-wide process steps, FAQ and CTA blocks.
 */
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/process-content.php';
require_once __DIR__ . '/includes/faq.php';

$slug    = (string)($_GET['slug'] ?? '');
$service = catalogue_services()[$slug] ?? null;
$c       = $service ? process_content($slug) : [];

// A draft ('live' => false) is visible to a logged-in admin only.
$is_draft = $service !== null && !$service['live'];
if (!$service || !$c || ($is_draft && !is_admin())) {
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
          <p class="not-found__text">This page is not available.</p>
          <a href="<?= SITE_URL ?>/enquiry" class="btn btn-primary">Send an Enquiry</a>
        </div>
      </div>
    </section>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$canonical = service_url($slug);
$_req_path = strtok($_SERVER['REQUEST_URI'] ?? '', '?');
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && $_req_path !== parse_url($canonical, PHP_URL_PATH)) {
    header('Location: ' . $canonical, true, 301);
    exit;
}

$page_title     = $c['title'];
$page_desc      = $c['desc'];
$page_canonical = $canonical;
$page_extra_css = ['css/collection.css'];
if ($is_draft) {
    $page_robots = 'noindex, nofollow';
}

$wa = 'https://wa.me/919760058796?text=' . rawurlencode($c['wa']);

$_general = faq_general();
// Swatches and delivery. Not the "does Fabloom manufacture" answer: it names
// the Bhagalpur unit, and not every process is done there.
$faqs     = array_merge($c['faqs'], [$_general[2], $_general[4]]);

// Other live process pages, then the collections this process suits.
$other_services = array_filter(catalogue_live_services(), static fn(string $s): bool => $s !== $slug, ARRAY_FILTER_USE_KEY);
$related        = array_values(array_filter($c['related'] ?? [], static fn(string $s): bool => (catalogue_page($s)['live'] ?? false)));

$page_schema = json_encode([
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type'       => 'Service',
            '@id'         => $canonical . '#service',
            'name'        => $c['h1'],
            'serviceType' => $c['h1'],
            'description' => $c['desc'],
            'url'         => $canonical,
            'provider'    => ['@type' => 'Organization', '@id' => SITE_URL . '/#organization', 'name' => SITE_NAME, 'url' => SITE_URL],
            'areaServed'  => ['@type' => 'Country', 'name' => 'India'],
            'availableChannel' => [
                '@type'        => 'ServiceChannel',
                'serviceUrl'   => SITE_URL . '/enquiry',
                'servicePhone' => '+919760058796',
            ],
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => SITE_URL . '/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $service['name'], 'item' => $canonical],
            ],
        ],
        faq_schema_node($faqs, $canonical) + ['about' => ['@id' => $canonical . '#service']],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

require_once __DIR__ . '/includes/header.php';
?>

<?php if ($is_draft): ?>
  <div class="collection-draft" role="status">
    <strong>Draft, visible to admins only.</strong>
    This page is not public, not in the menu and not in the sitemap. Replace every "CONFIRM" note, then set
    <code>'live' => true</code> for <code><?= h($slug) ?></code> in catalogue_services(), includes/catalogue.php.
  </div>
<?php endif; ?>

<!-- HERO -->
<section class="page-hero collection-hero" aria-label="Page header">
  <div class="container">
    <div class="page-hero__content">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <ol class="breadcrumb__list">
          <li class="breadcrumb__item"><a href="<?= SITE_URL ?>/">Home</a></li>
          <li class="breadcrumb__sep" aria-hidden="true">/</li>
          <li class="breadcrumb__item">Services</li>
          <li class="breadcrumb__sep" aria-hidden="true">/</li>
          <li class="breadcrumb__item breadcrumb__item--active" aria-current="page"><?= h($service['name']) ?></li>
        </ol>
      </nav>
      <span class="collection-hero__kicker">Our Services</span>
      <h1 class="page-hero__title"><?= h($c['h1']) ?></h1>
      <p class="page-hero__subtitle"><?= h($c['tagline']) ?></p>
    </div>
  </div>
</section>

<!-- INTRO -->
<section class="section bg-white" aria-labelledby="intro-heading">
  <div class="container">
    <div class="collection-intro collection-intro--no-image">
      <div class="collection-intro__text">
        <span class="section-label">At a Glance</span>
        <h2 class="section-title" id="intro-heading">What Is <?= h($c['h1']) ?>?</h2>
        <div class="gold-divider"></div>
        <p class="collection-lead"><?= h($c['lead']) ?></p>

        <div class="collection-specs">
          <h3 class="collection-specs__title">Details</h3>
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
          <a href="<?= SITE_URL ?>/enquiry" class="btn btn-primary">Get a Quotation</a>
          <a href="<?= h($wa) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline">Ask on WhatsApp</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PROCESS -->
<section class="section bg-cream" aria-labelledby="process-heading">
  <div class="container">
    <div class="text-center">
      <span class="section-label">How It Works</span>
      <h2 class="section-title" id="process-heading">The Process, Step by Step</h2>
      <div class="gold-divider"></div>
    </div>
    <ol class="process-steps mt-12" style="list-style:none;padding:0;">
      <?php foreach ($c['steps'] as $_i => $_step): ?>
        <li class="process-step">
          <div class="process-step__num" aria-hidden="true"><?= sprintf('%02d', $_i + 1) ?></div>
          <h3><?= h($_step[0]) ?></h3>
          <p><?= h($_step[1]) ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<!-- LONG-FORM -->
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
  </div>
</section>

<!-- WORKS ON + RELATED -->
<section class="section bg-cream" aria-label="Fabrics and related services">
  <div class="container">
    <div class="collection-facts">
      <div class="collection-facts__card">
        <h2>Works On</h2>
        <ul class="collection-uses" role="list">
          <?php foreach ($c['works_on'] as $_w): ?>
            <li><?= h($_w) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php if ($related): ?>
        <div class="collection-facts__card">
          <h2>Fabrics to Start With</h2>
          <ul class="collection-uses" role="list">
            <?php foreach ($related as $_r): ?>
              <li><a href="<?= h(collection_url($_r)) ?>"><?= h(catalogue_page($_r)['name']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
    </div>

    <nav class="collection-related" aria-label="Other services">
      <h2>Other Services</h2>
      <ul role="list">
        <?php foreach ($other_services as $_os => $_sv): ?>
          <li><a href="<?= h(service_url($_os)) ?>"><?= h($_sv['name']) ?></a></li>
        <?php endforeach; ?>
        <li><a href="<?= SITE_URL ?>/block-printing">Block Printing</a></li>
        <li><a href="<?= SITE_URL ?>/digital-printing">Digital Printing</a></li>
      </ul>
    </nav>
  </div>
</section>

<?php faq_render($faqs, $c['h1'] . ': Questions & Answers', 'What buyers ask before ordering, answered by our team at the mill.'); ?>

<!-- CTA -->
<section class="section bg-white" aria-labelledby="cta-heading">
  <div class="container">
    <div class="cta-banner">
      <h2 id="cta-heading">Tell Us What You Need</h2>
      <p>Send the fabric, design and quantity, and our team will reply with a sample plan and a quotation.</p>
      <div style="display:flex;gap:1rem;flex-wrap:wrap;justify-content:center;">
        <a href="<?= SITE_URL ?>/enquiry" class="btn btn-primary">Send an Enquiry</a>
        <a href="<?= h($wa) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="background:#12803F;border-color:#12803F;">Share on WhatsApp</a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
