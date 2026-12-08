<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>

    <meta charset="<?php bloginfo('charset'); ?>">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>

    <?php wp_body_open(); ?>

    <header class="site-header">

        <div class="site-container header-container">

            <h1 class="site-title">

                <a href="<?php echo esc_url(home_url('/')); ?>">

                    <?php echo esc_html(get_bloginfo('name')); ?>

                </a>

            </h1>

            <?php if (has_nav_menu('primary')) : ?>

                <nav class="site-navigation"
                     aria-label="<?php esc_attr_e('Primary Menu', 'studio-archive'); ?>">

                    <?php

                    wp_nav_menu(array(

                        'theme_location' => 'primary',

                        'container' => false,

                        'menu_class' => 'primary-menu',

                        'fallback_cb' => false,

                        'depth' => 1

                    ));

                    ?>

                </nav>

            <?php endif; ?>

        </div>

    </header>