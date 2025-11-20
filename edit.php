<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    include("./koneksi.php");

    $id = $_GET["id"];

    $res = mysqli_query($connection, "SELECT * FROM buku_tamu WHERE id = '$id'");

    $data = mysqli_fetch_array($res);

    if (isset($_POST["submit"])) {
        $id = $_GET["id"];
        $name = $_POST["nama"];
        $email = $_POST["email"];
        $komentar = $_POST["komentar"];

        $res = mysqli_query($connection, "UPDATE buku_tamu SET nama = '$name', email = '$email', komentar = '$komentar' WHERE id = '$id'");

        header("Location: index.php");
    }
    ?>

    <div style="height: 100vh; width: 100%;">
        <div style="width: 100%; max-width: 800px; display: flex; flex-direction: column; gap: 16px; margin: 0 auto;">
            <form method="post" style="display: flex; flex-direction: column; gap: 16px;">
                <h1>Buku Tamu</h1>
                <div style="display: flex; gap: 8px">
                    <label for="nama" style="width: 100px;">Nama Buku</label>
                    <input type="text" id="nama" name="nama" style="flex: 1" value="<?php echo $data["nama"] ?>">
                </div>
                <div style="display: flex; gap: 8px">
                    <label for="email" style="width: 100px;">Email</label>
                    <input type="email" id="email" name="email" style="flex: 1" value="<?php echo $data["email"] ?>">
                </div>
                <div style="display: flex; gap: 8px">
                    <label for="komentar" style="width: 100px;">Komentar</label>
                    <textarea name="komentar" id="komentar" cols="40" rows="20"
                        style="flex: 1"><?php echo $data["komentar"] ?></textarea>
                </div>
                <button type="submit" name="submit">Simpan</button>
            </form>
        </div>
    </div>
</body>

</html>