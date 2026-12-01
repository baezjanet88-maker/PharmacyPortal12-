USE pharmacy_portal_db;

DELIMITER //

-- Process sale
CREATE PROCEDURE ProcessSale(
    IN p_prescriptionId INT,
    IN p_quantitySold INT
)
BEGIN
    DECLARE v_medicationId INT;
    DECLARE v_stock INT;
    DECLARE v_price DECIMAL(10,2);

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;

    IF p_quantitySold IS NULL OR p_quantitySold <= 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Quantity must be positive';
    END IF;

    SELECT medicationId INTO v_medicationId
    FROM Prescriptions
    WHERE prescriptionId = p_prescriptionId;

    IF v_medicationId IS NULL THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Prescription not found';
    END IF;

    SELECT quantityAvailable INTO v_stock
    FROM Inventory
    WHERE medicationId = v_medicationId
    FOR UPDATE;

    IF v_stock IS NULL OR v_stock < p_quantitySold THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Insufficient inventory';
    END IF;

    SELECT price INTO v_price
    FROM Medications
    WHERE medicationId = v_medicationId;

    INSERT INTO Sales
    (prescriptionId, saleDate, quantitySold, saleAmount)
    VALUES
    (p_prescriptionId, CURDATE(), p_quantitySold,
     p_quantitySold * v_price);

    UPDATE Inventory
    SET quantityAvailable = quantityAvailable - p_quantitySold
    WHERE medicationId = v_medicationId;

    COMMIT;
END //

-- Add or update user
CREATE PROCEDURE AddOrUpdateUser(
    IN p_userName VARCHAR(45),
    IN p_contactInfo VARCHAR(100),
    IN p_userType VARCHAR(20)
)
BEGIN
    IF p_userName IS NULL OR TRIM(p_userName) = '' THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Invalid username';
    END IF;

    IF p_userType IS NULL OR
       p_userType NOT IN ('patient', 'pharmacist') THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Invalid user type';
    END IF;

    INSERT INTO Users (userName, contactInfo, userType)
    VALUES (p_userName, p_contactInfo, p_userType)
    ON DUPLICATE KEY UPDATE
        contactInfo = p_contactInfo,
        userType = p_userType;
END //

-- Prevent negative inventory
CREATE TRIGGER PreventNegativeInventory
BEFORE UPDATE ON Inventory
FOR EACH ROW
BEGIN
    IF NEW.quantityAvailable < 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Inventory cannot be negative';
    END IF;
END //

DELIMITER ;

-- Medication inventory view
CREATE VIEW MedicationInventoryView AS
SELECT m.medicationId, m.medicationName,
       m.dosage, m.manufacturer, i.quantityAvailable
FROM Medications m
JOIN Inventory i
ON m.medicationId = i.medicationId;

-- Patient prescription summary view
CREATE VIEW PatientPrescriptionSummaryView AS
SELECT u.userName, m.medicationName,
       p.prescribedDate, p.quantity, p.refillCount
FROM Prescriptions p
JOIN Users u ON p.userId = u.userId
JOIN Medications m ON p.medicationId = m.medicationId
WHERE u.userType = 'patient';