<?php
// Включаем отображение ошибок
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Запускаем сессию
session_start();

// Функция для получения последних строк из лог-файла
function getLastLogLines($file, $lines = 50) {
    $logs = [];
    if (file_exists($file)) {
        $logs = array_slice(file($file), -$lines);
    } else {
        error_log("Debug.php - Log file not found at: " . $file);
    }
    return $logs;
}

// Пробуем разные возможные пути к лог-файлу
$possibleLogPaths = [
    __DIR__ . '/../xampp/php/logs/php_error.log',
    __DIR__ . '/../logs/php_error.log',
    'C:/xampp/php/logs/php_error.log',
    'C:/xampp/logs/php_error.log'
];

$logs = [];
$logFile = null;

foreach ($possibleLogPaths as $path) {
    if (file_exists($path)) {
        $logFile = $path;
        $logs = getLastLogLines($path);
        error_log("Debug.php - Found log file at: " . $path);
        break;
    }
}

if (!$logFile) {
    error_log("Debug.php - Could not find log file in any of the expected locations");
}

// Получаем текущие параметры URL
$currentUrl = $_SERVER['REQUEST_URI'];
$getParams = $_GET;

// Добавляем тестовую запись в лог
error_log("Debug.php - Test log entry at " . date('Y-m-d H:i:s'));
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Debug Info</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        pre {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            max-height: 500px;
            overflow-y: auto;
        }
        .log-entry {
            margin-bottom: 5px;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
        }
        .log-file-info {
            background-color: #e9ecef;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <h2>Debug Information</h2>
        
        <div class="log-file-info">
            <h4>Log File Information:</h4>
            <p>Current log file path: <?php echo $logFile ?: 'Not found'; ?></p>
            <p>Log file exists: <?php echo $logFile && file_exists($logFile) ? 'Yes' : 'No'; ?></p>
            <p>Log file readable: <?php echo $logFile && is_readable($logFile) ? 'Yes' : 'No'; ?></p>
            <p>Log file size: <?php echo $logFile ? filesize($logFile) . ' bytes' : 'N/A'; ?></p>
            <p>Last modified: <?php echo $logFile ? date('Y-m-d H:i:s', filemtime($logFile)) : 'N/A'; ?></p>
        </div>

        <div class="row mt-4">
            <div class="col-md-6">
                <h3>Current URL Parameters</h3>
                <pre><?php print_r($getParams); ?></pre>
            </div>
            
            <div class="col-md-6">
                <h3>Session Data</h3>
                <pre><?php print_r($_SESSION); ?></pre>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <h3>Recent Log Entries</h3>
                <div class="card">
                    <div class="card-body">
                        <?php if (empty($logs)): ?>
                            <div class="alert alert-warning">No log entries found. This could mean:
                                <ul>
                                    <li>The log file is not being written to</li>
                                    <li>The log file path is incorrect</li>
                                    <li>PHP error logging is disabled</li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <pre>
                            <?php foreach ($logs as $log): ?>
                            <div class="log-entry"><?php echo htmlspecialchars($log); ?></div>
                            <?php endforeach; ?>
                            </pre>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <a href="register.php" class="btn btn-primary">Test Registration</a>
                <a href="index.php" class="btn btn-secondary">Go to Index</a>
                <button onclick="location.reload()" class="btn btn-info">Refresh Logs</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 