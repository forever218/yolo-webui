# yolo-webui
一个简单、基于python和php的yolo目标检测前端WEBUI方案  
基本流程：前端 (index.php:8080) → 后端API (backend_api.php:20) → Python检测脚本 (detect_drone.py) → YOLO模型 (best.pt)   
支持功能：
```
- 无人机检测标记
- 数量统计
- 图片下载
- 置信度展示
```
<img width="1874" height="1156" alt="image" src="https://github.com/user-attachments/assets/9b6b580a-a69a-4f5f-ba8d-77983e4df0f8" />   
<img width="2099" height="1281" alt="image" src="https://github.com/user-attachments/assets/a8ef9bf9-08f3-4549-ae6d-d998b9b226ba" />  



# 快速开始
系统环境依赖
```
torch>=1.9.0
torchvision>=0.10.0
opencv-python>=4.5.0
ultralytics>=8.0.0
Pillow>=8.3.0
numpy>=1.21.0
```
```
pip install torch torchvision opencv-python ultralytics
```

下载压缩包到本地，解压缩，文件目录应为：
```
path/
     ├── test_api.php         
     ├── backend_api.php           
     ├── detect_drone.py         
     ├── start_server.bat  
     ├── best.pt    
     └── index.php            
```
注意，这里的`best.pt`为最佳权重的模型，在我[另一个文档](https://github.com/forever218/YOLO-Drone-Detection)中有发布。
请确保php已经被正确加入系统path变量
```
php -v
```
本服务使用本地`8080`和`8000`(api)端口，确保这两个不被占用：
```
netstat -ano | findstr :8080
netstat -ano | findstr :8000
```
双击运行`start_server.bat`启动服务，浏览器打开`127.0.0.1:8080`查看结果。
```
[Wed Aug  6 16:52:41 2025] PHP 8.2.9 Development Server (http://127.0.0.1:8080) started
[Wed Aug  6 16:52:45 2025] 127.0.0.1:11846 Accepted
[Wed Aug  6 16:52:45 2025] 127.0.0.1:11847 Accepted
[Wed Aug  6 16:52:45 2025] 127.0.0.1:11846 Closing
[Wed Aug  6 16:52:45 2025] 127.0.0.1:11847 Closing
```
```
[Wed Aug  6 16:52:41 2025] PHP 8.2.9 Development Server (http://127.0.0.1:8000) started
[Wed Aug  6 16:52:45 2025] 127.0.0.1:11848 Accepted
[Wed Aug  6 16:52:45 2025] 127.0.0.1:11848 Closing
```
# 发布
使用内网穿透将`127.0.0.1:8080`和`127.0.0.1:8000`穿透到外网，即可实现模拟生产环境。
