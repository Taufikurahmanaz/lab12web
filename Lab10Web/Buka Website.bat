@echo off
set "URL=http://localhost/Lab10Web/"
set "CHROME=%ProgramFiles%\Google\Chrome\Application\chrome.exe"

if exist "%CHROME%" (
    start "" "%CHROME%" "%URL%"
) else (
    start "" "%URL%"
)
