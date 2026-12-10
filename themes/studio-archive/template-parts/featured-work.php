<section class="home-section" id="selected-work" aria-labelledby="selected-work-title">
    <header class="sa-section-heading">
        <h2 class="sa-section-heading__title" id="selected-work-title">
            <?php esc_html_e('Selected Work', 'studio-archive'); ?>
        </h2>
        <p class="sa-section-heading__description">
            <?php esc_html_e('The portfolio is in development. These are the areas shaping the studio’s work.', 'studio-archive'); ?>
        </p>
    </header>

    <div class="home-work-grid">
        <article class="sa-card">
            <div class="sa-card__body">
                <h3 class="sa-card__title"><?php esc_html_e('Spaces & materiality', 'studio-archive'); ?></h3>
                <p class="sa-card__excerpt">
                    <?php esc_html_e('Architecture, interiors, and the way light and materials shape a place.', 'studio-archive'); ?>
                </p>
            </div>
        </article>

        <article class="sa-card">
            <div class="sa-card__body">
                <h3 class="sa-card__title"><?php esc_html_e('Design & visual culture', 'studio-archive'); ?></h3>
                <p class="sa-card__excerpt">
                    <?php esc_html_e('Objects, images, and the ideas behind how we present and experience them.', 'studio-archive'); ?>
                </p>
            </div>
        </article>
    </div>

    <?php if (!empty($args['url'])) : ?>
        <a class="sa-button sa-button--text home-section__link" href="<?php echo esc_url($args['url']); ?>">
            <?php esc_html_e('View the portfolio', 'studio-archive'); ?> &rarr;
        </a>
    <?php endif; ?>
</section>
