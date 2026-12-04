<!DOCTYPE html>
<html <?php language_attributes(); ?>>
    <head>
        <meta charset="<?php bloginfo('charset'); ?>">
        <meta name="viewport"
              content="width=device-width, initial-scale=1">

        <title><?php bloginfo('name'); ?></title>

        <link rel="stylesheet"
              href="<?php echo esc_url(get_stylesheet_uri()); ?>">

        <?php wp_head(); ?>
    </head>

    <body <?php body_class(); ?>>
        <?php wp_body_open(); ?>

        <main class="hero">
            <h1>CLTNJBATCHELOR</h1>

            <p>Faith. Technology. Growth. Purpose.</p>

            <p>Building my futurue, one project at a time.</p>
        </main>

        <?php wp_footer(); ?>
        
    </body>
</html>