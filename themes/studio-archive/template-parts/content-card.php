<?php $card_heading_tag = ($args['heading_level'] ?? 2) === 3 ? 'h3' : 'h2'; ?>
<article id="post-<?php the_ID(); ?>" <?php post_class(array('post-card', 'sa-card', 'sa-card--article')); ?>>

    <?php if (has_post_thumbnail()) : ?>

        <a class="sa-card__media"
           href="<?php echo esc_url(get_permalink()); ?>"
           aria-hidden="true"
           tabindex="-1">

            <?php
            $image_attributes = array(
                'sizes' => $args['image_sizes'] ?? '(max-width: 600px) calc(100vw - 34px), (max-width: 1024px) calc(50vw - 34px), (max-width: 1100px) calc((100vw - 94px) / 3), 336px',
            );

            if (!empty($args['lazy_load_image'])) {
                $image_attributes['loading'] = 'lazy';
            }

            the_post_thumbnail('medium_large', $image_attributes);
            ?>

        </a>

    <?php endif; ?>

    <div class="sa-card__body">

        <div class="sa-card__category">

            <?php the_category(', '); ?>

        </div>

        <<?php echo esc_attr($card_heading_tag); ?> class="sa-card__title">

            <a href="<?php echo esc_url(get_permalink()); ?>">

                <?php the_title(); ?>

            </a>

        </<?php echo esc_attr($card_heading_tag); ?>>

        <div class="sa-card__meta">

            <?php echo esc_html(get_the_date()); ?>

        </div>

        <div class="sa-card__excerpt">

            <?php the_excerpt(); ?>

        </div>

        <a class="sa-button sa-button--text sa-card__action"
           href="<?php echo esc_url(get_permalink()); ?>">

            <?php esc_html_e('Read more', 'studio-archive'); ?> &rarr;

        </a>

    </div>

</article>