<?php

if (!defined('ABSPATH')) {
    exit;
}

$project = $args['project'] ?? array();

if (empty($project)) {
    return;
}

?>

<article class="project-card project-card--<?php 
    echo esc_attr($project['accent']);
?>">

    <span class="project-category">

        <?php echo esc_html($project['category']) ?>
    
    </span>

    <h3>

        <?php echo esc_html($project['name']); ?>

    </h3>

    <p>

        <?php echo esc_html($project['description']); ?>

    </p>

    <span class="project-status">

        <?php echo esc_html($project['status']); ?>

    </span>
    
</article>