<?php
/**
 * Catalogue structure: the Linen and Bhagalpur Silk collections and the
 * product-type pages under each.
 *
 * This file is the single source of truth for which collection pages exist,
 * which URL each one lives at, which database category feeds it, and whether
 * it is sold by the metre or by the piece. The nav, the footer, the catalogue
 * sidebar, product breadcrumbs, product_is_metre() and the redirects from the
 * old /products?cat= views all read from here, so adding a page is one entry.
 *
 * The long-form copy for each page lives separately in catalogue-content.php,
 * which only collection.php loads.
 *
 * Every page key is also a `categories.slug` (see setup/catalogue-categories.sql).
 * A page keeps working before its category row exists: it renders its copy and
 * a made-to-order enquiry panel in place of the product grid.
 *
 * `live` => false keeps a page out of the nav, sitemap and links, and returns
 * 404 to everyone but a logged-in admin. Use it for a page whose claims are
 * not yet confirmed.
 */

/**
 * The collections. The key is the URL path (/linen, /chanderi, ...); db_slug
 * is the hub's own category ('linen' and 'silk' are the original categories
 * those URLs replace, e.g. /products?cat=linen).
 *
 * 'bhagalpur' => true marks a collection woven at the Bhagalpur unit. Only
 * those pages may carry copy that names Bhagalpur as where the cloth is made;
 * Chanderi, Kota Doria and Banarasi are woven on Fabloom's own looms, location
 * not stated.
 */
function catalogue_hubs(): array
{
    return [
        'linen' => [
            'name'    => 'Linen Fabrics',
            'db_slug' => 'linen',
            'enquiry' => 'linen',
            // Woven at the Bhagalpur unit, so the site-wide "Does Fabloom
            // manufacture?" answer (which names Bhagalpur) applies.
            'bhagalpur' => true,
        ],
        'bhagalpur-silk' => [
            'name'    => 'Bhagalpur Silk',
            'db_slug' => 'silk',
            'enquiry' => 'silk',
            'bhagalpur' => true,
        ],
        'chanderi' => [
            'name'    => 'Chanderi',
            'db_slug' => 'chanderi',
            'enquiry' => 'silk',
        ],
        'kota-doria' => [
            'name'    => 'Kota Doria',
            'db_slug' => 'kota-doria',
            'enquiry' => 'silk',
        ],
        'banarasi' => [
            'name'    => 'Banarasi',
            'db_slug' => 'banarasi',
            'enquiry' => 'silk',
        ],
    ];
}

/**
 * Product-type pages, in menu order.
 *   hub   — which collection the page sits under
 *   name  — page / category name
 *   group — 'fabric' (sold by the metre) or 'wear' (sarees, suits and dupattas, sold by the piece)
 *   live  — false holds the page as an admin-only draft
 */
function catalogue_pages(): array
{
    return [
        // ── Linen ──────────────────────────────────────────────
        'pure-linen-fabric'       => ['hub' => 'linen', 'name' => 'Pure Linen Fabric',             'group' => 'fabric', 'live' => true],
        'linen-cotton-fabric'     => ['hub' => 'linen', 'name' => 'Linen Cotton Fabric (60:40)',   'group' => 'fabric', 'live' => true],
        'handwoven-linen-fabric'  => ['hub' => 'linen', 'name' => 'Hand Woven Linen Fabric',       'group' => 'fabric', 'live' => true],
        'furnishing-linen-fabric' => ['hub' => 'linen', 'name' => 'Home Furnishing Linen',         'group' => 'fabric', 'live' => true],
        // Held until a GOTS / OCS certificate is in hand: "organic" is a
        // regulated claim and Google Merchant Center rejects it unsupported.
        'organic-linen-fabric'    => ['hub' => 'linen', 'name' => 'Organic Linen Fabric',          'group' => 'fabric', 'live' => false],
        'linen-sarees'            => ['hub' => 'linen', 'name' => 'Hand Woven Linen Sarees',       'group' => 'wear',   'live' => true],
        'linen-dupattas'          => ['hub' => 'linen', 'name' => 'Hand Woven Linen Dupattas',     'group' => 'wear',   'live' => true],

        // ── Bhagalpur Silk ─────────────────────────────────────
        'tussar-silk-fabric'        => ['hub' => 'bhagalpur-silk', 'name' => 'Desi Tussar Silk Fabric',  'group' => 'fabric', 'live' => true],
        // Held until the yarn composition is confirmed (see the summary of
        // open questions): the copy must say plainly what the fibre is.
        'munga-silk-fabric'         => ['hub' => 'bhagalpur-silk', 'name' => 'Munga Silk Fabric',        'group' => 'fabric', 'live' => false],
        'ghicha-silk-fabric'        => ['hub' => 'bhagalpur-silk', 'name' => 'Ghicha Silk Fabric',       'group' => 'fabric', 'live' => true],
        'matka-silk-fabric'         => ['hub' => 'bhagalpur-silk', 'name' => 'Matka Silk Fabric',        'group' => 'fabric', 'live' => true],
        'eri-silk-cotton-fabric'    => ['hub' => 'bhagalpur-silk', 'name' => 'Eri Silk Cotton Fabric',   'group' => 'fabric', 'live' => true],
        'tussar-silk-cotton-fabric' => ['hub' => 'bhagalpur-silk', 'name' => 'Tussar Silk Cotton Fabric','group' => 'fabric', 'live' => true],
        'tussar-silk-sarees'        => ['hub' => 'bhagalpur-silk', 'name' => 'Desi Tussar Silk Sarees',  'group' => 'wear',   'live' => true],
        'munga-silk-sarees'         => ['hub' => 'bhagalpur-silk', 'name' => 'Munga Silk Sarees',        'group' => 'wear',   'live' => false],
        'silk-dupattas'             => ['hub' => 'bhagalpur-silk', 'name' => 'Tussar & Munga Silk Dupattas', 'group' => 'wear', 'live' => true],

        // ── Chanderi ───────────────────────────────────────────
        'chanderi-fabric'           => ['hub' => 'chanderi', 'name' => 'Pure Chanderi Fabric',       'group' => 'fabric', 'live' => true],
        'mul-chanderi-fabric'       => ['hub' => 'chanderi', 'name' => 'Pure Mul Chanderi Fabric',   'group' => 'fabric', 'live' => true],
        'mul-chanderi-sarees'       => ['hub' => 'chanderi', 'name' => 'Pure Mul Chanderi Sarees',   'group' => 'wear',   'live' => true],
        'mul-chanderi-suits'        => ['hub' => 'chanderi', 'name' => 'Pure Mul Chanderi Suits',    'group' => 'wear',   'live' => true],

        // ── Kota Doria ─────────────────────────────────────────
        'kota-doria-fabric'         => ['hub' => 'kota-doria', 'name' => 'Pure Kota Doria Fabric',   'group' => 'fabric', 'live' => true],
        'kota-silk-fabric'          => ['hub' => 'kota-doria', 'name' => 'Pure Kota Silk Fabric',    'group' => 'fabric', 'live' => true],
        'kota-doria-sarees'         => ['hub' => 'kota-doria', 'name' => 'Pure Kota Doria Sarees',   'group' => 'wear',   'live' => true],
        'kota-doria-suits'          => ['hub' => 'kota-doria', 'name' => 'Pure Kota Doria Suits',    'group' => 'wear',   'live' => true],

        // ── Banarasi ───────────────────────────────────────────
        // Held until the yarn is confirmed, as for the Bhagalpur Munga pages.
        // A different fabric from Bhagalpur Munga.
        'banarasi-munga-silk-fabric'=> ['hub' => 'banarasi', 'name' => 'Pure Banarasi Munga Silk Fabric', 'group' => 'fabric', 'live' => false],
        'banarasi-chanderi-fabric'  => ['hub' => 'banarasi', 'name' => 'Pure Banarasi Chanderi Fabric',   'group' => 'fabric', 'live' => true],
        'katan-silk-sarees'         => ['hub' => 'banarasi', 'name' => 'Pure Katan Silk Sarees',          'group' => 'wear',   'live' => true],
    ];
}

/** One page's structure entry, or null. */
function catalogue_page(string $slug): ?array
{
    return catalogue_pages()[$slug] ?? null;
}

/**
 * Pages to show publicly, optionally narrowed to one hub and/or group.
 * Returned as slug => entry, in menu order.
 */
function catalogue_live_pages(?string $hub = null, ?string $group = null): array
{
    return array_filter(
        catalogue_pages(),
        static fn(array $p): bool => $p['live']
            && ($hub === null || $p['hub'] === $hub)
            && ($group === null || $p['group'] === $group)
    );
}

/** Category slugs whose products are finished pieces, not yardage. */
function catalogue_piece_slugs(): array
{
    return array_keys(array_filter(catalogue_pages(), static fn(array $p): bool => $p['group'] === 'wear'));
}

/** Hub key for a database category slug that is itself a hub ('silk' => 'bhagalpur-silk'). */
function catalogue_hub_for_db_slug(string $db_slug): ?string
{
    foreach (catalogue_hubs() as $key => $hub) {
        if ($hub['db_slug'] === $db_slug) {
            return $key;
        }
    }
    return null;
}

/** Clean URL of a collection hub. */
function hub_url(string $hub): string
{
    return SITE_URL . '/' . $hub;
}

/** Clean URL of a product-type page. */
function collection_url(string $slug): string
{
    $page = catalogue_page($slug);
    return $page ? SITE_URL . '/' . $page['hub'] . '/' . $slug : SITE_URL . '/products';
}

/**
 * Where a database category is browsed. Collection categories have their own
 * pages; the print categories keep their /products?cat= view.
 */
function category_url(string $db_slug): string
{
    if ($db_slug === '') {
        return SITE_URL . '/products';
    }
    if (($hub = catalogue_hub_for_db_slug($db_slug)) !== null) {
        return hub_url($hub);
    }
    $page = catalogue_page($db_slug);
    if ($page !== null) {
        // A draft page's products still need somewhere public to point.
        return $page['live'] ? collection_url($db_slug) : hub_url($page['hub']);
    }
    return SITE_URL . '/products?cat=' . rawurlencode($db_slug);
}

/**
 * Breadcrumb trail for a database category, after Home / Products:
 * a list of ['name' => ..., 'item' => url]. A product-type page also gets its
 * hub, so a tussar product reads Products / Bhagalpur Silk / Desi Tussar Silk Fabric.
 */
function category_crumbs(string $db_slug, string $db_name): array
{
    if ($db_slug === '') {
        return [];
    }
    if (($hub = catalogue_hub_for_db_slug($db_slug)) !== null) {
        return [['name' => catalogue_hubs()[$hub]['name'], 'item' => hub_url($hub)]];
    }
    $page = catalogue_page($db_slug);
    if ($page !== null) {
        $trail = [['name' => catalogue_hubs()[$page['hub']]['name'], 'item' => hub_url($page['hub'])]];
        if ($page['live']) {
            $trail[] = ['name' => $page['name'], 'item' => collection_url($db_slug)];
        }
        return $trail;
    }
    return [['name' => $db_name, 'item' => category_url($db_slug)]];
}

/**
 * Process pages (Services menu), served by process.php at /<slug>. Copy is in
 * includes/process-content.php. Same 'live' rule as the collection pages.
 */
function catalogue_services(): array
{
    return [
        'hand-shibori-tie-dye' => ['name' => 'Hand Shibori & Tie-Dye',        'live' => true],
        'fabric-dyeing'        => ['name' => 'Azo-Free Cold Water Dyeing',    'live' => true],
        'chikankari'           => ['name' => 'Chikan Work (Chikankari)',      'live' => true],
        'enzyme-wash'          => ['name' => 'Enzyme Wash',                   'live' => true],
        // Held until the techniques it covers are confirmed.
        'hand-work'            => ['name' => 'Hand Work & Embellishment',     'live' => false],
    ];
}

/** Process pages to show publicly, slug => entry. */
function catalogue_live_services(): array
{
    return array_filter(catalogue_services(), static fn(array $s): bool => $s['live']);
}

/** Clean URL of a process page. */
function service_url(string $slug): string
{
    return SITE_URL . '/' . $slug;
}
