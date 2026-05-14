<?php
include 'koneksi.php';
session_start();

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
    </style>
  </head>


  <body>
    <!-- Manggil HEADER-->
     <?php include 'header.php'; ?>
    <!-- Banner -->
    <div
      class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center"
      style="background-color: whitesmoke;">
      <div class="col-md-6 p-lg-5 mx-auto my-5">
        <h1 class="display-3 fw-bold">
          You Can Be
          <span style="background-color: #ff008b; color: whitesmoke;"
            >Everything</span>!
        </h1>
        <h3 class="fw-normal text-muted mb-3">
          <span style="color: #ff008b;">
            <img src="assets/profile-pict/1.svg" width="50" />Barbie</span>
              Ready to Make Your Day
        </h3>
      </div>
    </div>
    <!-- Banner -->

    <!-- Terbaru -->
    <div class="container py-5" id="featured-3">
      <h2 class="pb-2 border-bottom">Latest Movie</h2>
      <div class="row g-4 py-5 row-cols-1 row-cols-lg-3">

      <?php
       $latestMovie = mysqli_query($konek, "SELECT * FROM movies ORDER BY tahun DESC LIMIT 3");

       while($movie = mysqli_fetch_assoc($latestMovie)){
      ?>
      
        <div class="feature col" style="text-align: center;">
          <div class="feature-icon d-inline-flex align-items-center justify-content-center text-bg-primary bg-gradient fs-2 mb-3">
          <a href="detail.php?id=<?= $movie['id']; ?>">
            <img src="assets/movie/<?= $movie['foto']; ?>" width="260" />
          </a>
          </div>

          <h3><?= $movie['judul']; ?></h3>

          <a href="detail.php?id=<?= $movie['id']; ?>" style="color: gray; text-decoration: none;">
            See Detail ->
          </a>
        </div>
        <?php } ?>
      </div>
    </div>



    <!-- Terbaru -->
    <!-- Fairytale -->
    <div class="container py-5" id="featured-3">
      <h2 class="pb-2 border-bottom">
        Get Your Sparkle On, Show This World Where You Belong
        <span>&#127775;</span>
      </h2>

      <div class="row g-4 py-5 row-cols-1 row-cols-lg-3">

      <?php

      $fashionMovie = mysqli_query($konek, "SELECT * FROM movies WHERE kategori='Fashion' LIMIT 3");

      while($fashion = mysqli_fetch_assoc($fashionMovie)){
        ?>

        <div class="feature col" style="text-align: center;">
          <div class="feature-icon d-inline-flex align-items-center justify-content-center text-bg-primary bg-gradient fs-2 mb-3" >

            <a href="detail.php?id=<?= $fashion['id']; ?>">
            <img src="assets/movie/<?= $fashion['foto']; ?>" width="260" />
            </a>
          </div>

          <h3><?= $fashion['judul']; ?></h3>

          <a href="detail.php?id=<?= $fashion['id']; ?>" style="color: gray; text-decoration: none;">
            See Detail ->
          </a>
        </div>

        <?php } ?>
      </div>
    </div>
       
    <!-- Fairytale -->
    <!-- Watch Now -->
    <div class="position-relative overflow-hidden m-md-3 text-center"
      style="background-color: whitesmoke;">

      <div class="col-md-6 p-lg-5 mx-auto my-1">
        <img src="assets/profile-pict/1.svg" width="100" />
        <h1 class="display-3 fw-bold">
          Watch
          <span style="color: #ff008b;">Barbie</span> Now!
        </h1>
      </div>
    </div>
    
    <!-- Watch Now -->
    <!-- Footer -->
    <footer
      class="text-center text-lg-start"
      style="background-color: #ff008b;">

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
      crossorigin="anonymous"></script>
  </body>
</html>
