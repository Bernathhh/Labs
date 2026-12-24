<?php
// Подключаем шапку сайта (header.php)
get_header();
?>

    <main>
        <?php
        // Показываем секции лендинга из 7-й лабы только на первой странице главной
        if (is_front_page() && !is_paged()) :
            // Сохраняем путь к папке с картинками текущей темы
            $img_dir = get_template_directory_uri() . '/images/';
        ?>

            <!-- Главный экран -->
            <section class="hero">
                <div class="container">
                    <h1>
                        Work gets disjointed. Scattered. People feel isolated. Qatalog brings order
                        to the chaos—to show folks their work in a new light.
                    </h1>
                    <img class="hero-img" src="<?php echo esc_url($img_dir . 'hero-team.png'); ?>" alt="Qatalog team" width="1376" height="531">
                </div>
            </section>

            <!-- Пресса и 3 карточки отзывов -->
            <section class="testimonials container">
                <div class="press">
                    <img src="<?php echo esc_url($img_dir . 'press-telegraph.svg'); ?>" alt="The Telegraph" width="240" height="40">
                    <img src="<?php echo esc_url($img_dir . 'press-venturebeat.svg'); ?>" alt="VentureBeat" width="240" height="40">
                    <img src="<?php echo esc_url($img_dir . 'press-techcrunch.svg'); ?>" alt="TechCrunch" width="240" height="40">
                    <img src="<?php echo esc_url($img_dir . 'press-forbes.svg'); ?>" alt="Forbes" width="240" height="40">
                </div>

                <h2 class="title">You're not alone</h2>
                <p class="subtitle">The pains of work are real</p>

                <div class="grid-3">
                    <div class="card card-dark">
                        <img src="<?php echo esc_url($img_dir . 'brand-airbnb.svg'); ?>" alt="Airbnb" width="151" height="48">
                        <p>
                            I recently had to jump on 10+ different calls across eight different
                            countries to find the right owner and escalation process.
                        </p>
                        <div class="author">Francesca Ceseracciu<br><span>Head of Hotels EMEA</span></div>
                    </div>
                    <div class="card card-cyan">
                        <img src="<?php echo esc_url($img_dir . 'brand-square.svg'); ?>" alt="Square" width="128" height="32">
                        <p>
                            We spend about 45 minutes every day invested in processes for updates
                            and keeping everybody in sync.
                        </p>
                        <div class="author">Fabrizio Caracausi<br><span>Product</span></div>
                    </div>
                    <div class="card card-dark-alt">
                        <img src="<?php echo esc_url($img_dir . 'brand-hpe.svg'); ?>" alt="Hewlett Packard Enterprise" width="115" height="48">
                        <p>
                            We deliver on such an expansive innovation agenda with so many projects
                            going on at any time, it can be hard to maintain momentum.
                        </p>
                        <div class="author">Patrick Osborne<br><span>Vice President</span></div>
                    </div>
                </div>
                <div class="dots"><span></span><span class="active"></span><span></span></div>
            </section>

            <!-- Сетка с иконками инструментов и фото команды -->
            <section class="mosaic-section container">
                <h2 class="title">It's time for a new way of work</h2>
                <p class="subtitle">All your people, teams, and tools, and none of the noise</p>

                <div class="mosaic">
                    <div class="empty"></div>
                    <div class="blur"><img src="<?php echo esc_url($img_dir . 'mos-r1c2.svg'); ?>" alt="" width="108" height="108"></div>
                    <div><img src="<?php echo esc_url($img_dir . 'mos-r1c3.svg'); ?>" alt="GitLab" width="108" height="108"></div>
                    <div><img src="<?php echo esc_url($img_dir . 'mos-r1c4.svg'); ?>" alt="Projects" width="108" height="108"></div>
                    <div><img src="<?php echo esc_url($img_dir . 'mos-r1c5.svg'); ?>" alt="Slack" width="108" height="108"></div>
                    <div class="cyan"><img src="<?php echo esc_url($img_dir . 'avatar-1.png'); ?>" alt="Team member" width="108" height="108"></div>
                    <div class="blur"><img src="<?php echo esc_url($img_dir . 'mos-r1c7.svg'); ?>" alt="" width="108" height="108"></div>
                    <div class="empty"></div>

                    <div class="empty"></div>
                    <div><img src="<?php echo esc_url($img_dir . 'mos-r2c2.svg'); ?>" alt="GitHub" width="108" height="108"></div>
                    <div class="blur"><img src="<?php echo esc_url($img_dir . 'mos-r2c3.svg'); ?>" alt="" width="108" height="108"></div>
                    <div class="cyan"><img src="<?php echo esc_url($img_dir . 'avatar-2.png'); ?>" alt="Team member" width="108" height="108"></div>
                    <div class="empty"></div>
                    <div><img src="<?php echo esc_url($img_dir . 'mos-r2c6.svg'); ?>" alt="Jira" width="108" height="108"></div>
                    <div><img src="<?php echo esc_url($img_dir . 'mos-r2c7.svg'); ?>" alt="Dropbox" width="108" height="108"></div>
                    <div class="blur"><img src="<?php echo esc_url($img_dir . 'mos-r2c8.svg'); ?>" alt="" width="108" height="108"></div>

                    <div class="blur"><img src="<?php echo esc_url($img_dir . 'mos-r3c1.svg'); ?>" alt="" width="108" height="108"></div>
                    <div class="empty"></div>
                    <div><img src="<?php echo esc_url($img_dir . 'mos-r3c3.svg'); ?>" alt="Salesforce" width="108" height="108"></div>
                    <div class="blur"><img src="<?php echo esc_url($img_dir . 'mos-r3c4.svg'); ?>" alt="" width="108" height="108"></div>
                    <div class="cyan"><img src="<?php echo esc_url($img_dir . 'avatar-3.png'); ?>" alt="Team member" width="108" height="108"></div>
                    <div><img src="<?php echo esc_url($img_dir . 'mos-r3c6.svg'); ?>" alt="Search" width="108" height="108"></div>
                    <div class="empty"></div>
                    <div class="blur"><img src="<?php echo esc_url($img_dir . 'mos-r3c8.svg'); ?>" alt="" width="108" height="108"></div>
                </div>
            </section>

            <!-- Превью Work Hub -->
            <section class="hub-section container">
                <h2 class="title">Visibility that centers your day</h2>
                <p class="subtitle">A front page for work</p>
                <div class="hub-wrap">
                    <img class="hub-img" src="<?php echo esc_url($img_dir . 'workhub-ui.png'); ?>" alt="Qatalog Work Hub" width="1376" height="994">
                </div>
            </section>

            <!-- 6 карточек возможностей -->
            <section class="ingredients-section container" id="ingredients">
                <h2 class="title">The critical ingredients of a work hub</h2>
                <div class="grid-3 features">
                    <div class="feature">
                        <img src="<?php echo esc_url($img_dir . 'ing-directory.svg'); ?>" alt="" width="80" height="80">
                        <div>
                            <h3>Directory</h3>
                            <p>Find work info on all your people and teams</p>
                        </div>
                    </div>
                    <div class="feature">
                        <img src="<?php echo esc_url($img_dir . 'ing-projects.svg'); ?>" alt="" width="80" height="80">
                        <div>
                            <h3>Projects</h3>
                            <p>Track activity across teams and tools</p>
                        </div>
                    </div>
                    <div class="feature">
                        <img src="<?php echo esc_url($img_dir . 'ing-search.svg'); ?>" alt="" width="80" height="80">
                        <div>
                            <h3>Search</h3>
                            <p>Search across all your connected tools</p>
                        </div>
                    </div>
                    <div class="feature">
                        <img src="<?php echo esc_url($img_dir . 'ing-goals.svg'); ?>" alt="" width="80" height="80">
                        <div>
                            <h3>Goals</h3>
                            <p>Set and track goals that are visible to everyone</p>
                        </div>
                    </div>
                    <div class="feature">
                        <img src="<?php echo esc_url($img_dir . 'ing-posts.svg'); ?>" alt="" width="80" height="80">
                        <div>
                            <h3>Posts</h3>
                            <p>Share one-to-many posts in the right channels</p>
                        </div>
                    </div>
                    <div class="feature">
                        <img src="<?php echo esc_url($img_dir . 'ing-workflows.svg'); ?>" alt="" width="80" height="80">
                        <div>
                            <h3>Workflows</h3>
                            <p>Easily document, assign, and track processes</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Безопасность -->
            <section class="security-section container">
                <h2 class="title">Secure and private</h2>
                <div class="security">
                    <div><img src="<?php echo esc_url($img_dir . 'sec-gdpr.svg'); ?>" alt="" width="64" height="64">GDPR &amp; CCPA compliant</div>
                    <div><img src="<?php echo esc_url($img_dir . 'sec-pentest.svg'); ?>" alt="" width="64" height="64">Pen-tested</div>
                    <div><img src="<?php echo esc_url($img_dir . 'sec-ssl.svg'); ?>" alt="" width="64" height="64">SSL-Certified</div>
                </div>
            </section>
        <?php endif; ?>

        <!-- Динамический вывод записей WordPress и боковой панели -->
        <section class="wp-section container" id="blog">
            <h2 class="title">
                <?php
                // Выводим заголовок в зависимости от типа страницы (рубрика, поиск или главная)
                if (is_category()) {
                    single_cat_title('Рубрика: ');
                } elseif (is_search()) {
                    echo 'Результаты поиска: ' . esc_html(get_search_query());
                } else {
                    echo 'Блог и обновления Qatalog';
                }
                ?>
            </h2>
            <p class="subtitle">Статьи, новости продукта и материалы по рубрикам</p>

            <div class="wp-layout">
                <div class="wp-posts">
                    <?php
                    // Стандартный цикл WordPress (The Loop): проверяем, есть ли записи
                    if (have_posts()) :
                        while (have_posts()) : the_post();
                    ?>
                            <article <?php post_class('wp-post-card'); ?>>
                                <?php /* Ссылка и миниатюра записи; если миниатюры нет — показываем запасную картинку */ ?>
                                <a class="wp-post-thumb" href="<?php the_permalink(); ?>">
                                    <?php
                                    if (has_post_thumbnail()) {
                                        the_post_thumbnail('medium');
                                    } else {
                                        echo '<img src="' . esc_url(get_template_directory_uri() . '/images/workhub-ui.png') . '" alt="' . esc_attr(get_the_title()) . '">';
                                    }
                                    ?>
                                </a>
                                <div class="wp-post-body">
                                    <div class="wp-post-meta">
                                        <?php /* Вывод рубрик записи и даты публикации */ ?>
                                        <span><?php the_category(', '); ?></span>
                                        <span>&bull; <?php echo esc_html(get_the_date()); ?></span>
                                    </div>
                                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                    <?php /* Краткий отрывок записи (длину задает qatalog_excerpt_length в functions.php) */ ?>
                                    <div class="wp-post-excerpt"><?php the_excerpt(); ?></div>
                                    <a href="<?php the_permalink(); ?>" class="btn">Читать далее</a>
                                </div>
                            </article>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <?php // Если записей по запросу или в рубрике не найдено ?>
                        <div class="widget">
                            <p>Записи пока не найдены.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <?php
                // Подключаем боковую панель (sidebar.php)
                get_sidebar();
                ?>
            </div>
        </section>

        <?php
        // Нижний CTA-блок показываем только на главной странице
        if (is_front_page() && !is_paged()) :
        ?>
            <!-- Нижний CTA -->
            <section class="cta container" id="cta">
                <div class="cta-banner">
                    <img class="cta-img" src="<?php echo esc_url(get_template_directory_uri() . '/images/cta-team.png'); ?>" alt="Connected team" width="1376" height="652">
                </div>
                <h2>The missing connectivity for your team.</h2>
                <a href="#top" class="btn btn-cta">Set up my work hub</a>
            </section>
        <?php endif; ?>
    </main>

<?php
// Подключаем подвал сайта (footer.php)
get_footer();
?>
