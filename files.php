<?php

$requestUri = $_SERVER['REQUEST_URI'];
$fileName = basename(parse_url($requestUri, PHP_URL_PATH));

function findFile($fileName) {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator('storage', RecursiveDirectoryIterator::SKIP_DOTS)
    );
    
    foreach ($iterator as $file) {
        if ($file->getFilename() === $fileName) {
            return $file->getPathname();
        }
    }
    
    return null;
}

$filePath = findFile($fileName);

if ($filePath && file_exists($filePath)) {
    $metadataFile = 'storage/metadata/' . $fileName . '.json';
    $originalName = $fileName;
    
    if (file_exists($metadataFile)) {
        $metadata = json_decode(file_get_contents($metadataFile), true);
        $originalName = $metadata['original_name'] ?? $fileName;
    }
    
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $originalName . '"');
    header('Content-Length: ' . filesize($filePath));
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    
    readfile($filePath);
    exit;
} else {
    header('HTTP/1.0 404 Not Found');
    ?>
    <!DOCTYPE html>
    <html lang="ru">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Файл не найден</title>
        <style>
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0;
            }
            .error-container {
                background: white;
                padding: 40px;
                border-radius: 10px;
                text-align: center;
                box-shadow: 0 15px 35px rgba(0,0,0,0.2);
                max-width: 500px;
            }
            h1 {
                color: #dc3545;
                font-size: 3em;
                margin-bottom: 20px;
            }
            p {
                color: #666;
                margin-bottom: 30px;
                line-height: 1.6;
            }
            a {
                display: inline-block;
                background: #667eea;
                color: white;
                text-decoration: none;
                padding: 12px 30px;
                border-radius: 25px;
                transition: transform 0.3s;
            }
            a:hover {
                transform: translateY(-2px);
                background: #5a6fd8;
            }
        </style>
    </head>
    <body>
        <div class="error-container">
            <h1>404</h1>
            <h2>Файл не найден</h2>
            <p>Запрошенный файл "<?php echo htmlspecialchars($fileName); ?>" не существует или был удален.</p>
            <a href="index.php">Вернуться на главную</a>
        </div>
    </body>
    </html>
    <?php
    exit;
}
?>