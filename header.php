 <!-- Header -->
    <nav class="navbar navbar-expand-lg" style="background-color: #ff008b;">
      <!-- Container wrapper -->
      <div class="container">
        <!-- Navbar brand -->
        <a class="navbar-brand me-2" href="index.php">
          <img
            src="assets/img/logos.svg"
            height="40"
            alt="Barbie Logo"
            loading="lazy"
            style="margin-top: -1px;"/>
        </a>

        <!-- Collapsible wrapper -->
        <div class="navbar-collapse" id="navbarButtonsExample">
          <!-- Left links -->
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item" style="align-self: center;">
              <a href="index.php" style="text-decoration: none;">
              <span style="font-size: 25px; color: whitesmoke;"
                >Barbie Watch Party</span>
              </a>
            </li>

            <li class="nav-item" style="margin-left: 2rem;">
              <div class="dropdown">
                <button
                  class="btn dropdown-toggle"
                  type="button"
                  data-bs-toggle="dropdown"
                  aria-expanded="false"
                  style="color: white; font-size: 20px;">

                  Year
                </button>
                
                <ul class="dropdown-menu">

                <?php
                $query = mysqli_query($konek, "SELECT DISTINCT tahun FROM movies ORDER BY tahun ASC");

                while($data = mysqli_fetch_assoc($query)){
                  ?>
                <li>
                  <a class="dropdown-item" href="year.php?tahun=<?=  $data['tahun']; ?>">

                    <?= $data['tahun']; ?>
                  </a>

                </li>
                <?php } ?>
                </ul>
              </div>
            </li>

            <li class="nav-item" style="margin-left: 2rem;">
              <div class="dropdown">
                <button
                  class="btn dropdown-toggle"
                  type="button"
                  data-bs-toggle="dropdown"
                  aria-expanded="false"
                  style="color: white; font-size: 20px;">

                  Category

                </button>
                <ul class="dropdown-menu">
                  <?php

                  $dataKategori = mysqli_query($konek, "SELECT DISTINCT kategori FROM movies");
                  
                  while($simpanKategori = mysqli_fetch_assoc($dataKategori)){
                    ?>

                  <li>
                    <a  class="dropdown-item" 
                    href="category.php?kategori=<?=  $simpanKategori['kategori']; ?>" > 

                    <?= $simpanKategori['kategori']; ?>

                    </a>
                    </li>
                  <?php } ?>
                  </ul>
              </div>
            </li>
          </ul>

          <!-- Left links Ikon  -->
          <div class="d-flex align-items-center">

            <?php if(isset($_SESSION['user'])){ ?>
             <a href="user.php">

              <img
              src="assets/img/<?= $_SESSION['foto']; ?>"
              height="40"
              style="
                background-color: rgb(234, 179, 208);
                border-radius: 50%;
                outline: whitesmoke solid;" />
             </a>

      <?php } else { ?>

      <a href="nouser.php">
            <img
              src="assets/img/user.svg"
              height="40"
              style="
                background-color: rgb(234, 179, 208);
                border-radius: 50%;
                outline: whitesmoke solid;" />
                </a>
                <?php } ?>
            
        </div>
        <!-- Collapsible wrapper -->
      </div>
      <!-- Container wrapper -->
    </nav>