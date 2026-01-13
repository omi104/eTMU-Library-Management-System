<?php
include "db.php";

/* =========================
   Fetch User Borrow Summary
========================= */
$sql = "
    SELECT 
        u.UserID,
        u.Name,
        u.Post,
        u.PhoneNo,
        u.Email,
        COUNT(b.BookCopyID) AS BorrowedBooks
    FROM User u
    LEFT JOIN borrow b ON u.UserID = b.UserID
    GROUP BY u.UserID
    ORDER BY u.UserID
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Users</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f8;
        }
        .container {
            width: 95%;
            margin: 40px auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th {
            background: #28a745;
            color: #fff;
        }
        .zero {
            color: #999;
        }
        .nonzero {
            color: #d9534f;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Library Users</h2>

    <table>
        <tr>
            <th>User ID</th>
            <th>Name</th>
            <th>Post</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Books Borrowing</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['UserID'] ?></td>
            <td><?= htmlspecialchars($row['Name']) ?></td>
            <td><?= htmlspecialchars($row['Post']) ?></td>
            <td><?= htmlspecialchars($row['PhoneNo']) ?></td>
            <td><?= htmlspecialchars($row['Email']) ?></td>
            <td class="<?= ($row['BorrowedBooks'] > 0) ? 'nonzero' : 'zero' ?>">
                <?= $row['BorrowedBooks'] ?>
            </td>
        </tr>
        <?php } ?>
    </table>

    <br>
    <a href="index.html">Back to Home</a>
</div>

</body>
</html>
