<?php
include "db.php";

/* =========================
   Handle Return Submission
========================= */
if (isset($_POST['return_book'])) {

    $borrowId = (int)$_POST['borrow_id'];
    $returnDate = date("Y-m-d");

    $conn->begin_transaction();

    try {
        // 1. Get borrow info
        $sqlGet = "SELECT * FROM borrow WHERE BorrowID=?";
        $stmtGet = $conn->prepare($sqlGet);
        $stmtGet->bind_param("i", $borrowId);
        $stmtGet->execute();
        $borrow = $stmtGet->get_result()->fetch_assoc();

        if (!$borrow) {
            throw new Exception("Invalid borrow record");
        }

        // 2. Insert into returnbook
        $sqlReturn = "INSERT INTO returnbook 
            (UserID, BookCopyID, BorrowDate, ReturnDate)
            VALUES (?, ?, ?, ?)";
        $stmtReturn = $conn->prepare($sqlReturn);
        $stmtReturn->bind_param(
            "iiss",
            $borrow['UserID'],
            $borrow['BookCopyID'],
            $borrow['BorrowDate'],
            $returnDate
        );
        $stmtReturn->execute();

        // 3. Delete from borrow
        $sqlDelete = "DELETE FROM borrow WHERE BorrowID=?";
        $stmtDelete = $conn->prepare($sqlDelete);
        $stmtDelete->bind_param("i", $borrowId);
        $stmtDelete->execute();

        // 4. Update book status
        $sqlUpdate = "UPDATE BookCopy SET Status='Available' WHERE BookCopyID=?";
        $stmtUpdate = $conn->prepare($sqlUpdate);
        $stmtUpdate->bind_param("i", $borrow['BookCopyID']);
        $stmtUpdate->execute();

        $conn->commit();
        $success = "✅ Book returned successfully";

    } catch (Exception $e) {
        $conn->rollback();
        $error = "❌ Return failed";
    }
}

/* =========================
   Load Users Who Borrowed
========================= */
$users = $conn->query("
    SELECT DISTINCT u.UserID, u.Name, u.Post
    FROM borrow br
    JOIN User u ON br.UserID = u.UserID
    ORDER BY u.Name
");

/* =========================
   Load Borrowed Books of Selected User
========================= */
$borrowedBooks = null;
$selectedUser = $_POST['user_id'] ?? null;

if ($selectedUser) {
    $stmt = $conn->prepare("
        SELECT br.BorrowID, b.Title, bc.BookCopyID
        FROM borrow br
        JOIN BookCopy bc ON br.BookCopyID = bc.BookCopyID
        JOIN Book b ON bc.BookID = b.BookID
        WHERE br.UserID = ?
    ");
    $stmt->bind_param("i", $selectedUser);
    $stmt->execute();
    $borrowedBooks = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Return Book</title>
    <style>
        body { font-family: Arial; background: #f4f6f8; }
        .container { width: 900px; margin: 50px auto; }
        .row { display: flex; gap: 30px; }
        .box {
            background: #fff;
            padding: 20px;
            width: 50%;
            border-radius: 6px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }
        select, button { width: 100%; padding: 8px; margin-top: 10px; }
        .msg { font-weight: bold; margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="container">

    <h2>📦 Return Book</h2>

    <?php if (isset($success)) echo "<div class='msg' style='color:green'>$success</div>"; ?>
    <?php if (isset($error)) echo "<div class='msg' style='color:red'>$error</div>"; ?>

    <!-- USER SELECTION FORM -->
    <form method="post">
        <div class="row">

            <div class="box">
                <h3>Select User</h3>
                <select name="user_id" onchange="this.form.submit()" required>
                    <option value="">-- Select User --</option>
                    <?php while ($u = $users->fetch_assoc()) { ?>
                        <option value="<?= $u['UserID'] ?>"
                            <?= ($selectedUser == $u['UserID']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($u['Name']) ?> (POST : <?= $u['Post'] ?>)
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="box">
                <h3>Select Book</h3>

                <?php if ($borrowedBooks && $borrowedBooks->num_rows > 0) { ?>
                    <select name="borrow_id" form="returnForm" required>
                        <option value="">-- Select Book --</option>
                        <?php while ($b = $borrowedBooks->fetch_assoc()) { ?>
                            <option value="<?= $b['BorrowID'] ?>">
                                <?= htmlspecialchars($b['Title']) ?> (BookCopyID: <?= $b['BookCopyID'] ?>)
                            </option>
                        <?php } ?>
                    </select>
                <?php } else { ?>
                    <p>No borrowed books</p>
                <?php } ?>

            </div>

        </div>
    </form>

    <!-- RETURN FORM -->
    <form method="post" id="returnForm">
        <button type="submit" name="return_book">Return Book</button>
    </form>

    <br>
    <a href="index.html">⬅ Back to Home</a>

</div>

</body>
</html>
