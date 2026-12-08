<article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>

    <?php if (has_post_thumbnail()) : ?>

        <a class="card-thumbnail"
           href="<?php echo esc_url(get_permalink()); ?>"
           aria-hidden="true"
           tabindex="-1">

            <?php the_post_thumbnail('medium_large'); ?>

        </a>

    <?php endif; ?>

    <div class="card-content">

        <div class="card-category">

            <?php the_category(', '); ?>

        </div>

        <h2 class="card-title">

            <a href="<?php echo esc_url(get_permalink()); ?>">

                <?php the_title(); ?>

            </a>

        </h2>

        <div class="card-date">

            <?php echo esc_html(get_the_date()); ?>

        </div>

        <div class="card-excerpt">

            <?php the_excerpt(); ?>

        </div>

        <a class="read-more"
           href="<?php echo esc_url(get_permalink()); ?>">

            Read more &rarr;

        </a>

    </div>

</article>