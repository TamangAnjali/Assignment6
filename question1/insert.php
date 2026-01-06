<!DOCTYPE html>
<html>
<body>
<h2>Add Customer</h2>

<form method="post">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Phone: <input type="text" name="phone" required><br><br>
    <input type="submit" name="save" value="Insert">
</form>

<?php
include "db.php";

if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "INSERT INTO record (name, email, phone)
            VALUES ('$name','$email','$phone')";
    mysqli_query($conn, $sql);

    echo "Record Inserted Successfully";
}
?>
</body>
</html>
