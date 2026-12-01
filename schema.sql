CREATE DATABASE IF NOT EXISTS pharmacy_portal_db;
USE pharmacy_portal_db;

CREATE TABLE Users (
    userId INT AUTO_INCREMENT PRIMARY KEY,
    userName VARCHAR(45) NOT NULL UNIQUE,
    contactInfo VARCHAR(100),
    userType ENUM('patient', 'pharmacist') NOT NULL
);

CREATE TABLE Medications (
    medicationId INT AUTO_INCREMENT PRIMARY KEY,
    medicationName VARCHAR(100) NOT NULL,
    dosage VARCHAR(50) NOT NULL,
    manufacturer VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL CHECK (price >= 0)
);

CREATE TABLE Prescriptions (
    prescriptionId INT AUTO_INCREMENT PRIMARY KEY,
    userId INT NOT NULL,
    medicationId INT NOT NULL,
    prescribedDate DATE NOT NULL,
    dosageInstructions VARCHAR(200),
    quantity INT NOT NULL CHECK (quantity > 0),
    refillCount INT NOT NULL DEFAULT 0,
    FOREIGN KEY (userId) REFERENCES Users(userId),
    FOREIGN KEY (medicationId) REFERENCES Medications(medicationId)
);

CREATE TABLE Inventory (
    inventoryId INT AUTO_INCREMENT PRIMARY KEY,
    medicationId INT NOT NULL UNIQUE,
    quantityAvailable INT NOT NULL CHECK (quantityAvailable >= 0),
    lastUpdated TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (medicationId) REFERENCES Medications(medicationId)
);

CREATE TABLE Sales (
    saleId INT AUTO_INCREMENT PRIMARY KEY,
    prescriptionId INT NOT NULL,
    saleDate DATE NOT NULL,
    quantitySold INT NOT NULL CHECK (quantitySold > 0),
    saleAmount DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (prescriptionId) REFERENCES Prescriptions(prescriptionId)
);