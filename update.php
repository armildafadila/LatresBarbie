<?php

include 'koneksi.php';
session_start();

// kalau belum login
if(!isset($_SESSION['user'])){

  header("Location: nouser.php");
  exit;

}

$email = $_SESSION['email'];
$emailLama = $_SESSION['email'];

// kalau tombol update dipencet
if(isset($_POST['update'])){

  $nama = $_POST['nama'];
  $emailBaru = $_POST['email'];
  $password = $_POST['password'];

  // upload foto
  $foto = $_FILES['foto']['name'];
  $tmp = $_FILES['foto']['tmp_name'];

  // pindah foto ke folder
  move_uploaded_file($tmp, "assets/img/".$foto);

  mysqli_query($konek,

  "UPDATE user SET

  nama='$nama',
  email='$emailBaru',
  password='$password',
  foto='$foto'

  WHERE email='$emailLama'

  ");

  // update session
  $_SESSION['user'] = $nama;
  $_SESSION['email'] = $emailBaru;
  $_SESSION['foto'] = $foto;

  header("Location: user.php");

}

// mengambil data user
$data = mysqli_query($konek,
"SELECT * FROM user WHERE email='$email'");

$pengguna = mysqli_fetch_assoc($data);

?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>Barbie Watch Party</title>

    <link rel="icon" type="image/x-icon" href="assets/img/logos.svg" />

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css"
      rel="stylesheet"/>

    <style>
      body{
        background-color: rgb(234, 179, 208);

        font-family:
        "Lucida Sans",
        "Lucida Sans Regular",
        "Lucida Grande",
        "Lucida Sans Unicode",
        Geneva,
        Verdana,
        sans-serif;
      }

      .watch{
        background-color: #ff008b;
        outline: #ff008b solid;
        color: whitesmoke;
      }

      .watch:hover{
        color: black;
      }

    </style>
  </head>

  <body>
    <!-- Header -->
    <?php include 'header.php'; ?>

    <!-- Update Profile -->
    <div class="container d-flex justify-content-center mt-5 mb-5">

      <div class="card p-3 py-4">

        <div class="text-center">

          <!-- Foto Profile -->
          <img
            src="assets/img/<?= $pengguna['foto']; ?>"
            width="100"
            class="rounded-circle"
            style="
              background-color: rgb(234, 179, 208);
              outline: whitesmoke solid;"/>

          <h3 class="mt-3">
            UPDATE PROFILE
          </h3>

          <hr class="line"/>

          <form method="POST" enctype="multipart/form-data">

            <!-- Nama -->
            <div class="form-floating mb-3 mt-3">

              <input
                type="text"
                class="form-control"
                name="nama"
                value="<?= $pengguna['nama']; ?>"
              />

              <label>Nama</label>
            </div>

            <!-- Email -->
            <div class="form-floating mb-3 mt-3">

              <input
                type="email"
                class="form-control"
                name="email"
                value="<?= $pengguna['email']; ?>"
              />

              <label>Email</label>
            </div>

            <!-- Password -->
            <div class="form-floating mb-3 mt-3">

              <input
                type="password"
                class="form-control"
                name="password"
                value="<?= $pengguna['password']; ?>"
              />

              <label>Password</label>
            </div>

            <!-- Foto -->
            <div class="mb-3 mt-3">

              <label class="form-label">
                Foto Profile
              </label>

              <input
                type="file"
                class="form-control"
                name="foto"/>

            </div>

            <small class="mt-4">

              Happy watching Barbie!
              Hope this website bring back your childhood!

            </small>

            <div class="profile mt-3">
              <button
                type="submit"
                name="update"
                class="btn px-5 watch">

                Update Profile

              </button>

              <a
                href="user.php"
                class="btn px-5 watch"
                style="margin-left: 1rem; text-decoration: none;">

                Back

              </a>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <footer
      class="text-center text-lg-start"
      style="background-color: #ff008b;">

      <div class="text-center p-3" style="color: whitesmoke;">

        © 2025 Copyright:
        Armilda Fadhilatun Nafiah - 124250028

      </div>

    </footer>

    <!-- Bootstrap -->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js">
    </script>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.min.js">
    </script>

  </body>
</html>