<?php
include "db.php";

/* Check if id is passed */
if (!isset($_GET['id'])) {
    die("ID not provided");
}

$id = $_GET['id'];

/* Fetch record */
$result = mysqli_query($conn, "SELECT * FROM record WHERE id = $id");

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Record not found");
}
?>

<h2>Edit Customer</h2>

<form method="post" action="">
    Name: <input type="text" name="name" value="<?= $row['name'] ?>"><br><br>
    Email: <input type="email" name="email" value="<?= $row['email'] ?>"><br><br>
    Phone: <input type="text" name="phone" value="<?= $row['phone'] ?>"><br><br>
    <input type="submit" name="update" value="Update">
</form>

<?php
/* Update record */
if (isset($_POST['update'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $update = mysqli_query($conn,
        "UPDATE record SET 
         name='$name', email='$email', phone='$phone' 
         WHERE id=$id"
    );

    if ($update) {
        header("Location: display.php");
        exit();
    } else {
        echo "Update failed";
    }
}
?>
