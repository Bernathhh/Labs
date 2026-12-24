    <!-- Подвал -->
    <footer class="footer">
        <div class="container">
            <div class="partners">
                <p>Official Partner</p>
                <div class="partner-icons">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/images/part-ms.svg'); ?>" alt="Microsoft" width="40" height="40">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/images/part-github.svg'); ?>" alt="GitHub" width="40" height="40">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/images/part-drive.svg'); ?>" alt="Google Cloud" width="40" height="40">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/images/part-gitlab.svg'); ?>" alt="GitLab" width="40" height="40">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/images/part-jira.svg'); ?>" alt="Asana" width="40" height="40">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/images/part-dropbox.svg'); ?>" alt="Box" width="40" height="40">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/images/part-slack.svg'); ?>" alt="LaunchDarkly" width="40" height="40">
                </div>
            </div>

            <div class="footer-grid">
                <div class="footer-brand">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/images/logo-footer.svg'); ?>" alt="Qatalog" width="96" height="96">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/images/salesforce-partner.svg'); ?>" alt="A Salesforce Ventures company" width="249" height="56">
                </div>
                <div>
                    <h3>Product</h3>
                    <ul>
                        <li><a href="<?php echo esc_url(home_url('/#ingredients')); ?>">Directory</a></li>
                        <li><a href="<?php echo esc_url(home_url('/#ingredients')); ?>">Projects</a></li>
                        <li><a href="<?php echo esc_url(home_url('/#ingredients')); ?>">Search</a></li>
                        <li><a href="<?php echo esc_url(home_url('/#ingredients')); ?>">Workflows</a></li>
                        <li><a href="<?php echo esc_url(home_url('/#ingredients')); ?>">Goals</a></li>
                        <li><a href="<?php echo esc_url(home_url('/#blog')); ?>">Posts</a></li>
                        <li><a href="<?php echo esc_url(home_url('/#ingredients')); ?>">Integrations</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Company</h3>
                    <ul>
                        <li><a href="<?php echo esc_url(home_url('/')); ?>">Who we are</a></li>
                        <li><a href="<?php echo esc_url(home_url('/')); ?>">Manifesto</a></li>
                        <li><a href="<?php echo esc_url(home_url('/')); ?>">Our language</a></li>
                        <li><a href="<?php echo esc_url(home_url('/')); ?>">Pricing</a></li>
                        <li><a href="<?php echo esc_url(home_url('/#blog')); ?>">Newsroom</a></li>
                        <li><a href="<?php echo esc_url(home_url('/')); ?>">Careers</a></li>
                        <li><a href="<?php echo esc_url(home_url('/#cta')); ?>">Contact sales</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Resources</h3>
                    <ul>
                        <li><a href="<?php echo esc_url(home_url('/#blog')); ?>">Blog</a></li>
                        <li><a href="<?php echo esc_url(home_url('/404-test')); ?>">404 Page</a></li>
                        <li><a href="<?php echo esc_url(home_url('/wp-admin')); ?>">WP Admin</a></li>
                        <li><a href="<?php echo esc_url(home_url('/#cta')); ?>">Newsletter</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <span>Copyright &copy; 2021 Qatalog Ltd. All rights reserved.</span>
                <div class="footer-legal">
                    <a href="<?php echo esc_url(home_url('/')); ?>">Privacy Policy</a>
                    <a href="<?php echo esc_url(home_url('/')); ?>">Terms of Service</a>
                </div>
                <!-- Отдельные кликабельные иконки соцсетей -->
                <div class="footer-socials">
                    <a href="https://facebook.com" target="_blank" rel="noopener" aria-label="Facebook">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/soc-facebook.svg'); ?>" alt="Facebook" width="32" height="32">
                    </a>
                    <a href="https://instagram.com" target="_blank" rel="noopener" aria-label="Instagram">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/soc-instagram.svg'); ?>" alt="Instagram" width="32" height="32">
                    </a>
                    <a href="https://twitter.com" target="_blank" rel="noopener" aria-label="Twitter">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/soc-twitter.svg'); ?>" alt="Twitter" width="32" height="32">
                    </a>
                    <a href="https://wellfound.com" target="_blank" rel="noopener" aria-label="AngelList">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/soc-angellist.svg'); ?>" alt="AngelList" width="32" height="32">
                    </a>
                    <a href="https://linkedin.com" target="_blank" rel="noopener" aria-label="LinkedIn">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/soc-linkedin.svg'); ?>" alt="LinkedIn" width="32" height="32">
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <?php
    // Хук WordPress перед закрытием </body>: подключает скрипты из functions.php и панель администратора
    wp_footer();
    ?>
</body>
</html>
