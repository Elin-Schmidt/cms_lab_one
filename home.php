<?php
get_header();
?>
<div class="content-with-sidebar">
    <main class="main-content">
        <h1 class="blog-title"><?php echo get_the_title(get_option('page_for_posts')); ?></h1>
        <?php
        if (have_posts()):
            echo '<div class="post-cards">';
            while (have_posts()):
                the_post();
                echo '<article class="post-card">';
                if (has_post_thumbnail()) {
                    echo '<div class="post-card-image">' . get_the_post_thumbnail(get_the_ID(), 'small') . '</div>';
                }
                echo '<div class="post-card-content">';
                echo '<h2 class="post-card-title"><a href="' . get_permalink() . '">' . get_the_title() . '</a></h2>';
                get_template_part('components/post-meta');
                echo '<div class="post-card-excerpt">' . get_the_excerpt() . '</div>';
                echo '</div>';
                echo '</article>';
            endwhile;
            echo '</div>';
            the_posts_pagination([
                'mid_size' => 2,
                'prev_text' => __('Föregående', 'cms_lab_one'),
                'next_text' => __('Nästa', 'cms_lab_one'),
            ]);
        else:
            echo '<p>Inga inlägg hittades.</p>';
        endif;
        ?>
    </main>
    <?php get_sidebar(); ?>
</div>
<?php get_footer(); ?>
