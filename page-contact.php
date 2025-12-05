<?php
get_header();
?>

<div class="contact-site-wrapper">
    <div class="contact-page-wrapper">
        <?php if (have_posts()) :
            while (have_posts()) :
                the_post(); ?>

                <?php the_content(); ?>

        <?php endwhile; endif; ?>
    </div>
</div>

<?php get_footer(); ?>
