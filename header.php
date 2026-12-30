<?php
/**
 * Main header template.
 *
 * Loads the menu configuration, then renders the document head, top bar,
 * site logo, navigation, mobile menu and mega menus.
 *
 * @package halepath_theme
 */

$megaMenus = require get_template_directory() . '/inc/mega-menu.php';
$theme_uri = get_template_directory_uri();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Tag Manager -->
    <script>(function (w, d, s, l, i) { w[l] = w[l] || []; w[l].push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' }); var f = d.getElementsByTagName(s)[0], j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f); })(window, document, 'script', 'dataLayer', 'GTM-N7TRNWJZ');</script>
    <!-- End Google Tag Manager -->

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-18062243619"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', 'AW-18062243619');
    </script>
    <!-- End Google tag (gtag.js) -->

    <?php if (is_search()): ?>
        <meta name="robots" content="noindex, nofollow">
    <?php endif; ?>

    <meta name="google-site-verification" content="vxJVqkHpw-YU0K97Hbs-wFEVtQhadmF2d19hVFWCuSU">
    <meta name="trustpilot-one-time-domain-verification-id" content="ae39cbe4-c17f-458d-ad5d-f78d10d14bdd">

    <!-- <link rel="shortcut icon" href="<?php //wp_head(); ?>"> -->
    <link rel="pingback" href="<?php echo esc_url(get_bloginfo('pingback_url')); ?>">

    <!-- Resource hints for third-party origins -->
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://www.googletagmanager.com">
    <link rel="dns-prefetch" href="https://www.googletagmanager.com">
    <link rel="dns-prefetch" href="https://www.google-analytics.com">
    <link rel="dns-prefetch" href="https://embed.tawk.to">

    <?php
    // NOTE: the web fonts are NOT preloaded on purpose. The TTFs are very large
    // (~155 KB each) and, because @font-face uses font-display:swap, text paints
    // with the fallback font first anyway. Preloading them only steals bandwidth
    // from the render-blocking stylesheet and delays first paint.
    ?>

    <?php if (is_front_page() || is_page_template('home.php')): ?>
        <link rel="preconnect" href="https://i.ytimg.com">
        <link rel="preconnect" href="https://www.youtube.com">
    <?php endif; ?>

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-N7TRNWJZ" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <?php wp_body_open(); ?>

    <div id="page" class="site">
        <?php if (!wp_is_mobile()): ?>
            <?php get_template_part('template-parts/theme/top-bar'); ?>
        <?php endif; ?>

        <!-- Header -->
        <header class="bg-[#f5f5f5] sticky top-0 z-50 sm:py-[15px]">
            <div class="hale_container py-1 flex lg:flex-col flex-row items-center justify-between gap-5">
                <!-- Logo -->
                <div class="lg:hidden w-1/2">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-flex">
                        <img src="<?php echo esc_url($theme_uri . '/assets/images/logo.png'); ?>"
                            alt="Hale Path Packaging" height="60" width="60" />
                    </a>
                </div>
                <div class="block md:hidden w-1/2">
                    <a class="gap-2.5 border-2 border-secondary bg-secondary px-2 py-2 text-[13px] uppercase font-medium text-white rounded-full hover:bg-transparent hover:text-secondary flex w-full items-center justify-center"
                        href="tel:+4401213186768"><svg stroke="currentColor" fill="currentColor" stroke-width="0"
                            viewBox="0 0 512 512" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M493.4 24.6l-104-24c-11.3-2.6-22.9 3.3-27.5 13.9l-48 112c-4.2 9.8-1.4 21.3 6.9 28l60.6 49.6c-36 76.7-98.9 140.5-177.2 177.2l-49.6-60.6c-6.8-8.3-18.2-11.1-28-6.9l-112 48C3.9 366.5-2 378.1.6 389.4l24 104C27.1 504.2 36.7 512 48 512c256.1 0 464-207.5 464-464 0-11.2-7.7-20.9-18.6-23.4z">
                            </path>
                        </svg>01213186768</a>
                </div>
                <!-- Navigation -->
                <nav class="lg:w-full w-1/2 flex lg:justify-center gap-3 justify-end items-center">
                    <a href="https://halepathpackaging.com" class="cursor-pointer relative group lg:hidden block">
                        <img src="<?php echo esc_url(get_template_directory_uri('/')); ?>/assets/images/usa.png"
                            alt="flag" width="28px" height="28px" class="pr-1" />
                        <span
                            class="hidden group-hover:block absolute -top-4 w-0 group-hover:w-[80px] h-0 group-hover:h-full left-1/2 -translate-x-1/2 transition-all ease-in-out duration-300 text-xs font-medium">Visit
                            Website</span>
                    </a>
                    <button id="mobileMenuBtn" type="button" class="lg:hidden" aria-label="Toggle navigation menu"
                        aria-controls="mobileMenu" aria-expanded="false">
                        <svg id="mobileMenuIcon" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24" aria-hidden="true">
                            <!-- Hamburger -->
                            <path id="hamburgerIcon" stroke-linecap="round" stroke-linejoin="round"
                                d="M4 6h16M4 12h16M4 18h16" />
                            <!-- Close -->
                            <path id="closeIcon" class="hidden" stroke-linecap="round" stroke-linejoin="round"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                    <ul id="desktopNav" class="hidden lg:flex gap-1.5 justify-between w-full">
                        <?php foreach ($megaMenus as $key => $menu):
                            $isMega = !empty($menu['groups']);
                            $isDropdown = empty($menu['groups']) && !empty($menu['items']);

                            $li_attrs = $isMega ? ' data-mega-target="megaMenu-' . esc_attr($key) . '"' : '';
                            $li_attrs .= $isDropdown ? ' data-sub-target="subMenu-' . esc_attr($key) . '"' : '';
                            ?>
                            <li class="relative cursor-pointer flex items-center" <?php echo $li_attrs; ?>>

                                <a href="<?php echo esc_url($menu['link']); ?>"
                                    class="text-sm font-normal capitalize text-title_Clr hover:text-white hover:bg-secondary px-2 py-2 rounded-[30px] flex items-center">
                                    <?php echo esc_html($menu['title']); ?>
                                    <?php if ($isMega || $isDropdown): ?>
                                        <i class="fa fa-chevron-down ml-1.5" aria-hidden="true"></i>
                                    <?php endif; ?>
                                </a>

                                <?php if ($isDropdown): ?>
                                    <!-- Dropdown submenu -->
                                    <div id="subMenu-<?php echo esc_attr($key); ?>"
                                        class="subMenu hidden absolute right-0 top-full translate-y-5 pt-2 bg-black/20 backdrop-blur-[10px] shadow-xl rounded-lg p-4 min-w-[300px] space-y-2 z-50">
                                        <ul>
                                            <?php foreach ($menu['items'] as $item): ?>
                                                <li>
                                                    <a href="<?php echo esc_url($item['link']); ?>"
                                                        class="block text-sm capitalize text-white hover:text-primary">
                                                        <?php echo esc_html($item['title']); ?>
                                                    </a>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
            </div>

            <!-- Mobile Menu: built at runtime from the desktop navigation so the
                 (duplicate) 220 KB of markup is not shipped on every request. -->
            <div id="mobileMenu" class="hidden lg:!hidden bg-white px-4 pt-5">
                <ul class="space-y-3 h-full overflow-y-scroll"></ul>
            </div>

            <!-- Desktop Mega Menus -->
            <?php foreach ($megaMenus as $key => $menu): ?>
                <?php if (!empty($menu['groups'])): ?>
                    <div id="megaMenu-<?php echo esc_attr($key); ?>"
                        class="megaMenu hidden lg:absolute left-1/2 -translate-x-1/2 2xl:top-[74px] top-[75px] hale_container mx-auto z-50 overflow-y-auto min-h-fit h-full">
                        <div
                            class="mx-auto !px-0 grid grid-cols-3 hale_container gap-0 rounded-b-2xl shadow-xl bg-black/20 backdrop-blur-[10px]">
                            <!-- Column 1: Parent Groups -->
                            <div class="rounded-bl-2xl">
                                <ul class="space-y-0">
                                    <?php $i = 0; ?>
                                    <?php foreach ($menu['groups'] as $groupName => $items): ?>
                                        <li class="mainCat flex items-center gap-2 py-2 px-5"
                                            data-index="<?php echo esc_attr($i); ?>">
                                            <a href="<?php echo esc_url($items['link']); ?>"
                                                class="text-xs capitalize text-white cursor-pointer flex items-center gap-2">
                                                <?php echo esc_html($groupName); ?>
                                            </a>
                                        </li>
                                        <?php $i++; endforeach; ?>
                                </ul>
                            </div>

                            <!-- Column 2: Child Items -->
                            <div class="col-span-2 bg-secondary/30 backdrop-blur-[10px]">
                                <?php $i = 0; ?>
                                <?php foreach ($menu['groups'] as $groupData): ?>
                                    <div class="hidden childGroups" data-group="<?php echo esc_attr($i); ?>">
                                        <ul class="space-y-0">
                                            <?php foreach ($groupData['items'] as $item): ?>
                                                <li class="py-1 px-5">
                                                    <a href="<?php echo esc_url($item['link']); ?>"
                                                        class="text-xs capitalize text-white hover:text-primary">
                                                        <?php echo esc_html($item['title']); ?>
                                                    </a>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                    <?php $i++; endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </header>

        <?php if (!is_front_page()): ?>
            <?php get_template_part('template-parts/theme/breadcrumbs'); ?>
        <?php endif; ?>

        <script>
            // Build the mobile menu from the desktop navigation. The desktop markup is
            // already in the HTML (good for SEO / no-JS), so rebuilding it here avoids
            // shipping the same ~220 KB of links a second time.
            function buildMobileMenu() {
                const list = document.querySelector('#mobileMenu > ul');
                const navItems = document.querySelectorAll('#desktopNav > li');
                if (!list || !navItems.length) return;

                const linkClass = 'text-[15px] font-medium uppercase text-title_Clr hover:text-primary';
                const chevronClass = 'fa fa-chevron-down ml-2';

                navItems.forEach(function (navItem) {
                    const navLink = navItem.querySelector(':scope > a');
                    if (!navLink) return;

                    const item = document.createElement('li');
                    item.className = 'flex flex-col';

                    const head = document.createElement('span');
                    head.className = 'flex';

                    const link = document.createElement('a');
                    link.href = navLink.getAttribute('href') || '#';
                    link.className = linkClass + ' flex items-center justify-between';
                    link.textContent = navLink.textContent.trim();
                    head.appendChild(link);

                    const mega = navItem.dataset.megaTarget ? document.getElementById(navItem.dataset.megaTarget) : null;
                    const sub = navItem.dataset.subTarget ? document.getElementById(navItem.dataset.subTarget) : null;

                    if (mega || sub) {
                        const icon = document.createElement('i');
                        icon.className = chevronClass;
                        icon.setAttribute('aria-hidden', 'true');
                        head.appendChild(icon);
                    }

                    let content = null;

                    if (mega) {
                        content = document.createElement('div');
                        content.className = 'mobileMegaContent hidden px-2 pt-2 space-y-2';

                        mega.querySelectorAll('.mainCat').forEach(function (parent) {
                            const groupLink = parent.querySelector('a');
                            const group = mega.querySelector('.childGroups[data-group="' + parent.dataset.index + '"]');
                            const wrapper = document.createElement('div');
                            const groupList = document.createElement('ul');
                            groupList.className = 'space-y-2 list-none';
                            const groupItem = document.createElement('li');

                            const groupAnchor = document.createElement('a');
                            groupAnchor.href = groupLink ? (groupLink.getAttribute('href') || '#') : '#';
                            groupAnchor.className = linkClass;
                            groupAnchor.textContent = groupLink ? groupLink.textContent.trim() : '';
                            groupItem.appendChild(groupAnchor);

                            const childAnchors = group ? group.querySelectorAll('li > a') : [];
                            if (childAnchors.length) {
                                const childList = document.createElement('ul');
                                childList.className = 'pt-2 px-2 space-y-2 list-none';
                                childAnchors.forEach(function (childAnchor) {
                                    const childItem = document.createElement('li');
                                    const a = document.createElement('a');
                                    a.href = childAnchor.getAttribute('href') || '#';
                                    a.className = linkClass;
                                    a.textContent = childAnchor.textContent.trim();
                                    childItem.appendChild(a);
                                    childList.appendChild(childItem);
                                });
                                groupItem.appendChild(childList);
                            }

                            groupList.appendChild(groupItem);
                            wrapper.appendChild(groupList);
                            content.appendChild(wrapper);
                        });
                    } else if (sub) {
                        content = document.createElement('div');
                        content.className = 'mobileMegaContent hidden px-2 pt-2 space-y-2';
                        const ul = document.createElement('ul');
                        ul.className = 'space-y-2 list-none';
                        sub.querySelectorAll('ul > li > a').forEach(function (childAnchor) {
                            const childItem = document.createElement('li');
                            const a = document.createElement('a');
                            a.href = childAnchor.getAttribute('href') || '#';
                            a.className = linkClass;
                            a.textContent = childAnchor.textContent.trim();
                            childItem.appendChild(a);
                            ul.appendChild(childItem);
                        });
                        content.appendChild(ul);
                    }

                    item.appendChild(head);
                    if (content) item.appendChild(content);
                    list.appendChild(item);
                });
            }

            document.addEventListener('DOMContentLoaded', function () {
                buildMobileMenu();

                // ----------------------------
                // Desktop navigation
                // ----------------------------
                const desktopNav = document.getElementById('desktopNav');

                if (desktopNav) {
                    const navItems = desktopNav.querySelectorAll('li');
                    const megaMenus = document.querySelectorAll('.megaMenu');
                    const subMenus = document.querySelectorAll('.subMenu');

                    const clearActive = () => {
                        navItems.forEach(item => item.querySelector('a')?.classList.remove('main_active'));
                    };

                    const closeAllMenus = () => {
                        megaMenus.forEach(menu => menu.classList.add('hidden'));
                        subMenus.forEach(menu => menu.classList.add('hidden'));
                        clearActive();
                    };

                    navItems.forEach(item => {
                        const megaMenu = item.dataset.megaTarget ? document.getElementById(item.dataset.megaTarget) : null;
                        const subMenu = item.dataset.subTarget ? document.getElementById(item.dataset.subTarget) : null;
                        const link = item.querySelector('a');

                        item.addEventListener('mouseenter', () => {
                            closeAllMenus();
                            megaMenu?.classList.remove('hidden');
                            subMenu?.classList.remove('hidden');
                            link?.classList.add('main_active');
                        });
                    });

                    // Close a menu when the pointer leaves it
                    document.querySelectorAll('.subMenu, .megaMenu').forEach(menu => {
                        menu.addEventListener('mouseleave', () => {
                            menu.classList.add('hidden');
                            clearActive();
                        });
                    });

                    // Mega menu column switching (groups and items)
                    megaMenus.forEach(menu => {
                        const parents = menu.querySelectorAll('.mainCat');
                        const groups = menu.querySelectorAll('.childGroups');
                        const arrow = document.createElement('i');
                        arrow.className = 'fa-solid fa-arrow-up-right-from-square ml-2';

                        if (parents.length) {
                            parents[0].classList.add('active');
                            parents[0].querySelector('a')?.appendChild(arrow);
                            groups[0]?.classList.remove('hidden');
                        }

                        parents.forEach(parent => {
                            parent.addEventListener('mouseenter', () => {
                                const index = parent.dataset.index;

                                groups.forEach(group => group.classList.add('hidden'));
                                parents.forEach(p => p.classList.remove('active'));

                                menu.querySelector(`[data-group="${index}"]`)?.classList.remove('hidden');

                                parent.classList.add('active');
                                parent.querySelector('a')?.appendChild(arrow);
                            });
                        });
                    });
                }

                // ----------------------------
                // Mobile menu
                // ----------------------------
                const mobileMenuBtn = document.getElementById('mobileMenuBtn');
                const mobileMenu = document.getElementById('mobileMenu');
                const hamburgerIcon = document.getElementById('hamburgerIcon');
                const closeIcon = document.getElementById('closeIcon');

                if (mobileMenuBtn && mobileMenu) {
                    mobileMenuBtn.addEventListener('click', () => {
                        const isClosed = mobileMenu.classList.toggle('hidden');

                        hamburgerIcon?.classList.toggle('hidden', !isClosed);
                        closeIcon?.classList.toggle('hidden', isClosed);
                        mobileMenuBtn.setAttribute('aria-expanded', String(!isClosed));
                    });

                    // Accordion: one open submenu at a time
                    const mobileMenuItems = mobileMenu.querySelectorAll(':scope > ul > li');

                    mobileMenuItems.forEach(li => {
                        const toggleIcon = li.querySelector('i.fa-chevron-down');
                        const content = li.querySelector('.mobileMegaContent');

                        if (!toggleIcon || !content) return;

                        toggleIcon.addEventListener('click', () => {
                            mobileMenuItems.forEach(otherLi => {
                                const otherContent = otherLi.querySelector('.mobileMegaContent');
                                if (otherContent && otherContent !== content) {
                                    otherContent.classList.add('hidden');
                                }
                            });

                            content.classList.toggle('hidden');
                        });
                    });
                }
            });

            // ----------------------------
            // Live product search
            // ----------------------------
            jQuery(document).ready(function ($) {
                $('#live-search').on('keyup', function () {
                    const keyword = $(this).val();

                    if (keyword.length < 2) {
                        $('#live-search-results').addClass('hidden').html('');
                        return;
                    }

                    $.ajax({
                        url: '<?php echo esc_url(admin_url('admin-ajax.php')); ?>',
                        type: 'POST',
                        data: {
                            action: 'live_search_products',
                            keyword: keyword
                        },
                        success: function (res) {
                            $('#live-search-results').removeClass('hidden').html(res);
                        }
                    });
                });
            });
        </script>