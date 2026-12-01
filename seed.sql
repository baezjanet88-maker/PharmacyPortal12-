USE pharmacy_portal_db;

INSERT INTO Users (userName, contactInfo, userType)
VALUES
('patient1', 'patient1@example.com', 'patient'),
('patient2', 'patient2@example.com', 'patient'),
('pharmacist1', 'pharmacist1@example.com', 'pharmacist');

INSERT INTO Medications (medicationName, dosage, manufacturer, price)
VALUES
('Ibuprofen', '200 mg', 'Demo Pharma', 2.00),
('Amoxicillin', '500 mg', 'Demo Labs', 3.00),
('Cetirizine', '10 mg', 'Demo Health', 1.50);

INSERT INTO Prescriptions
(userId, medicationId, prescribedDate, dosageInstructions, quantity, refillCount)
VALUES
(1, 1, '2026-11-28', 'Take as directed', 20, 1),
(2, 2, '2026-11-29', 'Take as directed', 15, 0),
(1, 3, '2026-11-30', 'Take as directed', 10, 2);

INSERT INTO Inventory (medicationId, quantityAvailable)
VALUES
(1, 100),
(2, 50),
(3, 8);

INSERT INTO Sales (prescriptionId, saleDate, quantitySold, saleAmount)
VALUES
(1, '2026-11-28', 5, 10.00),
(2, '2026-11-29', 5, 15.00),
(3, '2026-11-30', 2, 3.00);