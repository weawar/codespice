<?php

session_start();

if (!file_exists('storage')) {
    mkdir('storage', 0777, true);
}

if (!file_exists('storage/metadata')) {
    mkdir('storage/metadata', 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $file = $_FILES['file'];
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errorMessages = [
            UPLOAD_ERR_INI_SIZE => 'Размер файла превышает допустимый размер (upload_max_filesize)',
            UPLOAD_ERR_FORM_SIZE => 'Размер файла превышает допустимый размер (MAX_FILE_SIZE)',
            UPLOAD_ERR_PARTIAL => 'Файл был загружен только частично',
            UPLOAD_ERR_NO_FILE => 'Файл не был загружен',
            UPLOAD_ERR_NO_TMP_DIR => 'Отсутствует временная папка',
            UPLOAD_ERR_CANT_WRITE => 'Не удалось записать файл на диск',
            UPLOAD_ERR_EXTENSION => 'PHP-расширение остановило загрузку файла'
        ];
        
        $errorMessage = isset($errorMessages[$file['error']]) 
            ? $errorMessages[$file['error']] 
            : 'Неизвестная ошибка при загрузке файла';
        
        $_SESSION['upload_message'] = "Ошибка: " . $errorMessage;
        $_SESSION['upload_message_type'] = 'error';
        header('Location: index.php');
        exit;
    }
    
    $originalName = $file['name'];
    $extension = pathinfo($originalName, PATHINFO_EXTENSION);
    $fileNameWithoutExt = pathinfo($originalName, PATHINFO_FILENAME);
    
    $safeFileName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $fileNameWithoutExt);
    $safeFileName = substr($safeFileName, 0, 100); 
    
    $dateDir = date('Y/m');
    $fullDirPath = 'storage/' . $dateDir;
    
    if (!file_exists($fullDirPath)) {
        mkdir($fullDirPath, 0777, true);
    }
    
    $timestamp = time();
    $uniqueId = uniqid();
    $storedFileName = $safeFileName . '_' . $timestamp . '_' . $uniqueId . '.' . $extension;
    $filePath = $fullDirPath . '/' . $storedFileName;
    
    if (move_uploaded_file($file['tmp_name'], $filePath)) {
        $metadata = [
            'original_name' => $originalName,
            'stored_name' => $storedFileName,
            'size' => $file['size'],
            'formatted_size' => formatFileSize($file['size']),
            'type' => $file['type'],
            'upload_date' => date('Y-m-d H:i:s'),
            'upload_timestamp' => time(),
            'path' => $filePath,
            'date_dir' => $dateDir
        ];
        
        $metadataFile = 'storage/metadata/' . $storedFileName . '.json';
        file_put_contents($metadataFile, json_encode($metadata, JSON_PRETTY_PRINT));
        
        $_SESSION['upload_message'] = "✅ Файл успешно загружен!<br>
                                      Имя: " . htmlspecialchars($originalName) . "<br>
                                      Размер: " . formatFileSize($file['size']) . "<br>
                                      Путь: " . htmlspecialchars($dateDir . '/' . $storedFileName);
        $_SESSION['upload_message_type'] = 'success';
    } else {
        $_SESSION['upload_message'] = "❌ Ошибка при сохранении файла";
        $_SESSION['upload_message_type'] = 'error';
    }
} else {
    $_SESSION['upload_message'] = "❌ Файл не был отправлен";
    $_SESSION['upload_message_type'] = 'error';
}

function formatFileSize($bytes) {
    if ($bytes === 0) return '0 Б';
    
    $k = 1024;
    $sizes = ['Б', 'КБ', 'МБ', 'ГБ', 'ТБ'];
    $i = floor(log($bytes) / log($k));
    
    return round($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
}

header('Location: index.php');
exit;
?>