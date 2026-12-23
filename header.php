<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php wp_title(); ?></title>
    <?php wp_head(); ?>  
</head>

<body <?php body_class(); ?>>
    <div class="site-header flex items-center justify-between px-6 py-4">
        <?php
            $logoimg = get_header_image();
        ?>
        <?php if ($logoimg) : ?>
            <div class="site-logo">
                <img src="<?php echo esc_url($logoimg); ?>" alt="<?php bloginfo('name'); ?>">
            </div>
        <?php endif; ?>

        <nav class="site-nav">
    <?php
    wp_nav_menu(array(
        'theme_location' => 'primary',
        'menu_class'     => 'flex items-center gap-8',
        'container'      => false,
        'fallback_cb'    => false,
    ));
    ?>
</nav>
    </div>