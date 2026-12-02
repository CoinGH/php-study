# Лабораторна робота №15 · Жовта преса

Сайт новин на Laravel 12, Blade та SQLite. Реєстрація, вхід і вихід реалізовані через Laravel Breeze.

## Запуск у PowerShell

У папці проєкту виконайте:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
if (-not (Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File }
php artisan migrate
npm.cmd ci
npm.cmd run build
php artisan serve
```

Відкрийте [http://127.0.0.1:8000](http://127.0.0.1:8000). Для повторного запуску достатньо `php artisan serve`. Якщо PHP з XAMPP відсутній у PATH, використовуйте `C:\xampp\php\php.exe` або додайте його папку до PATH поточної сесії PowerShell.

Новини й коментарі доступні для читання всім. Після входу можна публікувати новини та коментувати їх.

Після збірки командою `php artisan test` можна перевірити реєстрацію, вхід, вихід і роботу з новинами та коментарями.
