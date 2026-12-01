<!DOCTYPE html>
<html>
<head>
    <title>Medication Inventory</title>
</head>
<body>

<h1>Medication Inventory</h1>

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

<p><a href="index.php">Return Home</a></p>

</body>
</html>