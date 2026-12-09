<article id="post-<?php the_ID(); ?>" <?php post_class(array('post-card', 'sa-card', 'sa-card--article')); ?>>

    <?php if (has_post_thumbnail()) : ?>

        <a class="sa-card__media"
           href="<?php echo esc_url(get_permalink()); ?>"
           aria-hidden="true"
           tabindex="-1">

            <?php the_post_thumbnail('medium_large'); ?>

        </a>

    <?php endif; ?>

    <div class="sa-card__body">

        <div class="sa-card__category">

            <?php the_category(', '); ?>

        </div>

        <h2 class="sa-card__title">

            <a href="<?php echo esc_url(get_permalink()); ?>">

                <?php the_title(); ?>

            </a>

        </h2>

        <div class="sa-card__meta">

            <?php echo esc_html(get_the_date()); ?>

        </div>

        <div class="sa-card__excerpt">

            <?php the_excerpt(); ?>

        </div>

        <a class="sa-button sa-button--text sa-card__action"
           href="<?php echo esc_url(get_permalink()); ?>">

            Read more &rarr;

        </a>

    </div>

</article>