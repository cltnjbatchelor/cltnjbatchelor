<?php

if (!defined('ABSPATH')) {
    exit;
}

?>

<article <?php post_class('blog-card'); ?>>

    <?php if (has_post_thumbnail()) : ?>

        <a href="<?php echo esc_url(get_permalink()); ?>">

            <?php the_post_thumbnail('medium_large'); ?>

        </a>

    <?php endif; ?>

    <p class="post-date">

        <?php echo esc_html(get_the_date()); ?>

    </p>

    <h3>

        <a href="<?php echo esc_url(get_permalink()); ?>">

            <?php echo esc_html(get_the_title()); ?>

        </a>

    </h3>

    <div class="post-excerpt">

        <?php the_excerpt(); ?>

    </div>

    <a
        class="read-more"
        href="<?php echo esc_url(get_permalink()); ?>"
    >

        Read More

    </a>

</article>