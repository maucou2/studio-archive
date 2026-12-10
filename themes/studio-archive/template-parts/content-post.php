<article id="post-<?php the_ID(); ?>" <?php post_class('post-content'); ?>>

    <header class="entry-header">

        <h2 class="post-title">

            <?php the_title(); ?>

        </h2>

        <div class="post-meta">

            <span class="post-date">

                <?php echo esc_html(get_the_date()); ?>

            </span>

            <span class="post-author">

                <?php the_author(); ?>

            </span>

        </div>

    </header>

    <?php if (has_post_thumbnail()) : ?>

        <div class="post-thumbnail">

            <?php the_post_thumbnail('large', array(
                'sizes' => '(max-width: 600px) calc(100vw - 32px), (max-width: 840px) calc(100vw - 40px), 800px',
            )); ?>

        </div>

    <?php endif; ?>

    <div class="entry-content">

        <?php the_content(); ?>

    </div>

    <footer class="entry-footer">

        <?php the_category(', '); ?>

        <?php the_tags('<p>Tags: ', ', ', '</p>'); ?>

    </footer>

</article>