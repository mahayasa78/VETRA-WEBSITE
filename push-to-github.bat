@echo off
echo ================================================
echo   PUSHING TO GITHUB
echo ================================================
echo.
echo Repository: https://github.com/mahayasa78/VETRA-WEB.git
echo Branch: main
echo.

REM Set git to use default merge message
git config --global core.editor "echo"

echo Step 1: Pulling from remote...
git pull origin main --no-edit --allow-unrelated-histories

echo.
echo Step 2: Checking status...
git status

echo.
echo Step 3: Pushing to GitHub...
git push --set-upstream origin main

echo.
echo ================================================
echo   PUSH COMPLETE!
echo ================================================
echo.
echo Check your repository at:
echo https://github.com/mahayasa78/VETRA-WEB
echo.
pause
