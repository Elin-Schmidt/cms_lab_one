<?php
/*
Template Name: Text med sidomeny till höger
*/
get_header();
?>
<div class="template-text-hogerSidomeny-layout">
    <main class="template-text-hogerSidomeny-main">
        <?php if (have_posts()):
            while (have_posts()):
                the_post();
                the_content();
            endwhile;
        endif; ?>
    </main>
    <aside class="template-text-hogerSidomeny-sidebar">
        <?php if (is_active_sidebar('sidebar-right')) {
            dynamic_sidebar('sidebar-right');
        } ?>
    </aside>
</div>
<?php get_footer(); ?>
