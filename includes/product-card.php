<?php
/**
 * One product card, as used in the catalogue grid (products.php) and on the
 * collection pages (collection.php). Kept in one place so price, minimum and
 * add-to-cart behave identically wherever a product is listed.
 *
 * $index    position in the grid; the first row loads eagerly (LCP candidates)
 * $redirect where the add-to-cart form returns the shopper
 * $title_tag heading level for the product name ('h2' in the catalogue, where
 *           the cards are the page's main content; 'h3' under a section heading)
 */
function product_card(array $p, int $index, string $redirect, string $title_tag = 'h2'): void
{
    $title_tag = in_array($title_tag, ['h2', 'h3'], true) ? $title_tag : 'h2';

    // The first row is above the fold on every breakpoint, so those images are
    // the LCP candidate. Lazy-loading them defers the request until after
    // layout, which is exactly backwards. Everything below stays lazy.
    $eager     = $index < 4;
    $sale      = !empty($p['sale_price']) && (float)$p['sale_price'] < (float)$p['price'];
    $eff_price = product_price($p);
    $disc      = discount_pct($p);
    $url       = product_url($p);
    $img       = product_img($p['image']);
    $in_stock  = product_in_stock($p);
    ?>
            <li class="product-card <?= !$in_stock ? 'product-card--out-of-stock' : '' ?>">

              <!-- Image wrapper -->
              <a href="<?= h($url) ?>" class="product-card__img-wrap" tabindex="-1" aria-hidden="true">
                <img
                  src="<?= h($img) ?>"
                  alt="<?= h($p['name']) ?>"
                  class="product-card__img"
                  loading="<?= $eager ? 'eager' : 'lazy' ?>"
                  <?= $eager ? 'fetchpriority="high"' : '' ?>
                  decoding="<?= $eager ? 'sync' : 'async' ?>"
                  onerror="this.src='<?= SITE_URL ?>/assets/images/linen-fabric-hero.webp'"
                >
                <?php if ($sale && $disc > 0): ?>
                  <span class="badge badge-sale" aria-label="<?= $disc ?>% off"><?= $disc ?>% OFF</span>
                <?php endif; ?>
                <?php if (!empty($p['is_featured'])): ?>
                  <span class="badge badge-featured">Featured</span>
                <?php endif; ?>
                <?php if (!$in_stock): ?>
                  <span class="badge badge-sold-out">Sold Out</span>
                <?php endif; ?>
              </a>

              <!-- Card body -->
              <div class="product-card__body">
                <?php if (!empty($p['category_name'])): ?>
                  <a href="<?= h(category_url((string)$p['category_slug'])) ?>"
                     class="product-card__category">
                    <?= h($p['category_name']) ?>
                  </a>
                <?php endif; ?>

                <<?= $title_tag ?> class="product-card__title">
                  <a href="<?= h($url) ?>"><?= h($p['name']) ?></a>
                </<?= $title_tag ?>>

                <?php if (!empty($p['short_desc'])): ?>
                  <p class="product-card__desc"><?= h($p['short_desc']) ?></p>
                <?php endif; ?>

                <div class="product-card__price" aria-label="Price">
                  <?php if ($sale): ?>
                    <span class="price-old" aria-label="Original price <?= h(fmt_price((float)$p['price'])) ?>">
                      <?= h(fmt_price((float)$p['price'])) ?>
                    </span>
                  <?php endif; ?>
                  <span class="price-new"><?= fmt_price_unit($eff_price, $p) ?></span>
                </div>

                <?php if ($note = min_order_note($p)): ?>
                  <p class="product-card__minorder"><?= h($note) ?></p>
                <?php endif; ?>

                <div class="product-card__actions">
                  <?php if ($in_stock): ?>
                    <form method="POST" action="<?= SITE_URL ?>/api/cart.php?action=add" class="product-card__cart-form">
                      <?= csrf_field() ?>
                      <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                      <input type="hidden" name="qty" value="<?= product_min_qty($p) ?>">
                      <input type="hidden" name="redirect" value="<?= h($redirect) ?>">
                      <button type="submit" class="btn btn-primary product-card__add-btn" aria-label="Add <?= h($p['name']) ?> to cart">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 001.95-1.57L23 6H6"/></svg>
                        Add to Cart
                      </button>
                    </form>
                  <?php else: ?>
                    <span class="product-card__out-of-stock-label">Out of Stock</span>
                  <?php endif; ?>

                  <a href="<?= h($url) ?>" class="btn btn-outline product-card__view-btn" aria-label="View details for <?= h($p['name']) ?>">View</a>
                </div>
              </div><!-- /.product-card__body -->
            </li>
    <?php
}
