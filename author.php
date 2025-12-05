<?php
global $author;
get_header();
?>
<div class="content-with-sidebar">
    <main class="main-content">
        <h1 class="blog-title">
            <?php echo get_the_author_meta('display_name', $author); ?>
        </h1>
        <?php if (have_posts()): ?>
            <div class="post-cards">
                <?php while (have_posts()):
                    the_post(); ?>
                    <article class="post-card">
                        <?php if (has_post_thumbnail()): ?>
                            <div class="post-card-image">
                                <?php the_post_thumbnail('small'); ?>
                            </div>
                        <?php endif; ?>
                        <div class="post-card-content">
                            <h2 class="post-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                            <?php get_template_part('components/post-meta'); ?>
                            <div class="post-card-excerpt"><?php the_excerpt(); ?></div>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
            <?php the_posts_pagination([
                'mid_size' => 2,
                'prev_text' => __('Föregående', 'cms_lab_one'),
                'next_text' => __('Nästa', 'cms_lab_one'),
            ]); ?>
        <?php else: ?>
            <p>Inga inlägg hittades för denna författare.</p>
        <?php endif; ?>
    </main>
    <?php get_sidebar(); ?>
</div>
<?php get_footer(); ?>
