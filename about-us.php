<?php
require_once 'auth.php';
?>
<!doctype html>
<html lang="ru">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Boardify | О нас</title>
    <link rel="icon" 
      type="image/png" 
      href="source/img/icon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="source/style/style.css">
    <link rel="stylesheet" href="source/style/main.css">
    <link rel="stylesheet" href="source/style/footer.css">
  </head>
  <body>
    <!-- Начало шапки -->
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
      <div class="row">
        <div class="col-md-8 offset-md-2">
          <h1 class="text-center mb-4">О нас</h1>
          
          <div class="card mb-4">
            <div class="card-body">
              <p class="lead">Boardify - ваш идеальный помощник в мире настольных игр!</p>
              
              <p>Мы создали платформу, которая поможет вам найти идеальную настольную игру для любого случая. Наш сайт предлагает удобный интерфейс и умную систему рекомендаций, которая учитывает ваши предпочтения и интересы.</p>
              
              <p>Наша миссия - сделать мир настольных игр более доступным и понятным для каждого. Мы стремимся помочь вам найти именно ту игру, которая принесет радость и удовольствие вам и вашим близким.</p>
              
              <div class="row mt-4">
  <div class="col-md-8 offset-md-2 text-center">  <!-- Центрируем колонку -->
    <img src="source/img/about1.jpg" alt="Фотография 1" 
         class="img-fluid rounded mb-3 mx-auto d-block" 
         style="max-height: 380px; width: auto;">  <!-- Увеличиваем изображение -->
  </div>
</div>
            </div>
          </div>
        </div>
      </div>
    </div>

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

        <div class="d-flex flex-column flex-sm-row justify-content-between py-4 my-4 border-top">
          <p>© 2025 Company, Inc. All rights reserved.</p>
        </div>
      </footer>
    </div>
    </footer>
    <!--FOOTER END-->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  </body>
</html> 