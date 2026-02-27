<?php
require_once 'classes/User.php';
require_once 'auth.php';
require_once 'database/db_connection.php';

error_log("Register.php - Session ID: " . session_id());
error_log("Register.php - Session before: " . print_r($_SESSION, true));

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';
$debug = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    error_log("Register.php - Registration attempt for username: " . $username);
    $debug[] = "Начало регистрации. Логин: " . $username;
    
    if (empty($username) || empty($password) || empty($confirm_password)) {
        $error = 'Пожалуйста, заполните все поля';
        $debug[] = "Ошибка: пустые поля";
    } elseif ($password !== $confirm_password) {
        $error = 'Пароли не совпадают';
        $debug[] = "Ошибка: пароли не совпадают";
    } else {
        $user = new User();
        $debug[] = "Создан объект User";
        
        if ($user->getUserByLogin($username)) {
            $error = 'Пользователь с таким логином уже существует';
            $debug[] = "Ошибка: пользователь уже существует";
        } else {
            $debug[] = "Пытаемся создать пользователя";
            if ($user->createUser($username, $password)) {
                $debug[] = "createUser() вернул true";
                $userData = $user->getUserByLogin(strtolower($username));
                $debug[] = "getUserByLogin() результат: " . ($userData ? "найден" : "не найден");
                if ($userData) {
                    $debug[] = "ID пользователя: " . $userData['id'];
                    // Проверяем логи на изменение логина
                    try {
                        $stmt = $pdo->prepare("SELECT details FROM logs WHERE user_id = ? AND action = 'USER_CREATE' ORDER BY created_at DESC LIMIT 1");
                        $stmt->execute([$userData['id']]);
                        $log = $stmt->fetch(PDO::FETCH_ASSOC);
                        
                        error_log("Register.php - SQL query executed for user_id: " . $userData['id']);
                        error_log("Register.php - Raw log data: " . print_r($log, true));
                        
                        if ($log) {
                            $_SESSION['login_change_message'] = $log['details'];
                            error_log("Register.php - Log message from trigger: " . $_SESSION['login_change_message']);
                        } else {
                            $_SESSION['login_change_message'] = "Логин успешно изменен на " . strtolower($username);
                            error_log("Register.php - No trigger message found, using default");
                        }
                        
                        loginWithUserData($userData);
                        
                        // Редирект с сообщением
                        $redirectUrl = 'index.php?message=' . urlencode($_SESSION['login_change_message']);
                        error_log("Register.php - Redirect URL with message: " . $redirectUrl);
                        header('Location: ' . $redirectUrl);
                        exit;
                    } catch (PDOException $e) {
                        error_log("Register.php - Database error: " . $e->getMessage());
                        $error = 'Ошибка базы данных';
                    }
                } else {
                    $error = 'Пользователь не найден после создания. ' . $user->getLastError();
                }
            } else {
                $error = 'Ошибка при создании пользователя: ' . $user->getLastError();
                $debug[] = "Ошибка createUser(): " . $user->getLastError();
            }
        }
    }
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Boardify | Регистрация</title>
    <link rel="icon" 
      type="image/png" 
      href="source/img/icon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="source/style/style.css">
    <link rel="stylesheet" href="source/style/main.css">
    <link rel="stylesheet" href="source/style/footer.css">
    <style>
        .btn-purple {
            background-color: #6b56b1;
            color: #ffffff; 
            transition: background-color 0.3s;
        }

        .btn-purple:hover {
            background-color: #721fd7; 
        }

        .btn-purple:active {
            background-color: #731bdd; 
        }
    </style>
</head>
<body class="text-center" style="background-color: #9e9eba;">
    <!-- Шапка -->
    <header class="p-3 fixed-top">
        <div class="container">
          <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
            <a href="index.php" class="d-flex align-items-center mb-2 mb-lg-0 text-white text-decoration-none">
              <img src="source/img/icon.png" width="40" height="40" role="img" aria-label="Boardify" ><use xlink:href="#bootstrap"/></img>
            </a>
    
            <ul class="nav col-12 col-lg-auto me-lg-auto mb-2 justify-content-center mb-md-0">
              <li><a href="index.php" class="nav-link">Главная</a></li>
              <li><a href="games.php" class="nav-link">Список настолок</a></li>
              <li><a href="recommendations.php" class="nav-link">Подбор игры</a></li>
              <li><a href="about-us.php" class="nav-link">О нас</a></li>
            </ul>
    
            <div class="text-end">
                <?php if (isLoggedIn()): ?>
                    <a href="cart.php" class="me-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#000" class="bi bi-cart" viewBox="0 0 16 16">
                            <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M3.102 4l1.313 7h8.17l1.313-7H3.102zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
                        </svg></a>
                    <a href="profile.php" class="btn btn-outline-light me-2">Профиль</a>
                    <a href="logout.php" class="btn btn-warning">Выход</a>
                <?php else: ?>
                    <a href="register.php" class="btn btn-outline-light me-2">Регистрация</a>
                    <a href="login.php" class="btn btn-warning">Вход</a>
                <?php endif; ?>
            </div>
          </div>
        </div>
    </header>
    <!-- Конец шапки -->

    <div class="container mt-5 pt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h2 class="card-title text-center mb-4">Регистрация</h2>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <form method="POST" action="register.php">
                            <div class="mb-3">
                                <label for="username" class="form-label">Логин</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Пароль</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Подтвердите пароль</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
                            </div>
                        </form>
                        
                        <div class="text-center mt-3">
                            <p>Уже есть аккаунт? <a href="login.php">Войти</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Модальное окно для уведомления об изменении логина -->
    <?php if (isset($_SESSION['login_change_message'])): ?>
    <div class="modal fade" id="loginChangeModal" tabindex="-1" aria-labelledby="loginChangeModalLabel" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginChangeModalLabel">Уведомление</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php echo htmlspecialchars($_SESSION['login_change_message']); ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" onclick="window.location.href='index.php'">OK</button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!--FOOTER BEGIN-->
    <footer>
        <div class="container">
            <footer class="py-5">
                <div class="row">
                    <div class="col-6 col-md-2 mb-3">
                        <h5>Навигация</h5>
                        <ul class="nav flex-column">
                            <li class="nav-item mb-2"><a href="index.php" class="nav-link p-0 text-body-secondary">Главная</a></li>
                            <li class="nav-item mb-2"><a href="games.php" class="nav-link p-0 text-body-secondary">Список настолок</a></li>
                            <li class="nav-item mb-2"><a href="recommendations.php" class="nav-link p-0 text-body-secondary">Подбор игры</a></li>
                            <li class="nav-item mb-2"><a href="about-us.php" class="nav-link p-0 text-body-secondary">О нас</a></li>
                        </ul>
                    </div>
                </div>
                <div class="d-flex flex-column flex-sm-row justify-content-between py-4 my-4 border-top">
                    <p>© 2025 Company, Inc. All rights reserved.</p>
                </div>
            </footer>
        </div>
    </footer>
    <!--FOOTER END-->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <?php if (!empty($debug)): ?>
    <div class="container mt-3">
        <div class="alert alert-info">
            <h4>Отладочная информация:</h4>
            <pre><?php print_r($debug); ?></pre>
        </div>
    </div>
    <?php endif; ?>
</body>
</html> 