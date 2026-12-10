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

    <a class="skip-link" href="#main-content"><?php esc_html_e('Skip to content', 'studio-archive'); ?></a>

    <header class="site-header">

        <div class="site-container header-container">

            <?php $site_title_tag = is_front_page() ? 'p' : 'h1'; ?>
            <<?php echo esc_attr($site_title_tag); ?> class="site-title">

                <a href="<?php echo esc_url(home_url('/')); ?>">

                    <?php echo esc_html(get_bloginfo('name')); ?>

                </a>

            </<?php echo esc_attr($site_title_tag); ?>>

            <?php if (has_nav_menu('primary')) : ?>

                <button class="navigation-toggle" type="button"
                        aria-controls="primary-navigation" aria-expanded="true"
                        aria-label="<?php esc_attr_e('Toggle primary menu', 'studio-archive'); ?>" hidden>
                    <svg class="navigation-toggle__icon navigation-toggle__icon--menu"
                         viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path d="M3 6h18M3 12h18M3 18h18" />
                    </svg>
                    <svg class="navigation-toggle__icon navigation-toggle__icon--close"
                         viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path d="m6 6 12 12M18 6 6 18" />
                    </svg>
                </button>

                <nav id="primary-navigation" class="site-navigation"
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