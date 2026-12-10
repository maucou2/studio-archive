<section class="home-section home-contact sa-cta" id="contact"
         aria-labelledby="home-contact-title">
    <h2 class="sa-cta__title" id="home-contact-title">
        <?php esc_html_e('Let’s start a conversation.', 'studio-archive'); ?>
    </h2>

    <p class="sa-cta__description">
        <?php esc_html_e('For project enquiries, collaborations, and conversations about design and culture.', 'studio-archive'); ?>
    </p>

    <?php if (!empty($args['url'])) : ?>
        <a class="sa-button sa-button--secondary sa-cta__action" href="<?php echo esc_url($args['url']); ?>">
            <?php esc_html_e('Contact the studio', 'studio-archive'); ?> &rarr;
        </a>
    <?php endif; ?>
</section>
