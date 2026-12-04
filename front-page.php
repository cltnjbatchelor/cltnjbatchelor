<?php get_header(); ?>

<main id="main-content">

    <!-- Hero Section -->
    <section id="home" class="hero">

        <p id="visitor-greeting" class="visitor-greeting">
            Welcome to my website!
        </p>

        <h1>CLTNJBATCHELOR</h1>

        <h2>Building My Future, One Project at a time.</h2>

        <p>
            Faith. Technology. Growth. Purpose.
        </p>

        <a href="#projects">
            Explore My Projects
        </a>

    </section>

    <section id="about" class="about-section">

        <h2>About Me</h2>

        <p>
            My name is Clayton Batchelor.
            I am passionate about construction, programming, technology
            personal growth and entrepreneurship.
        </p>

        <p>
            This website documents my journey
            as I develop new skills, build projects
            and work toward my life goals.
        </p>
    </section>

    <section id="projects" class="projects-section">

        <h2>My Projects</h2>

        <p>
            Explore the projects I am building as I continue
            learning and developing new skills.
        </p>

        <div class="project-grid">

            <?php

            $projects = cltnjbatchelor_get_projects();

            foreach ($projects as $project) {

                get_template_part(
                    'template-parts/project-card',
                    null,
                    array(
                        'project' => $project
                    )
                );
            }

            ?>

        </div>
        
    </section>

    <!-- Blog Section -->

    <section id="blog" class="blog-section">

        <h2>My Blog</h2>

        <p>
            Follow my journey through programming,
            technology, faith and personal development.
        </p>

        <?php

        $latest_posts = new WP_Query(
            array(
                'post_type' => 'post',
                'post_status' => 'publish',
                'posts_per_page' => 3,
                'ignore_sticky_posts' => true,
                'no_found_rows' => true
            )
        );

        ?>

        <?php  if ($latest_posts->have_posts()) : ?>

            <div class="blog-grid">

                <?php 
                
                while ($latest_posts->have_posts()) :

                    $latest_posts->the_post();

                    get_template_part(
                        'template-parts/post-card'
                    );

                endwhile;

                ?>
            </div>

        <?php endif; ?>

        <?php wp_reset_postdata(); ?>

    </section>


    <!-- Contact Section -->

    <section id="contact" class="contact-section">

        <h2>Contact Me</h2>

        <p>
            Interested in my projects or want
            to connect with me?
        </p>

        <p>Contact information coming soon.</p>

    </section>

</main>

<?php get_footer(); ?>