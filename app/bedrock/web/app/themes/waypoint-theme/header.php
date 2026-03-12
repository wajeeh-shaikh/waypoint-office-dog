<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>

<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width">
<title><?php
    if ( is_front_page() && is_home() ) {
        bloginfo('name');
    } else {
        wp_title('');
    }
    ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="styles.css" />
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1.11.10/dayjs.min.js"></script>
<?php wp_head(); ?>


</head>


<body class="bg-gradient-to-br from-orange-50 via-amber-50 to-yellow-50 min-h-screen" <?php body_class(); ?>>
    <?php
    $birthdays_url = esc_url( home_url( '/' ) );

    $dogs_template_page = get_posts(
        [
            'post_type'   => 'page',
            'meta_key'    => '_wp_page_template',
            'meta_value'  => 'dogs.php',
            'numberposts' => 1,
        ]
    );
    $dogs_url = $dogs_template_page ? get_permalink( $dogs_template_page[0] ) : esc_url( home_url( '/dogs/' ) );
    ?>

    <!-- Navigation -->
    <nav class="bg-white/80 backdrop-blur-md shadow-sm sticky top-0 z-50 border-b border-orange-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
               <div class="flex items-center space-x-3">
                <?php if ( has_custom_logo() ) : ?>
                    <?php
                    $logo_html = get_custom_logo();
                    echo str_replace(
                        '<img',
                        '<img class="h-10 w-auto max-h-14 sm:h-12"',
                        $logo_html
                    );
                    ?>
                <?php else : ?>
                    <span class="text-2xl font-bold bg-gradient-to-r from-orange-500 to-amber-600 bg-clip-text text-transparent">
                        <?php bloginfo('name'); ?>
                    </span>
                <?php endif; ?>

                </div>
                <div class="flex space-x-1 sm:space-x-4">
                    <?php
                        wp_nav_menu([
                            'theme_location' => 'primary_menu',
                            'container' => false,
                            'menu_class' => 'flex space-x-1 sm:space-x-4',
                            'fallback_cb' => false,
                            'link_before' => '<span class="nav-link px-4 py-2 rounded-lg font-medium transition-all">',
                            'link_after' => '</span>',
                        ]);
                        ?>
                </div>
            </div>
        </div>
    </nav>