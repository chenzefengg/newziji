@echo off
setlocal
set PHP_EXE=%~dp0tools\php\php-8.5\php.exe

if not exist "%PHP_EXE%" (
  echo [ERROR] PHP executable not found: %PHP_EXE%
  exit /b 1
)

echo PHP version:
"%PHP_EXE%" -v
echo.
echo Required extensions:
"%PHP_EXE%" -m
