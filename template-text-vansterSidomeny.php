<?php
/*
Template Name: Text med sidomeny till vänster
*/
get_header();
?>
<div class="template-text-vansterSidomeny-layout">
    <aside class="template-text-vansterSidomeny-sidebar">
        <?php if (is_active_sidebar('sidebar-left')) {
            dynamic_sidebar('sidebar-left');
        } ?>
    </aside>
    <main class="template-text-vansterSidomeny-main">
        <?php if (have_posts()):
            while (have_posts()):
                the_post();
                the_content();
            endwhile;
        endif; ?>
    </main>
</div>
<?php
get_footer(); ?>

