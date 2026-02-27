<?php
require_once 'classes/Database.php';

class TriggerManager extends Database {
    public function createLoginTrigger() {
        // Удаляем старый триггер, если он есть
        $this->query("DROP TRIGGER IF EXISTS convert_login_to_lowercase");
        
        // Создаём новый триггер: если в NEW.user_name есть хотя бы одна буква в верхнем регистре, меняем весь логин на нижний регистр и выводим сообщение.
        $trigger_sql = "
CREATE TRIGGER convert_login_to_lowercase
BEFORE INSERT ON users
FOR EACH ROW
BEGIN
    IF (NEW.user_name REGEXP '[A-Z]') THEN
        SET NEW.user_name = LOWER(NEW.user_name);
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = CONCAT('Логин изменён на нижний регистр: ', NEW.user_name);
    END IF;
END;";
        if ($this->query($trigger_sql)) {
            echo "<p style='color: green;'>Триггер convert_login_to_lowercase успешно создан.</p>";
        } else {
            echo "<p style='color: red;'>Ошибка при создании триггера: " . $this->conn->error . "</p>";
        }
        
        // Проверяем, что триггер создан
        $triggers = $this->query("SHOW TRIGGERS WHERE `Table` = 'users'");
        echo "<h3>Триггеры на таблицу users:</h3>";
        if ($triggers->num_rows === 0) {
            echo "<p>Триггеров на таблицу users не осталось.</p>";
        } else {
            echo "<p>Остались триггеры:</p><ul>";
            while ($trigger = $triggers->fetch_assoc()) {
                echo "<li>Триггер: " . $trigger['Trigger'] . "</li>";
            }
            echo "</ul>";
        }
    }
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Создание триггера для логина</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #333; }
        p, ul { margin: 10px 0; }
        ul { list-style-type: none; padding: 0; }
        li { margin: 5px 0; }
    </style>
</head>
<body>
    <h1>Создание триггера для логина</h1>
    <?php
    $manager = new TriggerManager();
    $manager->createLoginTrigger();
    ?>
</body>
</html> 