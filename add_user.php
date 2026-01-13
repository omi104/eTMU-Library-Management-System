<?php
include "db.php";

/* 1. Read POST data safely */
$name      = $_POST['name'] ?? null;
$post     = $_POST['post'] ?? null;
$phoneNo    = $_POST['phoneNo'] ?? null;
$email = $_POST['email'] ?? null;



/* 2. Basic validation */
if (empty($name) || empty($post)) 
{
    die("Name and Post are required. 
         <a href='add_user.html'>Go back</a>");
}

$conn->begin_transaction();

try {
    /* 3. Insert into Book table */
    $sqlBook = "INSERT INTO User (Name, Post, PhoneNo, Email)
                VALUES ( ?, ?, ?, ?)";
    $stmtBook = $conn->prepare($sqlBook);
    $stmtBook->bind_param("ssss",$name, $post, $phoneNo, $email);
    $stmtBook->execute();

    /* 4. Get newly created BookID */
    $userId = $stmtBook->insert_id;
	

    /* 6. Commit transaction */
    $conn->commit();

    echo "User added successfully!<br>";
    echo "User ID: $userId<br>";
    echo "<a href='add_user.html'>Add Another User</a> | ";
    echo "<a href='index.html'>Home</a>";
	
	

} catch (Exception $e) {
    $conn->rollback();
    echo "Error occurred. Transaction rolled back.";
}

/* 7. Close */
$stmtBook->close();
$conn->close();
?>