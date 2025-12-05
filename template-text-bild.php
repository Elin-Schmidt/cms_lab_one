<?php
/*
Template Name: Text med bild till höger
*/
get_header();
?>
<div class="template-text-bild-layout">
    <div class="template-text-bild-text">
        <?php if (have_posts()):
            while (have_posts()):
                the_post();
                the_content();
            endwhile;
        endif; ?>
    </div>
    <div class="template-text-bild-image">
        <?php if (has_post_thumbnail()) {
            the_post_thumbnail('large');
        } ?>
    </div>
</div>
<?php get_footer(); ?>
