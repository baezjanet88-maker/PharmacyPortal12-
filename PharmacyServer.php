<?php

require_once __DIR__ . '/PharmacyDatabase.php';

class PharmacyPortal
{
    private PharmacyDatabase $db;

    public function __construct()
    {
        $this->db = new PharmacyDatabase();
    }

    public function handleRequest(): void
    {
        $action = $_GET['action'] ?? 'home';

        try {
            switch ($action) {
                case 'addPrescription':
                    $this->addPrescription();
                    break;
                case 'viewPrescription':
                    $this->viewPrescriptions();
                    break;
                case 'viewInventory':
                    $this->viewInventory();
                    break;
                case 'addUser':
                    $this->addUser();
                    break;
                case 'patientHistory':
                    $this->patientHistory();
                    break;
                case 'lowStock':
                    $this->lowStock();
                    break;
                case 'processSale':
                    $this->processSale();
                    break;
                default:
                    $this->home();
            }
        } catch (InvalidArgumentException $error) {
            http_response_code(400);
            echo htmlspecialchars($error->getMessage(), ENT_QUOTES, 'UTF-8');
            echo '<p><a href="index.php">Return Home</a></p>';
        } catch (Throwable $error) {
            http_response_code(500);
            error_log($error->getMessage());
            echo 'Unable to complete the request.';
            echo '<p><a href="index.php">Return Home</a></p>';
        }
    }

    private function home(): void
    {
        include __DIR__ . '/templates/home.php';
    }

    private function viewPrescriptions(): void
    {
        $prescriptions = $this->db->getAllPrescriptions();
        include __DIR__ . '/templates/viewPrescription.php';
    }

    private function addPrescription(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            include __DIR__ . '/templates/addPrescription.php';
            return;
        }

        $patientUserName = trim($_POST['patient_username'] ?? '');
        $medicationId = filter_var(
            $_POST['medication_id'] ?? '', FILTER_VALIDATE_INT
        );
        $quantity = filter_var(
            $_POST['quantity'] ?? '', FILTER_VALIDATE_INT
        );
        $instructions = trim($_POST['dosage_instructions'] ?? '');

        if ($patientUserName === '' || $medicationId === false
            || $medicationId < 1 || $quantity === false
            || $quantity < 1) {
            throw new InvalidArgumentException(
                'Provide a valid patient, medication and quantity.'
            );
        }

        $this->db->addPrescription(
            $patientUserName, $medicationId,
            $instructions, $quantity
        );

        header('Location: index.php?action=viewPrescription');
        exit;
    }

    // Display inventory
    private function viewInventory(): void
    {
        $inventory = $this->db->medicationInventory();
        include __DIR__ . '/templates/viewInventory.php';
    }

    // Add a user
    private function addUser(): void
    {
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userName = trim($_POST['user_name'] ?? '');
            $contactInfo = trim($_POST['contact_info'] ?? '');
            $userType = $_POST['user_type'] ?? '';

            $id = $this->db->addUser(
                $userName, $contactInfo, $userType
            );

            header('Location: index.php?action=addUser&created=' . $id);
            exit;
        }

        if (isset($_GET['created'])) {
            $message = 'User created successfully.';
        }

        include __DIR__ . '/templates/addUser.php';
    }

    // Patient prescription history
    private function patientHistory(): void
    {
        $prescriptions = [];
        $searched = false;

        if (isset($_GET['patient_id'])) {
            $patientId = filter_var(
                $_GET['patient_id'], FILTER_VALIDATE_INT
            );

            if ($patientId === false || $patientId < 1) {
                throw new InvalidArgumentException('Invalid patient ID.');
            }

            $prescriptions = $this->db
                ->getPatientPrescriptionHistory($patientId);

            $searched = true;
        }

        include __DIR__ . '/templates/patientHistory.php';
    }

    // Low-stock report
    private function lowStock(): void
    {
        $threshold = filter_var(
            $_GET['threshold'] ?? 10, FILTER_VALIDATE_INT
        );

        if ($threshold === false || $threshold < 0) {
            throw new InvalidArgumentException('Invalid threshold.');
        }

        $inventory = $this->db->getLowStockMedications($threshold);

        include __DIR__ . '/templates/lowStock.php';
    }

    // Process a sale
    private function processSale(): void
    {
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $prescriptionId = filter_var(
                $_POST['prescription_id'] ?? '', FILTER_VALIDATE_INT
            );

            $quantitySold = filter_var(
                $_POST['quantity_sold'] ?? '', FILTER_VALIDATE_INT
            );

            if ($prescriptionId === false || $prescriptionId < 1
                || $quantitySold === false || $quantitySold < 1) {
                throw new InvalidArgumentException(
                    'Invalid prescription ID or quantity.'
                );
            }

            $this->db->processSale($prescriptionId, $quantitySold);

            header('Location: index.php?action=processSale&success=1');
exit;
        }
if (isset($_GET['success'])) {
    $message = 'Sale processed successfully.';
}
        include __DIR__ . '/templates/processSale.php';
    }
}

try {
    $portal = new PharmacyPortal();
    $portal->handleRequest();
} catch (Throwable $error) {
    error_log($error->getMessage());
    http_response_code(500);
    echo 'Unable to connect to the pharmacy database.';
}