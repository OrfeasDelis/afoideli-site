@echo off
rem Sends the site's new pictures from this computer straight to the site's own server (D-220). Double-click it after the
rem digest, once the list is committed. Nothing goes through GitHub or Vercel. It needs Node.js 22, version 22.18 or later, the
rem packages (npm ci installs them), and ssh, which Windows has.
rem Once, on this computer (docs/runbook.md, "The pictures on the server"): the server's name and key in the file .ssh\config
rem of your user folder, and the folder's place, for example: setx AFOIDELI_MEDIA_SERVER "afoideli:/home/site/public_html/media"
rem It first shows what the server lacks; it sends only after you type SEND; it checks every file it sent; it never deletes or
rem replaces a picture there.
setlocal
cd /d "%~dp0"
where node >nul 2>nul || (echo Node.js was not found on this computer. & pause & exit /b 1)
where ssh >nul 2>nul || (echo ssh was not found on this computer: add the Windows feature OpenSSH Client. & pause & exit /b 1)
if not defined AFOIDELI_MEDIA_SERVER (echo AFOIDELI_MEDIA_SERVER is not set: docs\runbook.md, "The pictures on the server", says how. & pause & exit /b 1)
echo Making the smaller widths of the pictures that this computer lacks...
node scripts\media-widths.ts
if errorlevel 1 (echo Some widths were not made. The lines above say why. If they only name pictures this computer never had, go on: the server may hold them. & echo.)
echo.
echo Checking what the server lacks; nothing is sent yet...
node scripts\media-server.ts
if errorlevel 1 if not errorlevel 2 (echo The check failed. The lines above say why; nothing was sent. & pause & exit /b 1)
echo.
set "ANSWER="
set /p "ANSWER=Type SEND and press Enter to send what the server lacks, or press Enter alone to stop: "
if /i not "%ANSWER%"=="SEND" (echo Nothing was sent. & pause & exit /b 0)
node scripts\media-server.ts --apply
if errorlevel 2 (echo Everything new was sent. Some pictures on the server differ from the list: a changed picture needs a new name. & pause & exit /b 2)
if errorlevel 1 (echo The sending did not finish. What was sent stays; run this again to go on. & pause & exit /b 1)
echo Done: the server holds every picture of the list.
pause
