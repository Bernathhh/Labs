<?php
// Подключаем шапку сайта (header.php)
get_header();
?>

    <!-- Страница отдельной записи блога -->
    <main class="single-section container">
        <div class="wp-layout">
            <div>
                <?php
                // Стандартный цикл WordPress: перебираем данные текущей открытой записи
                while (have_posts()) : the_post();
                ?>
                    <?php /* post_class() добавляет CSS-классы текущей записи */ ?>
                    <article <?php post_class('single-article'); ?>>
                        <div class="wp-post-meta">
                            <?php /* Рубрики записи, дата публикации и автор */ ?>
                            <span><?php the_category(', '); ?></span>
                            <span>&bull; <?php echo esc_html(get_the_date()); ?></span>
                            <span>&bull; Автор: <?php the_author(); ?></span>
                        </div>
                        <?php /* Заголовок записи */ ?>
                        <h1><?php the_title(); ?></h1>
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="single-thumb">
                                <?php
                                // Если задана миниатюра записи — выводим ее в большом размере
                                the_post_thumbnail('large');
                                ?>
                            </div>
                        <?php endif; ?>
                        <div class="single-content">
                            <?php
                            // Полный текст и содержимое записи из редактора WordPress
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
