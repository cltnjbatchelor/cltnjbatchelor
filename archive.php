<?php get_header(); ?>

<main id="main-content" class="site-main">

    <section class="content-section">

        <h1><?php the_archive_title(); ?></h1>

        <?php the_archive_description(); ?>

        <?php if (have_posts()) : ?>

            <div class="blog-grid">

                <?php while (have_posts()) : the_post(); ?>

                    <?php

                    get_template_part(
                        'template-parts/post-card'
                    );

                    ?>

                <?php endwhile; ?>

            </div>

            <?php the_posts_pagination(); ?>

        <?php else : ?>

            <p>No posts found.</p>

        <?php endif; ?>

    </section>

</main>

<?php get_footer(); ?>