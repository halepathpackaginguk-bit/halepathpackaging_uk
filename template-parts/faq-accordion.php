<?php
/**
 * Reusable FAQ section: homepage 2-column accordion (no search).
 *
 * Expected $args:
 * - faqs         (array)  List of ['question' => string, 'answer' => string].
 * - id           (string) Section id. Default 'faqs'.
 * - heading      (string) Plain heading text.
 * - heading_html (string) Optional heading HTML (overrides $heading).
 * - class        (string) Extra classes for the <section>.
 */

$faqs = $args['faqs'] ?? [];

$faqs = array_values(array_filter($faqs, static function ($faq) {
    return !empty($faq['question']);
}));

if (empty($faqs)) {
    return;
}

$section_id   = $args['id'] ?? 'faqs';
$heading      = $args['heading'] ?? 'Frequently Asked Questions';
$heading_html = $args['heading_html'] ?? (isset($args['heading']) ? '' : 'Frequently Asked <span class="text-[#47AFC3]">Questions</span>');
$extra_class  = $args['class'] ?? '';
?>

<section id="<?php echo esc_attr($section_id); ?>"
    class="py-[60px] bg-[#F5F5F5] <?php echo esc_attr($extra_class); ?>"
    data-faq-accordion>
    <div class="hale_container">
        <h2 class="h2 pt-8">
            <?php echo $heading_html ? wp_kses_post($heading_html) : esc_html($heading); ?>
        </h2>

        <div class="mt-10 grid gap-1 md:grid-cols-2 grid-cols-1">
            <?php foreach ($faqs as $faq): ?>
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

<?php if (empty($GLOBALS['hale_faq_script_printed'])):
    $GLOBALS['hale_faq_script_printed'] = true; ?>
    <script>
        jQuery(document).ready(function ($) {
            $('[data-faq-accordion]').on('click', '.faq-title', function () {
                var $title = $(this);
                var $root = $title.closest('[data-faq-accordion]');
                var $item = $title.closest('.faq-item');
                var $content = $item.find('.faq-content');
                var isOpen = !$content.hasClass('max-h-0');

                // Close other FAQs in this section.
                $root.find('.faq-item').not($item).each(function () {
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
