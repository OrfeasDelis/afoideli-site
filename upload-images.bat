@echo off
rem Uploads the site's pictures, the files of public\media that generated\media-manifest.json lists, to the Vercel Blob
rem store, which holds them until the site has a server (D-026). Double-click it after the digest, once the list is committed.
rem It needs Node.js 22, version 22.18 or later, and the packages (npm ci installs them).
rem It reads the store's token from the file named below, outside this folder, and never shows it. It first shows what it
rem would upload and how much of the Vercel account's month that would use; it uploads only after you type UPLOAD and say
rem which plan the account is on; it reads every picture it sends back; it never deletes anything in the store.
setlocal
rem The file that holds the line BLOB_READ_WRITE_TOKEN=... (set AFOIDELI_BLOB_ENV to use another file).
set "BLOB_ENV=C:\Users\user\Desktop\secrets\blob.env.txt"
if defined AFOIDELI_BLOB_ENV set "BLOB_ENV=%AFOIDELI_BLOB_ENV%"
cd /d "%~dp0"
where node >nul 2>nul || (echo Node.js was not found on this computer. & pause & exit /b 1)
if not exist node_modules\@vercel\blob (echo The packages are not installed: run npm ci in this folder once, then try again. & pause & exit /b 1)
if not exist "%BLOB_ENV%" (echo The token file was not found: "%BLOB_ENV%" & echo Put the line BLOB_READ_WRITE_TOKEN=... in it, or set AFOIDELI_BLOB_ENV to its path. & pause & exit /b 1)
rem The token file must lie outside this folder, where it could end up in a commit; the upload checks it again.
for %%F in ("%BLOB_ENV%") do set "BLOB_FULL=%%~fF"
call set "BLOB_REST=%%BLOB_FULL:%~dp0=%%"
if /i not "%BLOB_REST%"=="%BLOB_FULL%" (echo The token file is inside this folder, where it could end up in a commit: move it out, then try again. & pause & exit /b 1)
rem The smaller widths of each picture (D-121), made from the pictures of this folder where this computer lacks them;
rem they are sent with the pictures. The first time takes some minutes; later, only new pictures are worked on.
echo Making the smaller widths of the pictures that this computer lacks...
node scripts\media-widths.ts
if errorlevel 1 (echo Making the widths failed. The lines above say why; nothing was uploaded. & pause & exit /b 1)
echo.
echo Checking what would be uploaded; nothing is uploaded yet...
echo.
node scripts\media-upload-with-file.ts "%BLOB_ENV%" --dry-run
set "CHECKED=%errorlevel%"
echo.
rem The check answers 0 when all is well and 2 when some pictures in the store differ; any other answer stops here.
if "%CHECKED%"=="2" (echo Some pictures in the store differ from this folder's. They are listed above, and the upload will not replace them. & echo.)
if not "%CHECKED%"=="0" if not "%CHECKED%"=="2" (echo The check failed. The lines above say why; nothing was uploaded. & pause & exit /b 1)
set "ANSWER="
set /p "ANSWER=Type UPLOAD and press Enter to upload the pictures the store lacks, or press Enter alone to stop: "
if /i not "%ANSWER%"=="UPLOAD" (echo Nothing was uploaded. & pause & exit /b 0)
rem A Hobby account includes 2,000 uploads and listings and 10,000 reads a month, and past them Vercel blocks the store,
rem and the site's pictures with it, for 30 days. The upload goes past them only when you say the account is on Pro.
echo.
set "PLAN="
set /p "PLAN=Is the Vercel account on the Pro plan? Type PRO and press Enter if it is, or press Enter alone if it is on Hobby or you are not sure: "
set "PLAN_ARG=--plan=hobby"
if /i "%PLAN%"=="PRO" set "PLAN_ARG=--plan=pro"
echo.
echo Uploading, and reading each picture back...
if exist .media-upload\latest.txt del .media-upload\latest.txt
node scripts\media-upload-with-file.ts "%BLOB_ENV%" --apply %PLAN_ARG%
set "UPLOADED=%errorlevel%"
echo.
if exist .media-upload\latest.txt (echo The report, kept in the .media-upload folder: & type .media-upload\latest.txt & echo.) else (echo No report was written. The lines above say why.)
set "STOREWIDE=0"
findstr /c:"the store refuses every upload" .media-upload\latest.txt >nul 2>nul && set "STOREWIDE=1"
if "%UPLOADED%"=="0" (echo Done: nothing failed, and no picture read back differs from this folder's. The report above says how many were sent and read back, and how many were only compared by size.)
rem Every width asked for at the store, as a visitor would: the pages that show them may be merged only once it holds all.
set "CHECKSTORE=0"
if "%UPLOADED%"=="0" set "CHECKSTORE=1"
if "%CHECKSTORE%"=="1" (echo. & echo Checking that the store holds every width of every picture... & node scripts\media-widths.ts --check-store)
if "%UPLOADED%"=="2" (echo Some pictures in the store differ from this folder's. They are in the report above, and running this again will not replace them: a changed picture should get a new name.)
if not "%UPLOADED%"=="0" if not "%UPLOADED%"=="2" if "%STOREWIDE%"=="0" (echo The upload did not finish. The report above says why: where it stopped on a failure, run this again to take it up where it stopped.)
if not "%UPLOADED%"=="0" if "%STOREWIDE%"=="1" (echo The store itself refused the upload, so running this again as it is would only fail again. The report above says what it means and what to do first.)
pause
