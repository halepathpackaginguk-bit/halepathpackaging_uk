<?php
$corrugated_products = get_field('corrugated_packaging');
$corrug = get_field('corrugated_section');
$title = $corrug['title'] ?? '';
$content = $corrug['content'] ?? '';
$btn_link = $corrug['aboutlink'] ?? '';
?>


<section class="pt-12">
    <div class="container mx-auto mb-7 text-center">
        <h2 class="h2">
            Get Our Custom Corrugated Packaging UK
        </h2>
        <p class="mt-2 text-sm leading-6 text-txt_Clr md:text-base">If you want to enhance brand value and deliver
            premium packaging, our custom corrugated packaging are tailored with durable materials, luxury printing, and
            reliable finishing.</p>
    </div>
</section>
<section class="pb-12">
    <?php
    get_template_part(
        'template-parts/product-slider',
        null,
        [
            'products' => $corrugated_products,
            'slidesToShow' => 4,
            'direction' => 'ltr'
        ]
    ); ?>
    <a href="<?php echo home_url('/all-corrugated-packaging'); ?>"
        class="btn_secondry flex items-center gap-2 sm:mt-12 mt-6 w-fit mx-auto">
        See All Corrugated Packaging
    </a>
</section>