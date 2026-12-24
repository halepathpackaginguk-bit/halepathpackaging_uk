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
    ?>
    <section id="faqs" class="py-[60px] bg-[#F5F5F5]">
        <div class="hale_container">
            <h2 class="h2 pt-8">
                Frequently Asked <span class="text-[#47AFC3]">Questions</span>
            </h2>

            <div class="mt-10 grid gap-1 md:grid-cols-2 grid-cols-1">
                <?php foreach ($faqRes as $faq): ?>
                    <div>
                        <div class="faq-item">
                            <h3 class="faq-title">
                                <?php echo esc_html($faq['question']); ?>
                                <span class="text-xl"><i class="fa fa-chevron-down"></i></span>
                            </h3>
                            <div class="faq-content max-h-0 overflow-hidden transition-all duration-200">
                                <p class="">
                                    <?php echo wp_kses_post($faq['answer']); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <script>
        jQuery(document).ready(function ($) {
            $('#faqs').on('click', '.faq-title', function () {
                var $title = $(this);
                var $item = $title.closest('.faq-item');
                var $content = $item.find('.faq-content');
                var isOpen = !$content.hasClass('max-h-0');

                // Close other FAQs in this section.
                $('#faqs .faq-item').not($item).each(function () {
                    var $other = $(this).find('.faq-content');
                    $other.removeClass('max-h-[500px]').addClass('max-h-0').css('max-height', '');
                    $(this).find('.faq-title i').css('transform', '');
                });

                if (isOpen) {
                    $content.removeClass('max-h-[500px]').addClass('max-h-0').css('max-height', '');
                    $title.find('i').css('transform', '');
                } else {
                    $content.addClass('max-h-[500px]').css('max-height', $content[0].scrollHeight + 'px');
                    $title.find('i').css('transform', 'rotate(180deg)');
                }
            });
        });
    </script>
<?php endif; ?>
