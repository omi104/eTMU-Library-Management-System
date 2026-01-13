<?php
include "db.php";

/* =========================
   Get form data
========================= */
$bookID = (int)$_POST['bookID'];
$copies = (int)$_POST['copies'];

/* =========================
   Get book details
========================= */
$bookStmt = $conn->prepare("
    SELECT Title, Author 
    FROM Book 
    WHERE BookID = ?
");
$bookStmt->bind_param("i", $bookID);
$bookStmt->execute();
$book = $bookStmt->get_result()->fetch_assoc();

/* =========================
   Insert new book copies
========================= */
$newCopyIDs = [];

if ($copies > 0) {
    $stmtCopy = $conn->prepare("
        INSERT INTO BookCopy (BookID, Status)
        VALUES (?, 'Available')
    ");

    for ($i = 1; $i <= $copies; $i++) {
        $stmtCopy->bind_param("i", $bookID);
        $stmtCopy->execute();
        $newCopyIDs[] = $stmtCopy->insert_id;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Copies Added</title>

    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f4f6f8;
        }

        .container {
            max-width: 700px;
            margin: 60px auto;
            background: #ffffff;
            padding: 35px;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
            text-align: center;
        }

        h2 {
            color: #28a745;
        }

        .info {
            margin-top: 20px;
            font-size: 15px;
        }

        table {
            width: 100%;
            margin-top: 25px;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #007bff;
            color: white;
        }

        .btn {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 18px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .btn:hover {
            background: #1e7e34;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>✅ Book Copies Added Successfully</h2>

    <div class="info">
        <strong>Book:</strong> <?= htmlspecialchars($book['Title']) ?><br>
        <strong>Author:</strong> <?= htmlspecialchars($book['Author']) ?><br>
        <strong>Copies Added:</strong> <?= $copies ?>
    </div>

    <?php if (!empty($newCopyIDs)) { ?>
        <table>
            <tr>
                <th>Book Copy ID</th>
                <th>Status</th>
            </tr>
            <?php foreach ($newCopyIDs as $id) { ?>
                <tr>
                    <td><?= $id ?></td>
                    <td>Available</td>
                </tr>
            <?php } ?>
        </table>
    <?php } else { ?>
        <p><em>No copies were added.</em></p>
    <?php } ?>

    <a href="add_book_copies.php" class="btn">➕ Add More Copies</a>
    &nbsp;
    <a href="index.html" class="btn">🏠 Home</a>

</div>

</body>
</html>
