@echo off
setlocal
set PHP_EXE=%~dp0tools\php\php-8.5\php.exe

if not exist "%PHP_EXE%" (
  echo [ERROR] PHP executable not found: %PHP_EXE%
  exit /b 1
)

echo Starting local PHP server at http://127.0.0.1:8000
"%PHP_EXE%" -S 127.0.0.1:8000 -t "%~dp0"
