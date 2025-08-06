@echo off
title 无人机检测系统启动脚本
chcp 65001 >nul

echo ====================================
echo      无人机检测系统启动脚本
echo ====================================
echo.

:: 检查 PHP 是否安装
where php >nul 2>nul
if %errorlevel% neq 0 (
    echo 错误: 未找到 PHP，请确保 PHP 已安装并加入环境变量
    pause
    exit /b 1
)

:: 检查 Python 是否安装
where python >nul 2>nul
if %errorlevel% neq 0 (
    where python3 >nul 2>nul
    if %errorlevel% neq 0 (
        echo 错误: 未找到 Python，请确保 Python 已安装并加入环境变量
        pause
        exit /b 1
    ) else (
        set PYTHON_CMD=python3
    )
) else (
    set PYTHON_CMD=python
)

:: 检查必要文件
if not exist backend_api.php (
    echo 错误: 未找到 backend_api.php 文件
    pause
    exit /b 1
)
if not exist index.php (
    echo 错误: 未找到 index.php 文件
    pause
    exit /b 1
)
if not exist detect_drone.py (
    echo 错误: 未找到 detect_drone.py 文件
    pause
    exit /b 1
)
if not exist best.pt (
    echo 警告: 未找到 best.pt 模型文件，请确保 YOLO 模型文件存在
)

echo 正在检查 Python 依赖...
%PYTHON_CMD% -c "import torch, cv2, ultralytics" >nul 2>nul
if %errorlevel% neq 0 (
    echo 警告: Python 依赖项可能未完全安装
    echo 请确保已安装: torch, opencv-python, ultralytics
    echo 可使用命令: pip install torch opencv-python ultralytics
    echo.
)

echo 创建必要目录...
if not exist uploads mkdir uploads
if not exist results mkdir results

echo.
echo 启动后端 API 服务器 (端口 8000)...
start "Backend API" php -S 127.0.0.1:8000 backend_api.php

echo 启动前端服务器 (端口 8080)...
start "Frontend" php -S 127.0.0.1:8080 index.php

echo.
echo ====================================
echo           服务启动完成!
echo ====================================
echo 后端API地址: http://127.0.0.1:8000
echo 前端界面地址: http://127.0.0.1:8080
echo.
echo 请在浏览器中访问: http://127.0.0.1:8080
echo.
echo 按任意键停止服务...
pause >nul

:: 关闭 PHP 服务器
taskkill /FI "WINDOWTITLE eq Backend API"
taskkill /FI "WINDOWTITLE eq Frontend"
exit /b 0