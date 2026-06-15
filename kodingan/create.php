<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Tambah Film</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
        }

        form {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 400px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        button:hover {
            background-color: #0056b3;
        }

        a {
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
            margin-top: 15px;
            display: inline-block;
        }

        a:hover {
            color: #0056b3;
        }
    </style>
</head>

<body>
    <h2>Tambah Film</h2>
    <form method="POST">
        <input name="judul" placeholder="Judul Film" required><br>
        <input name="genre" placeholder="Genre" required><br>
        <input name="tahun_rilis" placeholder="Tahun Rilis" required><br>
        <input name="rating" placeholder="Rating" required><br>
        <button name="submit">Simpan</button>
    </form>
    <a href="index.php">← Kembali ke Daftar Film</a>

    <?php
    if (isset($_POST['submit'])) {
        $judul = $_POST['judul'];
        $genre = $_POST['genre'];
        $tahun = $_POST['tahun_rilis'];
        $rating = $_POST['rating'];

        mysqli_query($conn, "INSERT INTO film (judul, genre, tahun_rilis, rating) VALUES ('$judul','$genre','$tahun','$rating')");
        header("Location: index.php");
    }
    ?>
</body>

</html>