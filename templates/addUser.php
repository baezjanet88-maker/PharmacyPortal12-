<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
</head>
<body>

<h1>Add User</h1>

<?php if (!empty($message)): ?>
    <p><?php echo htmlspecialchars($message); ?></p>
<?php endif; ?>

<form method="post" action="index.php?action=addUser">

    <label>Username:</label>
    <input type="text" name="user_name" maxlength="45" required>
    <br><br>

    <label>Contact Information:</label>
    <input type="text" name="contact_info" maxlength="100">
    <br><br>

    <label>User Type:</label>
    <select name="user_type">
        <option value="patient">Patient</option>
        <option value="pharmacist">Pharmacist</option>
    </select>
    <br><br>

    <button type="submit">Add User</button>

</form>

<p><a href="index.php">Return Home</a></p>

</body>
</html>