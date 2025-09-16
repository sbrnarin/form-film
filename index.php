<?php
$conn = new mysqli("localhost", "root", "", "film");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// tambah film
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_film = $_POST['nama_film'];
    $genre = $_POST['genre'];
    $sutradara = $_POST['sutradara'];
    $durasi = $_POST['durasi'];
    $sinopsis = $_POST['sinopsis'];
    $status = $_POST['status'];

    // upload poster
    $poster = "";
    if (!empty($_FILES["poster"]["name"])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $poster = $targetDir . basename($_FILES["poster"]["name"]);
        move_uploaded_file($_FILES["poster"]["tmp_name"], $poster);
    }

    $sql = "INSERT INTO film (nama_film, genre, sutradara, durasi, poster, sinopsis, status) 
            VALUES ('$nama_film', '$genre', '$sutradara', '$durasi', '$poster', '$sinopsis', '$status')";
    $conn->query($sql);
    header("Location: index.php");
    exit;
}

// hapus film
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM film WHERE id_film=$id");
    header("Location: index.php");
    exit;
}

// ubah status
if (isset($_GET['ubah'])) {
    $id = $_GET['ubah'];
    $film = $conn->query("SELECT status FROM film WHERE id_film=$id")->fetch_assoc();
    if ($film) {
        $newStatus = ($film['status'] == 'upcoming') ? 'now playing' : 'upcoming';
        $conn->query("UPDATE film SET status='$newStatus' WHERE id_film=$id");
    }
    header("Location: index.php");
    exit;
}
$upcoming = $conn->query("SELECT * FROM film WHERE status='upcoming'");
$nowplaying = $conn->query("SELECT * FROM film WHERE status='now playing'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Aplikasi Film</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
        body {
      background: #0B2447;
      color: #ffffff; 
    }
    .card {
      margin: 15px;
      border-radius: 10px;
      background: #19376D;
      color: #ffffff;
    }
    .card img {
      border-radius: 10px 10px 0 0;
      height: 350px;
      object-fit: cover;
    }
    .container {
      margin-top: 30px;
    }
    h2 {
      margin-top: 40px;
      font-weight: bold;
      color: #fefbfbff;
    }
    /* form input */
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
  </style>
</head>
<body>

<div class="container">
  <h2 class="text-center mb-4">Tambah Film</h2>
  <form method="POST" enctype="multipart/form-data" class="mb-5">
    <input type="text" name="nama_film" class="form-control mb-2" placeholder="Nama Film" required>
    <input type="text" name="genre" class="form-control mb-2" placeholder="Genre" required>
    <input type="text" name="sutradara" class="form-control mb-2" placeholder="Sutradara" required>
    <input type="time" name="durasi" class="form-control mb-2" required>
    <input type="file" name="poster" class="form-control mb-2">
    <textarea name="sinopsis" class="form-control mb-2" placeholder="Sinopsis..." required></textarea>
    <select name="status" class="form-control mb-2" required>
      <option value="upcoming">Upcoming</option>
      <option value="now playing">Now Playing</option>
    </select>
    <button type="submit" class="btn btn-success w-100">Simpan</button>
  </form>

  <h2>Upcoming</h2>
  <div class="row">
    <?php while($row = $upcoming->fetch_assoc()) { ?>
      <div class="col-md-3">
        <div class="card shadow-sm">
          <?php if($row['poster']) { ?>
            <img src="<?php echo $row['poster']; ?>" class="card-img-top" alt="Poster">
          <?php } ?>
          <div class="card-body">
            <h5 class="card-title"><?php echo $row['nama_film']; ?></h5>
            <p><b>Genre:</b> <?php echo $row['genre']; ?><br>
               <b>Sutradara:</b> <?php echo $row['sutradara']; ?><br>
               <b>Durasi:</b> <?php echo $row['durasi']; ?><br>
               <b>Status:</b> <?php echo $row['status']; ?></p>
            <p><?php echo $row['sinopsis']; ?></p>
            <a href="?ubah=<?php echo $row['id_film']; ?>" class="btn btn-primary btn-sm">Now Playing</a>
            <a href="edit.php?id=<?php echo $row['id_film']; ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="?hapus=<?php echo $row['id_film']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus film ini?')">Hapus</a>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
  <h2>Now Playing</h2>
  <div class="row">
    <?php while($row = $nowplaying->fetch_assoc()) { ?>
      <div class="col-md-3">
        <div class="card shadow-sm">
          <?php if($row['poster']) { ?>
            <img src="<?php echo $row['poster']; ?>" class="card-img-top" alt="Poster">
          <?php } ?>
          <div class="card-body">
            <h5 class="card-title"><?php echo $row['nama_film']; ?></h5>
            <p><b>Genre:</b> <?php echo $row['genre']; ?><br>
               <b>Sutradara:</b> <?php echo $row['sutradara']; ?><br>
               <b>Durasi:</b> <?php echo $row['durasi']; ?><br>
               <b>Status:</b> <?php echo $row['status']; ?></p>
            <p><?php echo $row['sinopsis']; ?></p>
            <a href="?ubah=<?php echo $row['id_film']; ?>" class="btn btn-primary btn-sm">Upcoming</a>
            <a href="edit.php?id=<?php echo $row['id_film']; ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="?hapus=<?php echo $row['id_film']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus film ini?')">Hapus</a>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>

</div>
</body>
</html>
