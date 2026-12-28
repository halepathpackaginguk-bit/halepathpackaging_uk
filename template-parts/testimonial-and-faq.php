<?php
/**
 * Homepage FAQ section (2-column accordion, no search).
 */

$faqRes = [];

if (have_rows('faqs_sections')):
    while (have_rows('faqs_sections')):
        the_row();

        $question = get_sub_field('title');
        if (!$question) {
            continue;
        }

        $faqRes[] = [
            'question' => $question,
            'answer'   => get_sub_field('description'),
        ];

    endwhile;
endif;

if (!empty($faqRes)):
    get_template_part('template-parts/faq-accordion', null, [
        'faqs' => $faqRes,
        'id'   => 'faqs',
    ]);
endif;
