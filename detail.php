<?php 

include 'koneksi.php';
session_start();

$id = $_GET['id'];
$detail = mysqli_query($konek, "SELECT * FROM movies WHERE id='$id'");

$movie = mysqli_fetch_assoc($detail);
?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8"/>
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
    <!-- Manggil Header -->
    <?php
    include 'header.php';
    ?>

    <!-- Detail -->
    <div class="container mt-5">
      <div class="row">
        <!-- Product Images -->
        <div class="col-3 mb-4">
          <img
            src="assets/movie/<?=  $movie['foto']; ?>"
            style="width: -webkit-fill-available;"/>
        </div>

        <!-- Product Details -->
        <div class="col">
          <h2 class="mb-3"><?= $movie['judul']; ?></h2>
          <div class="btn-group mb-3" role="group" aria-label="Color selection">
            <label
              class="btn"
              style="
                background-color: #ff008b;
                outline: #ff008b solid;
                color: whitesmoke;">
                <?= $movie['tahun']; ?></label>

            <label
              class="btn"
              style="
                background-color: rgb(234, 179, 208);
                outline: #ff008b solid;">
                <?=  $movie['kategori']; ?></label>

          </div>
          <p class="mb-4" style="font-size: 18px; text-align: justify; font-family: monospace;">
            <?= $movie['sinopsis']; ?>
          </p>


          <div class="mb-3">
            
            <!-- ini yang diubah yyy -->
             <a href="watch.php?id=<?= $movie['id']; ?>"
              class="btn watch">

              Watch Now!

             </a>
          </div>
        </div>
      </div>
    </div>
    <!-- Detail -->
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
      crossorigin="anonymous">
    </script>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.min.js"
      integrity="sha384-RuyvpeZCxMJCqVUGFI0Do1mQrods/hhxYlcVfGPOfQtPJh0JCw12tUAZ/Mv10S7D"
      crossorigin="anonymous">
    </script>
  </body>
</html>
