-- Linen, Bhagalpur Silk, Chanderi, Kota Doria and Banarasi collections (2026-11-15)
--
-- Run once in phpMyAdmin on the live database. Safe to run again: categories
-- are upserted by slug and the product moves are idempotent.
--
-- Adds one category per collection page in includes/catalogue.php, so each
-- product can be filed under its product type (Ghicha Silk Fabric, Linen
-- Sarees, ...) from the admin product editor. The slugs MUST match the page
-- keys in includes/catalogue.php: that is how a page finds its products and
-- how sarees and dupattas know they are sold by the piece.
--
-- The site works before this is run: the collection pages render their copy
-- with a made-to-order panel, and the existing linen and silk products keep
-- showing on /linen and /bhagalpur-silk under their old categories.
--
-- The existing Kota Doria Block Print and Mul Chanderi Multiblock Print stay in
-- the block print category; the Kota and Chanderi pages list them by slug.
--
-- Draft pages (organic linen, Munga) get their categories too, so products can
-- be prepared ahead of the page going live; until then those products are
-- listed on their collection hub.

START TRANSACTION;

INSERT INTO categories (name, slug) VALUES
  ('Pure Linen Fabric',             'pure-linen-fabric'),
  ('Linen Cotton Fabric (60:40)',   'linen-cotton-fabric'),
  ('Hand Woven Linen Fabric',       'handwoven-linen-fabric'),
  ('Home Furnishing Linen',         'furnishing-linen-fabric'),
  ('Organic Linen Fabric',          'organic-linen-fabric'),
  ('Hand Woven Linen Sarees',       'linen-sarees'),
  ('Hand Woven Linen Dupattas',     'linen-dupattas'),
  ('Desi Tussar Silk Fabric',       'tussar-silk-fabric'),
  ('Munga Silk Fabric',             'munga-silk-fabric'),
  ('Ghicha Silk Fabric',            'ghicha-silk-fabric'),
  ('Matka Silk Fabric',             'matka-silk-fabric'),
  ('Eri Silk Cotton Fabric',        'eri-silk-cotton-fabric'),
  ('Tussar Silk Cotton Fabric',     'tussar-silk-cotton-fabric'),
  ('Desi Tussar Silk Sarees',       'tussar-silk-sarees'),
  ('Munga Silk Sarees',             'munga-silk-sarees'),
  ('Tussar & Munga Silk Dupattas',  'silk-dupattas'),
  -- Chanderi, Kota Doria and Banarasi collections: the hub category first,
  -- then one per product type.
  ('Chanderi',                        'chanderi'),
  ('Pure Chanderi Fabric',            'chanderi-fabric'),
  ('Pure Mul Chanderi Fabric',        'mul-chanderi-fabric'),
  ('Pure Mul Chanderi Sarees',        'mul-chanderi-sarees'),
  ('Pure Mul Chanderi Suits',         'mul-chanderi-suits'),
  ('Kota Doria',                      'kota-doria'),
  ('Pure Kota Doria Fabric',          'kota-doria-fabric'),
  ('Pure Kota Silk Fabric',           'kota-silk-fabric'),
  ('Pure Kota Doria Sarees',          'kota-doria-sarees'),
  ('Pure Kota Doria Suits',           'kota-doria-suits'),
  ('Banarasi',                        'banarasi'),
  ('Pure Banarasi Munga Silk Fabric', 'banarasi-munga-silk-fabric'),
  ('Pure Banarasi Chanderi Fabric',   'banarasi-chanderi-fabric'),
  ('Pure Katan Silk Sarees',          'katan-silk-sarees')
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- The silk hub category is now shown as "Bhagalpur Silk" in the menu and on
-- product cards. Its slug stays 'silk' (old URLs redirect from it).
UPDATE categories SET name = 'Bhagalpur Silk' WHERE slug = 'silk';

-- File the existing woven products under their product type. Bhagalpur
-- Heritage Silk stays on the 'silk' hub category, where it is listed on
-- /bhagalpur-silk, because it is not one single yarn type.
UPDATE products p JOIN categories c ON c.slug = 'tussar-silk-fabric'
   SET p.category_id = c.id WHERE p.slug = 'raw-tussar-silk';

UPDATE products p JOIN categories c ON c.slug = 'handwoven-linen-fabric'
   SET p.category_id = c.id WHERE p.slug = 'hand-woven-khadi-linen';

UPDATE products p JOIN categories c ON c.slug = 'furnishing-linen-fabric'
   SET p.category_id = c.id WHERE p.slug = 'texture-furnishing-linen';

UPDATE products p JOIN categories c ON c.slug = 'pure-linen-fabric'
   SET p.category_id = c.id WHERE p.slug = 'solid-natural-linen-colour-range';

COMMIT;
