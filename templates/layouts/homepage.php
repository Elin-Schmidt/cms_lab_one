<?php
$featured_image = get_the_post_thumbnail_url(null, 'full');
wp_enqueue_style('snow-css', get_template_directory_uri() . '/assets/css/snow.css');
?>

<div class="container">
    <?php if ($featured_image): ?>
        <div class="content-wrapper">
            <div class="image-snow-wrapper">
                <div id="snow">
                </div>
                <img class="featured-image" src="<?= esc_url($featured_image) ?>" alt="Image" />
            </div>
            <?php the_content(); ?>
        </div>
    <?php else: ?>
        <div class="featured-image featured-image--empty">Ingen utvald bild</div>
        <?php the_content(); ?>
    <?php endif; ?>
</div>
