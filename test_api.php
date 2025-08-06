<?php
echo "<h1>API测试页面</h1>";

$baseUrl = 'http://localhost:8000';

echo "<h2>测试链接：</h2>";
echo "<ul>";
echo "<li><a href='{$baseUrl}' target='_blank'>API根地址</a></li>";
echo "<li><a href='{$baseUrl}/api/health' target='_blank'>健康检查 (/api/health)</a></li>";
echo "<li><a href='{$baseUrl}/health' target='_blank'>健康检查 (/health)</a></li>";
echo "</ul>";

echo "<h2>测试结果：</h2>";

// 测试API连接
function testApi($url, $description) {
    echo "<h3>{$description}</h3>";
    echo "<strong>URL:</strong> {$url}<br>";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        echo "<span style='color: red;'>❌ 连接失败: {$error}</span><br>";
    } else {
        echo "<span style='color: " . ($httpCode == 200 ? 'green' : 'orange') . ";'>HTTP状态码: {$httpCode}</span><br>";
        echo "<strong>响应内容:</strong><br>";
        echo "<pre style='background: #f5f5f5; padding: 10px; border-radius: 5px;'>";
        echo htmlspecialchars($response);
        echo "</pre>";
    }
    echo "<hr>";
}

// 执行测试
testApi($baseUrl, "API根地址测试");
testApi($baseUrl . '/api/health', "健康检查测试 (/api/health)");
testApi($baseUrl . '/health', "健康检查测试 (/health)");

echo "<h2>如何修复前端配置：</h2>";
echo "<p>如果测试通过，请确保前端 index.php 中的 API_BASE 设置为：</p>";
echo "<code>const API_BASE = 'http://localhost:8000';</code>";

echo "<h2>CORS测试：</h2>";
echo "<button onclick='testCors()'>测试CORS</button>";
echo "<div id='corsResult'></div>";

?>

<script>
async function testCors() {
    const resultDiv = document.getElementById('corsResult');
    resultDiv.innerHTML = '测试中...';
    
    try {
        const response = await fetch('http://localhost:8000/api/health');
        const data = await response.json();
        resultDiv.innerHTML = `<span style="color: green;">✅ CORS测试成功</span><br><pre>${JSON.stringify(data, null, 2)}</pre>`;
    } catch (error) {
        resultDiv.innerHTML = `<span style="color: red;">❌ CORS测试失败: ${error.message}</span>`;
    }
}
</script>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
h1, h2, h3 { color: #333; }
pre { max-height: 200px; overflow-y: auto; }
code { background: #f0f0f0; padding: 2px 4px; border-radius: 3px; }
button { background: #007bff; color: white; border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; }
button:hover { background: #0056b3; }
</style>