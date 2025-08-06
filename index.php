<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>无人机检测系统</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Microsoft YaHei', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 2.5rem;
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .upload-section {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            border: 2px dashed #667eea;
            text-align: center;
            transition: all 0.3s ease;
        }

        .upload-section:hover {
            border-color: #764ba2;
            background: #f0f0ff;
        }

        .upload-area {
            cursor: pointer;
            padding: 40px 20px;
        }

        .upload-icon {
            font-size: 48px;
            color: #667eea;
            margin-bottom: 20px;
        }

        .upload-text {
            font-size: 18px;
            color: #666;
            margin-bottom: 15px;
        }

        .file-input {
            display: none;
        }

        .btn {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin: 10px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .preview-section {
            margin: 30px 0;
            text-align: center;
        }

        .image-preview {
            max-width: 100%;
            max-height: 400px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            display: none;
        }

        .results-image-section {
            margin: 30px 0;
            text-align: center;
        }

        .image-display {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin: 20px 0;
            align-items: start;
        }

        .image-container {
            text-align: center;
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .image-container:hover {
            transform: translateY(-5px);
        }

        .image-container h4 {
            margin-bottom: 15px;
            color: #333;
            font-size: 1.2rem;
            font-weight: bold;
        }

        .image-container img {
            max-width: 100%;
            max-height: 350px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .image-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
        }

        .original-badge {
            background: rgba(102, 126, 234, 0.9);
        }

        .detected-badge {
            background: rgba(40, 167, 69, 0.9);
        }

        .footer {
            text-align: center;
            margin-top: 50px;
            padding: 20px 0;
            border-top: 1px solid #eee;
            color: #666;
            font-size: 14px;
        }

        .footer a {
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s ease;
        }

        .footer a:hover {
            color: #764ba2;
        }

        .results-section {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
            margin-top: 30px;
            display: none;
        }

        .results-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .results-icon {
            font-size: 24px;
            margin-right: 10px;
            color: #28a745;
        }

        .results-title {
            font-size: 1.5rem;
            color: #333;
            font-weight: bold;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .stat-value {
            font-size: 2rem;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #666;
            font-size: 14px;
        }

        .detections-list {
            background: white;
            border-radius: 10px;
            padding: 20px;
        }

        .detection-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        .detection-item:last-child {
            border-bottom: none;
        }

        .detection-info {
            flex: 1;
        }

        .detection-class {
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }

        .detection-details {
            font-size: 12px;
            color: #666;
        }

        .confidence-bar {
            width: 100px;
            height: 8px;
            background: #eee;
            border-radius: 4px;
            overflow: hidden;
            margin-left: 20px;
        }

        .confidence-fill {
            height: 100%;
            background: linear-gradient(90deg, #28a745, #20c997);
            transition: width 0.3s ease;
        }

        .confidence-text {
            margin-left: 10px;
            font-weight: bold;
            color: #28a745;
        }

        .loading {
            display: none;
            text-align: center;
            padding: 30px;
        }

        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 10px;
            margin: 20px 0;
            display: none;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 10px;
            margin: 20px 0;
            display: none;
        }

        @media (max-width: 768px) {
            .container {
                margin: 10px;
                padding: 20px;
            }
            
            h1 {
                font-size: 2rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            @media (max-width: 768px) {
                .image-display {
                    grid-template-columns: 1fr;
                    gap: 20px;
                }
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚁 无人机检测系统</h1>
        
        <div class="upload-section">
            <div class="upload-area" onclick="document.getElementById('fileInput').click()">
                <div class="upload-icon">📁</div>
                <div class="upload-text">点击选择图片或拖拽图片到此处</div>
                <div style="color: #999; font-size: 14px;">支持 JPG, JPEG, PNG 格式</div>
            </div>
            <input type="file" id="fileInput" class="file-input" accept="image/*" onchange="handleFileSelect(event)">
        </div>

        <div class="preview-section">
            <img id="imagePreview" class="image-preview" alt="预览图片">
        </div>

        <div class="results-image-section" id="resultsImageSection" style="display: none;">
            <h3 style="color: #333; margin-bottom: 20px; font-size: 1.8rem;">🔍 检测结果对比</h3>
            
            <div class="image-display" id="imageDisplay">
                <div class="image-container">
                    <h4>📷 原始图片</h4>
                    <div style="position: relative; display: inline-block;">
                        <img id="originalImageDisplay" alt="原始图片">
                        <div class="image-badge original-badge">原图</div>
                    </div>
                </div>
                
                <div class="image-container">
                    <h4>🎯 检测结果</h4>
                    <div style="position: relative; display: inline-block;">
                        <img id="detectedImageDisplay" alt="检测结果图片">
                        <div class="image-badge detected-badge">检测结果</div>
                    </div>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 25px;">
                <button class="btn" onclick="downloadDetectedImage()" id="downloadBtn" style="display: none;">
                    📥 下载检测结果
                </button>
                <button class="btn" onclick="resetForm()" style="margin-left: 10px;">
                    🔄 重新检测
                </button>
            </div>
        </div>

        <div style="text-align: center;">
            <button id="detectBtn" class="btn" onclick="detectDrone()" disabled>
                🔍 开始检测
            </button>
            <button class="btn" onclick="resetForm()">
                🔄 重置
            </button>
        </div>

        <div class="error-message" id="errorMessage"></div>
        <div class="success-message" id="successMessage"></div>

        <div class="loading" id="loading">
            <div class="spinner"></div>
            <div>正在检测中，请稍候...</div>
        </div>

        <div class="results-section" id="resultsSection">
            <div class="results-header">
                <div class="results-icon">✅</div>
                <div class="results-title">检测结果</div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-value" id="totalDrones">0</div>
                    <div class="stat-label">检测到的无人机</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="processingTime">0ms</div>
                    <div class="stat-label">处理时间</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="confidence">50%</div>
                    <div class="stat-label">置信度阈值</div>
                </div>
            </div>

            <div class="detections-list" id="detectionsList">
                <!-- 检测结果将在这里显示 -->
            </div>
        </div>
        
        <div class="footer">
            2025-by<a href="https://2am.top" target="_blank">然</a>
        </div>
    </div>

    <script>
        let selectedFile = null;
        let detectedImageUrl = null;
        let isComparisonMode = false;
        const API_BASE = 'http://127.0.0.1:8000'; // 修改为你的实际端口

        function handleFileSelect(event) {
            const file = event.target.files[0];
            if (file) {
                selectedFile = file;
                
                // 显示预览
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('imagePreview');
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);

                // 启用检测按钮
                document.getElementById('detectBtn').disabled = false;
                
                // 隐藏之前的结果
                hideResults();
                hideMessages();
            }
        }

        async function detectDrone() {
            if (!selectedFile) {
                showError('请先选择一张图片');
                return;
            }

            const detectBtn = document.getElementById('detectBtn');
            const loading = document.getElementById('loading');
            
            try {
                // 显示加载状态
                detectBtn.disabled = true;
                loading.style.display = 'block';
                hideMessages();
                hideResults();

                // 准备FormData
                const formData = new FormData();
                formData.append('image', selectedFile);

                // 发送请求
                const response = await fetch(`${API_BASE}/api/detect`, {
                    method: 'POST',
                    body: formData
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const result = await response.json();

                if (result.success) {
                    showResults(result.data);
                    showSuccess('检测完成！');
                } else {
                    showError('检测失败：' + (result.error || '未知错误'));
                }

            } catch (error) {
                console.error('Detection error:', error);
                showError('网络错误或服务器无响应，请检查后端服务是否启动');
            } finally {
                detectBtn.disabled = false;
                loading.style.display = 'none';
            }
        }

        function showResults(data) {
            const resultsSection = document.getElementById('resultsSection');
            const resultsImageSection = document.getElementById('resultsImageSection');
            const totalDrones = document.getElementById('totalDrones');
            const processingTime = document.getElementById('processingTime');
            const confidence = document.getElementById('confidence');
            const detectionsList = document.getElementById('detectionsList');

            // 更新统计信息
            totalDrones.textContent = data.total_drones || 0;
            processingTime.textContent = `${((data.processing_time || 0) * 1000).toFixed(0)}ms`;
            confidence.textContent = `${((data.confidence_threshold || 0.5) * 100).toFixed(0)}%`;

            // 显示检测图像
            if (data.annotated_image_url) {
                detectedImageUrl = API_BASE + data.annotated_image_url;
                
                // 显示原图和检测结果的对比
                const originalImageDisplay = document.getElementById('originalImageDisplay');
                const detectedImageDisplay = document.getElementById('detectedImageDisplay');
                
                // 显示原图
                if (selectedFile) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        originalImageDisplay.src = e.target.result;
                    };
                    reader.readAsDataURL(selectedFile);
                }
                
                // 显示检测结果
                detectedImageDisplay.src = detectedImageUrl;
                
                resultsImageSection.style.display = 'block';
                document.getElementById('downloadBtn').style.display = 'inline-block';
            } else {
                resultsImageSection.style.display = 'none';
            }

            // 显示检测列表
            detectionsList.innerHTML = '';
            
            if (data.detected_objects && data.detected_objects.length > 0) {
                data.detected_objects.forEach((detection, index) => {
                    const item = document.createElement('div');
                    item.className = 'detection-item';
                    
                    const confidence = Math.round((detection.confidence || 0) * 100);
                    const center = detection.center || { x: 0, y: 0 };
                    const bbox = detection.bbox || { x1: 0, y1: 0, x2: 0, y2: 0 };
                    
                    item.innerHTML = `
                        <div class="detection-info">
                            <div class="detection-class">无人机 #${index + 1}</div>
                            <div class="detection-details">
                                位置: (${center.x}, ${center.y}) | 
                                面积: ${detection.area || 0}px² |
                                边界框: [${bbox.x1}, ${bbox.y1}, ${bbox.x2}, ${bbox.y2}]
                            </div>
                        </div>
                        <div class="confidence-bar">
                            <div class="confidence-fill" style="width: ${confidence}%"></div>
                        </div>
                        <div class="confidence-text">${confidence}%</div>
                    `;
                    
                    detectionsList.appendChild(item);
                });
            } else {
                detectionsList.innerHTML = '<div style="text-align: center; color: #666; padding: 20px;">未检测到无人机</div>';
            }

            resultsSection.style.display = 'block';
        }

        function hideResults() {
            document.getElementById('resultsSection').style.display = 'none';
            document.getElementById('resultsImageSection').style.display = 'none';
        }

        function showError(message) {
            const errorDiv = document.getElementById('errorMessage');
            errorDiv.textContent = message;
            errorDiv.style.display = 'block';
        }

        function showSuccess(message) {
            const successDiv = document.getElementById('successMessage');
            successDiv.textContent = message;
            successDiv.style.display = 'block';
        }

        function hideMessages() {
            document.getElementById('errorMessage').style.display = 'none';
            document.getElementById('successMessage').style.display = 'none';
        }

        function resetForm() {
            selectedFile = null;
            detectedImageUrl = null;
            document.getElementById('fileInput').value = '';
            document.getElementById('imagePreview').style.display = 'none';
            document.getElementById('detectBtn').disabled = true;
            hideResults();
            hideMessages();
        }

        function downloadDetectedImage() {
            if (detectedImageUrl) {
                const link = document.createElement('a');
                link.href = detectedImageUrl;
                link.download = 'detected_result.jpg';
                link.click();
            }
        }

        // 拖拽上传功能
        const uploadArea = document.querySelector('.upload-area');

        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.style.backgroundColor = '#f0f0ff';
        });

        uploadArea.addEventListener('dragleave', (e) => {
            e.preventDefault();
            uploadArea.style.backgroundColor = '#f8f9fa';
        });

        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.style.backgroundColor = '#f8f9fa';
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                const file = files[0];
                if (file.type.startsWith('image/')) {
                    selectedFile = file;
                    
                    // 显示预览
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const preview = document.getElementById('imagePreview');
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    };
                    reader.readAsDataURL(file);

                    document.getElementById('detectBtn').disabled = false;
                    hideResults();
                    hideMessages();
                } else {
                    showError('请选择图片文件');
                }
            }
        });

        // 页面加载时检查API健康状态
        window.addEventListener('load', async () => {
            try {
                const response = await fetch(`${API_BASE}/api/health`);
                if (response.ok) {
                    const result = await response.json();
                    if (!result.success) {
                        showError('后端服务连接失败，请确保API服务正在运行');
                    }
                } else {
                    throw new Error('Health check failed');
                }
            } catch (error) {
                console.error('Health check error:', error);
                showError('无法连接到后端服务，请确保API服务在端口8000上运行');
            }
        });
    </script>
</body>
</html>