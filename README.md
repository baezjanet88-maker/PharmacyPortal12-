# PharmacyPortal 2.0

CIS 344 – Fall 2026  
Janet Baez

## Project Description

PharmacyPortal 2.0 is a PHP and MySQL database application that helps manages pharmacy users, medications, prescriptions, inventory as well as sales.

## Software Used

- XAMPP 
- PHP 
- MariaDB
- Apache 
- Visual Studio Code
- phpMyAdmin

## Setup Instructions

1. Install XAMPP.
2. Start Apache and MySQL.
3. Place the PharmacyPortal2 folder inside the XAMPP htdocs folder.
4. Open phpMyAdmin.
5. Import schema.sql.
6. Import seed.sql.
7. Import database_objects.sql.
8. Open http://127.0.0.1/PharmacyPortal2/ in a web browser.

## Database Configuration

- Host: localhost
- Database: pharmacy_portal_db
- MySQL port: 3306
- Apache port: 80

## Application Features

- Add users
- Add prescriptions
- View prescriptions
- View medication inventory
- View patient prescription history
- Search low-stock medications
- Process sales

## Database Objects

- ProcessSale stored procedure
- AddOrUpdateUser stored procedure
- MedicationInventoryView
- PatientPrescriptionSummaryView
- PreventNegativeInventory trigger

The ProcessSale procedure uses a transaction to record sales and update inventory. If there is insufficient inventory, the transaction is rolled back.

The sale amount is calculated by multiplying the quantity sold by the medication's unit price.

