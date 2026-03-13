@echo off
echo Setting up database...
cd /d C:\xampp\mysql\bin
mysql -u root -e "SOURCE %~dp0database_schema.sql"
if %errorlevel% equ 0 (
    echo Database created successfully!
) else (
    echo Error creating database. Make sure MySQL is running in XAMPP.
)
pause
