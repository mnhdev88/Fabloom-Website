<?php
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Certifications & Registrations | Fabloom & Addaxiis Trading Pvt. Ltd.';
$page_desc  = 'GST registration of Fabloom, Bhagalpur (GSTIN 10ABIPH9309L1ZO), and the GST and Importer-Exporter Code of our group company Addaxiis Trading Pvt. Ltd. Verify each on the official government portals.';
$page_canonical = SITE_URL . '/certifications';
$page_og_image = SITE_URL . '/assets/images/certifications/fabloom-gst-registration-certificate.webp';
$page_schema = <<<'JSONLD'
{
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "LocalBusiness",
        "@id": "https://www.thefabloom.com/#localbusiness",
        "name": "Fabloom Group of Company",
        "url": "https://www.thefabloom.com",
        "taxID": "10ABIPH9309L1ZO",
        "address": {
          "@type": "PostalAddress",
          "streetAddress": "Mohiuddin Pur, Post–Habibpur",
          "addressLocality": "Bhagalpur",
          "addressRegion": "Bihar",
          "postalCode": "813113",
          "addressCountry": "IN"
        },
        "parentOrganization": { "@id": "https://www.thefabloom.com/#addaxiis" }
      },
      {
        "@type": "Organization",
        "@id": "https://www.thefabloom.com/#addaxiis",
        "name": "Addaxiis Trading Private Limited",
        "legalName": "Addaxiis Trading Private Limited",
        "taxID": "09AASCA7699G1ZR",
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Aligarh",
          "addressRegion": "Uttar Pradesh",
          "postalCode": "202001",
          "addressCountry": "IN"
        }
      },
      {
        "@type": "BreadcrumbList",
        "itemListElement": [
          { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://www.thefabloom.com/" },
          { "@type": "ListItem", "position": 2, "name": "Certifications", "item": "https://www.thefabloom.com/certifications" }
        ]
      }
    ]
  }
JSONLD;
require_once __DIR__ . '/includes/header.php';

$cert_img = SITE_URL . '/assets/images/certifications/';

$fabloom_certs = [
    [
        'id'       => 'fabloom-gst',
        'label'    => 'Fabloom',
        'title'    => 'GST Registration Certificate',
        'key'      => 'Registration Number (GSTIN)',
        'rows'     => [
            'Registration Number (GSTIN)' => '10ABIPH9309L1ZO',
            'Trade Name'                  => 'Fabloom',
            'Legal Name'                  => 'Mohammad Zakir Hussain',
            'Constitution of Business'    => 'Proprietorship',
            'Principal Place of Business' => 'Amarpur Road, Mohiuddinpur, Bhagalpur, Bihar 813113',
            'Type of Registration'        => 'Regular',
            'Date of Liability'           => '14 September 2017',
            'Valid From'                  => '21 September 2017 (no expiry)',
            'Issued By'                   => 'Government of India, Form GST REG-06',
        ],
        'image'    => 'fabloom-gst-registration-certificate.webp',
        'img_w'    => 895, 'img_h' => 1260,
        'alt'      => 'Fabloom GST registration certificate, Form GST REG-06, GSTIN 10ABIPH9309L1ZO, issued 21 September 2017',
        'verify'   => 'https://services.gst.gov.in/services/searchtp',
        'verify_label' => 'Verify on GST Portal',
        'how'      => 'On the GST portal, choose <em>Search Taxpayer &rarr; Search by GSTIN/UIN</em> and enter <strong>10ABIPH9309L1ZO</strong>.',
    ],
];

$addaxiis_certs = [
    [
        'id'       => 'addaxiis-iec',
        'label'    => 'Addaxiis Trading Pvt. Ltd.',
        'title'    => 'Importer-Exporter Code (IEC)',
        'key'      => 'IEC Number',
        'rows'     => [
            'IEC Number'         => 'AASCA7699G',
            'Firm Name'          => 'Addaxiis Trading Private Limited',
            'Nature of Concern'  => 'Private Limited',
            'Registered Address' => 'Street 12, Fort Enclave, Nagla Patwari, Baurali Road, Aligarh, Uttar Pradesh 202001',
            'Date of Issue'      => '2 October 2021',
            'Issued By'          => 'Directorate General of Foreign Trade, Ministry of Commerce & Industry, Government of India',
        ],
        'image'    => 'addaxiis-iec-certificate.webp',
        'img_w'    => 887, 'img_h' => 1358,
        'alt'      => 'Importer-Exporter Code certificate of Addaxiis Trading Private Limited, IEC AASCA7699G, issued by DGFT on 2 October 2021',
        'verify'   => 'https://www.dgft.gov.in/',
        'verify_label' => 'Verify on DGFT Portal',
        'how'      => 'On the DGFT website, go to <em>Services &rarr; View Any IEC Details</em> and enter IEC <strong>AASCA7699G</strong> with the firm name.',
    ],
    [
        'id'       => 'addaxiis-gst',
        'label'    => 'Addaxiis Trading Pvt. Ltd.',
        'title'    => 'GST Registration Certificate',
        'key'      => 'Registration Number (GSTIN)',
        'rows'     => [
            'Registration Number (GSTIN)' => '09AASCA7699G1ZR',
            'Legal Name'                  => 'Addaxiis Trading Private Limited',
            'Constitution of Business'    => 'Private Limited Company',
            'Principal Place of Business' => 'Tasveer Mahal, Sahed Fort, Aligarh, Uttar Pradesh 202001',
            'Type of Registration'        => 'Regular',
            'Valid From'                  => '1 August 2020 (no expiry)',
            'Issued By'                   => 'Government of India, Form GST REG-06',
        ],
        'image'    => 'addaxiis-gst-registration-certificate.webp',
        'img_w'    => 992, 'img_h' => 1412,
        'alt'      => 'GST registration certificate of Addaxiis Trading Private Limited, GSTIN 09AASCA7699G1ZR, issued 1 August 2020',
        'verify'   => 'https://services.gst.gov.in/services/searchtp',
        'verify_label' => 'Verify on GST Portal',
        'how'      => 'On the GST portal, choose <em>Search Taxpayer &rarr; Search by GSTIN/UIN</em> and enter <strong>09AASCA7699G1ZR</strong>.',
    ],
];

/** One certificate: details table + buttons on one side, the scan on the other. */
function render_certificate(array $c, int $num, string $cert_img, bool $flip): void { ?>
        <article id="<?= h($c['id']) ?>" class="about-split" style="gap:3.5rem;align-items:start;margin-top:3.5rem;scroll-margin-top:110px;">
          <div class="about-split__content <?= $flip ? 'reveal-right' : 'reveal-left' ?>" style="<?= $flip ? 'order:2;' : '' ?>">
            <span class="section-label">Certificate <?= sprintf('%02d', $num) ?> &middot; <?= h($c['label']) ?></span>
            <h3 class="section-title" style="font-size:clamp(1.6rem,3vw,2.2rem);"><?= h($c['title']) ?></h3>
            <div class="gold-divider"></div>

            <dl style="margin-top:1.75rem;background:#FFFFFF;border-radius:14px;box-shadow:var(--shadow-sm);overflow:hidden;">
              <?php foreach ($c['rows'] as $label => $value): ?>
                <div style="display:grid;grid-template-columns:minmax(140px,40%) 1fr;gap:1rem;padding:0.85rem 1.25rem;border-bottom:1px solid rgba(0,0,0,0.06);">
                  <dt style="font-size:0.85rem;color:var(--clr-text-secondary);font-weight:600;"><?= h($label) ?></dt>
                  <dd style="margin:0;font-size:0.95rem;color:var(--clr-charcoal);<?= $label === $c['key'] ? 'font-weight:700;letter-spacing:0.04em;' : 'font-weight:500;' ?>"><?= h($value) ?></dd>
                </div>
              <?php endforeach; ?>
            </dl>

            <div style="display:flex;flex-wrap:wrap;gap:0.75rem;margin-top:1.75rem;">
              <a href="<?= h($c['verify']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                <?= h($c['verify_label']) ?>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
              </a>
              <a href="<?= h($cert_img . $c['image']) ?>" target="_blank" rel="noopener" class="btn btn-outline">View Full Certificate</a>
            </div>
            <p style="margin-top:1rem;font-size:0.85rem;color:var(--clr-text-secondary);line-height:1.7;"><?= $c['how'] ?></p>
          </div>

          <div class="<?= $flip ? 'reveal-left' : 'reveal-right' ?>" style="<?= $flip ? 'order:1;' : '' ?>">
            <a href="<?= h($cert_img . $c['image']) ?>" target="_blank" rel="noopener"
               style="display:block;border-radius:16px;overflow:hidden;box-shadow:var(--shadow-lg);background:#FFFFFF;"
               aria-label="Open the <?= h($c['label'] . ' ' . $c['title']) ?> at full size">
              <img src="<?= h($cert_img . $c['image']) ?>" alt="<?= h($c['alt']) ?>"
                   loading="lazy" width="<?= (int) $c['img_w'] ?>" height="<?= (int) $c['img_h'] ?>"
                   style="width:100%;height:auto;display:block;">
            </a>
            <p style="text-align:center;margin-top:0.75rem;font-size:0.8rem;color:var(--clr-text-secondary);">Click the certificate to view it at full size.</p>
          </div>
        </article>
<?php }
?>
<!-- PAGE HERO -->
    <section class="page-hero" aria-label="Page header" style="position:relative;min-height:360px;display:flex;align-items:center;overflow:hidden;">
      <div class="container" style="position:relative;z-index:1;padding-top:5rem;padding-bottom:4rem;">
        <div class="reveal">
          <span class="script-text" style="font-size:1.5rem;color:#D93B3D;display:block;margin-bottom:0.5rem;">Registered &amp; Verified</span>
          <h1 style="font-family:'Playfair Display',serif;font-size:clamp(2rem,5vw,3.5rem);font-weight:800;color:#FFFFFF;line-height:1.15;margin-bottom:1.25rem;">Certifications &amp; Registrations</h1>
          <nav class="breadcrumb" aria-label="Breadcrumb">
            <ol style="list-style:none;display:flex;align-items:center;gap:0.5rem;padding:0;margin:0;flex-wrap:wrap;">
              <li><a href="<?= SITE_URL ?>/" style="color:rgba(255,255,255,0.6);text-decoration:none;font-size:0.875rem;">Home</a></li>
              <li style="color:rgba(255,255,255,0.4);font-size:0.875rem;" aria-hidden="true">/</li>
              <li style="color:#C0282A;font-size:0.875rem;font-weight:600;" aria-current="page">Certifications</li>
            </ol>
          </nav>
        </div>
      </div>
    </section>

    <!-- INTRO -->
    <section class="section bg-white" aria-labelledby="cert-intro-heading" style="padding-bottom:2rem;">
      <div class="container">
        <div class="text-center reveal" style="max-width:780px;margin:0 auto;">
          <span class="section-label">Buy With Confidence</span>
          <h2 class="section-title" id="cert-intro-heading">Registered With the Government of India</h2>
          <div class="gold-divider"></div>
          <p class="section-subtitle mt-4">
            Fabloom is registered under the Goods and Services Tax Act, and every order is billed with a proper GST tax invoice so business buyers can claim input tax credit. Fabloom is a group company of <strong>Addaxiis Trading Pvt. Ltd.</strong>, which holds our Importer-Exporter Code and handles export orders. You can check every number below yourself on the official government portals.
          </p>
          <div style="display:flex;justify-content:center;flex-wrap:wrap;gap:0.6rem;margin-top:1.75rem;">
            <a href="#fabloom-gst" class="tag tag-gold" style="text-decoration:none;">Fabloom GST</a>
            <a href="#addaxiis-iec" class="tag tag-gold" style="text-decoration:none;">Addaxiis IEC (Export)</a>
            <a href="#addaxiis-gst" class="tag tag-gold" style="text-decoration:none;">Addaxiis GST</a>
          </div>
        </div>
      </div>
    </section>

    <!-- FABLOOM -->
    <section class="section bg-cream" aria-labelledby="fabloom-heading">
      <div class="container">
        <div class="text-center reveal">
          <span class="section-label">Fabloom &middot; Bhagalpur, Bihar</span>
          <h2 class="section-title" id="fabloom-heading">Fabloom Registration</h2>
          <div class="gold-divider"></div>
        </div>
        <?php
        $n = 0;
        foreach ($fabloom_certs as $c) { render_certificate($c, ++$n, $cert_img, false); }
        ?>
      </div>
    </section>

    <!-- ADDAXIIS (GROUP COMPANY) -->
    <section class="section bg-white" aria-labelledby="addaxiis-heading">
      <div class="container">
        <div class="text-center reveal" style="max-width:780px;margin:0 auto;">
          <span class="section-label">Our Group Company</span>
          <h2 class="section-title" id="addaxiis-heading">Addaxiis Trading Pvt. Ltd.</h2>
          <div class="gold-divider"></div>
          <p class="section-subtitle mt-4">
            Fabloom is a group company of Addaxiis Trading Private Limited, Aligarh, Uttar Pradesh. Addaxiis is our export and trading company: export orders for Fabloom fabrics are invoiced and shipped through Addaxiis under its Importer-Exporter Code.
          </p>
        </div>
        <?php
        foreach ($addaxiis_certs as $c) { render_certificate($c, ++$n, $cert_img, false); }
        ?>
      </div>
    </section>

    <!-- CTA -->
    <section class="section bg-cream" aria-labelledby="cert-cta-heading">
      <div class="container">
        <div class="text-center reveal" style="max-width:680px;margin:0 auto;">
          <h2 class="section-title" id="cert-cta-heading">Need Documents for Vendor Registration?</h2>
          <div class="gold-divider"></div>
          <p class="section-subtitle mt-4">If your company needs our registration details for onboarding a new supplier, write to us and we will send what you need.</p>
          <div style="display:flex;justify-content:center;flex-wrap:wrap;gap:0.75rem;margin-top:2rem;">
            <a href="<?= SITE_URL ?>/contact" class="btn btn-primary">Contact Us</a>
            <a href="<?= SITE_URL ?>/enquiry" class="btn btn-outline">Send an Enquiry</a>
          </div>
        </div>
      </div>
    </section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
