@echo off
cd /d "C:\xampp\htdocs\zomato_user\zomato_user"
C:\xampp\php\php.exe C:\xampp\php\composer.phar require "kreait/firebase-php:^6.9" --no-interaction
echo DONE: %ERRORLEVEL%
