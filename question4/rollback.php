<?php
$conn = mysqli_connect("localhost", "root", "", "transaction_db");

if (!$conn) {
    die("Connection Failed");
}

/* Disable auto commit */
mysqli_autocommit($conn, FALSE);

try {
    // Step 1: Insert first record
    mysqli_query($conn, "INSERT INTO account (name, balance)
                         VALUES ('Ram', 5000)");

    // Step 2: Intentional error (wrong column name)
    mysqli_query($conn, "INSERT INTO account (wrong_column, balance)
                         VALUES ('Shyam', 3000)");

    // If both succeed
    mysqli_commit($conn);
    echo "Transaction Successful";

} catch (Exception $e) {

    // Rollback if error occurs
    mysqli_rollback($conn);
    echo "Transaction Failed. Rolled Back";
}

mysqli_close($conn);
?>
