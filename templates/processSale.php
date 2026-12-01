<!DOCTYPE html>
<html>
<head>
    <title>Process Sale</title>
</head>
<body>

<h1>Process Sale</h1>

<?php if (!empty($message)): ?>
    <p><?php echo htmlspecialchars($message); ?></p>
<?php endif; ?>

<form method="post" action="index.php?action=processSale">

    <label>Prescription ID:</label>
    <input type="number" name="prescription_id" min="1" required>
    <br><br>

    <label>Quantity Sold:</label>
    <input type="number" name="quantity_sold" min="1" required>
    <br><br>

    <button type="submit">Process Sale</button>

</form>

<p><a href="index.php">Return Home</a></p>

</body>
</html>