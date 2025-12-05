<div class="post-meta">
    <span class="post-meta-date" title="Datum"><span class="meta-icon" aria-hidden="true">📅</span>
        <?php echo mb_convert_case(get_the_date(), MB_CASE_TITLE, "UTF-8"); ?></span>
    <span class="meta-sep">|</span>
    <span class="post-meta-author" title="Författare"><span class="meta-icon" aria-hidden="true">👤</span>
        <?php
        $author_id = get_the_author_meta('ID');
        $author_url = get_author_posts_url($author_id);
        $author_name = get_the_author();
        $author_name = mb_convert_case($author_name, MB_CASE_TITLE, "UTF-8");
        echo '<a href="' . esc_url($author_url) . '" class="meta-author-link">' . esc_html($author_name) . '</a>';
        ?>
    </span>
    <span class="meta-sep">|</span>
    <span class="post-meta-categories" title="Kategorier"><span class="meta-icon" aria-hidden="true">🏷️</span>
        <?php
        $categories = get_the_category();
        $cat_names = array();
        foreach ($categories as $cat) {
            $cat_names[] = mb_convert_case($cat->name, MB_CASE_TITLE, "UTF-8");
        }
        echo esc_html(implode(', ', $cat_names));
        ?></span>
</div>
