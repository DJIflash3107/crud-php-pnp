1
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
    if (isset($_POST["submit"])) {
        $id = $_GET["id"];
        $name = $_POST["nama"];
        $email = $_POST["email"];
        $komentar = $_POST["komentar"];

        $res = mysqli_query($connection, "INSERT INTO buku_tamu (nama, email, komentar, date_created) VALUES ('$name', '$email', '$komentar', NOW())");

        header("Location: index.php");
    }
    ?>

    <div style="height: 100vh; width: 100%;">
        <div style="width: 100%; max-width: 800px; display: flex; flex-direction: column; gap: 16px; margin: 0 auto;">
            <form method="post" style="display: flex; flex-direction: column; gap: 16px;">
                <h1>Buku Tamu</h1>
                <div style="display: flex; gap: 8px">
                    <label for="nama" style="width: 100px;">Nama Buku</label>
                    <input type="text" id="nama" name="nama" style="flex: 1">
                </div>
                <div style="display: flex; gap: 8px">
                    <label for="email" style="width: 100px;">Email</label>
                    <input type="email" id="email" name="email" style="flex: 1">
                </div>
                <div style="display: flex; gap: 8px">
                    <label for="komentar" style="width: 100px;">Komentar</label>
                    <textarea name="komentar" id="komentar" cols="40" rows="20" style="flex: 1"></textarea>
                </div>
                <button type="submit" name="submit">Simpan</button>
            </form>
        </div>
    </div>
</body>

</html>