<!-- Боковая панель с поиском, рубриками и виджетами WordPress -->
<aside class="sidebar">
    <?php
    // Если в админке добавлены виджеты в область 'main-sidebar' — выводим их
    if (is_active_sidebar('main-sidebar')) :
    ?>
        <?php dynamic_sidebar('main-sidebar'); ?>
    <?php else : ?>
        <?php // Если виджеты еще не настроены, показываем базовые блоки по умолчанию ?>
        <div class="widget">
            <h3 class="widget-title">Поиск по сайту</h3>
            <?php
            // Вывод стандартной HTML5-формы поиска WordPress
            get_search_form();
            ?>
        </div>

        <div class="widget">
            <h3 class="widget-title">Рубрики</h3>
            <ul>
                <?php
                // Вывод списка рубрик со счетчиком записей
                wp_list_categories(array(
                    'title_li'   => '',
                    'show_count' => true,
                ));
                ?>
            </ul>
        </div>

        <div class="widget">
            <h3 class="widget-title">Свежие записи</h3>
            <ul>
                <?php
                // Получаем последние 5 опубликованных записей и выводим ссылками
                $recent = wp_get_recent_posts(array('numberposts' => 5, 'post_status' => 'publish'));
                foreach ($recent as $item) :
                    ?>
                    <li>
                        <a href="<?php echo esc_url(get_permalink($item['ID'])); ?>">
                            <?php echo esc_html($item['post_title']); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
</aside>
