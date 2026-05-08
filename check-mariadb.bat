@echo off
setlocal
set MYSQL_EXE=%~dp0tools\mariadb\mariadb-12.2.2-winx64\bin\mariadb.exe

if not exist "%MYSQL_EXE%" (
  echo [ERROR] MariaDB client not found: %MYSQL_EXE%
  exit /b 1
)

echo Checking local MariaDB...
"%MYSQL_EXE%" -h 127.0.0.1 -P 3306 -u newziji_user -pChangeThisPassword123! -e "SHOW DATABASES;"
