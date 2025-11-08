<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "latihan7";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// pastikan parameter id ada dan valid
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
} else {
    die("ID tidak valid atau tidak diberikan.");
}

// ambil data berdasarkan id
$sql = "SELECT * FROM penduduk WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Form Edit Data Penduduk</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background-color: #ffe6f0;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
            }
            .container {
                background: white;
                padding: 25px 30px;
                border-radius: 12px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
                width: 350px;
            }
            h2 {
                text-align: center;
                margin-bottom: 20px;
                color: #333;
            }
            label {
                display: block;
                font-weight: bold;
                margin-bottom: 6px;
                margin-top: 10px;
            }
            input[type="text"] {
                width: 100%;
                padding: 8px;
                border: 1px solid #bbb;
                border-radius: 6px;
                box-sizing: border-box;
            }
            input[type="submit"] {
                margin-top: 20px;
                width: 100%;
                background-color: #ff6fa5;
                color: white;
                border: none;
                padding: 10px;
                border-radius: 6px;
                cursor: pointer;
                font-size: 16px;
            }
            input[type="submit"]:hover {
                background-color: #ff4d88;
            }
        </style>
    </head>
    <body>

    <div class="container">
        <h2>Form Edit Data Penduduk</h2>
        <form action="edit.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

            <label for="kecamatan">Kecamatan:</label>
            <input type="text" id="kecamatan" name="kecamatan" value="<?php echo $row['kecamatan']; ?>" required>

            <label for="longitude">Longitude:</label>
            <input type="text" id="longitude" name="longitude" value="<?php echo $row['longitude']; ?>" required>

            <label for="latitude">Latitude:</label>
            <input type="text" id="latitude" name="latitude" value="<?php echo $row['latitude']; ?>" required>

            <label for="luas">Luas:</label>
            <input type="text" id="luas" name="luas" value="<?php echo $row['luas']; ?>" required>

            <label for="jumlah_penduduk">Jumlah Penduduk:</label>
            <input type="text" id="jumlah_penduduk" name="jumlah_penduduk" value="<?php echo $row['jumlah_penduduk']; ?>" required>

            <input type="submit" value="Update">
        </form>
    </div>

    </body>
    </html>
    <?php
} else {
    echo "Data tidak ditemukan.";
}
$conn->close();
?>