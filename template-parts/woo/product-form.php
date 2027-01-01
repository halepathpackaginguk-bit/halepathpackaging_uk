<?php
// Initialize wrapper class (you can also make it conditional if needed)
$quote_form_class = "container mx-auto mt-5 rounded-[19px] bg-[#CCCCCCB5]/70";

global $product;
$product_name = 'Product';
$product_price = halepath_get_product_base_price();
$products_in_cat = wc_get_products($args);

// If viewing a single product
if (is_product() && $product) {
    $product_name = $product->get_name();
    $product_price = halepath_get_product_base_price($product);
}

// If viewing a product category archive
elseif (is_product_category()) {
    $category = get_queried_object();
    if ($category && isset($category->name)) {
        $product_name = $category->name;
        $product_price = halepath_get_product_base_price();
    }
}



?>


<section id="form-tabs" class="mt-10">

    <!-- Tabs Buttons -->
    <div class="hale_container !px-0 flex border-b border-gray-300 bg-white z-40">
        <button class="form_tab-btn form_tab_active" data-tab="tab1"> Request a Quote</button>
        <button class="form_tab-btn" data-tab="tab2">Standard Sizes</button>
    </div>

    <!-- Tabs Content -->
    <div class="tab-content mt-6">
        <div class="form_tab-panel" id="tab1">
            <!-- <h2 class="md:text-[28px] md:leading-normal text-2xl font-bold text-title_Clr">
                Get Custom Quote
            </h2> -->
            <div class="<?php echo esc_attr($quote_form_class); ?>">
                <form id="quote-form"
                    method="POST"
                    class="grid w-full gap-4 items-center mt-5 bg-white/5 backdrop-blur-[10px] md:p-8 p-6 rounded-[19px]">
                    <?php wp_nonce_field( 'quote_form_action', 'quote_nonce' ); ?>
                    <div class="w-full flex md:flex-row flex-col gap-4">
                        <div class="form_row">
                            <label for="fullname" class="hidden">
                                Full Name
                            </label>
                            <input class="hale_input" type="text" name="fullname" id="fullname" required
                                placeholder="Full Name" />
                        </div>
                        <div class="form_row">
                            <label for="phone" class="hidden">
                                Your Contact
                            </label>
                            <input class="hale_input" type="tel" name="phone" id="phone" required placeholder="Your Contact" />
                        </div>
                    </div>
                    <div class="w-full flex md:flex-row flex-col gap-4">
                        <div class="form_row">
                            <label for="email" class="hidden">
                                Email Address
                            </label>
                            <input class="hale_input" type="email" name="email" id="email" required
                                placeholder="Email Address" />
                        </div>
                        <div class="form_row">
                            <label for="product" class="hidden">
                                Cosmetics Packaging
                            </label>

                            <select class="hale_input" name="product" id="product">
                                <option value="">Select the Product</option>

                                <?php
                                $args = array(
                                    'post_type' => 'product',
                                    'posts_per_page' => -1,
                                    'post_status' => 'publish'
                                );

                                $products = get_posts($args);

                                foreach ($products as $post) {
                                    setup_postdata($post);

                                    $product = wc_get_product($post->ID);

                                    echo '<option value="' . esc_attr($product->get_name()) . '">'
                                        . esc_html($product->get_name()) .
                                        '</option>';
                                }

                                wp_reset_postdata();
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="w-full">
                        <label for="message" class="hidden">
                            Your Message
                        </label>
                        <textarea class="hale_input rounded-[19px]! !min-h-[170px] md:pt-2" id="message" name="message"
                            rows="3" placeholder="Write Your Message..."></textarea>
                    </div>
                    <div class="w-full">
                        <input type="checkbox"
                            class="bg-transparent px-7  border-2 border-white focus:border-secondary outline-white mr-2"
                            name="acceptance" id="acceptance" required />
                        <label for="acceptance"
                            class="md:text-lg md:md:leading-[56px] text-sm font-normal text-txt_Clr inline-block">
                            I Agree that my data is collected and Stored.
                        </label>
                    </div>
                    <div class="w-full">
                        <button type="submit" class="form_btn">
                            SUBMIT
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div class="form_tab-panel hidden" id="tab2">
            <div class="<?php echo esc_attr($quote_form_class); ?>">
                <form id="sizes-form" class="grid w-full gap-2 items-center px-3 sm:px-5 py-6 md:py-10" method="POST">
                    <h2 class="md:text-[28px] md:leading-normal text-2xl font-bold text-title_Clr">
                        Available Sizes for <?php echo esc_html($product_name); ?>
                    </h2>
                    <p>
                        Choose from our popular Standard Sizes for a quick, off-the-shelf solution, or request a Custom
                        Quote for a perfect, tailored fit. Whether you need something immediately or designed
                        specifically for your brand, we provide flexible options to meet every need and budget.
                    </p>
                    <input type="hidden" name="product" id="product" placeholder="product"
                        value="<?php echo esc_html($product_name); ?>" class="hale_input">
                    <div class="w-full gap-2.5">
                        <section class="grid md:grid-cols-4 grid-cols-2 gap-2 mt-2.5">
                            <div class="relative">
                                <label for="dimension" class="text-sm font-medium hidden">dimension</label>
                                <select name="dimension" id="dimension" class="hale_input h-full appearance-none"
                                    required>
                                    <option value="5 x 4 x 1">5 x 4 x 1</option>
                                    <option value="6 x 5 x 2">6 x 5 x 2</option>
                                </select>
                                <i
                                    class="absolute right-4 top-1/2 text-xl text-gray-500 -translate-y-1/2 fa fa-chevron-down"></i>
                            </div>
                            <div class="relative">
                                <label for="box_stock" class="text-sm font-medium hidden">Box Stock</label>

                                <select name="box_stock" id="box_stock" class="hale_input h-full appearance-none"
                                    required>
                                    <option value="Rigid">Rigid</option>
                                    <option value="Foldable">Foldable</option>
                                </select>
                                <i
                                    class="absolute right-4 top-1/2 text-xl text-gray-500 -translate-y-1/2 fa fa-chevron-down"></i>
                            </div>
                            <div class="relative">
                                <label for="quantity" class="text-sm font-medium hidden">Quantity</label>
                                <select name="quantity" id="quantity" class="hale_input h-full appearance-none"
                                    required>
                                    <?php if (has_term('flexible-packaging', 'product_cat', get_the_ID())): ?>
                                        <option value="10000">10000</option>
                                        <option value="20000">20000</option>

                                    <?php else: ?>
                                        <option value="10000">10000</option>
                                        <option value="20000">20000</option>
                                    <?php endif; ?>
                                </select>

                            </div>
                            <div class="relative">
                                <label for="printing" class="text-sm font-medium hidden">Printing</label>
                                <select name="printing" id="printing" class="hale_input h-full appearance-none"
                                    required>
                                    <option value="outside_only">Outside only</option>
                                    <option value="inside_outside">Inside &amp; outside</option>
                                </select>
                                <i
                                    class="absolute right-4 top-1/2 text-xl text-gray-500 -translate-y-1/2 fa fa-chevron-down"></i>
                            </div>
                        </section>
                        <?php
                        $hale_base_price = halepath_get_product_base_price();
                        $hale_unit_price = wc_format_decimal($hale_base_price, wc_get_price_decimals());
                        $hale_old_price = '0.10';
                        ?>
                        <p id="price-display" data-price="<?php echo esc_attr($hale_base_price); ?>"
                            style="margin-top:20px; font-size:16px;">
                            <strong>Price:</strong>
                            <del class="line-through text-gray-500 mr-1"
                                aria-label="Old price">£<?php echo esc_html($hale_old_price); ?></del>
                            <span class="font-semibold">£<?php echo esc_html($hale_unit_price); ?></span> per unit
                        </p>
                    </div>
                    <!-- Submit Button -->
                    <section class="flex items-center gap-2 justify-between mt-2.5">
                        <div class="w-full">
                            <button type="submit" class="btn_secondry w-1/2">
                                Proceed to Checkout
                            </button>
                        </div>
                    </section>
                    <div class="grid md:grid-cols-3 grid-cols-2 gap-5 mt-8">
                        <div class="text-center text-title_Clr space-y-2.5">
                            <i class="fa fa-clock" style="font-size:32px;"></i>
                            <p><strong>Quick</strong><br>Turnaround</p>
                        </div>
                        <div class="text-center text-title_Clr space-y-2.5">
                            <i class="fa fa-pencil-square" style="font-size:32px;"></i>
                            <p><strong>Free</strong><br>Designing</p>
                        </div>
                        <div class="text-center text-title_Clr space-y-2.5">
                            <i class="fa fa-truck" style="font-size:32px;"></i>
                            <p><strong>Free</strong><br>Shipping</p>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</section>




<script>
    document.addEventListener('DOMContentLoaded', function() {

        /* ========= TAB SWITCHING ========= */

        const tabButtons = document.querySelectorAll('.form_tab-btn');
        const tabPanels = document.querySelectorAll('.form_tab-panel');

        function openTab(tabId) {
            tabPanels.forEach(panel => panel.classList.add('hidden'));
            tabButtons.forEach(btn => btn.classList.remove('form_tab_active'));

            const activePanel = document.getElementById(tabId);
            const activeBtn = document.querySelector(`.form_tab-btn[data-tab="${tabId}"]`);

            if (activePanel) activePanel.classList.remove('hidden');
            if (activeBtn) activeBtn.classList.add('form_tab_active');
        }

        if (tabButtons.length > 0) {
            openTab(tabButtons[0].dataset.tab);
        }

        tabButtons.forEach(button => {
            button.addEventListener('click', function() {
                openTab(this.dataset.tab);
            });
        });


        /* ========= QUOTE FORM PRICE CALCULATION ========= */

        const quoteForm = document.getElementById('quote-form');
        const quotePriceDisplay = document.getElementById('quote-price-display');

        if (quoteForm) {

            const length = quoteForm.querySelector('#length');
            const width = quoteForm.querySelector('#width');
            const depth = quoteForm.querySelector('#depth');
            const colors = quoteForm.querySelector('#colors');
            const stock = quoteForm.querySelector('#stock');

            function calculateQuotePrice() {

                const basePrice = parseFloat(quotePriceDisplay.dataset.basePrice) || 0;

                const l = parseFloat(length.value) || 0;
                const w = parseFloat(width.value) || 0;
                const d = parseFloat(depth.value) || 0;
                const c = parseInt(colors.value) || 1;
                const s = parseInt(stock.value) || 1;

                // ===== CUSTOM LOGIC =====
                let base = (l + w + d); // size factor
                let colorCost = c * 5;
                let stockCost = s * 0;

                // ✅ ADD BASE PRICE HERE
                let total = basePrice + (base * colorCost) + stockCost;

                // ✅ If no input yet → show base price only
                if (l === 0 && w === 0 && d === 0) {
                    quotePriceDisplay.innerHTML =
                        `<strong>Estimated Price:</strong> £${parseFloat(basePrice).toFixed(2)}`;
                    return basePrice;
                }

                if (quotePriceDisplay) {
                    quotePriceDisplay.innerHTML =
                        `<strong>Estimated Price:</strong> £${total.toFixed(2)}`;
                }

                return total;
            }
            // trigger on change
            [length, width, depth, colors, stock].forEach(el => {
                if (el) el.addEventListener('input', calculateQuotePrice);
            });


        }
        /* ========= FORM DATA CONSOLE TEST ========= */

        const forms = document.querySelectorAll('#sizes-form');

        forms.forEach(form => {
            form.addEventListener('submit', function(e) {

                e.preventDefault();

                const formData = new FormData(this);
                const data = {};

                // ===== GET TOTAL PRICE =====
                const priceDisplay = document.getElementById('price-display');
                const quantitySelect = document.getElementById('quantity');

                let totalPrice = 0;

                if (priceDisplay && quantitySelect) {
                    const basePrice = parseFloat(priceDisplay.dataset.price) || 0;
                    const qty = parseInt(quantitySelect.value) || 1;
                    totalPrice = (basePrice * qty).toFixed(2);

                    // ADD TO FORMDATA
                    formData.set('total_price', totalPrice);
                }

                // convert to object (for debug)
                formData.forEach((value, key) => {
                    data[key] = value;
                });

                console.log('Form Submitted:', this.id);
                console.log(data);
            });
        });
    });
</script>