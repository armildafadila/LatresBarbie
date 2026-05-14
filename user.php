<?php
include 'koneksi.php';
session_start();

//klo gaad user atau akunya
if(!isset($_SESSION['user'])){
  header("Location: nouser.php");
  exit;
}

$email = $_SESSION['email'];
$data = mysqli_query($konek, "SELECT * FROM user WHERE email='$email'");

$user = mysqli_fetch_assoc($data);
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
      rel="stylesheet"
      integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT"
      crossorigin="anonymous"/>

    <style>
      body {
        background-color: rgb(234, 179, 208);
        font-family: "Lucida Sans", "Lucida Sans Regular", "Lucida Grande",
          "Lucida Sans Unicode", Geneva, Verdana, sans-serif;
      }
      .here {
        background-color: #ff008b;
        color: whitesmoke;
      }
      .watch {
        background-color: #ff008b;
        outline: #ff008b solid;
        color: whitesmoke;
      }
      .watch:hover {
        background-color: none;
        color: black;
      }
    </style>
  </head>
  <body>
    <!-- Header -->
   <?php include 'header.php';

   ?>

    <!-- Header -->
    <!-- User -->
    <div
      class="container d-flex justify-content-center position-absolute top-50 start-50 translate-middle">
      <div class="card p-3 py-4">
        <div class="text-center">

        <!--foto profil -->
          <img
            src="assets/img/<?= $user['foto']; ?>"
            width="100"
            class="rounded-circle"
            style="
              background-color: rgb(234, 179, 208);
              outline: whitesmoke solid;"/>

         <!-- ubah nama   -->
          <h3 class="mt-2"><?=  $user['nama'] ?></h3>
          <span class="mt-1 clearfix"><?=  $user['email']; ?></span>

          <hr class="line"/>

          <small class="mt-4"
            >Happy watching Barbie! Hope this website bring back your
            childhood!</small>

          <div class="profile mt-3">
            <a href="update.php" class="btn px-5 watch">Update Profile</a>

            <a href="logout.php" class="btn px-5 watch" style="margin-left: 1rem;" onclick="return confirm('Yakin mau Logout?')">
              Log Out
           </a>
          </div>
          <div class="profile mt-3"></div>
        </div>
      </div>
    </div>
    <!-- Detail -->

    <!-- Footer -->
    <footer
      class="text-center text-lg-start"
      style="
        background-color: #ff008b;
        position: fixed;
        bottom: 0;
        width: 100%;">

      <!-- Copyright -->
      <div class="text-center p-3" style="color: whitesmoke;">
        © 2025 Copyright: Armilda Fadhilatun Nafiah - 124250028
      </div>
      <!-- Copyright -->
    </footer>
    <!-- Footer -->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
      crossorigin="anonymous"></script>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.min.js"
      integrity="sha384-RuyvpeZCxMJCqVUGFI0Do1mQrods/hhxYlcVfGPOfQtPJh0JCw12tUAZ/Mv10S7D"
      crossorigin="anonymous"
    ></script>
  </body>
</html>
