<?php
include "db.php";

/* =========================
   Handle Form Submission
========================= */
if (isset($_POST['borrow'])) {

    $userId = (int)$_POST['user_id'];
    $bookCopyId = (int)$_POST['book_copy_id'];
    $borrowDate = date("Y-m-d");

    $conn->begin_transaction();

    try {
        // Insert into Borrow table
        $sqlBorrow = "INSERT INTO Borrow (UserID, BookCopyID, BorrowDate)
                      VALUES (?, ?, ?)";
        $stmtBorrow = $conn->prepare($sqlBorrow);
        $stmtBorrow->bind_param("iis", $userId, $bookCopyId, $borrowDate);
        $stmtBorrow->execute();

        // Update BookCopy status
        $sqlUpdate = "UPDATE BookCopy SET Status='Borrowed' WHERE BookCopyID=?";
        $stmtUpdate = $conn->prepare($sqlUpdate);
        $stmtUpdate->bind_param("i", $bookCopyId);
        $stmtUpdate->execute();

        $conn->commit();
        $success = "Book borrowed successfully!";

    } catch (Exception $e) {
        $conn->rollback();
        $error = "Borrow failed.";
    }
}

/* =========================
   Load Users
========================= */
$users = $conn->query("SELECT UserID, Name,Post FROM User ORDER BY Name");

/* =========================
   Load Available Book Copies
========================= */
$books = $conn->query("
    SELECT bc.BookCopyID, b.Title
    FROM BookCopy bc
    JOIN Book b ON bc.BookID = b.BookID
    WHERE bc.Status = 'Available'
    ORDER BY b.Title
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Borrow Book</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f8;
        }
        .container {
            width: 900px;
            margin: 50px auto;
        }
        .row {
            display: flex;
            gap: 30px;
        }
        .box {
            background: #fff;
            padding: 20px;
            width: 50%;
            border-radius: 6px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }
        h3 {
            margin-top: 0;
        }
        select, button {
            width: 100%;
            padding: 8px;
            margin-top: 10px;
        }
        .msg {
            margin-bottom: 15px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Borrow Book</h2>

    <?php if (isset($success)) echo "<div class='msg' style='color:green'>$success</div>"; ?>
    <?php if (isset($error)) echo "<div class='msg' style='color:red'>$error</div>"; ?>

    <form method="post">

        <div class="row">

            <!-- LEFT: USER SELECTION -->
            <div class="box">
                <h3>Select User</h3>

                <label>User:</label>
                <select name="user_id" required>
                    <option value="">-- Select User --</option>
                    <?php while ($u = $users->fetch_assoc()) { ?>
                        <option value="<?= $u['UserID'] ?>">
                            <?= htmlspecialchars($u['Name']) ?> (POST : <?= $u['Post'] ?>)
                        </option>
                    <?php } ?>
                </select>
            </div>

            <!-- RIGHT: BOOK COPY SELECTION -->
            <div class="box">
                <h3>Select Book</h3>

                <label>Available Books:</label>
                <select name="book_copy_id" required>
                    <option value="">-- Select Book --</option>
                    <?php while ($b = $books->fetch_assoc()) { ?>
                        <option value="<?= $b['BookCopyID'] ?>">
                            <?= htmlspecialchars($b['Title']) ?> (BookCopyID: <?= $b['BookCopyID'] ?>)
                        </option>
                    <?php } ?>
                </select>
            </div>

        </div>

        <br>
        <button type="submit" name="borrow">Borrow Book</button>

    </form>

    <br>
    <a href="index.html">Back to Home</a>

</div>

</body>
</html>
