<?php

include 'koneksi.php';
session_start();

$tahun =$_GET['tahun'];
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
    </style>
  </head>
  <body>
    <!-- Header -->
    <?php include 'header.php'; ?> 
    
    <!-- Banner -->
    <div
      class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center"
      style="background-color: whitesmoke;">

      <div class="col-md-6 mx-auto">
        <h1 class="display-3 fw-bold">
          <span style="background-color: #ff008b; color: whitesmoke;"
            ><?=  $tahun; ?>
            </span>
          <br/>
          <span style="color: #ff008b;">
            <img src="assets/profile-pict/1.svg" width="100" />Barbie</span>
          Movie!
        </h1>
      </div>
    </div>
    <!-- Banner -->
    <!-- Year -->
    <div class="container py-5" id="featured-3">
      <div class="row g-4 py-5 row-cols-1 row-cols-lg-3">

      <?php 

      $tahunMovie = mysqli_query($konek, "SELECT * FROM movies WHERE tahun='$tahun'");

      while($movie = mysqli_fetch_assoc($tahunMovie)){
      ?>

      <div class="feature col" style="text-align: center;">
        <div class="feature-icon d-inline-flex align-items-center justify-content-center text-bg-primary bg-gradient fs-2 mb-3">


        <a href="detail.php?id=<?= $movie['id']; ?>">
          <img src="assets/movie/<?= $movie['foto']; ?>" width="260" />
        </a>
        </div>

        <h3><?= $movie['judul']; ?></h3>
        <a href="detail.php?id=<?=  $movie['id']; ?>" style="color: gray; text-decoration: none;" >

            See Detail ->

      </a>
      </div>
       

      <?php } ?>
      </div>
       
    <!-- Year -->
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
      crossorigin="anonymous"
    ></script>
  </body>
</html>
