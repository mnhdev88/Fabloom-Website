<?php
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Certifications & Registrations | Fabloom GST Registered Manufacturer';
$page_desc  = 'Fabloom is a GST-registered fabric manufacturer in Bhagalpur, Bihar. View our GST registration certificate (GSTIN 10ABIPH9309L1ZO) and verify it on the GST portal.';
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

$gst_rows = [
    'Registration Number (GSTIN)'   => '10ABIPH9309L1ZO',
    'Trade Name'                    => 'Fabloom',
    'Legal Name'                    => 'Mohammad Zakir Hussain',
    'Constitution of Business'      => 'Proprietorship',
    'Principal Place of Business'   => 'Amarpur Road, Mohiuddinpur, Bhagalpur, Bihar 813113',
    'Type of Registration'          => 'Regular',
    'Date of Liability'             => '14 September 2017',
    'Valid From'                    => '21 September 2017 (no expiry)',
    'Issued By'                     => 'Government of India, Form GST REG-06',
];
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
        <div class="text-center reveal" style="max-width:760px;margin:0 auto;">
          <span class="section-label">Buy With Confidence</span>
          <h2 class="section-title" id="cert-intro-heading">A Registered Manufacturer</h2>
          <div class="gold-divider"></div>
          <p class="section-subtitle mt-4">
            Fabloom is registered under the Goods and Services Tax Act, Government of India. Every order is billed with a proper GST tax invoice, so business buyers can claim input tax credit. You can check our registration yourself on the official GST portal.
          </p>
        </div>
      </div>
    </section>

    <!-- GST CERTIFICATE -->
    <section class="section bg-cream" aria-labelledby="gst-heading">
      <div class="container">
        <div class="about-split" style="gap:3.5rem;align-items:start;">
          <div class="about-split__content reveal-left">
            <span class="section-label">Certificate 01</span>
            <h2 class="section-title" id="gst-heading">GST Registration Certificate</h2>
            <div class="gold-divider"></div>

            <dl style="margin-top:1.75rem;background:#FFFFFF;border-radius:14px;box-shadow:var(--shadow-sm, 0 2px 10px rgba(0,0,0,0.06));overflow:hidden;">
              <?php foreach ($gst_rows as $label => $value): ?>
                <div style="display:grid;grid-template-columns:minmax(150px,42%) 1fr;gap:1rem;padding:0.85rem 1.25rem;border-bottom:1px solid rgba(0,0,0,0.06);">
                  <dt style="font-size:0.85rem;color:var(--clr-text-secondary);font-weight:600;"><?= h($label) ?></dt>
                  <dd style="margin:0;font-size:0.95rem;color:var(--clr-charcoal);font-weight:<?= $label === 'Registration Number (GSTIN)' ? '700;letter-spacing:0.04em' : '500' ?>;"><?= h($value) ?></dd>
                </div>
              <?php endforeach; ?>
            </dl>

            <div style="display:flex;flex-wrap:wrap;gap:0.75rem;margin-top:1.75rem;">
              <a href="https://services.gst.gov.in/services/searchtp" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                Verify on GST Portal
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
              </a>
              <a href="<?= SITE_URL ?>/assets/images/certifications/fabloom-gst-registration-certificate.webp" target="_blank" rel="noopener" class="btn btn-outline">View Full Certificate</a>
            </div>
            <p style="margin-top:1rem;font-size:0.85rem;color:var(--clr-text-secondary);line-height:1.7;">
              On the GST portal, choose <em>Search Taxpayer &rarr; Search by GSTIN/UIN</em> and enter <strong>10ABIPH9309L1ZO</strong>.
            </p>
          </div>

          <div class="reveal-right">
            <a href="<?= SITE_URL ?>/assets/images/certifications/fabloom-gst-registration-certificate.webp" target="_blank" rel="noopener"
               style="display:block;border-radius:16px;overflow:hidden;box-shadow:var(--shadow-lg);background:#FFFFFF;"
               aria-label="Open Fabloom GST registration certificate at full size">
              <img src="<?= SITE_URL ?>/assets/images/certifications/fabloom-gst-registration-certificate.webp"
                   alt="Fabloom GST registration certificate, Form GST REG-06, GSTIN 10ABIPH9309L1ZO, issued 21 September 2017"
                   loading="lazy" width="895" height="1260"
                   style="width:100%;height:auto;display:block;">
            </a>
            <p style="text-align:center;margin-top:0.75rem;font-size:0.8rem;color:var(--clr-text-secondary);">Click the certificate to view it at full size.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA -->
    <section class="section bg-white" aria-labelledby="cert-cta-heading">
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
