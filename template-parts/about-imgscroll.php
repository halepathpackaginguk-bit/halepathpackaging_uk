<?php
$about_sec = get_field('about_section');
$about_content = $about_sec['content'] ?? '';
$btn_link = $about_sec['aboutlink'] ?? '';
if ($about_content) {
    $about_content = str_replace('<p>', '<p class="slide_txt">', $about_content);
}
?>

<?php
$images = [
    get_template_directory_uri() . '/assets/images/slid1.jpeg',
    get_template_directory_uri() . '/assets/images/slid2.jpeg',
    get_template_directory_uri() . '/assets/images/slid3.jpeg',
];
?>


<section class="py-10 md:py-12">
    <div class="mx-auto container px-4">
        <div class="grid grid-cols-1 items-center gap-8 md:grid-cols-2 lg:gap-10">

            <!-- Left Image -->
            <div class="overflow-hidden rounded-[24px]">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/slid1.jpeg'); ?>"
                    alt="Custom printed packaging boxes and pouches" class="h-[300px] w-full object-cover lg:h-full"
                    loading="lazy">
            </div>

            <!-- Right Content -->
            <div class="py-1">
                <p class="sub_title flex">
                    Premium Custom Boxes
                    <span class="sub_title_line"></span>
                </p>
                <!-- Heading -->
                <h2 class="h2 md:!text-left text-center">
                    Trusted Custom Packaging UK Manufacturers
                </h2>

                <!-- Description -->
                <p class="mb-4 text-sm">
                    Ever noticed how a simple product feels premium the moment it arrives at your door? Often, the
                    difference is the custom box packaging around it. Hale Path Packaging is a UK-based custom packaging
                    manufacturer with a 32,000 sq ft in-house production facility. Because we control production
                    ourselves, we deliver in just 7-12 business days without compromising on quality. We make every
                    order to size, so your packaging design fits your product perfectly. From small businesses to large
                    wholesale orders, we offer flexible options to suit every budget.
                </p>
                <h3 class="text-base font-semibold text-title_Clr mb-3">
                    What We Offer
                </h3>
                <!-- Features -->
                <ul class="mb-6 space-y-2">
                    <li class="flex items-start gap-2.5 text-sm font-semibold leading-5">
                        <span
                            class="mt-0.5 flex h-[18px] w-[18px] shrink-0 items-center justify-center rounded-full bg-[#f9d9c4] text-[13px] font-bold text-[#236273]">✓</span>
                        <span>Free expert design support</span>
                    </li>

                    <li class="flex items-start gap-2.5 text-sm font-semibold leading-5">
                        <span
                            class="mt-0.5 flex h-[18px] w-[18px] shrink-0 items-center justify-center rounded-full bg-[#f9d9c4] text-[13px] font-bold text-[#236273]">✓</span>
                        <span>Free UK delivery</span>
                    </li>

                    <li class="flex items-start gap-2.5 text-sm font-semibold leading-5">
                        <span
                            class="mt-0.5 flex h-[18px] w-[18px] shrink-0 items-center justify-center rounded-full bg-[#f9d9c4] text-[13px] font-bold text-[#236273]">✓</span>
                        <span>Minimum 100-Unit MOQ</span>
                    </li>

                    <li class="flex items-start gap-2.5 text-sm font-semibold leading-5">
                        <span
                            class="mt-0.5 flex h-[18px] w-[18px] shrink-0 items-center justify-center rounded-full bg-[#f9d9c4] text-[13px] font-bold text-[#236273]">✓</span>
                        <span>10% Bulk Order Savings</span>
                    </li>
                    <li class="flex items-start gap-2.5 text-sm font-semibold leading-5">
                        <span
                            class="mt-0.5 flex h-[18px] w-[18px] shrink-0 items-center justify-center rounded-full bg-[#f9d9c4] text-[13px] font-bold text-[#236273]">✓</span>
                        <span>Logo printing in CMYK or PMS colours for packaging</span>
                    </li>
                    <li class="flex items-start gap-2.5 text-sm font-semibold leading-5">
                        <span
                            class="mt-0.5 flex h-[18px] w-[18px] shrink-0 items-center justify-center rounded-full bg-[#f9d9c4] text-[13px] font-bold text-[#236273]">✓</span>
                        <span>Foil, embossing, and window cut options</span>
                    </li>
                </ul>

                <!-- Button -->
                <a href="<?php echo esc_url(home_url('/about-us/')); ?>"
                    class="btn_secondry flex items-center gap-2 sm:mt-12 mt-6 w-fit">
                    About Us
                    <span aria-hidden="true">→</span>
                </a>

            </div>
        </div>
    </div>
</section>