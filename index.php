<?php
get_header();
if (have_posts()):
    while (have_posts()):
        the_post();
        if (has_post_thumbnail()) {
            the_post_thumbnail('large');
        }
        the_content();
    endwhile;
else:
    echo '<p>' . __('Inga inlägg hittades.', 'cms-lab-one') . '</p>';
endif;
get_footer();
?>

