<?php get_header(); ?>

<main id="main-content" class="site-main">

    <section class="content-section">

        <?php if (have_posts()) : ?>

            <?php while (have_posts()) : the_post(); ?>

                <article <?php post_class(); ?>>

                    <p class="post-date">

                        <?php echo esc_html(get_the_date()); ?>

                    </p>

                    <h1>

                        <?php echo esc_html(get_the_title()); ?>

                    </h1>

                    <?php if (has_post_thumbnail()) : ?>

                        <?php the_post_thumbnail('large'); ?>

                    <?php endif; ?>

                    <div class="entry-content">

                        <?php the_content(); ?>

                    </div>

                    <div class="post-navigation">

                        <?php the_post_navigation(); ?>

                    </div>

                </article>

            <?php endwhile; ?>

        <?php endif; ?>

    </section>

</main>

<?php get_footer(); ?>