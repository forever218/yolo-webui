<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// 处理预检请求
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

class DroneDetectionAPI {
    private $uploadDir = './uploads/';
    private $resultDir = './results/';
    private $outputDir = './output/';
    private $pythonScript = 'detect_drone.py';
    private $modelPath = 'best.pt'; // YOLO模型路径
    
    public function __construct() {
        // 创建必要的目录
        if (!file_exists($this->uploadDir)) {
            mkdir($this->uploadDir, 0777, true);
        }
        if (!file_exists($this->resultDir)) {
            mkdir($this->resultDir, 0777, true);
        }
        if (!file_exists($this->outputDir)) {
            mkdir($this->outputDir, 0777, true);
        }
    }
    
    public function handleRequest() {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // 移除开头的斜杠并分割路径
        $pathParts = explode('/', trim($path, '/'));
        
        // 如果直接访问根路径，显示API信息
        if (empty($pathParts[0])) {
            return $this->apiInfo();
        }
        
        // 检查是否是API路径
        if ($pathParts[0] === 'api' && isset($pathParts[1])) {
            $endpoint = $pathParts[1];
            
            switch($endpoint) {
                case 'detect':
                    if ($method === 'POST') {
                        return $this->detectDrone();
                    }
                    break;
                case 'health':
                    if ($method === 'GET') {
                        return $this->healthCheck();
                    }
                    break;
                case 'image':
                    if ($method === 'GET' && isset($_GET['file'])) {
                        return $this->serveImage($_GET['file']);
                    }
                    break;
                default:
                    return $this->errorResponse('Invalid API endpoint: ' . $endpoint, 404);
            }
        } else {
            // 处理直接访问detect或health的情况
            switch($pathParts[0]) {
                case 'detect':
                    if ($method === 'POST') {
                        return $this->detectDrone();
                    }
                    break;
                case 'health':
                    if ($method === 'GET') {
                        return $this->healthCheck();
                    }
                    break;
                default:
                    return $this->apiInfo();
            }
        }
        
        return $this->errorResponse('Method not allowed', 405);
    }
    
    private function detectDrone() {
        try {
            // 检查是否有文件上传
            if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                return $this->errorResponse('No image uploaded or upload error');
            }
            
            $uploadedFile = $_FILES['image'];
            
            // 验证文件类型
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
            if (!in_array($uploadedFile['type'], $allowedTypes)) {
                return $this->errorResponse('Invalid file type. Only JPG, JPEG, PNG allowed');
            }
            
            // 生成唯一文件名
            $fileExtension = pathinfo($uploadedFile['name'], PATHINFO_EXTENSION);
            $fileName = uniqid('drone_', true) . '.' . $fileExtension;
            $filePath = $this->uploadDir . $fileName;
            
            // 移动上传的文件
            if (!move_uploaded_file($uploadedFile['tmp_name'], $filePath)) {
                return $this->errorResponse('Failed to save uploaded file');
            }
            
            // 调用Python检测脚本
            $result = $this->runDetection($filePath);
            
            // 清理上传的文件
            unlink($filePath);
            
            return $this->successResponse($result);
            
        } catch (Exception $e) {
            return $this->errorResponse('Detection failed: ' . $e->getMessage());
        }
    }
    
    private function runDetection($imagePath) {
        // 构建Python命令
        $outputFile = $this->resultDir . uniqid('result_', true) . '.json';
        $outputImage = $this->outputDir . uniqid('detected_', true) . '.jpg';
        
        $command = sprintf(
            'python %s --source "%s" --weights "%s" --output "%s" --output-image "%s" 2>&1',
            escapeshellarg($this->pythonScript),
            escapeshellarg($imagePath),
            escapeshellarg($this->modelPath),
            escapeshellarg($outputFile),
            escapeshellarg($outputImage)
        );
        
        // 执行命令
        $output = [];
        $returnCode = 0;
        exec($command, $output, $returnCode);
        
        if ($returnCode !== 0) {
            throw new Exception('Python script execution failed: ' . implode('\n', $output));
        }
        
        // 读取结果文件
        if (file_exists($outputFile)) {
            $result = json_decode(file_get_contents($outputFile), true);
            
            // 添加图像URL信息
            if (file_exists($outputImage)) {
                $imageFileName = basename($outputImage);
                $result['annotated_image_url'] = '/api/image?file=' . urlencode($imageFileName);
                $result['annotated_image_file'] = $imageFileName;
            }
            
            unlink($outputFile); // 清理结果文件
            return $result;
        }
        
        // 如果没有结果文件，返回默认结果
        return [
            'detected_objects' => [],
            'total_drones' => 0,
            'confidence_threshold' => 0.5,
            'processing_time' => 0,
            'annotated_image_url' => null
        ];
    }
    
    private function apiInfo() {
        $info = [
            'name' => 'Drone Detection API',
            'version' => '1.0.0',
            'status' => 'running',
            'endpoints' => [
                'GET /api/health' => 'API健康检查',
                'GET /health' => 'API健康检查（简化路径）',
                'POST /api/detect' => '无人机检测',
                'POST /detect' => '无人机检测（简化路径）'
            ],
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        return $this->successResponse($info);
    }
    
    private function serveImage($fileName) {
        // 安全检查：只允许特定目录和扩展名
        $allowedExtensions = ['jpg', 'jpeg', 'png'];
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        if (!in_array($extension, $allowedExtensions)) {
            http_response_code(400);
            exit('Invalid file type');
        }
        
        // 防止目录遍历攻击
        $fileName = basename($fileName);
        $filePath = $this->outputDir . $fileName;
        
        if (!file_exists($filePath)) {
            http_response_code(404);
            exit('Image not found');
        }
        
        // 设置适当的Content-Type
        $mimeTypes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png'
        ];
        
        header('Content-Type: ' . $mimeTypes[$extension]);
        header('Content-Length: ' . filesize($filePath));
        header('Cache-Control: public, max-age=3600'); // 缓存1小时
        
        readfile($filePath);
        exit;
    }
    
    private function healthCheck() {
        $status = [
            'status' => 'healthy',
            'timestamp' => date('Y-m-d H:i:s'),
            'model_exists' => file_exists($this->modelPath),
            'python_script_exists' => file_exists($this->pythonScript),
            'upload_dir_writable' => is_writable($this->uploadDir),
            'result_dir_writable' => is_writable($this->resultDir),
            'output_dir_writable' => is_writable($this->outputDir)
        ];
        
        return $this->successResponse($status);
    }
    
    private function successResponse($data) {
        http_response_code(200);
        return json_encode([
            'success' => true,
            'data' => $data,
            'timestamp' => date('Y-m-d H:i:s')
        ]);
    }
    
    private function errorResponse($message, $code = 400) {
        http_response_code($code);
        return json_encode([
            'success' => false,
            'error' => $message,
            'timestamp' => date('Y-m-d H:i:s')
        ]);
    }
}

// 启动API
$api = new DroneDetectionAPI();
echo $api->handleRequest();
?>