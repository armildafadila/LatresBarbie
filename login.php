<?php
include 'koneksi.php';
session_start();

// cek tombol login ditekan apa belum
if(isset($_POST['login'])){
// mengambil data
$email = $_POST['email'];
$password = $_POST['password'];

if($email == "" || $password == ""){
  echo "Data Tidak Lengkap!";
}else {

$data = mysqli_query($konek, "SELECT * FROM user WHERE email='$email' AND password = '$password'");

$cek = mysqli_num_rows($data);

if($cek > 0){

$user = mysqli_fetch_assoc($data);
$_SESSION['user'] = $user['nama'];
$_SESSION['foto'] = $user['foto'];
$_SESSION['email'] = $user['email'];
$_SESSION['status'] = "login";

// klo udah berhasil login arahin ke hlmn utama
header("Location: index.php");

} else {
  echo "<script> alert('email atau password salah'); </script>";
  }
 }
}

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
        <form method="POST">
        <div class="text-center">
          <img
            src="assets/img/user.svg"
            width="100"
            class="rounded-circle"
            style="
              background-color: rgb(234, 179, 208);
              outline: whitesmoke solid;"/>

          <h3 class="mt-2">LOGIN</h3>
          <hr class="line" />
          <div class="form-floating mb-3 mt-3">
            <input
              type="email"
              class="form-control"
              id="floatingInput"
              name="email"
              placeholder=""/>

            <label for="floatingInput">Email address</label>
          </div>

          <div class="form-floating">
            <input
              type="password"
              class="form-control"
              id="floatingPassword"
              name="password"
              placeholder=""/>


            <label for="floatingPassword">Password</label>
          </div>
          <div class="profile mt-3 mb-3" style="text-align: right;">

            <button type="submit" name="login" class="btn px-5 watch">Submit</button>
        
          </div>
          <small class="mt-4"
            >Don't have any account?

            <a href="register.php" style="color: #ff008b; text-decoration: none;"> Register here!</a>
            </small>
        </div>
        </form>
      </div>
    </div>
    <!-- User -->

    <!-- Footer -->
    <footer
      class="text-center text-lg-start"
      style="
        background-color: #ff008b;
        position: fixed;
        bottom: 0;
        width: 100%; ">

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
