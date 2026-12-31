
<?php

$custom_game_cards = get_field('custom_game_cards');
$btn_link = $corrug['aboutlink'] ?? '';
?>

<section class='pb-12 md:px-4 px-4'>
    <div class='hale_container md:p-8 p-8'>
        <h3 class='h2'>
            Custom Cards & Decks UK — Printed for Brands & Sellers
        </h3>
        <p class='sm:text-lg text-sm font-normal text-txt_Clr text-center md:w-4/6 mx-auto'>
            Whether you're selling playing cards on amazon, Etsy, tarot decks on Shopify, or flash card sets wholesale,
            we print these cards, boxes and compelete decks for you. Custom tuck boxes, rigid presentation cases, and
            printed card sleeves, all printed to your exact size and finish with direct factory prices.. Sync your
            packaging with your store in a few clicks.
        </p>

        <?php if (!wp_is_mobile()): ?>
            <div class='flex flex-wrap sm:gap-7 gap-5 justify-center mt-8'>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/brands/11.svg" alt='brand5' width={200}
                    height={101}
                    class='object-contain object-center scale-90 hover:scale-105 transition-all ease-in-out duration-300' />
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/brands/6.svg" alt='brand5' width={200}
                    height={101}
                    class='object-contain object-center scale-90 hover:scale-105 transition-all ease-in-out duration-300' />
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/brands/12.svg" alt='brand5' width={200}
                    height={101}
                    class='object-contain object-center scale-90 hover:scale-105 transition-all ease-in-out duration-300' />
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/brands/8.svg" alt='brand5' width={200}
                    height={101}
                    class='object-contain object-center scale-90 hover:scale-105 transition-all ease-in-out duration-300' />
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/brands/7.svg" alt='brand5' width={200}
                    height={101}
                    class='object-contain object-center scale-90 hover:scale-105 transition-all ease-in-out duration-300' />

                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/brands/9.svg" alt='brand5' width={200}
                    height={101}
                    class='object-contain object-center scale-90 hover:scale-105 transition-all ease-in-out duration-300' />
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/brands/13.svg" alt='brand5' width={200}
                    height={101}
                    class='object-contain object-center scale-90 hover:scale-105 transition-all ease-in-out duration-300' />
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/brands/14.svg" alt='brand5' width={200}
                    height={101}
                    class='object-contain object-center scale-90 hover:scale-105 transition-all ease-in-out duration-300' />
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/brands/10.svg" alt='brand5' width={200}
                    height={101}
                    class='object-contain object-center scale-90 hover:scale-105 transition-all ease-in-out duration-300' />
            </div>
        <?php endif; ?>
        <?php if (wp_is_mobile()): ?>
            <div class="brand-logo-slider mt-8">
            <?php

            $brands = [11, 6, 12, 8, 7, 9, 13, 14, 10];

            foreach ($brands as $brand):
                ?>
                <div class="px-3">
                    <img
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/brands/' . $brand . '.svg'); ?>"
                        alt="<?php echo esc_attr('Brand ' . $brand); ?>" width="200" height="101"
                        class="w-full h-[101px] object-contain object-center scale-90 hover:scale-105 transition-all duration-300 ease-in-out"
                        loading="lazy" />
                </div>
            <?php endforeach; ?>
            </div>
        <?php endif; ?>
        

    </div>
</section>

<section class="pb-12">
    <?php

    get_template_part(
        'template-parts/product-slider',
        null,
        [
            'products' => $custom_game_cards,
            'slidesToShow' => 4,
            'direction' => 'ltr'
        ]
    ); ?>
    <a href="<?php echo home_url('/custom-game-cards/'); ?>"
        class="btn_secondry flex items-center gap-2 sm:mt-12 mt-6 w-fit mx-auto">
        See All Custom Game Cards
    </a>
</section>