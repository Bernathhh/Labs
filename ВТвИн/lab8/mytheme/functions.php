<?php
// Базовая настройка возможностей темы Qatalog
function qatalog_setup() {
    // Автоматический вывод тега title средствами WordPress и Yoast SEO
    add_theme_support('title-tag');
    // Поддержка миниатюр (изображений) для записей блога
    add_theme_support('post-thumbnails');
    // HTML5-разметка для формы поиска и списков
    add_theme_support('html5', array('search-form', 'gallery', 'caption'));
    // Регистрация меню навигации в шапке
    register_nav_menus(array(
        'primary' => 'Главное меню в шапке',
    ));
}
add_action('after_setup_theme', 'qatalog_setup');

// Подключение шрифта Roboto, основных стилей и скрипта мобильного меню
function qatalog_scripts() {
    wp_enqueue_style(
        'qatalog-fonts',
        'https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap',
        array(),
        null
    );
    wp_enqueue_style('qatalog-style', get_stylesheet_uri(), array('qatalog-fonts'), '1.0');
    wp_enqueue_script(
        'qatalog-script',
        get_template_directory_uri() . '/script.js',
        array(),
        '1.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'qatalog_scripts');

// Регистрация боковой панели (сайдбара) для виджетов
function qatalog_widgets_init() {
    register_sidebar(array(
        'name'          => 'Боковая панель',
        'id'            => 'main-sidebar',
        'description'   => 'Виджеты для блока новостей и страниц записей.',
        'before_widget' => '<div class="widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'qatalog_widgets_init');

// Ограничение длины отрывка записи
function qatalog_excerpt_length($length) {
    return 24;
}
add_filter('excerpt_length', 'qatalog_excerpt_length');
