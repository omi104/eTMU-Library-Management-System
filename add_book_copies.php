<?php
include "db.php";

/* =========================
   Fetch all books
========================= */
$books = $conn->query("
    SELECT BookID, Title, Author, ISBN 
    FROM Book 
    ORDER BY Title
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Book Copy</title>

    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f4f6f8;
        }

        .container {
            max-width: 480px;
            margin: 60px auto;
            background: #ffffff;
            padding: 30px 35px;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #2c3e50;
        }

        label {
            font-weight: 600;
            color: #333;
        }

        select, input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        select:focus, input:focus {
            outline: none;
            border-color: #28a745;
            box-shadow: 0 0 5px rgba(40,167,69,0.3);
        }

        button {
            width: 100%;
            padding: 12px;
            background: #28a745;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        button:hover {
            background: #1e7e34;
        }

        .note {
            font-size: 13px;
            color: #666;
            text-align: center;
            margin-top: 15px;
        }

        .back {
            text-align: center;
            margin-top: 20px;
        }

        .back a {
            text-decoration: none;
            color: #28a745;
            font-weight: 600;
        }

        .back a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Add Book Copies</h2>

    <form action="add_book_copies_action.php" method="post">

        <!-- BOOK DROPDOWN -->
        <label>Select Book</label>
        <select name="bookID" required>
            <option value="">-- Select a Book --</option>
            <?php while ($book = $books->fetch_assoc()) { ?>
                <option value="<?= $book['BookID'] ?>">
                    <?= htmlspecialchars($book['Title']) ?>
                    (<?= htmlspecialchars($book['Author']) ?> |
                    ISBN: <?= htmlspecialchars($book['ISBN']) ?>)
                </option>
            <?php } ?>
        </select>

        <!-- COPIES -->
        <label>Number of Copies</label>
        <input type="number" name="copies" min="1" placeholder="Enter number of copies" required>

        <button type="submit">Save Book Copies</button>
    </form>

    <div class="note">
        This will add multiple copies for the selected book.
    </div>

    <div class="back">
        <a href="index.html">Back to Home</a>
    </div>

</div>

</body>
</html>
