<?php
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Облачное хранилище - Приветствие</title>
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
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        .header p {
            font-size: 1.2em;
            opacity: 0.9;
        }
        .content {
            padding: 40px;
        }
        .welcome-message {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 5px;
        }
        .upload-section {
            background: #fff;
            border: 2px dashed #ddd;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            transition: border-color 0.3s ease;
        }
        .upload-section:hover {
            border-color: #667eea;
        }
        .upload-section h3 {
            color: #333;
            margin-bottom: 20px;
        }
        .file-input {
            display: none;
        }
        .file-label {
            background: #667eea;
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            cursor: pointer;
            display: inline-block;
            margin: 10px 0;
            transition: transform 0.3s ease;
        }
        .file-label:hover {
            transform: translateY(-2px);
            background: #5a6fd8;
        }
        .submit-btn {
            background: #28a745;
            color: white;
            border: none;
            padding: 12px 40px;
            border-radius: 25px;
            font-size: 1.1em;
            cursor: pointer;
            transition: transform 0.3s ease;
            margin-top: 20px;
        }
        .submit-btn:hover {
            transform: translateY(-2px);
            background: #218838;
        }
        .file-info {
            margin-top: 20px;
            color: #666;
            font-size: 0.9em;
        }
        .links {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            gap: 20px;
        }
        .links a {
            color: #667eea;
            text-decoration: none;
            padding: 10px 20px;
            border: 2px solid #667eea;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .links a:hover {
            background: #667eea;
            color: white;
        }
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>☁️ Облачное хранилище</h1>
            <p>Добро пожаловать в ваше персональное облако</p>
        </div>
        
        <div class="content">
            <?php
            session_start();
            if (isset($_SESSION['upload_message'])) {
                $message = $_SESSION['upload_message'];
                $message_type = $_SESSION['upload_message_type'];
                echo "<div class='{$message_type}-message'>{$message}</div>";
                unset($_SESSION['upload_message']);
                unset($_SESSION['upload_message_type']);
            }
            ?>
            
            <div class="welcome-message">
                <h2>🚀 Приветствуем вас в облачном приложении!</h2>
                <p>Этот сервис позволяет вам загружать, хранить и скачивать файлы в облаке. 
                   Все файлы безопасно хранятся и доступны в любое время.</p>
            </div>
            
            <div class="upload-section">
                <h3>📤 Загрузите файл в облако</h3>
                <form action="upload.php" method="post" enctype="multipart/form-data">
                    <input type="file" name="file" id="file" class="file-input" required>
                    <label for="file" class="file-label">Выберите файл</label>
                    <div class="file-info" id="file-info"></div>
                    <button type="submit" class="submit-btn">Загрузить файл</button>
                </form>
            </div>
            
            <div class="links">
                <a href="list.php">📋 Список файлов</a>
                <a href="/">🏠 Главная</a>
            </div>
        </div>
    </div>
    
    <script>
        document.getElementById('file').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name;
            const fileInfo = document.getElementById('file-info');
            if (fileName) {
                fileInfo.textContent = `Выбран файл: ${fileName}`;
            } else {
                fileInfo.textContent = '';
            }
        });
    </script>
</body>
</html>