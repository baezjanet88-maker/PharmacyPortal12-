<!DOCTYPE html>
<html>
<head>
    <title>Low Stock</title>
</head>
<body>

<h1>Low Stock Medications</h1>

<form method="get" action="index.php">
    <input type="hidden" name="action" value="lowStock">

    <label>Stock Threshold:</label>
    <input type="number" name="threshold" min="0"
           value="<?php echo htmlspecialchars($threshold); ?>" required>

    <button type="submit">Search</button>
</form>

<?php if (empty($inventory)): ?>
    <p>No low stock medications found.</p>
<?php else: ?>

    <table border="1">
        <tr>
            <th>Medication ID</th>
            <th>Medication Name</th>
            <th>Dosage</th>
            <th>Manufacturer</th>
            <th>Quantity Available</th>
        </tr>

        <?php foreach ($inventory as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['medicationId']); ?></td>
                <td><?php echo htmlspecialchars($row['medicationName']); ?></td>
                <td><?php echo htmlspecialchars($row['dosage']); ?></td>
                <td><?php echo htmlspecialchars($row['manufacturer']); ?></td>
                <td><?php echo htmlspecialchars($row['quantityAvailable']); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

<?php endif; ?>

<p><a href="index.php">Return Home</a></p>

</body>
</html>