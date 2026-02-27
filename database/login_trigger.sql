-- Сначала удалим существующие триггеры если есть
DROP TRIGGER IF EXISTS after_login_update;
DROP TRIGGER IF EXISTS before_login_insert;

-- Триггер для UPDATE
DELIMITER //
CREATE TRIGGER after_login_update 
BEFORE UPDATE ON users
FOR EACH ROW
BEGIN
    IF OLD.user_name != NEW.user_name THEN
        SET NEW.user_name = LOWER(NEW.user_name);
        INSERT INTO logs (action, details, user_id, created_at)
        VALUES ('LOGIN_CHANGE', CONCAT('Логин изменен с ', OLD.user_name, ' на ', NEW.user_name), NEW.id, NOW());
    END IF;
END//

-- Триггер для INSERT
CREATE TRIGGER before_login_insert
BEFORE INSERT ON users
FOR EACH ROW
BEGIN
    SET @original_name = NEW.user_name;
    SET NEW.user_name = LOWER(NEW.user_name);
    IF @original_name != NEW.user_name THEN
        INSERT INTO logs (action, details, user_id, created_at)
        VALUES ('LOGIN_CHANGE', CONCAT('При регистрации логин изменен с ', @original_name, ' на ', NEW.user_name), NEW.id, NOW());
    END IF;
END//
DELIMITER ; 