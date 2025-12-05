<?php
// ======================================
// 1. Sökformulär: Placeholder för sökfält
// ======================================
add_filter('widget_search_form_args', function ($args) {
    $args['input_attrs']['placeholder'] = 'Sök...';
    return $args;
});

add_filter('get_search_form', function ($form) {
    if (strpos($form, 'placeholder=') === false) {
        $form = str_replace('type="search"', 'type="search" placeholder="Sök..."', $form);
        $form = str_replace('type="text"', 'type="text" placeholder="Sök..."', $form);
    }
    return $form;
});

// ======================================
// 2. Widgetområden (sidebars)
// ======================================
function cms_lab_one_widgets_init() {
    $sidebars = [
        [
            'name' => __('Sidopanel Blogg', 'cms_lab_one'),
            'id' => 'sidebar-1',
            'description' => __('En widget-yta i sidopanelen', 'cms_lab_one')
        ],
        [
            'name' => __('Sidopanel Höger', 'cms_lab_one'),
            'id' => 'sidebar-right',
            'description' => __('Widget-yta för sidomeny till höger', 'cms_lab_one')
        ],
        [
            'name' => __('Sidopanel Vänster', 'cms_lab_one'),
            'id' => 'sidebar-left',
            'description' => __('Widget-yta för sidomeny till vänster', 'cms_lab_one')
        ],
    ];

    foreach ($sidebars as $sidebar) {
        register_sidebar([
            'name'          => $sidebar['name'],
            'id'            => $sidebar['id'],
            'description'   => $sidebar['description'],
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget'  => '</section>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        ]);
    }
}
add_action('widgets_init', 'cms_lab_one_widgets_init');

// ======================================
// 3. Författare-widget
// ======================================
class CMS_Lab_One_Authors_Widget extends WP_Widget {
    function __construct() {
        parent::__construct(
            'cms_lab_one_authors_widget',
            __('Författare', 'cms_lab_one'),
            ['description' => __('Visar en lista över alla författare', 'cms_lab_one')]
        );
    }

    function widget($args, $instance) {
        echo $args['before_widget'];
        if (!empty($instance['title'])) {
            echo $args['before_title'] . apply_filters('widget_title', $instance['title']) . $args['after_title'];
        }

        echo '<ul class="widget-authors-list">';
        $authors = get_users(['capability' => 'edit_posts']);
        foreach ($authors as $author) {
            echo '<li><a href="' . esc_url(get_author_posts_url($author->ID)) . '">' . esc_html($author->display_name) . '</a></li>';
        }
        echo '</ul>';
        echo $args['after_widget'];
    }

    function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Författare', 'cms_lab_one'); ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php _e('Titel:'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>"
                   name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text"
                   value="<?php echo esc_attr($title); ?>">
        </p>
        <?php
    }

    function update($new_instance, $old_instance) {
        $instance = [];
        $instance['title'] = !empty($new_instance['title']) ? strip_tags($new_instance['title']) : '';
        return $instance;
    }
}
add_action('widgets_init', function () {
    register_widget('CMS_Lab_One_Authors_Widget');
});

// ======================================
// 4. Temastöd & menyer
// ======================================
add_theme_support('post-thumbnails');
register_nav_menus([
    'main-menu' => __('Huvudmeny', 'cms_lab_one'),
]);

// ======================================
// 5. Enqueue CSS-filer
// ======================================
add_action('wp_enqueue_scripts', function () {
    $base_uri = get_template_directory_uri() . '/assets/css/';
    wp_enqueue_style('CMS_lab_one', get_stylesheet_uri());

    $styles = [
        'header.css',
        'pages/homepage.css',
        'archive-sidebar.css',
        'blog-cards.css',
        'footer.css',
        'post-meta.css',
        'contact.css',
    ];

    foreach ($styles as $file) {
        wp_enqueue_style(pathinfo($file, PATHINFO_FILENAME), $base_uri . $file);
    }

    // Specifika sidmallar
    $template_styles = [
        'template-text-hogerSidomeny.php' => 'pages/template-text-hogerSidomeny.css',
        'template-text-vansterSidomeny.php' => 'pages/template-text-vansterSidomeny.css',
        'template-helbredd.php' => 'pages/template-helbredd.css',
        'template-text-bild.php' => 'pages/template-text-bild.css',
    ];

    foreach ($template_styles as $template => $css_file) {
        if (is_page_template($template)) {
            wp_enqueue_style(pathinfo($css_file, PATHINFO_FILENAME), $base_uri . $css_file);
        }
    }

    // Enskild post
    if (is_single()) {
        wp_enqueue_style('single-post', $base_uri . 'single-post.css');
    }
});

// ======================================
// 6. Hjälpfunktion: Hämta sidor för sidopaneler
// ======================================
function cms_lab_one_sidebar_pages() {
    $all_pages = get_pages();
    $menu_items = wp_get_nav_menu_items(get_nav_menu_locations()['main-menu'] ?? 0);
    $menu_page_ids = [];

    if ($menu_items) {
        foreach ($menu_items as $item) {
            if ($item->object === 'page') {
                $menu_page_ids[] = (int) $item->object_id;
            }
        }
    }

    $result = [];
    foreach ($all_pages as $page) {
        $has_children = get_pages(['child_of' => $page->ID, 'number' => 1]);
        if (!in_array($page->ID, $menu_page_ids) || $has_children) {
            $result[] = $page;
        }
    }
    return $result;
}

// ======================================
// 7. CF7: Lurar CF7 att mailet skickats, med validering
// ======================================
add_filter('wpcf7_skip_mail', '__return_true');

add_filter('wpcf7_ajax_json_echo', function($response, $result) {
    $submission = WPCF7_Submission::get_instance();

    if ($submission) {
        $data = $submission->get_posted_data();
        $required_fields = ['your-name', 'your-email', 'your-subject', 'your-message'];
        $all_filled = true;

        foreach ($required_fields as $field) {
            if (empty(trim($data[$field] ?? ''))) {
                $all_filled = false;
                break;
            }
        }

        if ($all_filled) {
            $response['status'] = 'mail_sent';
            $response['message'] = 'Tack! Ditt meddelande har skickats.';
        } else {
            $response['status'] = 'validation_failed';
            $response['message'] = 'Fyll i alla obligatoriska fält innan du skickar.';
        }
    }

    return $response;
}, 10, 2);
