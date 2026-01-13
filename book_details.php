<?php
include "db.php";

/* =========================
   Fetch all books for dropdown
========================= */
$books = $conn->query("
    SELECT BookID, Title, Author 
    FROM Book 
    ORDER BY Title
");

$selectedBookID = $_GET['bookID'] ?? null;

/* =========================
   Currently Borrowed Copies
========================= */
$currentBorrow = null;
$pastBorrow = null;

if ($selectedBookID) {

    // Currently borrowed
    $currentBorrow = $conn->query("
        SELECT 
            bc.BookCopyID,
            u.Name,
            b.BorrowDate
        FROM borrow b
        JOIN bookcopy bc ON b.BookCopyID = bc.BookCopyID
        JOIN user u ON b.UserID = u.UserID
        WHERE bc.BookID = $selectedBookID
        ORDER BY b.BorrowDate DESC
    ");

    // Past borrowed (returned)
    $pastBorrow = $conn->query("
        SELECT 
            rb.BookCopyID,
            u.Name,
            rb.BorrowDate,
            rb.ReturnDate
        FROM returnbook rb
        JOIN bookcopy bc ON rb.BookCopyID = bc.BookCopyID
        JOIN user u ON rb.UserID = u.UserID
        WHERE bc.BookID = $selectedBookID
        ORDER BY rb.ReturnDate DESC
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Details</title>

    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f4f6f8;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        }

        h2, h3 {
            color: #2c3e50;
            text-align: center;
        }

        select {
            width: 400px;
            padding: 10px;
            font-size: 15px;
            margin: 20px auto;
            display: block;
            border-radius: 6px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #007bff;
            color: white;
        }

        .section {
            margin-top: 35px;
        }

        .no-data {
            text-align: center;
            color: #888;
            margin-top: 10px;
        }

        .back {
            margin-top: 30px;
            text-align: center;
        }

        .back a {
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Book Details & History</h2>

    <!-- BOOK SELECTION -->
    <form method="get">
        <select name="bookID" onchange="this.form.submit()" required>
            <option value="">-- Select a Book --</option>
            <?php while ($book = $books->fetch_assoc()) { ?>
                <option value="<?= $book['BookID'] ?>"
                    <?= ($selectedBookID == $book['BookID']) ? "selected" : "" ?>>
                    <?= htmlspecialchars($book['Title']) ?> — <?= htmlspecialchars($book['Author']) ?>
                </option>
            <?php } ?>
        </select>
    </form>

    <?php if ($selectedBookID) { ?>

        <!-- CURRENTLY BORROWED -->
        <div class="section">
            <h3>Currently Borrowed Copies</h3>

            <?php if ($currentBorrow->num_rows > 0) { ?>
                <table>
                    <tr>
                        <th>Book Copy ID</th>
                        <th>Borrowed By</th>
                        <th>Borrow Date</th>
                    </tr>
                    <?php while ($row = $currentBorrow->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $row['BookCopyID'] ?></td>
                            <td><?= htmlspecialchars($row['Name']) ?></td>
                            <td><?= $row['BorrowDate'] ?></td>
                        </tr>
                    <?php } ?>
                </table>
            <?php } else { ?>
                <div class="no-data">No copies are currently borrowed.</div>
            <?php } ?>
        </div>

        <!-- PAST BORROW HISTORY -->
        <div class="section">
            <h3>Past Borrow & Return History</h3>

            <?php if ($pastBorrow->num_rows > 0) { ?>
                <table>
                    <tr>
                        <th>Book Copy ID</th>
                        <th>Borrowed By</th>
                        <th>Borrow Date</th>
                        <th>Return Date</th>
                    </tr>
                    <?php while ($row = $pastBorrow->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $row['BookCopyID'] ?></td>
                            <td><?= htmlspecialchars($row['Name']) ?></td>
                            <td><?= $row['BorrowDate'] ?></td>
                            <td><?= $row['ReturnDate'] ?></td>
                        </tr>
                    <?php } ?>
                </table>
            <?php } else { ?>
                <div class="no-data">No past records found.</div>
            <?php } ?>
        </div>

    <?php } ?>

    <div class="back">
        <a href="index.html">Back to Home</a>
    </div>

</div>

</body>
</html>
