<!DOCTYPE html>
<html>
<head>
    <title>Patient History</title>
</head>
<body>

<h1>Patient Prescription History</h1>

<form method="get" action="index.php">
    <input type="hidden" name="action" value="patientHistory">

    <label>Patient ID:</label>
    <input type="number" name="patient_id" min="1" required>

    <button type="submit">Search</button>
</form>

<?php if ($searched): ?>

    <?php if (empty($prescriptions)): ?>
        <p>No prescriptions found.</p>
    <?php else: ?>

        <table border="1">
            <tr>
                <th>Prescription ID</th>
                <th>Medication</th>
                <th>Date</th>
                <th>Instructions</th>
                <th>Quantity</th>
                <th>Refills</th>
            </tr>

            <?php foreach ($prescriptions as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['prescriptionId']); ?></td>
                    <td><?php echo htmlspecialchars($row['medicationName']); ?></td>
                    <td><?php echo htmlspecialchars($row['prescribedDate']); ?></td>
                    <td><?php echo htmlspecialchars($row['dosageInstructions']); ?></td>
                    <td><?php echo htmlspecialchars($row['quantity']); ?></td>
                    <td><?php echo htmlspecialchars($row['refillCount']); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

    <?php endif; ?>

<?php endif; ?>

<p><a href="index.php">Return Home</a></p>

</body>
</html>