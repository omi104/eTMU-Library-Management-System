<?php
include "db.php";

/* =========================
   Fetch book summary
========================= */
$result = $conn->query("
    SELECT 
        b.BookID,
        b.ISBN,
        b.Title,
        b.Author,
        b.Publisher,
        b.Year,
        COUNT(bc.BookCopyID) AS TotalCopies,
        SUM(CASE WHEN bc.Status = 'Available' THEN 1 ELSE 0 END) AS AvailableCopies
    FROM Book b
    LEFT JOIN BookCopy bc ON b.BookID = bc.BookID
    GROUP BY b.BookID
    ORDER BY b.Title
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Books</title>

    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f4f6f8;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        .search-box {
            width: 300px;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #28a745;
            color: white;
        }

        tr:hover {
            background: #f1f1f1;
        }

        .back {
            margin-top: 20px;
            text-align: center;
        }

        .back a {
            text-decoration: none;
            color: #28a745;
            font-weight: bold;
        }
    </style>

    <!-- ?? Dynamic Filter Script -->
    <script>
        function filterBooks() {
            let input = document.getElementById("searchTitle").value.toLowerCase();
            let rows = document.querySelectorAll("#booksTable tbody tr");

            rows.forEach(row => {
                let title = row.querySelector(".book-title").innerText.toLowerCase();
                row.style.display = title.includes(input) ? "" : "none";
            });
        }
    </script>
</head>
<body>

<div class="container">

    <h2>All Books in Library</h2>

    <!-- ?? Search Input -->
    <input type="text"
           id="searchTitle"
           class="search-box"
           placeholder="Search by book title..."
           onkeyup="filterBooks()">

    <table id="booksTable">
        <thead>
            <tr>
                <th>ISBN</th>
                <th>Title</th>
                <th>Author</th>
                <th>Publisher</th>
                <th>Year</th>
                <th>Total Copies</th>
                <th>Available</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['ISBN']) ?></td>
                    <td class="book-title"><?= htmlspecialchars($row['Title']) ?></td>
                    <td><?= htmlspecialchars($row['Author']) ?></td>
                    <td><?= htmlspecialchars($row['Publisher']) ?></td>
                    <td><?= htmlspecialchars($row['Year']) ?></td>
                    <td><?= $row['TotalCopies'] ?? 0 ?></td>
                    <td><?= $row['AvailableCopies'] ?? 0 ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <div class="back">
        <a href="index.html">Back to Home</a>
    </div>

</div>

</body>
</html>
