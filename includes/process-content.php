<?php
/**
 * Copy for the process pages served by process.php (Services menu).
 * Structure and live flags are in catalogue_services() in catalogue.php.
 *
 * Same writing rules as catalogue-content.php. Two confirmed facts shape the
 * wording (2026-11-15):
 *   - Chikan work and hand work are done in house by Fabloom's own team.
 *   - Dyes are chosen from azo-free ranges, but there are no lab test reports,
 *     so "azo-free" is stated as a dye choice, never as a certified result.
 *
 * Keys: title, desc, h1, tagline, lead, specs, steps [[title, text] x5],
 * sections, works_on, faqs, related (collection page slugs), wa.
 */

function process_content(string $slug): array
{
    $min = (int) MIN_ORDER_METRES;

    $all = [

        'hand-shibori-tie-dye' => [
            'title'   => 'Hand Shibori & Tie-Dye on Silk, Linen & Chanderi | Fabloom',
            'desc'    => 'Hand shibori and tie-dye done in house at Fabloom on silk, linen, cotton, Chanderi and Kota: folded, bound, stitched and clamped by hand, so every piece is unique.',
            'h1'      => 'Hand Shibori & Tie-Dye',
            'tagline' => 'Folded, bound and dyed by hand, so no two pieces are alike.',
            'lead'    => 'Shibori is a hand resist-dyeing technique: the cloth is folded, bound, stitched, twisted or clamped before it goes into the dye, and the parts held tight resist the colour and form the pattern. Tie-dye is its simplest form, with sections bound by thread. Fabloom does both by hand in its own unit, on silk, linen, cotton, Chanderi and Kota, for fabric by the metre, sarees, suits and dupattas.',
            'specs'   => [
                'Method'       => 'Folding, binding, stitching, twisting and clamping by hand',
                'Works on'     => 'Silk, linen, cotton, Chanderi, Kota',
                'Dyes'         => 'Chosen from azo-free ranges',
                'Character'    => 'Every piece is unique',
                'Minimum order'=> 'Confirmed on enquiry',
            ],
            'steps' => [
                ['Brief & Swatch',    'Share the fabric, colours, pattern reference and quantity; we make a sample piece.'],
                ['Fold & Bind',       'The cloth is folded, bound, stitched or clamped by hand to the pattern.'],
                ['Dye',               'The bound cloth is dyed; tied areas resist the colour.'],
                ['Open & Wash',       'Bindings are removed to reveal the pattern, then the cloth is washed.'],
                ['Finish & Check',    'Each piece is pressed and inspected before packing.'],
            ],
            'sections' => [
                [
                    'h' => 'Why hand shibori looks the way it does',
                    'p' => [
                        'Because every fold and binding is made by hand, the dye creeps into each one a little differently. The soft, feathered edges and slight variation from piece to piece are what make hand shibori impossible to copy by print, and they are a feature, not a fault.',
                        'Light, fine fabrics such as Chanderi, mul and silk give crisp, delicate patterns; linen and heavier cotton give bolder, softer-edged ones. Our team will suggest the right technique for your fabric and design.',
                    ],
                ],
            ],
            'works_on' => ['Silk', 'Linen', 'Cotton and mul', 'Chanderi', 'Kota Doria', 'Sarees, suits and dupattas'],
            'faqs' => [
                [
                    'q' => 'What is shibori?',
                    'a' => 'Shibori is a hand resist-dyeing technique in which cloth is folded, bound, stitched, twisted or clamped before dyeing. The parts held tight resist the dye, creating the pattern, and the soft edges vary slightly on every piece.',
                ],
                [
                    'q' => 'What is the difference between shibori and tie-dye?',
                    'a' => 'Tie-dye binds sections of cloth with thread before dyeing. Shibori is a wider family of resist techniques that also uses folding, stitching, twisting and clamping, giving more controlled and varied patterns.',
                ],
                [
                    'q' => 'Will every shibori piece look the same?',
                    'a' => 'No. Hand shibori is folded and bound by hand, so every piece varies slightly. We make a sample first so you can approve the pattern and colour, and bulk pieces follow it closely but never identically.',
                ],
                [
                    'q' => 'Which fabrics can be shibori dyed?',
                    'a' => 'Fabloom does hand shibori and tie-dye on silk, linen, cotton and mul, Chanderi and Kota Doria, for fabric by the metre as well as sarees, suits and dupattas.',
                ],
            ],
            'related' => ['mul-chanderi-fabric', 'tussar-silk-fabric', 'pure-linen-fabric'],
            'wa'      => 'Hello Fabloom, I would like hand shibori / tie-dye done on fabric.',
        ],

        'fabric-dyeing' => [
            'title'   => 'Azo-Free Cold Water Fabric Dyeing | Custom Shades | Fabloom',
            'desc'    => 'Custom fabric dyeing at Fabloom, in cold water with dyes chosen from azo-free ranges. Linen, cotton, silk, Chanderi and Kota dyed to your shade, from ' . $min . ' metres per colour.',
            'h1'      => 'Azo-Free Cold Water Dyeing',
            'tagline' => 'Your shade, dyed in cold water with dyes chosen from azo-free ranges.',
            'lead'    => 'Fabloom dyes fabric in its own unit, in cold water rather than at high temperature, using dyes chosen from azo-free ranges. Cold dyeing uses less energy and is gentler on natural fibres such as silk and linen. Linen, cotton, silk, Chanderi and Kota can be dyed to your shade reference from ' . $min . ' metres per colour.',
            'specs'   => [
                'Dyes'          => 'Chosen from azo-free ranges',
                'Process'       => 'Cold water dyeing',
                'Works on'      => 'Linen, cotton, silk, Chanderi, Kota',
                'Shade matching'=> 'To your shade reference, swatch first',
                'Minimum order' => $min . ' metres per colour',
                'Test reports'  => 'Not issued as standard',
            ],
            'steps' => [
                ['Shade Reference', 'Send a fabric swatch, Pantone number or colour sample.'],
                ['Sample Swatch',   'We dye a sample of your fabric to the reference for approval.'],
                ['Approve',         'You confirm the shade before any bulk fabric is dyed.'],
                ['Bulk Dyeing',     'The order is dyed in cold water to the approved swatch.'],
                ['Wash & Check',    'The fabric is washed, finished and checked against the swatch.'],
            ],
            'sections' => [
                [
                    'h' => 'Why cold water',
                    'p' => [
                        'Most dyeing is done hot. Dyeing in cold water uses far less energy, and keeping the temperature down is kinder to natural fibres: silk keeps its lustre and linen its strength.',
                        'Dyes are chosen from azo-free ranges, avoiding the azo dyes that can release restricted amines. Fabloom does not issue lab test reports as standard; if your order needs one, for example for export, tell us when you enquire.',
                    ],
                ],
                [
                    'h' => 'Matching your shade',
                    'p' => [
                        'Every custom colour starts with a sample swatch dyed to your reference. Natural fibres take dye slightly differently from batch to batch, so small variations between dye lots are normal; order a full colourway in one lot when an exact match across pieces matters.',
                    ],
                ],
            ],
            'works_on' => ['Linen and linen cotton', 'Cotton and mul', 'Silk', 'Chanderi', 'Kota Doria', 'Sarees, suits and dupattas'],
            'faqs' => [
                [
                    'q' => 'What are azo dyes and why avoid them?',
                    'a' => 'Azo dyes are a large family of synthetic dyes. Some of them can break down into aromatic amines that are restricted in textiles in many markets. Fabloom chooses its dyes from azo-free ranges to avoid them.',
                ],
                [
                    'q' => 'Does Fabloom provide an azo-free test report?',
                    'a' => 'Not as standard. Fabloom chooses its dyes from azo-free ranges but does not issue lab test reports with every order. If your order needs a test report, for example for export, mention it when you enquire.',
                ],
                [
                    'q' => 'Why does Fabloom dye in cold water?',
                    'a' => 'Cold water dyeing uses much less energy than hot dyeing and is gentler on natural fibres, so silk keeps its lustre and linen its strength.',
                ],
                [
                    'q' => 'Can Fabloom match my exact shade?',
                    'a' => "Yes. Send a shade reference and Fabloom dyes a sample swatch for approval before bulk dyeing, from {$min} metres per colour. Small variation between dye lots is normal for natural fibres.",
                ],
            ],
            'related' => ['pure-linen-fabric', 'chanderi-fabric', 'tussar-silk-fabric'],
            'wa'      => 'Hello Fabloom, I would like fabric dyed to a custom shade.',
        ],

        'chikankari' => [
            'title'   => 'Chikan Work (Chikankari) Hand Embroidery | Lucknowi Style | Fabloom',
            'desc'    => 'Hand chikankari embroidery done in house by Fabloom\'s own artisans, in the Lucknowi chikan style, on Chanderi, mul, Kota, linen and silk: sarees, suits, dupattas and fabric.',
            'h1'      => 'Chikan Work (Chikankari)',
            'tagline' => 'Delicate hand embroidery in the Lucknowi chikan style, done by our own artisans.',
            'lead'    => 'Chikankari, or chikan work, is a delicate hand embroidery traditionally associated with Lucknow, worked in fine thread on light fabrics with tiny stitches, shadow work and openwork. Fabloom\'s own artisans hand embroider chikan work in house on Chanderi, mul, Kota, linen and silk, for sarees, suits, kurtas, dupattas and fabric.',
            'specs'   => [
                'Method'        => 'Hand embroidery by Fabloom\'s own artisans',
                'Style'         => 'Lucknowi chikankari',
                'Works on'      => 'Chanderi, mul, Kota, linen, silk',
                'Products'      => 'Sarees, suits, kurtas, dupattas, fabric',
                'Minimum order' => 'Confirmed on enquiry',
            ],
            'steps' => [
                ['Design',          'Choose a design and its placement, or share your own.'],
                ['Trace',           'The design is traced onto the cloth as a guide for the embroiderer.'],
                ['Embroider',       'Our artisans embroider every motif by hand.'],
                ['Wash',            'The piece is washed to remove the tracing and soften the work.'],
                ['Finish & Check',  'Each piece is pressed and inspected before packing.'],
            ],
            'sections' => [
                [
                    'h' => 'Hand work, stitch by stitch',
                    'p' => [
                        'Chikankari is built from many fine stitches: shadow work that glows through sheer fabric, raised knots and delicate openwork. Done by hand, it takes time, and that is what gives it its softness and depth compared with machine embroidery.',
                        'It is at its best on light, fine fabrics such as Chanderi, mul and Kota, where the stitches show through the cloth, and it also works beautifully on linen and silk.',
                    ],
                ],
            ],
            'works_on' => ['Chanderi', 'Mul and cotton', 'Kota Doria', 'Linen', 'Silk', 'Sarees, suits and dupattas'],
            'faqs' => [
                [
                    'q' => 'What is chikankari?',
                    'a' => 'Chikankari, or chikan work, is a delicate hand embroidery traditionally associated with Lucknow, worked in fine thread on light fabrics with small stitches, shadow work and openwork.',
                ],
                [
                    'q' => 'Is Fabloom\'s chikan work done by hand?',
                    'a' => 'Yes. Fabloom\'s chikan work is hand embroidered in house by its own artisans, in the Lucknowi chikankari style.',
                ],
                [
                    'q' => 'Which fabrics are best for chikankari?',
                    'a' => 'Light, fine fabrics such as Chanderi, mul and Kota Doria show chikan work best, because the shadow work glows through the sheer cloth. It also works well on linen and silk.',
                ],
                [
                    'q' => 'How should chikankari be washed?',
                    'a' => 'Hand wash chikan work gently in cold water with a mild detergent, or dry clean it on silk. Do not wring or scrub the embroidery, and iron on the reverse over a soft towel.',
                ],
            ],
            'related' => ['mul-chanderi-suits', 'chanderi-fabric', 'kota-doria-suits'],
            'wa'      => 'Hello Fabloom, I am interested in chikan work.',
        ],

        'enzyme-wash' => [
            'title'   => 'Enzyme Wash Finishing for Linen & Cotton Fabric | Fabloom',
            'desc'    => 'Enzyme wash finishing at Fabloom: a softer hand, cleaner surface and relaxed drape for linen, linen cotton and cotton fabric, applied in house before dispatch.',
            'h1'      => 'Enzyme Wash',
            'tagline' => 'A softer hand and relaxed drape for linen and cotton, before the fabric ships.',
            'lead'    => 'An enzyme wash is a finishing process in which natural enzymes gently clean the surface of linen and cotton fabric, removing loose surface fibres so the cloth feels softer, looks cleaner and drapes more fluidly. It gives the soft, lived-in hand buyers expect of washed linen. Fabloom applies it in house to linen, linen cotton and cotton fabric orders.',
            'specs'   => [
                'Works on'      => 'Linen, linen cotton, cotton',
                'Effect'        => 'Softer hand, cleaner surface, relaxed drape',
                'Applied'       => 'In house, before dispatch',
                'Minimum order' => 'With fabric orders, from ' . $min . ' metres per colour',
            ],
            'steps' => [
                ['Choose the Finish', 'Pick the fabric and how soft a finish you want.'],
                ['Swatch Trial',      'A swatch is washed first so you can feel the result.'],
                ['Enzyme Wash',       'The fabric is washed with enzymes to clean and soften its surface.'],
                ['Rinse & Dry',       'The enzymes are rinsed out and the fabric dried and finished.'],
                ['Check',             'The finished fabric is checked for hand and shade.'],
            ],
            'sections' => [
                [
                    'h' => 'What the wash does',
                    'p' => [
                        'New linen can feel crisp and slightly hairy. Enzymes work on the plant fibre at the surface, clearing the loose fibre ends, so the cloth comes out softer, smoother to the touch and with a more fluid drape, without the abrasion of a stone wash.',
                        'Because the fabric has been washed once already, part of the shrinkage that would otherwise happen at the first home wash has already taken place. Allow for a small residual shrinkage when cutting.',
                    ],
                ],
            ],
            'works_on' => ['Pure linen', 'Linen cotton', 'Hand woven linen', 'Cotton', 'Furnishing linen'],
            'faqs' => [
                [
                    'q' => 'What is an enzyme wash?',
                    'a' => 'An enzyme wash is a fabric finish in which natural enzymes gently clean the surface of linen or cotton, removing loose surface fibres so the cloth feels softer, looks cleaner and drapes more fluidly.',
                ],
                [
                    'q' => 'Is enzyme wash the same as stone wash?',
                    'a' => 'No. A stone wash softens fabric by tumbling it with pumice stones, which abrades the surface. An enzyme wash softens it with enzymes, a gentler process that gives a similar soft hand with less wear on the cloth.',
                ],
                [
                    'q' => 'Does an enzyme wash stop linen shrinking?',
                    'a' => 'It reduces it. The fabric has already been washed once, so part of the first-wash shrinkage has happened, but a small residual shrinkage remains and should be allowed for when cutting.',
                ],
                [
                    'q' => 'Can silk be enzyme washed?',
                    'a' => 'Enzyme washing is used on plant fibres such as linen and cotton. Silk is finished differently; ask our team about the right finish for a silk order.',
                ],
            ],
            'related' => ['pure-linen-fabric', 'linen-cotton-fabric', 'handwoven-linen-fabric'],
            'wa'      => 'Hello Fabloom, I would like an enzyme washed finish on linen fabric.',
        ],

        // DRAFT — 'live' => false until the techniques are confirmed.
        'hand-work' => [
            'title'   => 'Hand Work & Embellishment | In-House Artisans | Fabloom',
            'desc'    => 'Hand work and embellishment done in house by Fabloom\'s own artisans on sarees, suits, dupattas and fabric.',
            'h1'      => 'Hand Work & Embellishment',
            'tagline' => 'Hand embellishment by our own artisans.',
            'lead'    => 'Fabloom\'s own artisans add hand work in house to sarees, suits, dupattas and fabric. CONFIRM: which techniques (for example aari, zardozi, gota, sequins, beads, mirror work) and on which fabrics.',
            'specs'   => [
                'Method'        => 'By hand, in house',
                'Techniques'    => 'CONFIRM',
                'Minimum order' => 'Confirmed on enquiry',
            ],
            'steps' => [
                ['Design',         'Choose the design and placement.'],
                ['Trace',          'The design is marked on the cloth.'],
                ['Hand Work',      'Our artisans work each motif by hand.'],
                ['Finish',         'The piece is cleaned and pressed.'],
                ['Check',          'Every piece is inspected before packing.'],
            ],
            'sections' => [
                [
                    'h' => 'About our hand work',
                    'p' => ['CONFIRM: two or three sentences on the techniques, the team and the products.'],
                ],
            ],
            'works_on' => ['Sarees', 'Suits', 'Dupattas'],
            'faqs' => [
                [
                    'q' => 'Is Fabloom\'s hand work done in house?',
                    'a' => 'Yes. Hand work is done in house by Fabloom\'s own artisans.',
                ],
            ],
            'related' => ['katan-silk-sarees', 'mul-chanderi-suits'],
            'wa'      => 'Hello Fabloom, I am interested in hand work on my order.',
        ],
    ];

    return $all[$slug] ?? [];
}
