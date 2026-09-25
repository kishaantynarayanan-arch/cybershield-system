@echo off
title Build CyberShield External Viewer
echo Installing required packages...
py -m pip install cryptography pyinstaller

echo.
echo Building EXE...
py -m PyInstaller --onefile --windowed --name CyberShieldExternalViewer CyberShieldExternalViewer.py

echo.
echo DONE.
echo Your EXE is here:
echo dist\CyberShieldExternalViewer.exe
pause

