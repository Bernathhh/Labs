# Лабораторная работа №8 — CMS WordPress на OpenServer (Parallels Windows 11)

## Содержимое папки `/Users/bernat/Desktop/Labs/ВТвИн/lab8`
1. **`openserver-site/`** — полная копия сайта из OpenServer (`C:\OpenServer\domains\site`) вместе с дампом базы `siteadmin.sql` (MySQL `8.0.30`).
2. **`mytheme/`** — копия вашей темы WordPress (`C:\OpenServer\domains\site\wp-content\themes\mytheme`).
3. **`Запустить_OpenServer_Windows.command`** — открывает Windows 11 в Parallels, запускает `C:\OpenServer\Open Server Panel.exe` и открывает `http://site/`.
4. **`Лабораторная работа 8.pdf`** — методичка.

## Работа в Windows 11 (`C:\OpenServer`)
- **OpenServer:** `C:\OpenServer\Open Server Panel.exe` (ярлык `Open Server` на Рабочем столе Windows)
- **Стартовая страница OpenServer:** `http://localhost/`
- **Сайт:** `http://site/`
- **Админ-панель WordPress:** `http://site/wp-admin/` (`admin` / `admin`)
- **phpMyAdmin:** `http://localhost/openserver/phpmyadmin/` (`siteadmin` / `12345678910`, `admin` / `admin` или `root` без пароля, БД `siteadmin`)
- **Проверка 404:** `http://site/404-test`
- **Рубрика:** `http://site/category/product/`

## Что настроено по методичке
- **Тема `mytheme` (`Theme Name: Моя первая тема`):** `style.css`, `functions.php`, `header.php`, `footer.php`, `sidebar.php`, `index.php`, `single.php`, `page.php`, `404.php`, `screenshot.png` (`1200x900`).
- **Ошибка 404:** `404.php` (`get_header()` / `get_footer()`) + `.htaccess` (`ErrorDocument 404 /index.php?error=404`).
- **Yoast SEO v29.0:** активен, ключевые фразы (`рабочее пространство команды`, `совместная работа команды`, `управление проектами онлайн`), `SEO Title`, `Meta Description` и `sitemap_index.xml`.
- **Роли пользователей:** `admin`, `editor_user` (`editor123`), `author_user` (`author123`), `subscriber_user` (`sub123`).
- **Рубрики и записи:** `Продукт`, `Командная работа`, `Безопасность` (посты с миниатюрами и отрывками).
