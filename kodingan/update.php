<?php
include 'config.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM film WHERE id=$id"));
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Data Film</title>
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
            background-color: #ffc107;
            color: #333;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        button:hover {
            background-color: #e0a800;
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
    <h2>Edit Data Film</h2>
    <form method="POST">
        <input name="judul" value="<?= $data['judul'] ?>" placeholder="Judul Film" required><br>
        <input name="genre" value="<?= $data['genre'] ?>" placeholder="Genre" required><br>
        <input name="tahun_rilis" value="<?= $data['tahun_rilis'] ?>" placeholder="Tahun Rilis" required><br>
        <input name="rating" value="<?= $data['rating'] ?>" placeholder="Rating" required><br>
        <button name="update">Update</button>
    </form>
    <a href="index.php">← Kembali ke Daftar Film</a>

    <?php
    if (isset($_POST['update'])) {
        $judul = $_POST['judul'];
        $genre = $_POST['genre'];
        $tahun = $_POST['tahun_rilis'];
        $rating = $_POST['rating'];

        mysqli_query($conn, "UPDATE film SET judul='$judul', genre='$genre', tahun_rilis='$tahun', rating='$rating' WHERE id=$id");
        header("Location: index.php");
    }
    ?>
</body>

</html>