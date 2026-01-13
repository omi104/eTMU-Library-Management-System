<?php
include "db.php";

/* =========================
   Load All Users
========================= */
$users = $conn->query("SELECT UserID, Name, Post FROM User ORDER BY UserID");

/* =========================
   If User Selected
========================= */
$selectedUser = $_GET['user_id'] ?? null;
$currentBorrow = null;
$pastBorrow = null;

if ($selectedUser) {

    // Currently borrowed books
    $stmt1 = $conn->prepare("
        SELECT b.Title, bc.BookCopyID, br.BorrowDate
        FROM borrow br
        JOIN BookCopy bc ON br.BookCopyID = bc.BookCopyID
        JOIN Book b ON bc.BookID = b.BookID
        WHERE br.UserID = ?
        ORDER BY br.BorrowDate DESC
    ");
    $stmt1->bind_param("i", $selectedUser);
    $stmt1->execute();
    $currentBorrow = $stmt1->get_result();

    // Past borrowed books
    $stmt2 = $conn->prepare("
        SELECT b.Title, rb.BookCopyID, rb.BorrowDate, rb.ReturnDate
        FROM returnbook rb
        JOIN BookCopy bc ON rb.BookCopyID = bc.BookCopyID
        JOIN Book b ON bc.BookID = b.BookID
        WHERE rb.UserID = ?
        ORDER BY rb.ReturnDate DESC
    ");
    $stmt2->bind_param("i", $selectedUser);
    $stmt2->execute();
    $pastBorrow = $stmt2->get_result();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Details</title>
    <style>
        body { font-family: Arial; background: #f4f6f8; }
        .container { width: 95%; margin: 40px auto; }
        .box {
            background: #fff;
            padding: 20px;
            margin-top: 20px;
            border-radius: 6px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }
        select {
            padding: 8px;
            width: 300px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        th {
            background: #343a40;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>User Details</h2>

    <!-- USER SELECTION -->
    <form method="get">
        <label>Select User:</label>
        <select name="user_id" onchange="this.form.submit()" required>
            <option value="">-- Select User --</option>
            <?php while ($u = $users->fetch_assoc()) { ?>
                <option value="<?= $u['UserID'] ?>"
                    <?= ($selectedUser == $u['UserID']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($u['Name']) ?> (POST : <?= $u['Post'] ?>)
                </option>
            <?php } ?>
        </select>
    </form>

    <?php if ($selectedUser) { ?>

        <!-- CURRENT BORROW -->
        <div class="box">
            <h3>Currently Borrowing</h3>

            <?php if ($currentBorrow->num_rows > 0) { ?>
                <table>
                    <tr>
                        <th>Book Title</th>
                        <th>Copy ID</th>
                        <th>Borrow Date</th>
                    </tr>
                    <?php while ($row = $currentBorrow->fetch_assoc()) { ?>
                        <tr>
                            <td><?= htmlspecialchars($row['Title']) ?></td>
                            <td><?= $row['BookCopyID'] ?></td>
                            <td><?= $row['BorrowDate'] ?></td>
                        </tr>
                    <?php } ?>
                </table>
            <?php } else { ?>
                <p>No books currently borrowed.</p>
            <?php } ?>
        </div>

        <!-- PAST BORROW -->
        <div class="box">
            <h3>Past Borrowing History</h3>

            <?php if ($pastBorrow->num_rows > 0) { ?>
                <table>
                    <tr>
                        <th>Book Title</th>
                        <th>Book Copy ID</th>
                        <th>Borrow Date</th>
                        <th>Return Date</th>
                    </tr>
                    <?php while ($row = $pastBorrow->fetch_assoc()) { ?>
                        <tr>
                            <td><?= htmlspecialchars($row['Title']) ?></td>
                            <td><?= $row['BookCopyID'] ?></td>
                            <td><?= $row['BorrowDate'] ?></td>
                            <td><?= $row['ReturnDate'] ?></td>
                        </tr>
                    <?php } ?>
                </table>
            <?php } else { ?>
                <p>No past borrowing records.</p>
            <?php } ?>
        </div>

    <?php } ?>

    <br>
    <a href="index.html">Back to Home</a>
</div>

</body>
</html>
