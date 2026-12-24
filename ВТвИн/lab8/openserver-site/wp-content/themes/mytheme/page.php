<?php
// Подключаем шапку сайта (header.php)
get_header();
?>

    <!-- Шаблон обычной статической страницы WordPress -->
    <main class="single-section container">
        <div class="wp-layout">
            <div>
                <?php
                // Цикл WordPress для вывода содержимого текущей страницы
                while (have_posts()) : the_post();
                ?>
                    <article <?php post_class('single-article'); ?>>
                        <h1><?php the_title(); ?></h1>
                        <div class="single-content">
                            <?php
                            // Выводим текст страницы из редактора WordPress
                            the_content();
                            ?>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <?php
            // Подключаем боковую панель (sidebar.php)
            get_sidebar();
            ?>
        </div>
    </main>

<?php
// Подключаем подвал сайта (footer.php)
get_footer();
?>
