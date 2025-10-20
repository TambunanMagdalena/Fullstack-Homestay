<?php
session_start();
include "admin/config/dbcon.php";

// Fungsi untuk melakukan pencarian
function searchPosts($search)
{
    global $con;
    $query = "SELECT * FROM posts WHERE name LIKE '%$search%' OR description LIKE '%$search%'";
    $result = mysqli_query($con, $query);
    return $result;
}

$search = isset($_GET['search']) ? $_GET['search'] : '';

// Mengecek apakah ada kata kunci pencarian
if (!empty($search)) {
    $searchResult = searchPosts($search);
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
   <meta charset="utf-8">
   <title>Informasi Homestay</title>
   <link rel="stylesheet" href="css/style.css">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
   <link rel="stylesheet" href="http://maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css">
   <link href="http://fonts.googleapis.com/css?family=Cookie" rel="stylesheet" type="text/css">
</head>
<body>
   <nav>
      <div class="menu-icon">
         
      </div>
      <div class="logohs">
         <img src="image/homesTAY.png" alt="Logo" />
      </div>
      <div class="nav-items">
      <li><a href="login.php">Login</a></li>

   <li><a href="home.php">Home</a></li>
   <li><a href="about-us.php">About</a></li>
   <li class="dropdown">
      <a href="#" class="dropbtn">Homestay <i class="fa fa-caret-down"></i></a>
      <div class="dropdown-content">
    

         <?php
         $navbarCategory = "SELECT * FROM categories WHERE navbar_status='0' AND status='0'";
         $navbarCategory_run = mysqli_query($con, $navbarCategory);

         if (mysqli_num_rows($navbarCategory_run) > 0) {
            foreach ($navbarCategory_run as $navItems) {
               ?>
               <a href="category.php?title=<?= $navItems["slug"] ?>"><?= $navItems["name"] ?></a>
               <?php
            }
         }
         ?>
      </div>
   </li>
</div>

       
        
      </div>
   
      <form action="category.php">
         <input type="text" name="search" value ="<?php if(isset($_GET['search'])){echo $_GET['search']; }?> "class="form-control" placeholder="Search" required>
         <button type="submit" class="fas fa-search"></button>
      </form>
   </nav>

   <!-- navlinks -->


<div class="slider">
   <!-- fade css -->
   <div class="myslide " style="display:none;">
      <div class="txt">
         <h1>Welcome!</h1>
         <p>SELAMAT DATANG<br>di website informasi Homestay Toba</p>
      </div>
      <img src="image/lektoba1.jpg" style="width: 100%; height: 100%;">
   </div>

   <div class="myslide " style="display:none;">
      <div class="txt">
         <h1>Welcome!</h1>
         <p>SELAMAT DATANG<br>di website informasi Homestay Toba</p>
      </div>
      <img src="image/new1.jpg" style="width: 100%; height: 100%;">
   </div>

   <div class="myslide " style="display:none;">
      <div class="txt">
         <h1>Welcome!</h1>
         <p>SELAMAT DATANG<br>di website informasi Homestay Toba</p>
      </div>
      <img src="image/lektoba3.webp" style="width: 100%; height: 100%;">
   </div>

   <div class="myslide " style="display:none;">
      <div class="txt">
         <h1>Welcome!</h1>
         <p>SELAMAT DATANG<br>di website informasi Homestay Toba</p>
      </div>
      <img src="image/lektoba4.jpg" style="width: 100%; height: 100%;">
   </div>

   <div class="myslide " style="display:none;">
      <div class="txt">
         <h1>Welcome!</h1>
         <p class="pslide">SELAMAT DATANG<br>di website informasi Homestay Toba</p>
      </div>
      <img src="image/lektoba1.jpg" style="width: 100%; height: 100%;">
   </div>
   <!-- /fade css -->

   <!-- onclick js -->
   <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
   <a class="next" onclick="plusSlides(1)">&#10095;</a>

   <div class="dotsbox" style="text-align:center">
      <span class="dot" onclick="currentSlide(1)"></span>
      <span class="dot" onclick="currentSlide(2)"></span>
      <span class="dot" onclick="currentSlide(3)"></span>
      <span class="dot" onclick="currentSlide(4)"></span>
      <span class="dot" onclick="currentSlide(5)"></span>
   </div>
   <!-- /onclick js -->
</div>

   <!-- packages -->
   <div class="packages">
      <section class="packages" id="packages">
         <h1>
            RECOMMENDATION
         </h1>
         <p class="satu">Berikut adalah Homestay Rekomendasi Dari Danau Toba</p>

         <?php
   $limit = 6;
   $posts = "SELECT * FROM posts where rekomendasi = '1' LIMIT $limit";
   $posts_run = mysqli_query($con, $posts);

   if(mysqli_num_rows($posts_run) > 0) {
      $counter = 0; // Inisialisasi counter untuk menghitung jumlah data pada setiap baris
      echo '<div class="box-container">'; // Membuka div container untuk setiap baris

      foreach($posts_run as $postItems) {
         if ($counter % 3 == 0 && $counter > 0) {
            echo '</div>'; // Menutup div container saat mencapai batas 3 data pada baris sebelumnya
            echo '<div class="box-container">'; // Membuka div container untuk baris baru
         }

         // Menampilkan data homestay rekomendasi
         ?>
         <div class="box">
            <?php if($postItems['image'] != null) : ?>
               <img src="uploads/posts/<?= $postItems['image'] ?>" class="w-100" alt="<?= $postItems['name']; ?>" />
            <?php endif; ?>
            <div class="content2">
               <h3><i class="fas fa-map-marker-alt"></i> <?= $postItems['name']; ?> </h3>
               <p><?= $postItems['meta_description']; ?></p>
            </div>
            <br>
            <p>Start From : </p>
            <div class="price"><?= $postItems['harga']; ?></div>
            <a href="post.php?title=<?= $postItems['slug'];?>" class="btn1">Selengkapnya</a>
         </div>
         <?php

         $counter++; // Meningkatkan counter setelah menampilkan setiap data
      }

      echo '</div>'; // Menutup div container untuk baris terakhir
   }
   ?>

      </section>
   </div>

   <script>
   // Tambahkan script JavaScript untuk slideshow dan fungsi lainnya di sini
   
  var slideIndex = 0;
  showSlides();

  function showSlides() {
    var i;
    var slides = document.getElementsByClassName("myslide");
    for (i = 0; i < slides.length; i++) {
      slides[i].style.display = "none";
    }
    slideIndex++;
    if (slideIndex > slides.length) {
      slideIndex = 1;
    }
    slides[slideIndex - 1].style.display = "block";
    setTimeout(showSlides, 3000); // Ubah angka 2000 sesuai dengan kecepatan slide yang diinginkan (dalam milidetik)
  }
</script>

