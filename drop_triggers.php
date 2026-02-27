<?php
require_once 'classes/Database.php';

class TriggerManager extends Database {
    public function dropTriggersOnUsers() {
        $triggers = $this->query("SHOW TRIGGERS WHERE `Table` = 'users'");
        echo "<h3>Удаляем триггеры на таблицу users:</h3>";
        while ($trigger = $triggers->fetch_assoc()) {
            $triggerName = $trigger['Trigger'];
            $sql = "DROP TRIGGER IF EXISTS `" . $triggerName . "`";
            if ($this->query($sql)) {
                echo "Триггер " . $triggerName . " удален.<br>";
            } else {
                echo "Ошибка при удалении триггера " . $triggerName . ": " . $this->conn->error . "<br>";
            }
        }
        echo "<h3>Проверка триггеров после удаления:</h3>";
        $triggers = $this->query("SHOW TRIGGERS WHERE `Table` = 'users'");
        if ($triggers->num_rows === 0) {
            echo "Триггеров на таблицу users не осталось.";
        } else {
            echo "Остались триггеры:<br>";
            while ($trigger = $triggers->fetch_assoc()) {
                echo $trigger['Trigger'] . "<br>";
            }
        }
    }
}

$manager = new TriggerManager();
$manager->dropTriggersOnUsers();
?> 