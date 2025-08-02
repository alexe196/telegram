## PROGECT FOR TELEGRAM |Laravel 11 | PHP 8.3 | MySql 5.7 | Composer version 2.7.4 | node -v22.14.0

Описание <br>
Проект предназначен чат бота в TELEGRAM
## Имя Чатбота @TGABNotifierBot

## Установка
 
## Имя BD telegram_notify
добавьте доступы в поля в .env файле
<br>
DB_CONNECTION=mysql <br>
DB_HOST=127.0.0.1 <br>
DB_PORT=3306 <br>
DB_DATABASE=telegram_notify <br>
DB_USERNAME=**** <br>
DB_PASSWORD=**** <br>

## 1. Установка зависимостей в консоли проекта

composer install, <br>
npm install, <br>
npm run build <br>
php artisan migrate <br>
php artisan key:generate <br>
php artisan serve <br>
TELEGRAM_BOT_TOKEN= уже прописан в .env 

## Запуск команд для получения задач и рассылки

## Установить webhook Telegram запустив команду в консоли вашего проекта

php artisan php artisan telegram:set-webhook https://yor_site/api/webhook <br>
php artisan queue:work

# Найти бота @TGABNotifierBot и подпишитесь введите: /start
и получите сообщение в ответ "...Вы подписаны на уведомления."

## Для отписки отправьте команду: /stop
и получите сообщение в ответ "Вы отписались от уведомлений"

## Запустить рассылку задач(для подписанных) запустив команду в консоли вашего проекта
php artisan notify:tasks

## Пример запроса к внешнему API и ответа в Telegram
![Описание картинки](Screenshot_1.jpg)
