<?php
$conn = new mysqli("localhost", "root", "", "film");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// film berdasarkan id
$id = $_GET['id'] ?? 0;
$film = $conn->query("SELECT * FROM film WHERE id_film=$id")->fetch_assoc();
if (!$film) {
    die("Film tidak ditemukan.");
}

// update film
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_film = $_POST['nama_film'];
    $genre = $_POST['genre'];
    $sutradara = $_POST['sutradara'];
    $durasi = $_POST['durasi'];
    $sinopsis = $_POST['sinopsis'];
    $status = $_POST['status'];
    $poster = $film['poster'];
    if (!empty($_FILES["poster"]["name"])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $poster = $targetDir . basename($_FILES["poster"]["name"]);
        move_uploaded_file($_FILES["poster"]["tmp_name"], $poster);
    }

    $sql = "UPDATE film SET 
                nama_film='$nama_film', 
                genre='$genre', 
                sutradara='$sutradara', 
                durasi='$durasi', 
                poster='$poster', 
                sinopsis='$sinopsis', 
                status='$status'
            WHERE id_film=$id";
    $conn->query($sql);
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Film</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #0B2447;
      color: #ffffff; 
    }
    .container {
      margin-top: 40px;
    }
    .form-control, .form-select, textarea {
      background: #576CBC; 
      color: #ffffff;
      border: none;
      border-radius: 8px;
    }
    .form-control::placeholder,
    textarea::placeholder {
      color: #e0e0e0;
    }
    .btn-success {
      background-color: #90a0dbff;
      border: none;
    }
    .btn-success:hover{
      background-color: #cbd1e5ff;
    }
    .btn-warning {
      background-color: #F5C542;
      border: none;
      color: #0B2447;
      font-weight: bold;
    }
    .btn-warning:hover {
      background-color: #FFD95A;
      color: #0B2447;
    }
  </style>
</head>
<body>
<div class="container">
  <h2 class="text-center mb-4">Edit Film</h2>
  <form method="POST" enctype="multipart/form-data">
    <input type="text" name="nama_film" class="form-control mb-2" value="<?php echo $film['nama_film']; ?>" required>
    <input type="text" name="genre" class="form-control mb-2" value="<?php echo $film['genre']; ?>" required>
    <input type="text" name="sutradara" class="form-control mb-2" value="<?php echo $film['sutradara']; ?>" required>
    <input type="time" name="durasi" class="form-control mb-2" value="<?php echo $film['durasi']; ?>" required>
    <input type="file" name="poster" class="form-control mb-2">
    <?php if($film['poster']) { ?>
      <p><img src="<?php echo $film['poster']; ?>" height="150"></p>
    <?php } ?>
    <textarea name="sinopsis" class="form-control mb-2" required><?php echo $film['sinopsis']; ?></textarea>
    <select name="status" class="form-control mb-2" required>
      <option value="upcoming" <?php if($film['status']=="upcoming") echo "selected"; ?>>Upcoming</option>
      <option value="now playing" <?php if($film['status']=="now playing") echo "selected"; ?>>Now Playing</option>
    </select>
    <button type="submit" class="btn btn-success w-100">Update</button>
    <a href="index.php" class="btn btn-secondary w-100 mt-2">Batal</a>
  </form>
</div>
</body>
</html>
