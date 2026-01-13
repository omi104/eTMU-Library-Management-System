<?php
include "db.php";

/* =========================
   Fetch books with copies
========================= */
$result = $conn->query("
    SELECT 
        b.BookID,
        b.ISBN,
        b.Title,
        b.Author,
        b.Publisher,
        b.Year,
        bc.BookCopyID,
        bc.Status
    FROM Book b
    LEFT JOIN BookCopy bc ON b.BookID = bc.BookID
    ORDER BY b.Title, bc.BookCopyID
");

/* Group data by BookID */
$books = [];
while ($row = $result->fetch_assoc()) {
    $books[$row['BookID']]['info'] = [
        'ISBN' => $row['ISBN'],
        'Title' => $row['Title'],
        'Author' => $row['Author'],
        'Publisher' => $row['Publisher'],
        'Year' => $row['Year']
    ];
    if ($row['BookCopyID']) {
        $books[$row['BookID']]['copies'][] = [
            'BookCopyID' => $row['BookCopyID'],
            'Status' => $row['Status']
        ];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View All Books</title>

    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f4f6f8;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #2c3e50;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            vertical-align: top;
            text-align: center;
        }

        th {
            background: #28a745;
            color: white;
        }

        .copies {
            text-align: left;
        }

        .copy {
            padding: 6px 8px;
            margin-bottom: 6px;
            border-radius: 6px;
            font-size: 14px;
            display: inline-block;
            margin-right: 8px;
        }

        .available {
            background: #d4edda;
            color: #155724;
        }

        .borrowed {
            background: #f8d7da;
            color: #721c24;
        }

        .back {
            margin-top: 25px;
            text-align: center;
        }

        .back a {
            text-decoration: none;
            color: #28a745;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>All Books & Copies</h2>

    <table>
        <tr>
            <th>ISBN</th>
            <th>Title</th>
            <th>Author</th>
            <th>Publisher</th>
            <th>Year</th>
            <th>Book Copies (ID + Status)</th>
            <th>Total</th>
            <th>Available</th>
        </tr>

        <?php foreach ($books as $book) { 
            $total = count($book['copies'] ?? []);
            $available = 0;
            if (!empty($book['copies'])) {
                foreach ($book['copies'] as $c) {
                    if ($c['Status'] === 'Available') $available++;
                }
            }
        ?>
        <tr>
            <td><?= htmlspecialchars($book['info']['ISBN']) ?></td>
            <td><?= htmlspecialchars($book['info']['Title']) ?></td>
            <td><?= htmlspecialchars($book['info']['Author']) ?></td>
            <td><?= htmlspecialchars($book['info']['Publisher']) ?></td>
            <td><?= htmlspecialchars($book['info']['Year']) ?></td>

            <td class="copies">
                <?php if (!empty($book['copies'])) { 
                    foreach ($book['copies'] as $copy) { ?>
                        <span class="copy <?= $copy['Status'] === 'Available' ? 'available' : 'borrowed' ?>">
                            ID: <?= $copy['BookCopyID'] ?> —
                            <?= $copy['Status'] ?>
                        </span>
                <?php } } else { ?>
                    <em>No copies</em>
                <?php } ?>
            </td>

            <td><?= $total ?></td>
            <td><?= $available ?></td>
        </tr>
        <?php } ?>

    </table>

    <div class="back">
        <a href="index.html">Back to Home</a>
    </div>

</div>

</body>
</html>
