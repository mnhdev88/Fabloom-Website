<?php
/**
 * Copy for the collection pages: the Linen and Bhagalpur Silk hubs and every
 * product-type page under them. Structure (URL, hub, unit, live flag) is in
 * catalogue.php; this file is only what the pages say.
 *
 * Writing rules, so the pages earn citations from search and answer engines
 * without promising anything the mill has not confirmed:
 *   - 'lead' answers "what is this fabric" in its first sentence and can be
 *     quoted on its own.
 *   - Business facts (minimums, dispatch, payment) come from the same
 *     constants and wording as the rest of the site. No prices, widths or GSM
 *     are stated here unless they are already published for a product —
 *     those are confirmed per quality on the quotation.
 *   - A claim that needs a certificate or a confirmed composition goes on a
 *     page with 'live' => false in catalogue.php until it is confirmed.
 *
 * Keys per entry:
 *   title, desc       <title> and meta description
 *   kicker, h1, tagline  hero
 *   lead              opening answer paragraph
 *   image, image_alt  optional; only a photograph of this actual fabric
 *   specs             label => value
 *   sections          [['h' => heading, 'p' => [paragraphs]], ...]
 *   compare           optional comparison table: caption, head[], rows[][]
 *   uses              list of end uses
 *   care              one paragraph
 *   faqs              [['q' => ..., 'a' => ...], ...]
 *   related           page slugs to cross-link
 *   extra_products    optional product slugs filed in another category (e.g. a
 *                     block print on Kota Doria) to list on this page as well
 *   wa                prefilled WhatsApp message
 */

function catalogue_content(string $key): array
{
    $min = (int) MIN_ORDER_METRES;

    $woven_min  = "{$min} metres per colour";
    $dispatch   = 'Ready stock is dispatched within 2 to 5 working days of order confirmation; custom dyeing and weaving take longer and the lead time is confirmed on the order.';
    $swatch     = 'Ask for a physical swatch before a bulk order, especially when an exact shade or hand matters. Hand woven cloth and dye lots both vary slightly, and that is a property of the fabric rather than a defect.';

    $silk_care  = 'Dry clean pure silk for the first wash. After that it can be hand washed in cold water with a mild pH-neutral detergent: do not wring, bleach or dry it in direct sun, and press on the reverse at a low setting while slightly damp. Test a cut sample before washing a full length.';
    $linen_care = 'Linen can be machine washed on a gentle cycle in cool water, or hand washed, with a mild detergent and no bleach. Allow for some shrinkage on the first wash, or ask for a washed finish. Iron while slightly damp on a medium-hot setting. Linen softens with every wash.';
    $wear_care  = 'Dry clean for the first wash. Store folded in a cotton or muslin cloth rather than plastic, and refold along different lines every few months so the creases do not set into the fibre.';

    $all = [

        // ══════════════════════════════════════════════════════════
        // HUB: LINEN
        // ══════════════════════════════════════════════════════════
        'linen' => [
            'title'   => 'Linen Fabric Manufacturer in Bhagalpur, India | Fabloom',
            'desc'    => 'Bhagalpur linen direct from the maker: pure linen, handloom linen, linen cotton and furnishing linen, dyed to shade. From ' . $min . ' metres per colour. Ask for a swatch.',
            'kicker'  => 'The Linen Collection',
            'h1'      => 'Linen Fabrics',
            'tagline' => 'Pure linen, linen cotton and hand woven linen by the metre, and hand woven linen sarees and dupattas, from our own unit in Bhagalpur.',
            'lead'    => 'Fabloom is a linen fabric manufacturer in Bhagalpur, Bihar, supplying pure linen in 60 and 80 lea, a 60:40 linen cotton blend, hand woven linen and heavier furnishing linen by the metre, plus hand woven linen sarees and dupattas by the piece. Weaving, dyeing and finishing happen in house, so fabric is supplied direct to designers, boutiques, garment makers and exporters from ' . $woven_min . '.',
            'image'     => 'linen-fabric-hero.webp',
            'image_alt' => 'Pure linen fabric from Fabloom\'s Bhagalpur unit',
            'specs'   => [
                'Fibre'         => 'Pure linen (flax) and linen cotton blends',
                'Yarn counts'   => '60 lea and 80 lea, other counts on enquiry',
                'Weaves'        => 'Power loom and hand woven',
                'Finishes'      => 'Natural, bleached and dyed to shade',
                'Minimum order' => ucfirst($woven_min) . ' on fabric',
                'Sarees & dupattas' => 'Sold by the piece',
            ],
            'sections' => [
                [
                    'h' => 'Choosing the right linen',
                    'p' => [
                        'Pure linen is the coolest and most breathable of the natural fabrics, and the one that softens most with wear. Choose it by yarn count first: the higher the lea count, the finer and smoother the cloth. Our 60 lea suits shirting, kurtas and dresses, and 80 lea gives a lighter, finer fabric with more drape.',
                        'Where a softer hand, fewer creases or a keener price matter more than a 100% linen label, the 60:40 linen cotton blend is the practical choice. For texture and character, hand woven linen carries the natural slub of the handloom. For curtains, upholstery and cushions, furnishing linen is woven heavier so it hangs and wears well.',
                    ],
                ],
                [
                    'h' => 'Bhagalpur linen, direct from the weavers',
                    'p' => [
                        'Bhagalpur is best known for tussar silk, but its weavers work in linen too. Bhagalpur linen is linen cloth woven in and around the city, on handlooms and power looms, and it ranges from fine shirting to textured furnishing fabric.',
                        'As a linen fabric supplier with its own unit in the city, Fabloom sells direct. You can ask which loom a quality is woven on, see a swatch, and agree the shade and finish with the people making it.',
                    ],
                ],
                [
                    'h' => 'Made in our own unit',
                    'p' => [
                        'Fabloom has been weaving in Bhagalpur since 1979. Linen is woven, dyed and finished in house at Mohiuddin Pur, so a buyer can ask for a custom shade, a washed finish or a print on the same order, and deal with the people who make the cloth.',
                        'The same unit block prints, digitally prints and hand paints fabric, which is why many of our linen buyers order plain linen and printed linen together.',
                    ],
                ],
            ],
            'compare' => [
                'caption' => 'Fabloom linen qualities compared',
                'head'    => ['Quality', 'What it is', 'Best for'],
                'rows'    => [
                    ['Pure linen, 60 lea', '100% linen in a medium-fine yarn', 'Shirting, kurtas, dresses, sarees'],
                    ['Pure linen, 80 lea', '100% linen in a finer yarn: lighter, smoother, more drape', 'Premium shirting, summer dresses, sarees'],
                    ['Linen cotton 60:40', 'Linen blended with cotton', 'Softer garments that crease less, uniforms, home textiles'],
                    ['Hand woven linen', 'Linen woven on the handloom, with a natural slub', 'Kurtas, sarees, stoles, artisan collections'],
                    ['Furnishing linen', 'Heavier, textured linen', 'Curtains, upholstery, cushions, table linen'],
                ],
            ],
            'uses' => ['Shirting and kurtas', 'Dresses and co-ord sets', 'Sarees and dupattas', 'Curtains and upholstery', 'Cushions and table linen', 'Export and private-label collections'],
            'care' => $linen_care,
            'faqs' => [
                [
                    'q' => 'What is Bhagalpur linen?',
                    'a' => 'Bhagalpur linen is linen fabric woven in Bhagalpur, Bihar, a weaving city best known for tussar silk. It is made on both handlooms and power looms. Fabloom supplies it as pure linen, hand woven linen, linen cotton and heavier furnishing linen.',
                ],
                [
                    'q' => 'What is lea count in linen fabric?',
                    'a' => 'Lea count is the measure of linen yarn fineness: the number of 300-yard hanks of yarn that weigh one pound. The higher the lea, the finer the yarn, so 80 lea linen is finer, lighter and smoother than 60 lea linen. Fabloom weaves pure linen in 60 and 80 lea.',
                ],
                [
                    'q' => 'What is the difference between pure linen and linen cotton fabric?',
                    'a' => 'Pure linen is 100% flax fibre: the coolest, most breathable and most textured option, and it creases readily. Linen cotton blends linen with cotton, which gives a softer hand, fewer creases and a lower price while keeping much of linen\'s look. Fabloom supplies both, including a 60:40 linen cotton blend.',
                ],
                [
                    'q' => 'What is the minimum order for linen fabric from Fabloom?',
                    'a' => "The minimum order is {$min} metres per design and colour on woven linen, because a shorter length cannot be cut from the loom lot. Linen sarees and dupattas are sold by the piece.",
                ],
                [
                    'q' => 'Can Fabloom dye linen to a custom shade?',
                    'a' => "Yes. Linen is dyed in Fabloom's own unit in Bhagalpur, so it can be dyed to a shade reference against the {$min}-metre minimum per colour. Ask for a swatch before bulk production.",
                ],
            ],
            'related' => [],
            'wa'      => 'Hello Fabloom, I would like a quotation for linen fabric.',
        ],

        // ══════════════════════════════════════════════════════════
        // HUB: BHAGALPUR SILK
        // ══════════════════════════════════════════════════════════
        'bhagalpur-silk' => [
            'title'   => 'Bhagalpur Silk Fabric Manufacturer | Tussar, Ghicha, Matka & Eri Silk | Fabloom',
            'desc'    => 'Hand woven Bhagalpur silk from the mill: desi tussar, ghicha, matka, eri silk cotton and tussar silk cotton fabric by the metre, and tussar silk sarees and dupattas. Woven by Fabloom in Bhagalpur since 1979.',
            'kicker'  => 'The Silk Collection',
            'h1'      => 'Bhagalpur Silk',
            'tagline' => 'Hand woven desi tussar, ghicha, matka and eri silk fabric, and tussar silk sarees and dupattas, from the looms of India\'s Silk City.',
            'lead'    => 'Bhagalpur silk is the hand woven silk of Bhagalpur, Bihar, a weaving centre known for more than a century as India\'s Silk City and above all for tussar. Fabloom weaves it in house: desi tussar, ghicha, matka, eri silk cotton and tussar silk cotton fabric by the metre, and hand woven tussar silk sarees and dupattas by the piece.',
            'image'     => 'silk-fabric-hero.webp',
            'image_alt' => 'Hand woven Bhagalpur silk fabric from Fabloom',
            'specs'   => [
                'Silks'         => 'Desi tussar, ghicha, matka, eri',
                'Blends'        => 'Tussar silk cotton, eri silk cotton',
                'Weave'         => 'Hand woven',
                'Finishes'      => 'Natural, dyed to shade, printed',
                'Minimum order' => ucfirst($woven_min) . ' on fabric',
                'Sarees & dupattas' => 'Sold by the piece',
            ],
            'sections' => [
                [
                    'h' => 'The silks of Bhagalpur',
                    'p' => [
                        'Each Bhagalpur silk starts from a different yarn, and the yarn decides the cloth. Tussar is reeled from the cocoon of the wild tasar silkworm and has a natural golden sheen. Ghicha is drawn by hand from tussar cocoons that cannot be reeled, so it is thicker and nubbier. Matka is hand spun from mulberry silk waste and has a coarse, rustic hand. Eri is spun from the open cocoon of the castor-fed eri silkworm and feels soft, matte and warm.',
                        'Blending silk with cotton makes a lighter, softer and more affordable cloth that keeps the character of the silk, which is why tussar silk cotton and eri silk cotton are popular for kurtas, shirts and stoles.',
                    ],
                ],
                [
                    'h' => 'Woven in Bhagalpur since 1979',
                    'p' => [
                        'Fabloom has woven silk in Bhagalpur since 1979, on handlooms at its own unit at Mohiuddin Pur. Because weaving, dyeing, printing and finishing all happen in house, a buyer can order natural silk, silk dyed to a shade, or silk block printed or hand painted, from one supplier.',
                    ],
                ],
            ],
            'compare' => [
                'caption' => 'Types of Bhagalpur silk compared',
                'head'    => ['Silk', 'Where the yarn comes from', 'Look and feel', 'Best for'],
                'rows'    => [
                    ['Desi tussar', 'Reeled from cocoons of the wild Indian tasar silkworm', 'Natural gold sheen, fine texture', 'Sarees, dupattas, kurtas, jackets'],
                    ['Ghicha', 'Hand drawn from tussar cocoons that cannot be reeled', 'Thick and thin, nubby, matte', 'Jackets, sarees, stoles, textured kurtas'],
                    ['Matka', 'Hand spun from mulberry silk waste', 'Coarse, rustic, heavier hand', 'Kurtas, jackets, sarees, furnishing'],
                    ['Eri silk cotton', 'Spun eri silk blended with cotton', 'Soft, matte, breathable', 'Shirts, kurtas, stoles, dresses'],
                    ['Tussar silk cotton', 'Tussar silk combined with cotton', 'Light, soft, with a tussar sheen', 'Kurtas, sarees, summer wear'],
                ],
            ],
            'uses' => ['Sarees and dupattas', 'Kurtas and jackets', 'Shirts and stoles', 'Bridal and festive collections', 'Cushions and furnishing accents', 'Export and designer collections'],
            'care' => $silk_care,
            'faqs' => [
                [
                    'q' => 'What is Bhagalpur silk?',
                    'a' => 'Bhagalpur silk is silk hand woven in and around Bhagalpur, Bihar, known as India\'s Silk City. It is best known for tussar silk, with its natural golden sheen, and the cluster also weaves ghicha, matka and eri silk and silk cotton blends. Fabloom has woven Bhagalpur silk since 1979.',
                ],
                [
                    'q' => 'What is the difference between tussar, ghicha and matka silk?',
                    'a' => 'Tussar is reeled as a continuous filament from the cocoon of the wild tasar silkworm and has a smooth golden sheen. Ghicha is drawn by hand from tussar cocoons that cannot be reeled, so it is thicker and nubbier. Matka is hand spun from mulberry silk waste and has the coarsest, most rustic texture of the three.',
                ],
                [
                    'q' => 'What is desi tussar silk?',
                    'a' => 'Desi tussar is tussar silk made from Indian tasar yarn, from silkworms reared on forest trees in eastern and central India, rather than from imported tussar yarn. It has a deeper gold tone and a more natural texture, and it is the traditional yarn of Bhagalpur weaving.',
                ],
                [
                    'q' => 'What is the minimum order for Bhagalpur silk fabric?',
                    'a' => "The minimum order is {$min} metres per design and colour on woven silk fabric. Silk sarees and dupattas are sold by the piece, and quantities for boutiques and retailers are quoted on enquiry.",
                ],
            ],
            'related' => [],
            'wa'      => 'Hello Fabloom, I would like a quotation for Bhagalpur silk fabric.',
        ],

        // ══════════════════════════════════════════════════════════
        // LINEN PAGES
        // ══════════════════════════════════════════════════════════
        'pure-linen-fabric' => [
            'title'   => '60 Lea & 80 Lea Pure Linen Fabric Manufacturer | Fabloom',
            'desc'    => 'Pure linen fabric in 60 lea and 80 lea, woven, dyed and finished by Fabloom in Bhagalpur. Natural, bleached or dyed to your shade, from ' . $min . ' metres per colour.',
            'kicker'  => 'Linen Fabrics',
            'h1'      => 'Pure Linen Fabric: 60 Lea & 80 Lea',
            'tagline' => '100% linen by the metre in 60 and 80 lea, natural, bleached or dyed to your shade.',
            'lead'    => 'Pure linen fabric is woven entirely from flax yarn, and Fabloom supplies it in two yarn counts: 60 lea, a medium-fine linen for shirting, kurtas and dresses, and 80 lea, a finer, lighter linen with more drape. Both are woven and dyed in our own unit in Bhagalpur and sold by the metre from ' . $woven_min . '.',
            'image'     => 'products/linen-solid-dyed.webp',
            'image_alt' => 'Solid dyed pure linen fabric from Fabloom',
            'specs'   => [
                'Fibre'         => '100% linen (flax)',
                'Yarn counts'   => '60 lea and 80 lea; other counts on enquiry',
                'Finishes'      => 'Natural, bleached, dyed to shade, washed',
                'Sold'          => 'By the metre',
                'Minimum order' => ucfirst($woven_min),
                'Custom work'   => 'Custom shades, prints and widths',
            ],
            'sections' => [
                [
                    'h' => '60 lea or 80 lea?',
                    'p' => [
                        'Lea is the count system for linen yarn: the number of 300-yard hanks that weigh one pound. A higher lea means a finer yarn, so 80 lea cloth is lighter, smoother and more fluid than 60 lea.',
                        'Choose 60 lea for everyday shirting, kurtas, dresses and co-ord sets that should have body and the familiar linen texture. Choose 80 lea for premium shirting, summer dresses and sarees where a finer surface and softer drape matter. If you are unsure, ask for swatches of both.',
                    ],
                ],
                [
                    'h' => 'Dyed and finished in house',
                    'p' => [
                        'Pure linen is supplied natural, bleached or dyed in our own dye unit, either from our colour range or to your shade reference. A washed finish softens the hand and pre-shrinks the cloth. The same linen can also be block printed, digitally printed or hand painted in house.',
                    ],
                ],
            ],
            'uses' => ['Shirting', 'Kurtas and tunics', 'Dresses and co-ord sets', 'Trousers', 'Sarees', 'Private-label and export collections'],
            'care' => $linen_care,
            'faqs' => [
                [
                    'q' => 'Is 60 lea or 80 lea linen better for shirts?',
                    'a' => 'Both make good shirts. 60 lea linen has more body and the classic linen texture, which suits casual and everyday shirting. 80 lea linen is finer, lighter and smoother, which suits premium and formal shirting. Request a swatch of each to compare the hand.',
                ],
                [
                    'q' => 'What does lea count mean in linen?',
                    'a' => 'Lea count measures linen yarn fineness: the number of 300-yard hanks that weigh one pound. The higher the number, the finer the yarn and the lighter and smoother the woven cloth.',
                ],
                [
                    'q' => 'Is Fabloom pure linen 100% linen?',
                    'a' => 'Yes. Fabloom pure linen is woven from 100% linen (flax) yarn. Where a blend is wanted for a softer hand or lower price, Fabloom also supplies a separate 60:40 linen cotton fabric.',
                ],
                [
                    'q' => 'Does pure linen wrinkle?',
                    'a' => 'Yes. Pure linen creases readily, which is a property of the flax fibre rather than a fault, and the creases soften as the fibre relaxes with washing. For a crisper look ask for a washed finish, or consider the linen cotton blend.',
                ],
            ],
            'related' => ['linen-cotton-fabric', 'handwoven-linen-fabric', 'linen-sarees'],
            'wa'      => 'Hello Fabloom, I would like a quotation for pure linen fabric (60 / 80 lea).',
        ],

        'linen-cotton-fabric' => [
            'title'   => 'Linen Cotton Blend Fabric (60:40) Manufacturer | Fabloom',
            'desc'    => '60:40 linen cotton blend fabric from Fabloom, Bhagalpur: softer than pure linen, creases less, dyes evenly. Natural or dyed to shade, from ' . $min . ' metres per colour.',
            'kicker'  => 'Linen Fabrics',
            'h1'      => 'Linen Cotton Fabric (60:40)',
            'tagline' => 'The look of linen with a softer hand and fewer creases, by the metre.',
            'lead'    => 'Linen cotton fabric is a blend of linen and cotton yarn, and Fabloom\'s is a 60:40 linen cotton. It keeps much of linen\'s cool, textured look while the cotton makes it softer, quicker to relax its creases and more economical than pure linen. It is woven and dyed in Bhagalpur and sold by the metre from ' . $woven_min . '.',
            'specs'   => [
                'Composition'   => '60:40 linen cotton',
                'Finishes'      => 'Natural, bleached, dyed to shade',
                'Sold'          => 'By the metre',
                'Minimum order' => ucfirst($woven_min),
                'Custom work'   => 'Custom shades and prints',
            ],
            'sections' => [
                [
                    'h' => 'Why choose a linen cotton blend',
                    'p' => [
                        'Pure linen is the coolest fabric there is, but it creases quickly and its hand can feel crisp when new. Adding cotton softens the cloth, reduces creasing and brings the price down, while the linen keeps it breathable and gives it a natural slub.',
                        'That balance makes linen cotton the working fabric for garments that are worn and washed often: shirts, kurtas, uniforms, children\'s wear and everyday dresses, as well as cushion covers, table linen and other home textiles.',
                    ],
                ],
                [
                    'h' => 'Dyes and prints evenly',
                    'p' => [
                        'Cotton takes dye readily, so linen cotton dyes to a full, even shade. It is also an excellent base for block printing and digital printing, both of which Fabloom does in house on the same order.',
                    ],
                ],
            ],
            'uses' => ['Shirts and kurtas', 'Everyday dresses', 'Uniforms and workwear', 'Children\'s wear', 'Cushion covers and table linen', 'Printed collections'],
            'care' => $linen_care,
            'faqs' => [
                [
                    'q' => 'What is linen cotton fabric?',
                    'a' => 'Linen cotton fabric is woven from a blend of linen and cotton. It has the cool, textured look of linen with a softer hand, fewer creases and a lower price than pure linen. Fabloom supplies a 60:40 linen cotton blend.',
                ],
                [
                    'q' => 'Does linen cotton wrinkle less than pure linen?',
                    'a' => 'Yes. The cotton in a linen cotton blend makes the fabric crease less and relax its creases faster than 100% linen, though it will still show some natural linen texture.',
                ],
                [
                    'q' => 'Is linen cotton fabric good for summer?',
                    'a' => 'Yes. Both linen and cotton are breathable natural fibres that absorb moisture, so a linen cotton blend stays cool in Indian summer heat while being softer against the skin than pure linen.',
                ],
            ],
            'related' => ['pure-linen-fabric', 'handwoven-linen-fabric', 'furnishing-linen-fabric'],
            'wa'      => 'Hello Fabloom, I would like a quotation for 60:40 linen cotton fabric.',
        ],

        'handwoven-linen-fabric' => [
            'title'   => 'Pure Hand Woven Linen Fabric | Handloom Linen from Bhagalpur | Fabloom',
            'desc'    => 'Pure hand woven linen fabric from Fabloom\'s handlooms in Bhagalpur, with a natural slub in every length. Natural or dyed to shade, from ' . $min . ' metres per colour.',
            'kicker'  => 'Linen Fabrics',
            'h1'      => 'Pure Hand Woven Linen Fabric',
            'tagline' => 'Linen woven on the handloom, with the natural slub and character no power loom gives.',
            'lead'    => 'Hand woven linen, also called handloom linen, is pure linen woven on a handloom rather than a power loom, which gives the cloth a natural slub, a softer irregular texture and a character that varies slightly from length to length. Fabloom weaves it at its own unit in Bhagalpur and supplies it by the metre from ' . $woven_min . ', natural or dyed to shade.',
            'image'     => 'products/linen-khadi.webp',
            'image_alt' => 'Pure hand woven khadi linen fabric with a natural slub, from Fabloom',
            'specs'   => [
                'Fibre'         => '100% linen (flax)',
                'Weave'         => 'Hand woven on the handloom',
                'Character'     => 'Natural slub and texture',
                'Finishes'      => 'Natural undyed or dyed to shade',
                'Sold'          => 'By the metre',
                'Minimum order' => ucfirst($woven_min),
            ],
            'sections' => [
                [
                    'h' => 'What the handloom adds',
                    'p' => [
                        'On a handloom every pick is beaten in by the weaver rather than a machine, so the cloth carries small variations in density and a natural slub. That is the texture buyers of hand woven linen are looking for, and it is why no two lengths are exactly alike.',
                        'Hand woven linen breathes like any pure linen, softens beautifully with washing, and makes garments and sarees with a quiet, crafted look that sells on its own story.',
                    ],
                ],
                [
                    'h' => 'Handloom linen for shirts and kurtas',
                    'p' => [
                        'Handloom linen makes a relaxed, breathable shirt with visible texture. For shirting, tell us you want a closer weave and ask for a swatch, then check the drape and how much light shows through before you confirm the quantity.',
                    ],
                ],
                [
                    'h' => 'For artisan and slow-fashion collections',
                    'p' => [
                        'Designers use hand woven linen for kurtas, sarees, stoles, jackets and limited collections where the provenance of the cloth matters. It can be dyed, block printed or hand painted in house at Fabloom.',
                    ],
                ],
            ],
            'uses' => ['Shirts', 'Kurtas and tunics', 'Sarees and stoles', 'Jackets and co-ord sets', 'Artisan and slow-fashion collections', 'Cushion covers', 'Export collections'],
            'care' => $linen_care,
            'faqs' => [
                [
                    'q' => 'Is handloom linen the same as hand woven linen?',
                    'a' => 'Yes. Both names describe linen woven by a weaver on a handloom. Khadi linen goes one step further: the yarn is hand spun as well as the cloth being hand woven.',
                ],
                [
                    'q' => 'What is the difference between hand woven and power loom linen?',
                    'a' => 'Hand woven linen is woven on a handloom by a weaver, which gives it a natural slub, slight irregularity and a softer texture. Power loom linen is woven by machine and is more uniform. Both are pure linen; the handloom adds character.',
                ],
                [
                    'q' => 'Are slubs in hand woven linen a defect?',
                    'a' => 'No. Slubs and small variations in texture are inherent to hand woven linen and are what distinguish it from machine-woven cloth. Genuine faults, such as a running weaving fault or a hole, are replaced when reported within 48 hours of delivery.',
                ],
                [
                    'q' => 'Can hand woven linen be dyed to a custom colour?',
                    'a' => "Yes. Fabloom dyes hand woven linen in its own unit in Bhagalpur, to a shade reference, against the {$min}-metre minimum per colour.",
                ],
            ],
            'related' => ['pure-linen-fabric', 'linen-sarees', 'linen-dupattas'],
            'wa'      => 'Hello Fabloom, I would like a quotation for hand woven linen fabric.',
        ],

        'furnishing-linen-fabric' => [
            'title'   => 'Home Furnishing Linen Fabric for Curtains & Upholstery | Fabloom',
            'desc'    => 'Pure linen furnishing fabric for curtains, upholstery, cushions and table linen, woven heavier and textured by Fabloom in Bhagalpur. From ' . $min . ' metres per colour.',
            'kicker'  => 'Linen Fabrics',
            'h1'      => 'Home Furnishing Linen Fabric',
            'tagline' => 'Heavier, textured pure linen for curtains, upholstery, cushions and table linen.',
            'lead'    => 'Furnishing linen is pure linen woven heavier and more textured than dress linen, so it hangs well as curtains, holds its shape on upholstery and wears well on cushions and table linen. Fabloom weaves it in Bhagalpur and supplies it by the metre from ' . $woven_min . ', natural or dyed to shade, to interior designers, furnishing brands and exporters.',
            'image'     => 'furnishing-linen-hero.webp',
            'image_alt' => 'Textured pure linen furnishing fabric from Fabloom',
            'specs'   => [
                'Fibre'         => 'Pure linen',
                'Weight'        => 'Heavier furnishing weights, around 200 GSM and above',
                'Texture'       => 'Open and textured weaves',
                'Finishes'      => 'Natural, dyed to shade, printed',
                'Sold'          => 'By the metre',
                'Minimum order' => ucfirst($woven_min),
            ],
            'sections' => [
                [
                    'h' => 'Why linen for the home',
                    'p' => [
                        'Linen is strong, it softens rather than wears out with use, and its natural texture and matte surface give a room a relaxed, considered look. It filters light softly as curtains and breathes on upholstery, which makes it comfortable in a warm climate.',
                        'For furnishing, weight matters: choose around 200 GSM and above for upholstery and heavier curtains, and a lighter, more open weave for sheer or unlined curtains. Ask for swatches to see the drape in your setting.',
                    ],
                ],
                [
                    'h' => 'Printed and dyed for interiors',
                    'p' => [
                        'Furnishing linen can be dyed to match a scheme, or block printed and digitally printed in house, which lets an interior designer specify a coordinated set of plains and prints from one mill.',
                    ],
                ],
            ],
            'uses' => ['Curtains and drapes', 'Upholstery', 'Cushion covers', 'Table linen and runners', 'Bedspreads and throws', 'Hospitality and export furnishing'],
            'care' => 'Dry clean upholstery and lined curtains. Unlined curtains, cushion covers and table linen can be washed gently in cool water; allow for shrinkage on the first wash or ask for a pre-washed finish, and iron while slightly damp.',
            'faqs' => [
                [
                    'q' => 'What GSM linen is best for curtains and upholstery?',
                    'a' => 'Choose around 200 GSM and above for upholstery and heavier curtains, where the fabric needs to hold its shape and wear well. Lighter linen suits sheer or unlined curtains. Fabloom\'s furnishing linen is woven at these heavier weights.',
                ],
                [
                    'q' => 'Is linen good for upholstery?',
                    'a' => 'Yes. Linen is one of the strongest natural fibres, it breathes, and it softens with use. A heavier furnishing linen of around 200 GSM or more is recommended for upholstery.',
                ],
                [
                    'q' => 'Does linen curtain fabric shrink?',
                    'a' => 'Linen can shrink on its first wash. Allow for this when making up unlined curtains, dry clean lined curtains, or ask Fabloom for a pre-washed finish.',
                ],
            ],
            'related' => ['pure-linen-fabric', 'linen-cotton-fabric', 'handwoven-linen-fabric'],
            'wa'      => 'Hello Fabloom, I would like a quotation for linen furnishing fabric.',
        ],

        // DRAFT — 'live' => false in catalogue.php until a GOTS / OCS
        // certificate is confirmed. Fill in the certificate before publishing.
        'organic-linen-fabric' => [
            'title'   => 'Organic Linen Fabric Manufacturer | Certified | Fabloom',
            'desc'    => 'Certified organic linen fabric from Fabloom, Bhagalpur, woven from organically grown flax. Natural or dyed, from ' . $min . ' metres per colour.',
            'kicker'  => 'Linen Fabrics',
            'h1'      => 'Pure Organic Linen Fabric',
            'tagline' => 'Linen woven from organically grown flax, certified and traceable.',
            'lead'    => 'Organic linen is linen woven from flax grown without synthetic pesticides or fertilisers, and certified so the claim can be traced from fibre to fabric. Fabloom supplies certified organic linen by the metre from ' . $woven_min . '.',
            'specs'   => [
                'Fibre'         => '100% organic linen (flax)',
                'Certification' => 'CONFIRM: certificate standard and number',
                'Sold'          => 'By the metre',
                'Minimum order' => ucfirst($woven_min),
            ],
            'sections' => [
                [
                    'h' => 'What makes linen organic',
                    'p' => [
                        'Flax is already one of the lowest-input fibre crops, but organic linen goes further: the flax is grown on certified organic land, and a certification standard tracks it through spinning, weaving and dyeing so the finished fabric can carry the claim.',
                        'CONFIRM before publishing: which standard (GOTS or OCS), the certificate number, and whether dyed organic linen uses certified dyes.',
                    ],
                ],
            ],
            'uses' => ['Shirting and dresses', 'Babywear', 'Sustainable and export collections', 'Bed and table linen'],
            'care' => $linen_care,
            'faqs' => [
                [
                    'q' => 'What is organic linen?',
                    'a' => 'Organic linen is linen woven from flax grown without synthetic pesticides or fertilisers, and certified under a standard such as GOTS or OCS so the organic claim can be traced through the supply chain.',
                ],
            ],
            'related' => ['pure-linen-fabric', 'handwoven-linen-fabric'],
            'wa'      => 'Hello Fabloom, I would like a quotation for organic linen fabric.',
        ],

        'linen-sarees' => [
            'title'   => 'Pure Hand Woven Linen Sarees from Bhagalpur | Fabloom',
            'desc'    => 'Pure hand woven linen sarees from Fabloom\'s looms in Bhagalpur: breathable, light and made for Indian summers. For retail, boutiques and bulk orders.',
            'kicker'  => 'Sarees & Dupattas',
            'h1'      => 'Pure Hand Woven Linen Sarees',
            'tagline' => 'Breathable, easy to drape and made on the handloom in Bhagalpur.',
            'lead'    => 'A linen saree is a saree woven from linen yarn, and it is one of the coolest sarees to wear in Indian heat: light, breathable and easy to drape, with a crisp texture that softens over time. Fabloom hand weaves pure linen sarees at its own unit in Bhagalpur and supplies them by the piece to customers, boutiques and retailers.',
            'specs'   => [
                'Fibre'       => 'Pure linen',
                'Weave'       => 'Hand woven',
                'Sold'        => 'By the piece',
                'Colours and designs' => 'Current range and made to order on enquiry',
                'Boutique and bulk orders' => 'Quoted on enquiry',
            ],
            'sections' => [
                [
                    'h' => 'Why a linen saree',
                    'p' => [
                        'Linen moves air and absorbs moisture better than any other common saree fabric, which makes a linen saree comfortable through a full working day in summer. It drapes cleanly, holds a neat pleat and has an understated, natural texture that suits office wear as well as day functions.',
                        'Hand weaving gives each saree a slight natural slub, so no two are exactly alike.',
                    ],
                ],
                [
                    'h' => 'For boutiques and retailers',
                    'p' => [
                        'Fabloom supplies linen sarees to boutiques and retailers as well as individual customers. Because the unit also dyes, block prints and hand paints in house, colours and finishes can be developed for a boutique\'s own range; send your requirement through the enquiry form.',
                    ],
                ],
            ],
            'uses' => ['Office and everyday wear', 'Summer functions', 'Boutique and retail ranges', 'Gifting'],
            'care' => 'Dry clean for the first wash; after that a linen saree can be hand washed gently in cool water with a mild detergent. Iron while slightly damp, and store folded in cotton cloth.',
            'faqs' => [
                [
                    'q' => 'Are linen sarees good for summer?',
                    'a' => 'Yes. Linen is the most breathable common saree fabric: it lets air through and absorbs moisture, so a linen saree stays cool and comfortable in Indian summer heat.',
                ],
                [
                    'q' => 'How do you wash a linen saree?',
                    'a' => 'Dry clean a linen saree for its first wash. After that it can be hand washed in cool water with a mild detergent, without wringing or bleach, and ironed while slightly damp.',
                ],
                [
                    'q' => 'Does Fabloom supply linen sarees to boutiques?',
                    'a' => 'Yes. Fabloom supplies hand woven linen sarees by the piece to boutiques and retailers as well as individual buyers, with quantities, colours and pricing confirmed on enquiry.',
                ],
            ],
            'related' => ['linen-dupattas', 'handwoven-linen-fabric', 'pure-linen-fabric'],
            'wa'      => 'Hello Fabloom, I am interested in your hand woven linen sarees.',
        ],

        'linen-dupattas' => [
            'title'   => 'Pure Hand Woven Linen Dupattas | Fabloom Bhagalpur',
            'desc'    => 'Pure hand woven linen dupattas from Fabloom, Bhagalpur: light, breathable and easy to style. For retail, boutiques and bulk orders.',
            'kicker'  => 'Sarees & Dupattas',
            'h1'      => 'Pure Hand Woven Linen Dupattas',
            'tagline' => 'Light, breathable dupattas woven on the handloom in Bhagalpur.',
            'lead'    => 'A linen dupatta is a dupatta woven from linen yarn: light, breathable and with a soft, natural texture that pairs with kurtas and suits in cotton, linen or silk. Fabloom hand weaves pure linen dupattas in Bhagalpur and supplies them by the piece to customers, boutiques and retailers.',
            'specs'   => [
                'Fibre'       => 'Pure linen',
                'Weave'       => 'Hand woven',
                'Sold'        => 'By the piece',
                'Colours and designs' => 'Current range and made to order on enquiry',
                'Boutique and bulk orders' => 'Quoted on enquiry',
            ],
            'sections' => [
                [
                    'h' => 'An everyday dupatta that breathes',
                    'p' => [
                        'Linen is cool against the skin and light on the shoulder, which makes a linen dupatta comfortable all day in warm weather. Its matte texture works with plain and printed suits alike, and it softens with every wash.',
                        'Fabloom\'s own block printing, digital printing and hand brush work mean linen dupattas can be developed in colours and prints for a boutique\'s range.',
                    ],
                ],
            ],
            'uses' => ['Everyday suits and kurtas', 'Office wear', 'Boutique and retail ranges', 'Gifting'],
            'care' => $wear_care,
            'faqs' => [
                [
                    'q' => 'Is a linen dupatta good for summer?',
                    'a' => 'Yes. Linen is light and breathable and absorbs moisture, so a linen dupatta stays comfortable in hot weather and pairs well with cotton and linen suits.',
                ],
                [
                    'q' => 'Does Fabloom supply linen dupattas in bulk?',
                    'a' => 'Yes. Fabloom supplies hand woven linen dupattas by the piece to boutiques and retailers as well as individual buyers, with quantities and pricing confirmed on enquiry.',
                ],
            ],
            'related' => ['linen-sarees', 'handwoven-linen-fabric', 'silk-dupattas'],
            'wa'      => 'Hello Fabloom, I am interested in your hand woven linen dupattas.',
        ],

        // ══════════════════════════════════════════════════════════
        // SILK PAGES
        // ══════════════════════════════════════════════════════════
        'tussar-silk-fabric' => [
            'title'   => 'Pure Hand Woven Desi Tussar Silk Fabric | Bhagalpur | Fabloom',
            'desc'    => 'Pure hand woven desi tussar silk fabric from Fabloom\'s looms in Bhagalpur, with the natural golden sheen of Indian tasar yarn. Natural or dyed, from ' . $min . ' metres per colour.',
            'kicker'  => 'Bhagalpur Silk',
            'h1'      => 'Pure Hand Woven Desi Tussar Silk Fabric',
            'tagline' => 'The signature silk of Bhagalpur, woven from Indian tasar yarn.',
            'lead'    => 'Desi tussar silk is silk woven from Indian tasar yarn, reeled from the cocoons of the wild tasar silkworm, which feeds on forest trees such as arjun, asan and sal. It has a natural golden sheen and a fine, lively texture. Fabloom hand weaves desi tussar at its unit in Bhagalpur, the traditional home of tussar weaving, and supplies it by the metre from ' . $woven_min . '.',
            'image'     => 'products/silk-tussar.webp',
            'image_alt' => 'Raw tussar silk fabric with a natural golden sheen, from Fabloom',
            'specs'   => [
                'Fibre'         => 'Pure tussar silk, Indian (desi) tasar yarn',
                'Weave'         => 'Hand woven',
                'Natural colour'=> 'Golden beige',
                'Finishes'      => 'Natural or dyed to shade',
                'Sold'          => 'By the metre',
                'Minimum order' => ucfirst($woven_min),
            ],
            'sections' => [
                [
                    'h' => 'What makes tussar "desi"',
                    'p' => [
                        'Desi means Indian. Desi tussar is made from yarn of the Indian tasar silkworm, reared in the forests of eastern and central India, rather than from imported tussar yarn. The Indian yarn has a deeper gold tone and a more natural, slightly irregular texture, and it is the yarn Bhagalpur\'s weavers have used for generations.',
                        'Because tussar is a wild silk, its natural colour is a golden beige rather than white. Dyed over that base, colours take on a warm depth.',
                    ],
                ],
                [
                    'h' => 'Woven by hand in Bhagalpur',
                    'p' => [
                        'Fabloom weaves tussar on handlooms at its own unit at Mohiuddin Pur, Bhagalpur. Tussar can also be woven with ghicha in the weft for a textured cloth, dyed to shade, or block printed and hand painted in house.',
                    ],
                ],
            ],
            'uses' => ['Sarees and dupattas', 'Kurtas and jackets', 'Festive and bridal wear', 'Shirts and stoles', 'Designer and export collections'],
            'care' => $silk_care,
            'faqs' => [
                [
                    'q' => 'What is desi tussar silk?',
                    'a' => 'Desi tussar silk is woven from Indian tasar yarn, reeled from the cocoons of the wild tasar silkworm, rather than from imported tussar yarn. It has a deeper golden tone and a more natural texture, and it is the traditional silk of Bhagalpur.',
                ],
                [
                    'q' => 'Is tussar silk the same as mulberry silk?',
                    'a' => 'No. Tussar is a wild silk with a natural golden colour and a textured hand. Mulberry silk comes from cultivated silkworms fed on mulberry leaves; it is smoother, whiter in its raw state and takes dye more evenly.',
                ],
                [
                    'q' => 'How can I tell genuine tussar silk?',
                    'a' => 'Genuine tussar has a natural golden-beige base colour, a slightly uneven texture and a soft, dull-to-lustrous sheen. A burn test is the surest check: silk burns slowly, smells like burning hair and leaves a crushable ash, while polyester melts into a hard bead. Fabloom will send a swatch for you to test.',
                ],
            ],
            'related' => ['ghicha-silk-fabric', 'tussar-silk-cotton-fabric', 'tussar-silk-sarees'],
            'wa'      => 'Hello Fabloom, I would like a quotation for desi tussar silk fabric.',
        ],

        // DRAFT — 'live' => false until the Munga yarn composition is
        // confirmed. Replace every CONFIRM line before publishing.
        'munga-silk-fabric' => [
            'title'   => 'Munga Silk Fabric | Hand Woven in Bhagalpur | Fabloom',
            'desc'    => 'Hand woven Munga silk fabric from Fabloom\'s looms in Bhagalpur. Natural or dyed, from ' . $min . ' metres per colour.',
            'kicker'  => 'Bhagalpur Silk',
            'h1'      => 'Munga Silk Fabric',
            'tagline' => 'Hand woven Munga silk from Bhagalpur.',
            'lead'    => 'Munga silk is a hand woven silk from Bhagalpur. CONFIRM: describe the yarn composition and how Munga differs from tussar in look and feel. Fabloom weaves it at its own unit in Bhagalpur and supplies it by the metre from ' . $woven_min . '.',
            'specs'   => [
                'Fibre'         => 'CONFIRM: yarn composition',
                'Weave'         => 'Hand woven',
                'Sold'          => 'By the metre',
                'Minimum order' => ucfirst($woven_min),
            ],
            'sections' => [
                [
                    'h' => 'About Munga silk',
                    'p' => [
                        'CONFIRM: two or three sentences on the yarn, the sheen and texture, the natural colour, and what Munga is used for.',
                    ],
                ],
            ],
            'uses' => ['Sarees and dupattas', 'Kurtas', 'Festive wear'],
            'care' => $silk_care,
            'faqs' => [
                [
                    'q' => 'Is Munga silk the same as Muga silk from Assam?',
                    'a' => 'No. Muga silk comes from the Assam silkworm and is a Geographical Indication registered to Assam. Munga is the name used in the Bhagalpur trade for its own hand woven silk. CONFIRM: what Munga is made of.',
                ],
            ],
            'related' => ['tussar-silk-fabric', 'munga-silk-sarees', 'silk-dupattas'],
            'wa'      => 'Hello Fabloom, I would like a quotation for Munga silk fabric.',
        ],

        'ghicha-silk-fabric' => [
            'title'   => 'Pure Hand Woven Ghicha Silk Fabric | Bhagalpur | Fabloom',
            'desc'    => 'Pure hand woven ghicha (giccha) silk fabric from Fabloom, Bhagalpur: hand drawn tussar yarn with a thick-and-thin, nubby texture. From ' . $min . ' metres per colour.',
            'kicker'  => 'Bhagalpur Silk',
            'h1'      => 'Pure Hand Woven Ghicha Silk Fabric',
            'tagline' => 'Hand drawn tussar yarn with a thick-and-thin, nubby texture.',
            'lead'    => 'Ghicha silk, also spelt giccha or gicha, is silk woven from ghicha yarn: tussar silk drawn out by hand from cocoons that cannot be reeled as a continuous filament. The hand-drawn yarn is thick and thin, so the cloth has a nubby, matte, rustic texture that is unmistakable. Fabloom hand weaves ghicha in Bhagalpur and supplies it by the metre from ' . $woven_min . '.',
            'specs'   => [
                'Fibre'         => 'Pure tussar silk, hand drawn ghicha yarn',
                'Weave'         => 'Hand woven',
                'Texture'       => 'Thick and thin, nubby, matte',
                'Finishes'      => 'Natural or dyed to shade',
                'Sold'          => 'By the metre',
                'Minimum order' => ucfirst($woven_min),
            ],
            'sections' => [
                [
                    'h' => 'How ghicha yarn is made',
                    'p' => [
                        'Not every tussar cocoon can be reeled into the long continuous filament used for smooth tussar. Ghicha yarn is drawn from those cocoons by hand, and drawing it by hand is what makes it uneven: thicker in places, finer in others, with small knots and slubs.',
                        'Woven on its own, or used in the weft against a tussar warp, ghicha gives the cloth a deep, irregular texture and a matte sheen. It is heavier in hand than fine tussar and has a strong, natural look.',
                    ],
                ],
                [
                    'h' => 'Where ghicha works best',
                    'p' => [
                        'Designers use ghicha for jackets, textured kurtas, stoles and sarees, and as a statement texture in festive and menswear collections. Its natural tone dyes to rich, earthy shades, and it takes block printing well.',
                    ],
                ],
            ],
            'uses' => ['Jackets and Nehru jackets', 'Textured kurtas', 'Sarees and stoles', 'Menswear', 'Cushions and furnishing accents'],
            'care' => $silk_care,
            'faqs' => [
                [
                    'q' => 'What is ghicha silk?',
                    'a' => 'Ghicha silk, also spelt giccha or gicha, is woven from tussar silk yarn drawn out by hand from cocoons that cannot be reeled as a continuous filament. The hand-drawn yarn is thick and thin, giving the fabric a nubby, matte, rustic texture.',
                ],
                [
                    'q' => 'What is the difference between ghicha and tussar silk?',
                    'a' => 'Both come from the tussar silkworm. Smooth tussar is reeled from the cocoon as a long continuous filament, while ghicha is drawn by hand from cocoons that cannot be reeled. Ghicha is therefore thicker, more uneven and more textured, with a more matte surface.',
                ],
                [
                    'q' => 'Is ghicha silk pure silk?',
                    'a' => 'Yes. Ghicha yarn is pure tussar silk; it differs from reeled tussar only in how the yarn is drawn from the cocoon.',
                ],
            ],
            'related' => ['tussar-silk-fabric', 'matka-silk-fabric', 'tussar-silk-sarees'],
            'wa'      => 'Hello Fabloom, I would like a quotation for ghicha silk fabric.',
        ],

        'matka-silk-fabric' => [
            'title'   => 'Pure Hand Woven Matka Silk Fabric | Bhagalpur | Fabloom',
            'desc'    => 'Pure hand woven matka silk fabric from Fabloom, Bhagalpur: hand spun from mulberry silk with a coarse, rustic texture. Natural or dyed, from ' . $min . ' metres per colour.',
            'kicker'  => 'Bhagalpur Silk',
            'h1'      => 'Pure Hand Woven Matka Silk Fabric',
            'tagline' => 'Hand spun mulberry silk with a coarse, rustic texture.',
            'lead'    => 'Matka silk is a coarse, textured silk woven from yarn hand spun from mulberry silk waste: the short fibres left from cocoons that cannot be reeled. Hand spinning leaves the yarn thick and irregular, so the cloth has a rough, rustic hand and a soft matte sheen. Fabloom hand weaves matka in Bhagalpur and supplies it by the metre from ' . $woven_min . '.',
            'specs'   => [
                'Fibre'         => 'Pure mulberry silk, hand spun matka yarn',
                'Weave'         => 'Hand woven',
                'Texture'       => 'Coarse, slubbed, rustic',
                'Finishes'      => 'Natural or dyed to shade',
                'Sold'          => 'By the metre',
                'Minimum order' => ucfirst($woven_min),
            ],
            'sections' => [
                [
                    'h' => 'A silk that uses the whole cocoon',
                    'p' => [
                        'Matka yarn is spun by hand from mulberry silk fibre that would otherwise be waste, so nothing of the cocoon is lost. The spinning leaves thick slubs and uneven twist in the yarn, and that is what gives matka its distinctive, earthy texture.',
                        'Because it is mulberry silk, matka takes dye well and evenly for a textured silk, from soft naturals to deep jewel tones.',
                    ],
                ],
                [
                    'h' => 'Where matka works best',
                    'p' => [
                        'Matka has body and a strong texture, so it suits structured kurtas, jackets, sarees with a handloom look, and furnishing such as cushions and upholstery panels. It is often chosen for menswear and for collections that want silk without shine.',
                    ],
                ],
            ],
            'uses' => ['Kurtas and jackets', 'Sarees', 'Menswear', 'Cushions and upholstery panels', 'Designer collections'],
            'care' => $silk_care,
            'faqs' => [
                [
                    'q' => 'What is matka silk?',
                    'a' => 'Matka silk is a coarse, textured silk woven from yarn hand spun from mulberry silk waste. Hand spinning leaves the yarn thick and irregular, giving the fabric a rough, rustic hand and a matte sheen.',
                ],
                [
                    'q' => 'What is the difference between matka and tussar silk?',
                    'a' => 'Matka is hand spun from mulberry silk waste and is coarse and rustic, while tussar is reeled from the cocoon of the wild tasar silkworm and is smoother with a natural golden sheen. Matka dyes more evenly; tussar keeps a warm gold base.',
                ],
                [
                    'q' => 'Is matka silk good for kurtas?',
                    'a' => 'Yes. Matka has enough body to hold a structured shape, breathes like any silk, and its rustic texture suits kurtas, jackets and menswear in particular.',
                ],
            ],
            'related' => ['ghicha-silk-fabric', 'tussar-silk-fabric', 'eri-silk-cotton-fabric'],
            'wa'      => 'Hello Fabloom, I would like a quotation for matka silk fabric.',
        ],

        'eri-silk-cotton-fabric' => [
            'title'   => 'Eri Silk Cotton Fabric | Ahimsa Silk Blend | Fabloom',
            'desc'    => 'Hand woven eri silk cotton fabric from Fabloom, Bhagalpur: spun eri (ahimsa) silk blended with cotton for a soft, matte, breathable cloth. From ' . $min . ' metres per colour.',
            'kicker'  => 'Bhagalpur Silk',
            'h1'      => 'Eri Silk Cotton Fabric',
            'tagline' => 'Soft, matte eri silk blended with cotton for a breathable everyday cloth.',
            'lead'    => 'Eri silk cotton is a fabric woven from eri silk and cotton. Eri silk comes from the eri silkworm, which feeds on castor leaves and is reared mainly in Assam and north-east India; its cocoon is open at one end, so the yarn is spun rather than reeled, and the moth can leave before the cocoon is used, which is why eri is called ahimsa or peace silk. Blended with cotton, it makes a soft, matte, breathable cloth. Fabloom supplies it by the metre from ' . $woven_min . '.',
            'specs'   => [
                'Fibre'         => 'Eri silk and cotton',
                'Weave'         => 'Hand woven',
                'Texture'       => 'Soft, matte, slightly woolly',
                'Finishes'      => 'Natural or dyed to shade',
                'Sold'          => 'By the metre',
                'Minimum order' => ucfirst($woven_min),
            ],
            'sections' => [
                [
                    'h' => 'Why eri is called ahimsa silk',
                    'p' => [
                        'Most silk is reeled from a closed cocoon as one continuous filament. The eri cocoon is open at one end, so its fibre is spun like cotton or wool instead of reeled, and the moth can emerge before the cocoon is processed. That is why eri is known as ahimsa (non-violent) or peace silk.',
                        'Spinning gives eri a soft, matte, slightly woolly hand and good warmth for its weight, quite unlike the sheen of reeled silk.',
                    ],
                ],
                [
                    'h' => 'What the cotton adds',
                    'p' => [
                        'Blending eri with cotton makes the cloth lighter, cooler and more economical, so it works as an everyday fabric for shirts, kurtas and dresses while keeping the softness and story of eri silk.',
                    ],
                ],
            ],
            'uses' => ['Shirts and kurtas', 'Dresses', 'Stoles and scarves', 'Sustainable and export collections', 'Babywear'],
            'care' => 'Hand wash gently in cool water with a mild detergent, or dry clean. Do not wring or bleach, dry in shade and iron on a low to medium setting.',
            'faqs' => [
                [
                    'q' => 'What is eri silk?',
                    'a' => 'Eri silk comes from the eri silkworm, which feeds on castor leaves and is reared mainly in Assam and north-east India. Its cocoon is open at one end, so the yarn is spun rather than reeled, giving a soft, matte, slightly woolly silk.',
                ],
                [
                    'q' => 'Why is eri silk called ahimsa or peace silk?',
                    'a' => 'Because the eri cocoon is open at one end and its fibre is spun rather than reeled, the moth can leave the cocoon before it is processed. That is why eri is known as ahimsa, or peace, silk.',
                ],
                [
                    'q' => 'What is eri silk cotton fabric used for?',
                    'a' => 'Eri silk cotton is soft, breathable and matte, so it is used for shirts, kurtas, dresses, stoles and sustainable collections, where it gives the feel of silk at an everyday weight.',
                ],
            ],
            'related' => ['tussar-silk-cotton-fabric', 'matka-silk-fabric', 'linen-cotton-fabric'],
            'wa'      => 'Hello Fabloom, I would like a quotation for eri silk cotton fabric.',
        ],

        'tussar-silk-cotton-fabric' => [
            'title'   => 'Tussar Silk Cotton Fabric | Hand Woven in Bhagalpur | Fabloom',
            'desc'    => 'Hand woven tussar silk cotton fabric from Fabloom, Bhagalpur: the sheen of tussar with the lightness and ease of cotton. From ' . $min . ' metres per colour.',
            'kicker'  => 'Bhagalpur Silk',
            'h1'      => 'Tussar Silk Cotton Fabric',
            'tagline' => 'The sheen of tussar with the lightness and ease of cotton.',
            'lead'    => 'Tussar silk cotton is a fabric woven from tussar silk and cotton together. It keeps the natural sheen and texture of tussar but is lighter, softer and more affordable than pure tussar, and easier to wear in warm weather. Fabloom hand weaves it in Bhagalpur and supplies it by the metre from ' . $woven_min . '.',
            'specs'   => [
                'Fibre'         => 'Tussar silk and cotton',
                'Weave'         => 'Hand woven',
                'Look'          => 'Light tussar sheen, soft hand',
                'Finishes'      => 'Natural or dyed to shade',
                'Sold'          => 'By the metre',
                'Minimum order' => ucfirst($woven_min),
            ],
            'sections' => [
                [
                    'h' => 'Silk character at an everyday weight',
                    'p' => [
                        'Combining tussar with cotton gives a cloth that drapes softly and breathes like cotton while catching the light like silk. It is lighter than pure tussar and easier to look after, which makes it a favourite for summer kurtas, sarees and dresses.',
                        'Its natural tone dyes to warm, muted shades, and it prints beautifully, by hand block or digitally, in Fabloom\'s own unit.',
                    ],
                ],
            ],
            'uses' => ['Kurtas and tunics', 'Summer sarees', 'Dresses', 'Dupattas and stoles', 'Printed collections'],
            'care' => 'Dry clean for the first wash. After that hand wash gently in cold water with a mild detergent, do not wring, dry in shade and iron on the reverse at a low to medium setting.',
            'faqs' => [
                [
                    'q' => 'What is tussar silk cotton?',
                    'a' => 'Tussar silk cotton is a fabric woven from tussar silk and cotton together. It has the natural sheen and texture of tussar but is lighter, softer and more affordable than pure tussar silk.',
                ],
                [
                    'q' => 'Is tussar silk cotton good for summer?',
                    'a' => 'Yes. The cotton makes it lighter and more breathable than pure tussar, so tussar silk cotton is comfortable for summer kurtas, sarees and dresses.',
                ],
            ],
            'related' => ['tussar-silk-fabric', 'eri-silk-cotton-fabric', 'tussar-silk-sarees'],
            'wa'      => 'Hello Fabloom, I would like a quotation for tussar silk cotton fabric.',
        ],

        'tussar-silk-sarees' => [
            'title'   => 'Pure Hand Woven Desi Tussar Silk Sarees | Bhagalpuri | Fabloom',
            'desc'    => 'Pure hand woven desi tussar silk sarees from Fabloom\'s looms in Bhagalpur, with the natural golden sheen of Indian tasar silk. For retail, boutiques and bulk orders.',
            'kicker'  => 'Sarees & Dupattas',
            'h1'      => 'Pure Hand Woven Desi Tussar Silk Sarees',
            'tagline' => 'The Bhagalpuri tussar saree, hand woven from Indian tasar silk.',
            'lead'    => 'A desi tussar silk saree is a saree hand woven from Indian tasar silk yarn, with the natural golden sheen and fine texture that made Bhagalpur famous as India\'s Silk City. Fabloom hand weaves pure desi tussar sarees at its own unit in Bhagalpur and supplies them by the piece to customers, boutiques and retailers.',
            'specs'   => [
                'Fibre'       => 'Pure desi tussar silk',
                'Weave'       => 'Hand woven',
                'Sold'        => 'By the piece',
                'Colours and designs' => 'Current range and made to order on enquiry',
                'Boutique and bulk orders' => 'Quoted on enquiry',
            ],
            'sections' => [
                [
                    'h' => 'The Bhagalpuri tussar saree',
                    'p' => [
                        'Tussar is the silk Bhagalpur is known for, and the tussar saree is its best-known product. The wild tasar silk gives the saree a warm golden base, a light, crisp drape and a texture that looks rich without being heavy, which makes it suitable for festive occasions, office wear and gifting alike.',
                        'Every saree is hand woven, so each carries the small variations of the handloom.',
                    ],
                ],
                [
                    'h' => 'For boutiques and retailers',
                    'p' => [
                        'Fabloom supplies tussar silk sarees to boutiques and retailers as well as individual customers. With dyeing, block printing and hand painting in house, colours and finishes can be developed for a boutique\'s own range; send your requirement through the enquiry form.',
                    ],
                ],
            ],
            'uses' => ['Festive and wedding wear', 'Office wear', 'Gifting', 'Boutique and retail ranges'],
            'care' => $wear_care,
            'faqs' => [
                [
                    'q' => 'What is a Bhagalpuri tussar silk saree?',
                    'a' => 'A Bhagalpuri tussar silk saree is a saree hand woven in Bhagalpur, Bihar, from tussar silk, the wild silk with a natural golden sheen that the town is famous for. Desi tussar sarees use Indian tasar yarn.',
                ],
                [
                    'q' => 'How do I care for a tussar silk saree?',
                    'a' => 'Dry clean a tussar silk saree. Store it folded in a cotton or muslin cloth rather than plastic, and refold it along different lines every few months so the creases do not set.',
                ],
                [
                    'q' => 'Does Fabloom supply tussar silk sarees to boutiques?',
                    'a' => 'Yes. Fabloom supplies hand woven desi tussar silk sarees by the piece to boutiques and retailers as well as individual buyers, with quantities, designs and pricing confirmed on enquiry.',
                ],
            ],
            'related' => ['tussar-silk-fabric', 'silk-dupattas', 'ghicha-silk-fabric'],
            'wa'      => 'Hello Fabloom, I am interested in your desi tussar silk sarees.',
        ],

        // DRAFT — 'live' => false until the Munga yarn composition is confirmed.
        'munga-silk-sarees' => [
            'title'   => 'Pure Hand Woven Munga Silk Sarees | Bhagalpur | Fabloom',
            'desc'    => 'Pure hand woven Munga silk sarees from Fabloom\'s looms in Bhagalpur. For retail, boutiques and bulk orders.',
            'kicker'  => 'Sarees & Dupattas',
            'h1'      => 'Pure Hand Woven Munga Silk Sarees',
            'tagline' => 'Hand woven Munga silk sarees from Bhagalpur.',
            'lead'    => 'A Munga silk saree is a saree hand woven in Bhagalpur from Munga silk. CONFIRM: what Munga is made of and how it looks and drapes. Fabloom hand weaves Munga silk sarees at its own unit and supplies them by the piece to customers, boutiques and retailers.',
            'specs'   => [
                'Fibre'       => 'CONFIRM: yarn composition',
                'Weave'       => 'Hand woven',
                'Sold'        => 'By the piece',
                'Boutique and bulk orders' => 'Quoted on enquiry',
            ],
            'sections' => [
                [
                    'h' => 'About the Munga silk saree',
                    'p' => [
                        'CONFIRM: two or three sentences on the look, drape and occasions for a Munga saree.',
                    ],
                ],
            ],
            'uses' => ['Festive and wedding wear', 'Gifting', 'Boutique and retail ranges'],
            'care' => $wear_care,
            'faqs' => [
                [
                    'q' => 'Is a Munga silk saree the same as a Muga silk saree?',
                    'a' => 'No. Muga silk comes from the Assam silkworm and is a Geographical Indication registered to Assam. Munga is the name used in the Bhagalpur trade for its own hand woven silk. CONFIRM: what Munga is made of.',
                ],
            ],
            'related' => ['munga-silk-fabric', 'tussar-silk-sarees', 'silk-dupattas'],
            'wa'      => 'Hello Fabloom, I am interested in your Munga silk sarees.',
        ],

        'silk-dupattas' => [
            'title'   => 'Pure Hand Woven Tussar & Munga Silk Dupattas | Bhagalpur | Fabloom',
            'desc'    => 'Pure hand woven desi tussar and Munga silk dupattas from Fabloom\'s looms in Bhagalpur. For retail, boutiques and bulk orders.',
            'kicker'  => 'Sarees & Dupattas',
            'h1'      => 'Pure Hand Woven Tussar & Munga Silk Dupattas',
            'tagline' => 'Hand woven silk dupattas from the looms of Bhagalpur.',
            'lead'    => 'A tussar silk dupatta is a dupatta hand woven from tussar silk, with its natural golden sheen and light, crisp drape, and it lifts a plain suit or kurta instantly. Fabloom hand weaves pure desi tussar and Munga silk dupattas at its unit in Bhagalpur and supplies them by the piece to customers, boutiques and retailers.',
            'specs'   => [
                'Silks'       => 'Desi tussar and Munga',
                'Weave'       => 'Hand woven',
                'Sold'        => 'By the piece',
                'Colours and designs' => 'Current range and made to order on enquiry',
                'Boutique and bulk orders' => 'Quoted on enquiry',
            ],
            'sections' => [
                [
                    'h' => 'A silk dupatta to dress up any suit',
                    'p' => [
                        'A hand woven silk dupatta is the simplest way to make a plain cotton or linen suit festive. Tussar brings a warm golden sheen and a texture that photographs beautifully, and it is light enough to wear all day.',
                        'With dyeing, block printing and hand brush work in house, Fabloom can develop silk dupattas in colours and prints for a boutique\'s range.',
                    ],
                ],
            ],
            'uses' => ['Festive and wedding wear', 'Pairing with plain suits and kurtas', 'Gifting', 'Boutique and retail ranges'],
            'care' => $wear_care,
            'faqs' => [
                [
                    'q' => 'How do I care for a tussar silk dupatta?',
                    'a' => 'Dry clean a tussar silk dupatta, and store it folded in a cotton or muslin cloth rather than plastic. Refold it every few months so creases do not set into the silk.',
                ],
                [
                    'q' => 'Does Fabloom supply silk dupattas to boutiques?',
                    'a' => 'Yes. Fabloom supplies hand woven tussar and Munga silk dupattas by the piece to boutiques and retailers as well as individual buyers, with quantities and pricing confirmed on enquiry.',
                ],
            ],
            'related' => ['tussar-silk-sarees', 'tussar-silk-fabric', 'linen-dupattas'],
            'wa'      => 'Hello Fabloom, I am interested in your tussar and Munga silk dupattas.',
        ],

        // ══════════════════════════════════════════════════════════
        // HUB: CHANDERI
        // Woven on Fabloom's own looms (confirmed 2026-11-15). The copy
        // describes Chanderi as a weave and never claims Chanderi as origin.
        // ══════════════════════════════════════════════════════════
        'chanderi' => [
            'title'   => 'Chanderi Fabric Manufacturer | Pure & Mul Chanderi Fabric, Sarees, Suits | Fabloom',
            'desc'    => 'Pure Chanderi and mul Chanderi fabric by the metre, and mul Chanderi sarees and suits, woven on Fabloom\'s own looms. Sheer, light and lustrous, from ' . $min . ' metres per colour.',
            'kicker'  => 'The Chanderi Collection',
            'h1'      => 'Chanderi',
            'tagline' => 'Sheer, light Chanderi and soft mul Chanderi by the metre, plus mul Chanderi sarees and suits.',
            'lead'    => 'Chanderi is a fine, lightweight fabric with a sheer, glossy transparency, woven from silk and cotton yarns and prized for sarees, suits and dupattas. Fabloom weaves pure Chanderi and the softer mul Chanderi on its own looms, supplies both by the metre from ' . $woven_min . ', and makes mul Chanderi sarees and suits sold by the piece.',
            'specs'   => [
                'Qualities'     => 'Pure Chanderi and mul Chanderi',
                'Fibre'         => 'Silk and cotton yarns; composition confirmed per quality',
                'Character'     => 'Sheer, light, with a soft sheen',
                'Finishes'      => 'Natural, dyed to shade, block printed, shibori',
                'Minimum order' => ucfirst($woven_min) . ' on fabric',
                'Sarees & suits'=> 'Sold by the piece',
            ],
            'sections' => [
                [
                    'h' => 'What makes Chanderi',
                    'p' => [
                        'Chanderi is woven with very fine yarns, so the cloth is light and slightly transparent, with a gentle sheen that catches the light. It drapes softly and stays cool, which is why it is one of the most popular fabrics for summer sarees, suits and dupattas, and for festive wear that should not feel heavy.',
                        'Mul Chanderi is the softer member of the family: woven with fine mul cotton, it is more fluid and gentler on the skin, and it takes block printing and hand dyeing beautifully.',
                    ],
                ],
                [
                    'h' => 'Woven, dyed and finished in house',
                    'p' => [
                        'Fabloom weaves Chanderi on its own looms, then dyes, block prints, shibori dyes or embroiders it with chikan work in house, so a buyer can order plain Chanderi, printed Chanderi and finished sarees and suits from one supplier.',
                    ],
                ],
            ],
            'compare' => [
                'caption' => 'Chanderi qualities compared',
                'head'    => ['Quality', 'What it is', 'Best for'],
                'rows'    => [
                    ['Pure Chanderi', 'Sheer silk and cotton weave with a soft sheen', 'Sarees, suits, dupattas, festive wear'],
                    ['Mul Chanderi', 'Softer, finer Chanderi woven with mul cotton', 'Printed suits, sarees, kurtas, summer wear'],
                    ['Banarasi Chanderi', 'Chanderi ground with Banarasi-style woven motifs', 'Festive suits, sarees and dupattas'],
                ],
            ],
            'uses' => ['Sarees and dupattas', 'Suits and kurtas', 'Festive and occasion wear', 'Block printed collections', 'Sheer curtains'],
            'care' => $silk_care,
            'faqs' => [
                [
                    'q' => 'What is Chanderi fabric?',
                    'a' => 'Chanderi is a fine, lightweight fabric with a sheer, glossy transparency, woven from silk and cotton yarns. It is light, cool and drapes softly, which makes it a favourite for sarees, suits and dupattas.',
                ],
                [
                    'q' => 'What is the difference between Chanderi and mul Chanderi?',
                    'a' => 'Mul Chanderi is a softer, finer Chanderi woven with fine mul cotton. It is more fluid and gentler on the skin than standard Chanderi, which has a crisper hand and more sheen.',
                ],
                [
                    'q' => 'Is Chanderi fabric good for summer?',
                    'a' => 'Yes. Chanderi is woven from very fine yarns, so it is light, airy and cool to wear, which makes it one of the most popular fabrics for summer suits and sarees.',
                ],
                [
                    'q' => 'What is the minimum order for Chanderi fabric from Fabloom?',
                    'a' => "The minimum order is {$min} metres per design and colour on woven Chanderi fabric. Mul Chanderi sarees and suits are sold by the piece.",
                ],
            ],
            'related' => [],
            'extra_products' => ['mul-chanderi-multiblock-print'],
            'wa'      => 'Hello Fabloom, I would like a quotation for Chanderi fabric.',
        ],

        'chanderi-fabric' => [
            'title'   => 'Pure Chanderi Fabric Manufacturer | By the Metre | Fabloom',
            'desc'    => 'Pure Chanderi fabric woven on Fabloom\'s own looms: sheer, light and lustrous, natural or dyed to shade, from ' . $min . ' metres per colour.',
            'kicker'  => 'Chanderi',
            'h1'      => 'Pure Chanderi Fabric',
            'tagline' => 'Sheer, light and lustrous Chanderi by the metre.',
            'lead'    => 'Pure Chanderi fabric is a fine, sheer weave of silk and cotton yarns with a soft, glossy transparency and a light, cool drape. Fabloom weaves it on its own looms and supplies it by the metre from ' . $woven_min . ', natural or dyed to your shade.',
            'specs'   => [
                'Fibre'         => 'Silk and cotton yarns; composition confirmed per quality',
                'Character'     => 'Sheer, light, soft sheen',
                'Finishes'      => 'Natural, dyed to shade, printed',
                'Sold'          => 'By the metre',
                'Minimum order' => ucfirst($woven_min),
            ],
            'sections' => [
                [
                    'h' => 'Why designers choose Chanderi',
                    'p' => [
                        'Chanderi gives a garment lightness and a quiet shine at the same time. It layers well, holds a gathered or pleated shape without bulk, and looks rich without weighing on the wearer, which makes it a staple for suits, sarees, dupattas and festive kurtas.',
                        'Because the weave is so fine, Chanderi is usually lined for kurtas and dresses, and worn unlined as a dupatta or saree.',
                    ],
                ],
                [
                    'h' => 'Dyed, printed and finished in house',
                    'p' => [
                        'Chanderi can be dyed to a shade reference, block printed, shibori dyed or embroidered with chikan work in Fabloom\'s own unit, on the same order as the plain fabric.',
                    ],
                ],
            ],
            'uses' => ['Suits and kurtas', 'Sarees and dupattas', 'Festive wear', 'Sheer curtains', 'Printed collections'],
            'care' => $silk_care,
            'faqs' => [
                [
                    'q' => 'What is Chanderi fabric made of?',
                    'a' => 'Chanderi is woven from fine silk and cotton yarns, which give it its sheer, lustrous look and light drape. The exact composition of each Fabloom quality is confirmed on the quotation.',
                ],
                [
                    'q' => 'Does Chanderi need a lining?',
                    'a' => 'Chanderi is sheer, so kurtas and dresses are usually lined, while dupattas and sarees are worn unlined.',
                ],
                [
                    'q' => 'Can Chanderi be dyed to a custom colour?',
                    'a' => "Yes. Fabloom dyes Chanderi in its own unit to a shade reference, against the {$min}-metre minimum per colour.",
                ],
            ],
            'related' => ['mul-chanderi-fabric', 'banarasi-chanderi-fabric', 'mul-chanderi-suits'],
            'wa'      => 'Hello Fabloom, I would like a quotation for pure Chanderi fabric.',
        ],

        'mul-chanderi-fabric' => [
            'title'   => 'Pure Mul Chanderi Fabric | Soft Chanderi by the Metre | Fabloom',
            'desc'    => 'Pure mul Chanderi fabric woven on Fabloom\'s own looms: softer and more fluid than standard Chanderi, ideal for printing and dyeing. From ' . $min . ' metres per colour.',
            'kicker'  => 'Chanderi',
            'h1'      => 'Pure Mul Chanderi Fabric',
            'tagline' => 'The softest Chanderi, made for printing, dyeing and summer wear.',
            'lead'    => 'Mul Chanderi is a soft, fine Chanderi woven with mul cotton, so it is more fluid and gentler on the skin than standard Chanderi while keeping its sheer lightness. Fabloom weaves it on its own looms and supplies it by the metre from ' . $woven_min . ', natural, dyed or printed.',
            'specs'   => [
                'Fibre'         => 'Fine mul cotton in a Chanderi weave',
                'Weight'        => 'Sheer, around 80 GSM',
                'Character'     => 'Soft, sheer, fluid',
                'Finishes'      => 'Natural, dyed, block printed, shibori',
                'Sold'          => 'By the metre',
                'Minimum order' => ucfirst($woven_min),
            ],
            'sections' => [
                [
                    'h' => 'Softer than Chanderi, just as light',
                    'p' => [
                        'Mul is the name for very fine, soft cotton. Woven in the Chanderi way, it makes a sheer fabric with a gentle, fluid drape that feels comfortable all day, which is why mul Chanderi is a favourite for everyday suits and summer sarees.',
                        'Its smooth, even surface takes dye and print cleanly. Fabloom\'s own multiblock printed mul Chanderi is built up colour by colour from separate carved blocks.',
                    ],
                ],
            ],
            'uses' => ['Printed suits', 'Summer sarees', 'Kurtas and dresses', 'Dupattas', 'Block printed collections'],
            'care' => 'Hand wash gently in cold water with a mild detergent, or dry clean. Do not wring; dry in shade and iron on a low to medium setting.',
            'faqs' => [
                [
                    'q' => 'What is mul Chanderi?',
                    'a' => 'Mul Chanderi is a soft, fine Chanderi woven with mul cotton. It is sheer and light like Chanderi, but more fluid and gentler on the skin.',
                ],
                [
                    'q' => 'Is mul Chanderi good for block printing?',
                    'a' => 'Yes. Mul Chanderi has a smooth, even surface that takes block printing and dyeing cleanly, and Fabloom block prints it in house, including multiblock prints.',
                ],
            ],
            'related' => ['chanderi-fabric', 'mul-chanderi-suits', 'mul-chanderi-sarees'],
            'extra_products' => ['mul-chanderi-multiblock-print'],
            'wa'      => 'Hello Fabloom, I would like a quotation for mul Chanderi fabric.',
        ],

        'mul-chanderi-sarees' => [
            'title'   => 'Pure Mul Chanderi Sarees | Soft & Light | Fabloom',
            'desc'    => 'Pure mul Chanderi sarees woven by Fabloom: soft, light and easy to drape, plain, dyed or block printed. For retail, boutiques and bulk orders.',
            'kicker'  => 'Sarees, Suits & Dupattas',
            'h1'      => 'Pure Mul Chanderi Sarees',
            'tagline' => 'Soft, light sarees that drape easily through a long summer day.',
            'lead'    => 'A mul Chanderi saree is a saree woven from mul Chanderi, the softest Chanderi, so it is light, sheer and fluid, and comfortable to wear all day in warm weather. Fabloom weaves mul Chanderi sarees on its own looms and supplies them by the piece to customers, boutiques and retailers.',
            'specs'   => [
                'Fabric'      => 'Pure mul Chanderi',
                'Sold'        => 'By the piece',
                'Colours and designs' => 'Plain, dyed, block printed or shibori, on enquiry',
                'Boutique and bulk orders' => 'Quoted on enquiry',
            ],
            'sections' => [
                [
                    'h' => 'An everyday saree that still feels special',
                    'p' => [
                        'Mul Chanderi is light enough for office wear and daytime functions, and its sheer surface gives even a plain saree a soft glow. Because the fabric prints and dyes so well, mul Chanderi sarees can carry block prints, shibori or chikan work, all done in Fabloom\'s own unit.',
                    ],
                ],
            ],
            'uses' => ['Office and daytime wear', 'Summer functions', 'Boutique and retail ranges', 'Gifting'],
            'care' => $wear_care,
            'faqs' => [
                [
                    'q' => 'Are mul Chanderi sarees good for summer?',
                    'a' => 'Yes. Mul Chanderi is light, sheer and soft, so a mul Chanderi saree stays cool and comfortable in warm weather.',
                ],
                [
                    'q' => 'Does Fabloom supply mul Chanderi sarees to boutiques?',
                    'a' => 'Yes. Fabloom supplies mul Chanderi sarees by the piece to boutiques and retailers as well as individual buyers, with designs, quantities and pricing confirmed on enquiry.',
                ],
            ],
            'related' => ['mul-chanderi-suits', 'mul-chanderi-fabric', 'kota-doria-sarees'],
            'wa'      => 'Hello Fabloom, I am interested in your mul Chanderi sarees.',
        ],

        'mul-chanderi-suits' => [
            'title'   => 'Pure Mul Chanderi Suits | Unstitched Suit Sets | Fabloom',
            'desc'    => 'Pure mul Chanderi suit sets from Fabloom: soft, light and breathable, plain, printed or embroidered. For retail, boutiques and bulk orders.',
            'kicker'  => 'Sarees, Suits & Dupattas',
            'h1'      => 'Pure Mul Chanderi Suits',
            'tagline' => 'Soft, breathable suit sets in the lightest Chanderi.',
            'lead'    => 'A mul Chanderi suit is an unstitched suit set made in mul Chanderi, the softest and most fluid Chanderi, so the finished outfit is light, breathable and comfortable all day. Fabloom makes mul Chanderi suits from fabric woven on its own looms and supplies them by the piece to customers, boutiques and retailers.',
            'specs'   => [
                'Fabric'      => 'Pure mul Chanderi',
                'Format'      => 'Unstitched suit set; contents confirmed on enquiry',
                'Sold'        => 'By the piece',
                'Colours and designs' => 'Plain, dyed, block printed, shibori or chikan work, on enquiry',
                'Boutique and bulk orders' => 'Quoted on enquiry',
            ],
            'sections' => [
                [
                    'h' => 'Made for warm days',
                    'p' => [
                        'Mul Chanderi breathes and drapes softly, so a suit in it stays comfortable through Indian summers while still looking dressed up. Suits can be plain, dyed, block printed, shibori dyed or finished with chikan work, all in Fabloom\'s own unit.',
                    ],
                ],
            ],
            'uses' => ['Everyday and office wear', 'Summer functions', 'Boutique and retail ranges', 'Gifting'],
            'care' => 'Hand wash gently in cold water with a mild detergent, or dry clean. Do not wring; dry in shade and iron on a low to medium setting.',
            'faqs' => [
                [
                    'q' => 'What is a mul Chanderi suit?',
                    'a' => 'A mul Chanderi suit is an unstitched suit set made in mul Chanderi, a soft, fine Chanderi woven with mul cotton, so the finished outfit is light and breathable.',
                ],
                [
                    'q' => 'Does Fabloom supply mul Chanderi suits in bulk?',
                    'a' => 'Yes. Fabloom supplies mul Chanderi suits by the piece to boutiques and retailers as well as individual buyers, with designs, quantities and pricing confirmed on enquiry.',
                ],
            ],
            'related' => ['mul-chanderi-sarees', 'mul-chanderi-fabric', 'kota-doria-suits'],
            'wa'      => 'Hello Fabloom, I am interested in your mul Chanderi suits.',
        ],

        // ══════════════════════════════════════════════════════════
        // HUB: KOTA DORIA (woven on Fabloom's own looms; see the Chanderi note)
        // ══════════════════════════════════════════════════════════
        'kota-doria' => [
            'title'   => 'Kota Doria Fabric Manufacturer | Kota Doria & Kota Silk, Sarees, Suits | Fabloom',
            'desc'    => 'Pure Kota Doria and Kota silk fabric by the metre, and Kota Doria sarees and suits, woven on Fabloom\'s own looms. Feather-light square-check weave, from ' . $min . ' metres per colour.',
            'kicker'  => 'The Kota Doria Collection',
            'h1'      => 'Kota Doria',
            'tagline' => 'The feather-light square-check weave, in Kota Doria and Kota silk, plus sarees and suits.',
            'lead'    => 'Kota Doria is a feather-light, open fabric woven from cotton and silk yarns in a fine square-check pattern known as khat, and it is one of the airiest fabrics for Indian summers. Fabloom weaves Kota Doria and the richer Kota silk on its own looms, supplies both by the metre from ' . $woven_min . ', and makes Kota Doria sarees and suits sold by the piece.',
            'specs'   => [
                'Qualities'     => 'Kota Doria and Kota silk',
                'Weave'         => 'Open square-check (khat)',
                'Character'     => 'Feather-light, airy, sheer',
                'Finishes'      => 'Natural, dyed, block printed',
                'Minimum order' => ucfirst($woven_min) . ' on fabric',
                'Sarees & suits'=> 'Sold by the piece',
            ],
            'sections' => [
                [
                    'h' => 'The square-check weave',
                    'p' => [
                        'Kota Doria is recognised by its small, open squares, called khat, formed by the way the cotton and silk yarns are grouped in the weave. The open structure lets air straight through, so Kota is cooler than almost any other saree or suit fabric, and the silk adds a light sheen to the cotton.',
                        'Kota silk uses more silk in the weave for a richer lustre and a slightly crisper hand, while keeping the same light, open check.',
                    ],
                ],
                [
                    'h' => 'Woven, dyed and printed in house',
                    'p' => [
                        'Fabloom weaves Kota on its own looms and dyes, block prints and finishes it in house. Our chemical-free block printed Kota Doria is printed on this same fabric.',
                    ],
                ],
            ],
            'compare' => [
                'caption' => 'Kota qualities compared',
                'head'    => ['Quality', 'What it is', 'Best for'],
                'rows'    => [
                    ['Kota Doria', 'Cotton and silk in an open square-check (khat) weave', 'Summer sarees, suits, dupattas, printing'],
                    ['Kota silk', 'The Kota weave with more silk, for extra sheen', 'Festive sarees, suits and dupattas'],
                ],
            ],
            'uses' => ['Summer sarees', 'Suits and dupattas', 'Kurtas', 'Block printed collections', 'Sheer curtains'],
            'care' => $silk_care,
            'faqs' => [
                [
                    'q' => 'What is Kota Doria fabric?',
                    'a' => 'Kota Doria is a feather-light, open fabric woven from cotton and silk yarns in a fine square-check pattern called khat. It is one of the coolest fabrics for summer sarees, suits and dupattas.',
                ],
                [
                    'q' => 'What is the difference between Kota Doria and Kota silk?',
                    'a' => 'Both use the same open square-check weave. Kota silk uses more silk, which gives it a richer sheen and a slightly crisper hand, while Kota Doria is softer and more matte.',
                ],
                [
                    'q' => 'What is khat in Kota Doria?',
                    'a' => 'Khat is the small square check that defines Kota Doria. It is formed by the way the cotton and silk yarns are grouped in the weave, and it gives the fabric its open, airy structure.',
                ],
                [
                    'q' => 'What is the minimum order for Kota Doria fabric from Fabloom?',
                    'a' => "The minimum order is {$min} metres per design and colour on woven Kota fabric. Kota Doria sarees and suits are sold by the piece.",
                ],
            ],
            'related' => [],
            'extra_products' => ['kota-doria-block-print'],
            'wa'      => 'Hello Fabloom, I would like a quotation for Kota Doria fabric.',
        ],

        'kota-doria-fabric' => [
            'title'   => 'Pure Kota Doria Fabric Manufacturer | By the Metre | Fabloom',
            'desc'    => 'Pure Kota Doria fabric woven on Fabloom\'s own looms: feather-light square-check weave, natural, dyed or block printed, from ' . $min . ' metres per colour.',
            'kicker'  => 'Kota Doria',
            'h1'      => 'Pure Kota Doria Fabric',
            'tagline' => 'Feather-light square-check fabric by the metre.',
            'lead'    => 'Pure Kota Doria fabric is a feather-light weave of cotton and silk yarns in a fine, open square check called khat, which lets air straight through and keeps it cool in the hottest weather. Fabloom weaves it on its own looms and supplies it by the metre from ' . $woven_min . ', natural, dyed or block printed.',
            'specs'   => [
                'Fibre'         => 'Cotton and silk yarns',
                'Weave'         => 'Open square-check (khat)',
                'Weight'        => 'Very light, around 90 GSM',
                'Finishes'      => 'Natural, dyed, block printed',
                'Sold'          => 'By the metre',
                'Minimum order' => ucfirst($woven_min),
            ],
            'sections' => [
                [
                    'h' => 'Cool, light and made for print',
                    'p' => [
                        'The open khat check makes Kota Doria one of the lightest fabrics a garment can be made from, and the touch of silk gives it a soft sheen. It is a classic base for summer sarees, suits and dupattas.',
                        'Kota\'s even, open ground also takes hand block printing well. Fabloom\'s own chemical-free block printed Kota Doria is printed on this fabric.',
                    ],
                ],
            ],
            'uses' => ['Summer sarees', 'Suits and dupattas', 'Kurtas', 'Block printed collections', 'Sheer curtains'],
            'care' => $silk_care,
            'faqs' => [
                [
                    'q' => 'Is Kota Doria good for summer?',
                    'a' => 'Yes. Kota Doria\'s open square-check weave lets air straight through, so it is one of the coolest fabrics for summer sarees, suits and dupattas.',
                ],
                [
                    'q' => 'Can Kota Doria be block printed?',
                    'a' => 'Yes. Kota Doria\'s even, open ground takes hand block printing well, and Fabloom block prints it in house, including a chemical-free line.',
                ],
            ],
            'related' => ['kota-silk-fabric', 'kota-doria-sarees', 'kota-doria-suits'],
            'extra_products' => ['kota-doria-block-print'],
            'wa'      => 'Hello Fabloom, I would like a quotation for Kota Doria fabric.',
        ],

        'kota-silk-fabric' => [
            'title'   => 'Pure Kota Silk Fabric | Kota Weave with Silk Sheen | Fabloom',
            'desc'    => 'Pure Kota silk fabric woven on Fabloom\'s own looms: the light Kota square-check weave with a richer silk sheen. From ' . $min . ' metres per colour.',
            'kicker'  => 'Kota Doria',
            'h1'      => 'Pure Kota Silk Fabric',
            'tagline' => 'The light Kota check with a richer silk lustre.',
            'lead'    => 'Kota silk is fabric woven in the light, open Kota square-check weave with more silk in the yarn, which gives it a richer lustre and a slightly crisper hand than Kota Doria. Fabloom weaves it on its own looms and supplies it by the metre from ' . $woven_min . ', natural or dyed.',
            'specs'   => [
                'Fibre'         => 'Silk-rich Kota weave; composition confirmed per quality',
                'Weave'         => 'Open square-check (khat)',
                'Character'     => 'Light, lustrous, crisp',
                'Finishes'      => 'Natural or dyed to shade',
                'Sold'          => 'By the metre',
                'Minimum order' => ucfirst($woven_min),
            ],
            'sections' => [
                [
                    'h' => 'Kota for festive wear',
                    'p' => [
                        'Kota silk keeps what makes Kota comfortable, the light weight and open check, and adds the shine of silk. That makes it the Kota of choice for festive sarees, occasion suits and dupattas that still need to feel cool.',
                    ],
                ],
            ],
            'uses' => ['Festive sarees', 'Occasion suits', 'Dupattas', 'Kurtas'],
            'care' => $silk_care,
            'faqs' => [
                [
                    'q' => 'What is Kota silk?',
                    'a' => 'Kota silk is fabric woven in the light, open Kota square-check weave with more silk in the yarn, giving it a richer lustre and a slightly crisper hand than Kota Doria.',
                ],
            ],
            'related' => ['kota-doria-fabric', 'kota-doria-sarees', 'chanderi-fabric'],
            'wa'      => 'Hello Fabloom, I would like a quotation for Kota silk fabric.',
        ],

        'kota-doria-sarees' => [
            'title'   => 'Pure Kota Doria Sarees | Light Summer Sarees | Fabloom',
            'desc'    => 'Pure Kota Doria sarees woven by Fabloom: feather-light square-check sarees for summer, plain, dyed or block printed. For retail, boutiques and bulk orders.',
            'kicker'  => 'Sarees, Suits & Dupattas',
            'h1'      => 'Pure Kota Doria Sarees',
            'tagline' => 'The coolest saree for summer, in the light Kota square check.',
            'lead'    => 'A Kota Doria saree is a saree woven in Kota Doria, the feather-light square-check fabric of cotton and silk, which makes it one of the coolest and lightest sarees to wear in summer. Fabloom weaves Kota Doria sarees on its own looms and supplies them by the piece to customers, boutiques and retailers.',
            'specs'   => [
                'Fabric'      => 'Pure Kota Doria',
                'Sold'        => 'By the piece',
                'Colours and designs' => 'Plain, dyed or block printed, on enquiry',
                'Boutique and bulk orders' => 'Quoted on enquiry',
            ],
            'sections' => [
                [
                    'h' => 'Light enough for any summer day',
                    'p' => [
                        'The open khat weave lets air through, so a Kota Doria saree stays cool from morning to evening, and the silk in the weave gives it a gentle sheen. Kota sarees can be dyed or block printed in Fabloom\'s own unit for a boutique\'s range.',
                    ],
                ],
            ],
            'uses' => ['Summer and daytime wear', 'Office wear', 'Boutique and retail ranges', 'Gifting'],
            'care' => $wear_care,
            'faqs' => [
                [
                    'q' => 'Why are Kota Doria sarees good for summer?',
                    'a' => 'Kota Doria is woven in an open square-check pattern from fine cotton and silk, so the saree is feather-light and lets air through, keeping the wearer cool.',
                ],
                [
                    'q' => 'Does Fabloom supply Kota Doria sarees to boutiques?',
                    'a' => 'Yes. Fabloom supplies Kota Doria sarees by the piece to boutiques and retailers as well as individual buyers, with designs, quantities and pricing confirmed on enquiry.',
                ],
            ],
            'related' => ['kota-doria-suits', 'kota-doria-fabric', 'mul-chanderi-sarees'],
            'wa'      => 'Hello Fabloom, I am interested in your Kota Doria sarees.',
        ],

        'kota-doria-suits' => [
            'title'   => 'Pure Kota Doria Suits | Unstitched Suit Sets | Fabloom',
            'desc'    => 'Pure Kota Doria suit sets from Fabloom: feather-light and cool, plain, dyed or block printed. For retail, boutiques and bulk orders.',
            'kicker'  => 'Sarees, Suits & Dupattas',
            'h1'      => 'Pure Kota Doria Suits',
            'tagline' => 'Feather-light suit sets in the Kota square check.',
            'lead'    => 'A Kota Doria suit is an unstitched suit set made in Kota Doria, the feather-light square-check fabric of cotton and silk, so the finished outfit is cool and airy in the hottest weather. Fabloom makes Kota Doria suits from fabric woven on its own looms and supplies them by the piece to customers, boutiques and retailers.',
            'specs'   => [
                'Fabric'      => 'Pure Kota Doria',
                'Format'      => 'Unstitched suit set; contents confirmed on enquiry',
                'Sold'        => 'By the piece',
                'Colours and designs' => 'Plain, dyed or block printed, on enquiry',
                'Boutique and bulk orders' => 'Quoted on enquiry',
            ],
            'sections' => [
                [
                    'h' => 'The summer suit',
                    'p' => [
                        'Kota Doria\'s open khat weave makes a suit that hardly feels worn, and the light silk sheen keeps it looking polished. Suits can be dyed or block printed in Fabloom\'s own unit.',
                    ],
                ],
            ],
            'uses' => ['Summer and daytime wear', 'Office wear', 'Boutique and retail ranges', 'Gifting'],
            'care' => $silk_care,
            'faqs' => [
                [
                    'q' => 'What is a Kota Doria suit?',
                    'a' => 'A Kota Doria suit is an unstitched suit set made in Kota Doria, a feather-light square-check fabric of cotton and silk, so the finished outfit is cool and airy.',
                ],
                [
                    'q' => 'Does Fabloom supply Kota Doria suits in bulk?',
                    'a' => 'Yes. Fabloom supplies Kota Doria suits by the piece to boutiques and retailers as well as individual buyers, with designs, quantities and pricing confirmed on enquiry.',
                ],
            ],
            'related' => ['kota-doria-sarees', 'kota-doria-fabric', 'mul-chanderi-suits'],
            'wa'      => 'Hello Fabloom, I am interested in your Kota Doria suits.',
        ],

        // ══════════════════════════════════════════════════════════
        // HUB: BANARASI (woven on Fabloom's own looms; see the Chanderi note)
        // ══════════════════════════════════════════════════════════
        'banarasi' => [
            'title'   => 'Banarasi Weaving | Katan Silk Sarees & Banarasi Chanderi Fabric | Fabloom',
            'desc'    => 'Banarasi-style weaving from Fabloom: pure katan silk sarees and Banarasi Chanderi fabric, woven on our own looms. Fabric from ' . $min . ' metres per colour; sarees by the piece.',
            'kicker'  => 'The Banarasi Collection',
            'h1'      => 'Banarasi',
            'tagline' => 'Pure katan silk sarees and Banarasi Chanderi, in the Banarasi weaving tradition.',
            'lead'    => 'Banarasi weaving is the Indian tradition of richly patterned silks, known for katan silk, woven motifs and zari. Fabloom weaves in this style on its own looms: pure katan silk sarees sold by the piece, and Banarasi Chanderi fabric, a light Chanderi ground with Banarasi-style woven motifs, sold by the metre from ' . $woven_min . '.',
            'specs'   => [
                'Range'         => 'Katan silk sarees, Banarasi Chanderi fabric',
                'Weave'         => 'Woven motifs; zari on enquiry',
                'Minimum order' => ucfirst($woven_min) . ' on fabric',
                'Sarees'        => 'Sold by the piece',
            ],
            'sections' => [
                [
                    'h' => 'Katan: the silk behind the Banarasi saree',
                    'p' => [
                        'Katan is pure silk yarn made by twisting several fine silk filaments together. The twist makes the yarn strong and smooth, so katan silk has a deep, even lustre and a firm drape, which is why it is the classic base for Banarasi silk sarees and their woven motifs.',
                        'Banarasi Chanderi brings the same love of woven pattern to a lighter cloth: a sheer Chanderi ground with Banarasi-style motifs woven into it, for festive suits, sarees and dupattas that should not feel heavy.',
                    ],
                ],
            ],
            'compare' => [
                'caption' => 'Banarasi range compared',
                'head'    => ['Product', 'What it is', 'Best for'],
                'rows'    => [
                    ['Katan silk saree', 'Pure silk woven from twisted katan yarn, deep lustre', 'Weddings, festive and occasion wear'],
                    ['Banarasi Chanderi fabric', 'Light Chanderi ground with Banarasi-style woven motifs', 'Festive suits, sarees and dupattas'],
                ],
            ],
            'uses' => ['Wedding and bridal wear', 'Festive sarees', 'Occasion suits', 'Dupattas', 'Gifting'],
            'care' => $wear_care,
            'faqs' => [
                [
                    'q' => 'What is katan silk?',
                    'a' => 'Katan is pure silk yarn made by twisting several fine silk filaments together. The twist makes it strong and smooth, so katan silk fabric has a deep, even lustre, and it is the classic base for Banarasi silk sarees.',
                ],
                [
                    'q' => 'What is Banarasi Chanderi?',
                    'a' => 'Banarasi Chanderi combines a light, sheer Chanderi ground with Banarasi-style woven motifs, giving a festive, patterned fabric that is much lighter than a traditional Banarasi silk.',
                ],
            ],
            'related' => [],
            'wa'      => 'Hello Fabloom, I am interested in your Banarasi range.',
        ],

        // DRAFT — 'live' => false until the yarn is confirmed. A different
        // fabric from the Bhagalpur Munga pages.
        'banarasi-munga-silk-fabric' => [
            'title'   => 'Pure Banarasi Munga Silk Fabric | Fabloom',
            'desc'    => 'Pure Banarasi Munga silk fabric woven on Fabloom\'s own looms. From ' . $min . ' metres per colour.',
            'kicker'  => 'Banarasi',
            'h1'      => 'Pure Banarasi Munga Silk Fabric',
            'tagline' => 'Banarasi Munga silk by the metre.',
            'lead'    => 'Banarasi Munga silk is CONFIRM: what the yarn is, and how it differs from Bhagalpur Munga. Fabloom weaves it on its own looms and supplies it by the metre from ' . $woven_min . '.',
            'specs'   => [
                'Fibre'         => 'CONFIRM: yarn composition',
                'Sold'          => 'By the metre',
                'Minimum order' => ucfirst($woven_min),
            ],
            'sections' => [
                [
                    'h' => 'About Banarasi Munga silk',
                    'p' => ['CONFIRM: two or three sentences on the yarn, sheen, texture and uses.'],
                ],
            ],
            'uses' => ['Sarees', 'Suits and dupattas', 'Festive wear'],
            'care' => $silk_care,
            'faqs' => [
                [
                    'q' => 'Is Banarasi Munga silk the same as Muga silk from Assam?',
                    'a' => 'No. Muga silk comes from the Assam silkworm and is a Geographical Indication registered to Assam. CONFIRM: what Banarasi Munga is made of.',
                ],
            ],
            'related' => ['katan-silk-sarees', 'banarasi-chanderi-fabric'],
            'wa'      => 'Hello Fabloom, I would like a quotation for Banarasi Munga silk fabric.',
        ],

        'banarasi-chanderi-fabric' => [
            'title'   => 'Pure Banarasi Chanderi Fabric | Woven Motifs on Chanderi | Fabloom',
            'desc'    => 'Pure Banarasi Chanderi fabric woven on Fabloom\'s own looms: a light Chanderi ground with Banarasi-style woven motifs. From ' . $min . ' metres per colour.',
            'kicker'  => 'Banarasi',
            'h1'      => 'Pure Banarasi Chanderi Fabric',
            'tagline' => 'A light Chanderi ground with Banarasi-style woven motifs.',
            'lead'    => 'Banarasi Chanderi fabric combines a light, sheer Chanderi ground with Banarasi-style motifs woven into the cloth, giving a festive, patterned fabric far lighter than a traditional Banarasi silk. Fabloom weaves it on its own looms and supplies it by the metre from ' . $woven_min . '.',
            'specs'   => [
                'Ground'        => 'Chanderi (silk and cotton yarns)',
                'Pattern'       => 'Banarasi-style woven motifs; zari on enquiry',
                'Character'     => 'Light, sheer, festive',
                'Sold'          => 'By the metre',
                'Minimum order' => ucfirst($woven_min),
            ],
            'sections' => [
                [
                    'h' => 'Festive pattern without the weight',
                    'p' => [
                        'A traditional Banarasi silk is rich but heavy. Weaving Banarasi-style motifs into a Chanderi ground keeps the pattern and the occasion feel while making the fabric light enough for suits, kurtas and dupattas worn through a long celebration.',
                    ],
                ],
            ],
            'uses' => ['Festive suits and kurtas', 'Sarees', 'Dupattas', 'Wedding guest wear'],
            'care' => $silk_care,
            'faqs' => [
                [
                    'q' => 'What is Banarasi Chanderi fabric?',
                    'a' => 'Banarasi Chanderi fabric is a light, sheer Chanderi ground with Banarasi-style motifs woven into it, giving a festive, patterned fabric that is much lighter than a traditional Banarasi silk.',
                ],
                [
                    'q' => 'Is Banarasi Chanderi heavier than plain Chanderi?',
                    'a' => 'Only slightly. The woven motifs add a little weight and body, but Banarasi Chanderi stays light and sheer compared with a traditional Banarasi silk.',
                ],
            ],
            'related' => ['chanderi-fabric', 'katan-silk-sarees', 'mul-chanderi-fabric'],
            'wa'      => 'Hello Fabloom, I would like a quotation for Banarasi Chanderi fabric.',
        ],

        'katan-silk-sarees' => [
            'title'   => 'Pure Katan Silk Sarees | Banarasi Style | Fabloom',
            'desc'    => 'Pure katan silk sarees woven by Fabloom in the Banarasi tradition: deep lustre, firm drape, woven motifs. For retail, boutiques and bulk orders.',
            'kicker'  => 'Sarees, Suits & Dupattas',
            'h1'      => 'Pure Katan Silk Sarees',
            'tagline' => 'The classic Banarasi silk saree, woven in pure katan silk.',
            'lead'    => 'A katan silk saree is a saree woven from katan, a pure silk yarn made by twisting fine silk filaments together, which gives it a deep, even lustre, a firm drape and the strength to carry rich woven motifs. Fabloom weaves pure katan silk sarees in the Banarasi tradition on its own looms and supplies them by the piece to customers, boutiques and retailers.',
            'specs'   => [
                'Fibre'       => 'Pure silk (katan yarn)',
                'Weave'       => 'Banarasi style, woven motifs; zari on enquiry',
                'Sold'        => 'By the piece',
                'Boutique and bulk orders' => 'Quoted on enquiry',
            ],
            'sections' => [
                [
                    'h' => 'Why katan',
                    'p' => [
                        'Twisting the silk filaments into katan yarn makes the fabric smooth, strong and richly lustrous, so a katan saree holds its pleats beautifully and carries woven motifs crisply. It is the saree for weddings, festivals and the occasions that call for real silk.',
                    ],
                ],
            ],
            'uses' => ['Weddings and bridal wear', 'Festivals and occasions', 'Gifting', 'Boutique and retail ranges'],
            'care' => $wear_care,
            'faqs' => [
                [
                    'q' => 'What is a katan silk saree?',
                    'a' => 'A katan silk saree is woven from katan, a pure silk yarn made by twisting fine silk filaments together. It has a deep lustre and firm drape and is the classic Banarasi silk saree.',
                ],
                [
                    'q' => 'How should a katan silk saree be stored?',
                    'a' => 'Dry clean a katan silk saree, store it folded in a cotton or muslin cloth rather than plastic, and refold it along different lines every few months so the creases and any zari do not set or crack.',
                ],
                [
                    'q' => 'Does Fabloom supply katan silk sarees to boutiques?',
                    'a' => 'Yes. Fabloom supplies pure katan silk sarees by the piece to boutiques and retailers as well as individual buyers, with designs, quantities and pricing confirmed on enquiry.',
                ],
            ],
            'related' => ['banarasi-chanderi-fabric', 'tussar-silk-sarees', 'mul-chanderi-sarees'],
            'wa'      => 'Hello Fabloom, I am interested in your katan silk sarees.',
        ],
    ];

    $entry = $all[$key] ?? [];
    if ($entry) {
        // Same buying facts on every page, after the page's own questions.
        $entry['dispatch'] = $dispatch;
        $entry['swatch']   = $swatch;
    }
    return $entry;
}
