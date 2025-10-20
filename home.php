<?php
include('admin/config/dbcon.php');
include('hider2.php');
?>


 

   </body>
   </html>



   <script src="js/sekrip.js"></script>
   <!-- Home About -->
      <section class="home-about">

   <div class="imageabout">
      <img src="image/itdel.jpg" alt="" srcset="">
   </div>

   <div class="content4">
      <h3>about us</h3>
      <p>Dengan koleksi homestay yang beragam, kami menawarkan pilihan yang sesuai dengan preferensi dan kebutuhan Anda. Mulai dari homestay yang terletak di tepi danau dengan pemandangan yang menakjubkan, hingga homestay yang terletak di desa-desa tradisional yang tenang, kami mencoba untuk menyediakan opsi yang sesuai dengan berbagai preferensi wisatawan.</p>
      <a href="about-us.php" class="btn"> Read More </a>
   </div>

   <!-- home about end -->

   <!-- Terpopuler start -->
 
<!-- Terpopuler start -->
<!-- packages -->
<div class="packages">
   <section class="packages" id="packages">
      <h1>
         Mungkin Anda Suka
      </h1>
      <p class="satu">Berikut List Yang Mungkin anda Suka</p>

      <?php
      $limit1 = 3;
      $posts1 = "SELECT * FROM posts where rekomendasi = 'Ya' LIMIT $limit1";
      $posts_run1 = mysqli_query($con, $posts1);

      if (mysqli_num_rows($posts_run1) >= 3) {
         $counter = 0; // Inisialisasi counter untuk menghitung jumlah data pada setiap baris
         echo '<div class="box-container">'; // Membuka div container untuk baris pertama

         foreach ($posts_run1 as $postItems1) {
            // Menampilkan data homestay rekomendasi
            ?>
            <div class="box">
               <?php if ($postItems1['image'] != null) : ?>
                  <img src="uploads/posts/<?= $postItems1['image'] ?>" class="w-100" alt="<?= $postItems1['name']; ?>" />
               <?php endif; ?>
               <div class="content2">
                  <h3><i class="fas fa-map-marker-alt"></i> <?= $postItems1['name']; ?> </h3>
                  <p><?= $postItems1['description']; ?></p>
               </div><br><br>
               <p>Start From : </p>
            <div class="price"><?= $postItems['harga']; ?></div>
            <a href="post.php?title=<?= $postItems['slug'];?>" class="btn1">Selengkapnya</a>
         </div>
            <?php

            $counter++; // Meningkatkan counter setelah menampilkan setiap data

            if ($counter % 3 == 0) {
               echo '</div>'; // Menutup div container saat mencapai batas 3 data pada baris
               
               if ($counter != mysqli_num_rows($posts_run1)) {
                  echo '<div class="box-container">'; // Membuka div container untuk baris baru jika masih ada data yang tersisa
               }
            }
         }

         echo '</div>'; // Menutup div container untuk baris terakhir
      }
      ?>

   </section>
</div>





   <!-- Mungkin Anda suak -->

<!-- footer start -->
 <footer class="footer-distributed">

<div class="footer-left">
    <h3>Homestay</h3>

    <p class="footer-links">
        <a href="home.php">Home</a>
        |
        <a href="about-us.php">About</a>
        |
        <a href="category.php">Homestay</a>

    </p>

    <p class="footer-company-name">Copyright © 2023 <strong>Homestay</strong> All rights reserved</p>
</div>

<div class="footer-center">
    <div>
        <i class="fa fa-map-marker"></i>
        <p><span>Laguboti</span>
            Toba</p>
    </div>

    <div>
        <i class="fa fa-phone"></i>
        <p>+62 821 6695 7250</p>
    </div>
    <div>
        <i class="fa fa-envelope"></i>
        <p><a href="mailto:sagar00001.co@gmail.com">jonathannapitu3@gmail.com
        </a></p>
    </div>
</div>
<div class="footer-right">
    <p class="footer-company-about">
        <span>Tentang Website</span>
        <strong>Homestay Web</strong> Adalah website yang berisi tentang informasi homestay yang ada 
        di daerah danau toba.
    </p>
    <div class="footer-icons">
        <a href="#"><i class="fa fa-facebook"></i></a>
        <a href="#"><i class="fa fa-instagram"></i></a>
        <a href="#"><i class="fa fa-linkedin"></i></a>
        <a href="#"><i class="fa fa-twitter"></i></a>
        <a href="#"><i class="fa fa-youtube"></i></a>
    </div>
</div>

</footer>
 <!-- footer end -->
  </body>
</html>