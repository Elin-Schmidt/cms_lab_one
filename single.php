<?php
get_header();
?>
<div class="content-with-sidebar">
    <main class="main-content">
        <?php if (have_posts()):
            while (have_posts()):
                the_post(); ?>
                <article class="single-post">
                    <div class="single-post-wrapper">
                        <h1 class="single-post-title"><?php the_title(); ?></h1>
                        <?php get_template_part('components/post-meta'); ?>
                        <?php if (has_post_thumbnail()): ?>
                            <div class="single-post-image">
                                <?php the_post_thumbnail('large'); ?>
                            </div>
                        <?php endif; ?>
                        <div class="single-post-content">
                            <?php the_content(); ?>
                        </div>
                    </div>
                </article>
            <?php endwhile; endif; ?>
    </main>
    <?php get_sidebar('archive'); ?>
</div>
<?php get_footer(); ?>
