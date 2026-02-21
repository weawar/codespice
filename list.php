<?php

header('Content-Type: application/json');

function scanDirectory($dir, $baseDir = '') {
    $files = [];
    $items = scandir($dir);
    
    foreach ($items as $item) {
        if ($item === '.' || $item === '..' || $item === 'metadata') {
            continue;
        }
        
        $path = $dir . '/' . $item;
        $relativePath = $baseDir ? $baseDir . '/' . $item : $item;
        
        if (is_dir($path)) {
            $subFiles = scanDirectory($path, $relativePath);
            $files = array_merge($files, $subFiles);
        } else {
            $stat = stat($path);
            $extension = pathinfo($item, PATHINFO_EXTENSION);
            
            $metadataFile = 'storage/metadata/' . $item . '.json';
            $metadata = [];
            
            if (file_exists($metadataFile)) {
                $metadata = json_decode(file_get_contents($metadataFile), true);
            }
            
            $files[] = [
                'name' => $item,
                'original_name' => $metadata['original_name'] ?? $item,
                'path' => $relativePath,
                'size' => $stat['size'],
                'formatted_size' => formatFileSize($stat['size']),
                'extension' => $extension,
                'created' => date('Y-m-d H:i:s', $stat['ctime']),
                'modified' => date('Y-m-d H:i:s', $stat['mtime']),
                'upload_date' => $metadata['upload_date'] ?? date('Y-m-d H:i:s', $stat['ctime']),
                'type' => $metadata['type'] ?? mime_content_type($path),
                'download_url' => '/files/' . urlencode($item),
                'metadata' => $metadata
            ];
        }
    }
    
    return $files;
}

function formatFileSize($bytes) {
    if ($bytes === 0) return '0 Б';
    
    $k = 1024;
    $sizes = ['Б', 'КБ', 'МБ', 'ГБ', 'ТБ'];
    $i = floor(log($bytes) / log($k));
    
    return round($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
}

if (!file_exists('storage')) {
    mkdir('storage', 0777, true);
}

$files = scanDirectory('storage');

usort($files, function($a, $b) {
    return strtotime($b['upload_date']) - strtotime($a['upload_date']);
});

$response = [
    'success' => true,
    'total_files' => count($files),
    'total_size' => formatFileSize(array_sum(array_column($files, 'size'))),
    'files' => $files,
    'server_time' => date('Y-m-d H:i:s'),
    'storage_path' => '/storage'
];

if (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') === false) {
    ?>
    <!DOCTYPE html>
    <html lang="ru">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Список файлов - Облачное хранилище</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                padding: 20px;
            }
            .container {
                max-width: 1200px;
                margin: 0 auto;
                background: white;
                border-radius: 10px;
                box-shadow: 0 15px 35px rgba(0,0,0,0.2);
                overflow: hidden;
            }
            .header {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 30px;
                text-align: center;
            }
            .header h1 {
                font-size: 2.5em;
                margin-bottom: 10px;
            }
            .content {
                padding: 30px;
            }
            .stats {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 20px;
                margin-bottom: 30px;
            }
            .stat-card {
                background: #f8f9fa;
                padding: 20px;
                border-radius: 10px;
                text-align: center;
                border-left: 4px solid #667eea;
            }
            .stat-card h3 {
                color: #666;
                font-size: 0.9em;
                margin-bottom: 10px;
            }
            .stat-card p {
                color: #333;
                font-size: 1.5em;
                font-weight: bold;
            }
            .files-table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
            }
            .files-table th {
                background: #667eea;
                color: white;
                padding: 12px;
                text-align: left;
                font-weight: 500;
            }
            .files-table td {
                padding: 12px;
                border-bottom: 1px solid #eee;
            }
            .files-table tr:hover {
                background: #f8f9fa;
            }
            .file-icon {
                font-size: 1.5em;
                margin-right: 10px;
            }
            .file-name {
                font-weight: 500;
                color: #333;
            }
            .file-meta {
                font-size: 0.85em;
                color: #666;
            }
            .download-btn {
                background: #28a745;
                color: white;
                padding: 6px 15px;
                border-radius: 20px;
                text-decoration: none;
                font-size: 0.9em;
                display: inline-block;
                transition: transform 0.2s;
            }
            .download-btn:hover {
                transform: translateY(-2px);
                background: #218838;
            }
            .empty-state {
                text-align: center;
                padding: 60px;
                color: #666;
            }
            .empty-state h3 {
                font-size: 1.5em;
                margin-bottom: 20px;
            }
            .back-link {
                display: inline-block;
                margin-top: 20px;
                color: #667eea;
                text-decoration: none;
                padding: 10px 20px;
                border: 2px solid #667eea;
                border-radius: 25px;
                transition: all 0.3s;
            }
            .back-link:hover {
                background: #667eea;
                color: white;
            }
            .json-link {
                display: inline-block;
                margin-left: 20px;
                color: #ffc107;
                text-decoration: none;
                padding: 10px 20px;
                border: 2px solid #ffc107;
                border-radius: 25px;
                transition: all 0.3s;
            }
            .json-link:hover {
                background: #ffc107;
                color: #333;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>📋 Список файлов</h1>
                <p>Все загруженные файлы с метаданными</p>
            </div>
            
            <div class="content">
                <div class="stats">
                    <div class="stat-card">
                        <h3>Всего файлов</h3>
                        <p><?php echo $response['total_files']; ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>Общий размер</h3>
                        <p><?php echo $response['total_size']; ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>Последнее обновление</h3>
                        <p><?php echo date('H:i:s'); ?></p>
                    </div>
                </div>
                
                <?php if (empty($files)): ?>
                    <div class="empty-state">
                        <h3>📭 Пока нет загруженных файлов</h3>
                        <p>Загрузите свой первый файл на главной странице</p>
                        <a href="index.php" class="back-link">← На главную</a>
                        <a href="list.php?format=json" class="json-link">📄 JSON формат</a>
                    </div>
                <?php else: ?>
                    <table class="files-table">
                        <thead>
                            <tr>
                                <th>Файл</th>
                                <th>Размер</th>
                                <th>Дата загрузки</th>
                                <th>Тип</th>
                                <th>Действие</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($files as $file): ?>
                                <tr>
                                    <td>
                                        <span class="file-icon">
                                            <?php
                                            $icons = [
                                                'pdf' => '📄',
                                                'jpg' => '🖼️',
                                                'jpeg' => '🖼️',
                                                'png' => '🖼️',
                                                'gif' => '🖼️',
                                                'txt' => '📝',
                                                'doc' => '📘',
                                                'docx' => '📘',
                                                'xls' => '📊',
                                                'xlsx' => '📊',
                                                'zip' => '🗜️',
                                                'rar' => '🗜️',
                                                'mp3' => '🎵',
                                                'mp4' => '🎬'
                                            ];
                                            echo $icons[strtolower($file['extension'])] ?? '📎';
                                            ?>
                                        </span>
                                        <span class="file-name"><?php echo htmlspecialchars($file['original_name']); ?></span>
                                        <div class="file-meta">Путь: <?php echo htmlspecialchars($file['path']); ?></div>
                                    </td>
                                    <td><?php echo $file['formatted_size']; ?></td>
                                    <td><?php echo $file['upload_date']; ?></td>
                                    <td><?php echo strtoupper($file['extension']); ?></td>
                                    <td>
                                        <a href="<?php echo $file['download_url']; ?>" class="download-btn" download>Скачать</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <div style="margin-top: 30px; text-align: center;">
                        <a href="index.php" class="back-link">← На главную</a>
                        <a href="list.php?format=json" class="json-link" target="_blank">📄 Показать JSON</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>