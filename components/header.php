<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo wp_get_document_title(); ?></title>
    <?php wp_head(); ?>
</head>


<body <?php body_class(); ?>>

    <header class="site-header">
        <button class="nav-toggle" aria-label="Öppna meny" aria-expanded="false">
            <span class="nav-toggle-bar"></span>
            <span class="nav-toggle-bar"></span>
            <span class="nav-toggle-bar"></span>
        </button>
        <div class="nav-overlay"></div>
        <nav class="main-nav">
            <ul>
                <?php
                if (has_nav_menu('main-menu')) {
                    wp_nav_menu([
                        'theme_location' => 'main-menu',
                        'container' => false,
                        'items_wrap' => '%3$s',
                    ]);
                } else {
                    echo '<li><a href="' . home_url() . '">Hem</a></li>';
                }
                ?>
            </ul>
        </nav>
        <div class="header-title-wrapper">
            <h1 class="header-title">Julens stjärna</h1>
        </div>
        <?php get_template_part('components/snow-globe'); ?>
    </header>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var navToggle = document.querySelector('.nav-toggle');
            var nav = document.querySelector('.main-nav');
            var overlay = document.querySelector('.nav-overlay');
            navToggle.addEventListener('click', function () {
                var expanded = navToggle.getAttribute('aria-expanded') === 'true';
                navToggle.setAttribute('aria-expanded', !expanded);
                nav.classList.toggle('nav-open');
                overlay.classList.toggle('nav-overlay-open');
                navToggle.classList.toggle('nav-open');
            });
            overlay.addEventListener('click', function () {
                nav.classList.remove('nav-open');
                overlay.classList.remove('nav-overlay-open');
                navToggle.setAttribute('aria-expanded', false);
                navToggle.classList.remove('nav-open');
            });
        });
    </script>
