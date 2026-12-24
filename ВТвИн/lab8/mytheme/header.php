<!DOCTYPE html>
<?php /* language_attributes() выводит атрибут языка сайта (например, lang="ru-RU") */ ?>
<html <?php language_attributes(); ?>>
<head>
    <?php /* bloginfo('charset') выводит кодировку сайта (UTF-8) */ ?>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Иконка вкладки браузера (get_template_directory_uri возвращает URL папки темы) -->
    <link rel="shortcut icon" href="<?php echo esc_url(get_template_directory_uri() . '/favicon.ico'); ?>" type="image/x-icon">
    <?php
    // Хук WordPress: подключает стили, скрипты из functions.php и метатеги Yoast SEO
    wp_head();
    ?>
</head>
<?php /* body_class() добавляет системные CSS-классы для текущей страницы */ ?>
<body id="top" <?php body_class(); ?>>
<?php
// Системный хук WordPress сразу после открывающего тега <body>
wp_body_open();
?>
    <!-- Шапка сайта: логотип, кнопка мобильного меню и навигация -->
    <header class="header">
        <div class="container header-row">
            <?php /* home_url('/') возвращает URL главной страницы сайта */ ?>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="brand">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/images/logo-header.svg'); ?>" alt="Qatalog" width="157" height="40">
            </a>
            <!-- Кнопка мобильного меню (три полоски на узких экранах) -->
            <div class="burger"><span></span></div>
            <nav class="nav">
                <?php
                // Если в админке настроено меню в области 'primary' — выводим его через wp_nav_menu()
                if (has_nav_menu('primary')) {
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'container'      => false,
                        'menu_class'     => 'nav-list',
                    ));
                } else {
                    // Иначе выводим запасные пункты меню из верстки 7-й лабораторной
                    ?>
                    <a href="<?php echo esc_url(home_url('/#ingredients')); ?>" class="nav-hub">
                        Work hub
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/ico-workhub.svg'); ?>" alt="" width="17" height="17">
                    </a>
                    <a href="<?php echo esc_url(home_url('/#blog')); ?>" class="nav-login">Blog</a>
                    <a href="<?php echo esc_url(home_url('/#cta')); ?>" class="btn">Get started</a>
                    <?php
                }
                ?>
            </nav>
        </div>
    </header>
