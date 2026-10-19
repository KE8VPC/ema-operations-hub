@echo off
cd /d "%~dp0"
echo OPSHUB deployment preview - production files will not be changed.
python deploy.py
if errorlevel 1 goto end
echo.
set /p "choice=Open the approval step for production deployment? Type YES: "
if /I "%choice%"=="YES" python deploy.py --apply
:end
pause
