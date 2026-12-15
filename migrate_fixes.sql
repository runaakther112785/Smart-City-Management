-- =====================================================

-- =====================================================
USE smart_city;


ALTER TABLE wards    ADD UNIQUE KEY uq_ward_number (ward_number);
ALTER TABLE citizens MODIFY email VARCHAR(100) NOT NULL;
ALTER TABLE citizens ADD UNIQUE KEY uq_citizen_email (email);


ALTER TABLE payments   DROP FOREIGN KEY payments_ibfk_1;
ALTER TABLE payments   ADD CONSTRAINT payments_ibfk_1   FOREIGN KEY (citizen_id) REFERENCES citizens(id) ON DELETE RESTRICT;
ALTER TABLE complaints DROP FOREIGN KEY complaints_ibfk_1;
ALTER TABLE complaints ADD CONSTRAINT complaints_ibfk_1 FOREIGN KEY (citizen_id) REFERENCES citizens(id) ON DELETE RESTRICT;

-- 3. Login brute-force protection table
CREATE TABLE IF NOT EXISTS login_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    scope VARCHAR(20) NOT NULL,
    ip VARCHAR(45) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_scope_ip_time (scope, ip, created_at)
);


DROP TRIGGER IF EXISTS addon_complaint_after_update;
DELIMITER $$
CREATE TRIGGER addon_complaint_after_update
AFTER UPDATE ON complaints
FOR EACH ROW
BEGIN
    IF NOT (OLD.status <=> NEW.status) THEN
        INSERT INTO notifications (title, message, target_role, citizen_id)
        VALUES ('Complaint Status Updated',
                CONCAT('Your Complaint #', NEW.id, ' status: ', NEW.status),
                'citizen', NEW.citizen_id);
        INSERT INTO activity_logs (actor_role, action, details)
        VALUES ('system', 'Complaint Status Changed', CONCAT('Complaint ID: ', NEW.id));
    END IF;
END$$
DELIMITER ;
