
<?php
/**
 * Template Name: Home
 */

get_header();

get_template_part('template-parts/main-banner');

if (!wp_is_mobile()) {
    get_template_part('template-parts/woo/product-brand_slider');
}

// get_template_part('template-parts/home-halloween');

get_template_part('template-parts/about-imgscroll');
get_template_part('template-parts/category-slider');
get_template_part('template-parts/home-cta');
get_template_part('template-parts/home-offset');
get_template_part('template-parts/home-trusted');
get_template_part('template-parts/home-brands');
get_template_part('template-parts/home-corrugated');
get_template_part('template-parts/circular-slider');
get_template_part('template-parts/finishing-tabs');
get_template_part('template-parts/client-success');
get_template_part('template-parts/what-weoffer');
get_template_part('template-parts/get-qoute');
get_template_part('template-parts/home-flexible');
get_template_part('template-parts/home-cta');
get_template_part('template-parts/home-services');
get_template_part('template-parts/home-printadvertising');
get_template_part('template-parts/availablein');
get_template_part('template-parts/home-work');
get_template_part('template-parts/woo/pro-reviews');
get_template_part('template-parts/testimonial-and-faq');

// get_template_part('template-parts/home-career');
 //get_template_part('template-parts/temp-instagram'); 
get_footer();
