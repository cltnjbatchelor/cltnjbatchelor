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

<header class="site-header">

    <a class="site-logo"
       href="<?php echo esc_url(home_url('/')); ?>">
        CLTNJBATCHELOR
    </a>

    <nav class="site-navigation"
         aria-label="Main navigation">

        <ul>
            <li>
                <a href="<?php echo esc_url(home_url('/')); ?>">
                    Home
                </a>
            </li>

            <li>
                <a href="<?php echo esc_url(home_url('/#about')); ?>">
                    About
                </a>
            </li>

            <li>
                <a href="<?php echo esc_url(home_url('/#projects')); ?>">
                    Projects
                </a>
            </li>

            <li>
                <a href="<?php echo esc_url(home_url('/#blog')); ?>">
                    Blog
                </a>
            </li>

            <li>
                <a href="<?php echo esc_url(home_url('/#contact')); ?>">
                    Contact
                </a>
            </li>
        </ul>

    </nav>

</header>