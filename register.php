<?php
include 'koneksi.php';
session_start();

if(isset($_POST['register'])){

  $nama = $_POST['nama'];
  $email = $_POST['email'];
  $password = $_POST['password'];
  $repassword = $_POST['repassword'];

  if ($nama == "" || $email == "" || $password == "" || $repassword == ""){
    echo "<script> alert('Data tidak lengkap!'); </script>";

  } else {

    $cek = mysqli_query($konek, "SELECT * FROM user WHERE nama='$nama'");
    $jumlah = mysqli_num_rows($cek);

    if($jumlah > 0){
      echo"<script>alert('Nama sudah digunakan!');</script>";

    }else {

    //cek pw dan pre sama ga
    if($password != $repassword){
      echo "<script>alert('Password dan Repassword tidak sama!');
     </script>";
    }else {

      mysqli_query($konek, "INSERT INTO user VALUES('','$nama','$email','$password','user.svg')");

      // ngarahin ke file login
      header('Location: login.php');
    }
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
      crossorigin="anonymous" />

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
      class="container d-flex justify-content-center mt-3 mb-5 ">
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

          <h3 class="mt-2">REGISTER YOUR ACCOUNT</h3>
          <hr class="line" />
          <div class="form-floating mb-3 mt-3">
            <input
              type="name"
              class="form-control"
              id="floatingInput"
              name="nama"
              placeholder=""/>

            <label for="floatingInput">Name</label>
          </div>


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

          <div class="form-floating mb-3 mt-3">
            <input
              type="password"
              class="form-control"
              id="floatingInput"
              name="repassword"
              placeholder=""/>
            <label for="floatingInput">Re-Password</label>
          </div>

          
          <div class="profile mt-3 mb-3" style="text-align: right;">
            <button type="submit" name="register" class="btn px-5 watch">Submit</button>
          </div>

          <small class="mt-4"
            >Already have any account?
            <a href="login.php" style="color: #ff008b;">Login here!</a>
            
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
        background-color: #ff008b;">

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
