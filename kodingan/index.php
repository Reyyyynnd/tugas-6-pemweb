<?php
include 'config.php';
$result = mysqli_query($conn, "SELECT * FROM film");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Daftar Film</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 40px;
            text-align: center;
        }

        h2 {
            color: #333;
        }

        .btn {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 4px;
            background-color: #28a745;
            color: white;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            margin-bottom: 15px;
        }

        .btn:hover {
            background-color: #218838;
        }

        table {
            border-collapse: collapse;
            width: 80%;
            margin: 0 auto;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 10px 12px;
            text-align: center;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .action-btn {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            color: white;
            margin: 2px;
        }

        .edit-btn {
            background-color: #ffc107;
        }

        .edit-btn:hover {
            background-color: #e0a800;
        }

        .delete-btn {
            background-color: #dc3545;
        }

        .delete-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>

<body>
    <h2>Daftar Film</h2>
    <a class="btn" href="create.php">+ Tambah Film</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Judul</th>
            <th>Genre</th>
            <th>Tahun</th>
            <th>Rating</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['judul'] ?></td>
                <td><?= $row['genre'] ?></td>
                <td><?= $row['tahun_rilis'] ?></td>
                <td><?= $row['rating'] ?></td>
                <td>
                    <a class="action-btn edit-btn" href="update.php?id=<?= $row['id'] ?>">Edit</a>
                    <a class="action-btn delete-btn" href="delete.php?id=<?= $row['id'] ?>"
                        onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>

</html>