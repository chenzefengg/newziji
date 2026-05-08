@echo off
setlocal
set MARIADB_EXE=%~dp0tools\mariadb\mariadb-12.2.2-winx64\bin\mariadbd.exe
set MARIADB_INI=%~dp0tools\mariadb\my.ini

if not exist "%MARIADB_EXE%" (
  echo [ERROR] MariaDB executable not found: %MARIADB_EXE%
  exit /b 1
)

if not exist "%MARIADB_INI%" (
  echo [ERROR] MariaDB config not found: %MARIADB_INI%
  exit /b 1
)

echo Starting local MariaDB server at 127.0.0.1:3306
start "" /min "%MARIADB_EXE%" --defaults-file="%MARIADB_INI%" --console
