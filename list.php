<!--
<?php
session_start();
include('admin/config/dbcon.php')

?> -->
<!DOCTYPE html>
<html>
<head>
  <title>Homestay Mahal</title>
  <!DOCTYPE html>
<!-- Created By CodingNepal -->
<html lang="en" dir="ltr">
   <head>
      <meta charset="utf-8">
      <title>Responsive Navbar with Search Box | CodingNepal</title>
      <link rel="stylesheet" href="css/list.css">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
      <link rel="stylesheet" href="http://maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css">
    <link href="http://fonts.googleapis.com/css?family=Cookie" rel="stylesheet" type="text/css">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/bootstrap5.min.css">
    <link rel="stylesheet" href="assets/css/custom.css">
    
   </head>
   <body>
      <nav>
         <div class="menu-icon">
            <span class="fas fa-bars"></span>
         </div>
         <div class="logo">
            Homestay
         </div>
         <div class="nav-items">
            <li><a href="#">Home</a></li>
            <li><a href="#">About</a></li>
            <li><a href="#">Blogs</a></li>
            <li><a href="#">Contact</a></li>
            <li><a href="#">Feedback</a></li>
         </div>
         <div class="search-icon">
            <span class="fas fa-search"></span>
         </div>
         <div class="cancel-icon">
            <span class="fas fa-times"></span>
         </div>
         <form action="#">
            <input type="search" class="search-data" placeholder="Search" required>
            <button type="submit" class="fas fa-search"></button>
         </form>
      </nav>
      </div>
      
</head>
<body>
   <div class ="categorylist">
      <?php
      
      $navbarCategory = "SELECT * FROM categories WHERE navbar_status='0' AND status='0'";
      $navbarCategory_run = mysqli_query($con, $navbarCategory);

      if(mysqli_num_rows($navbarCategory_run) > 0)
      {
         foreach($navbarCategory_run as $navItems)
         {
            ?>
            <li class="nav-item">
               <a class="nav-link" href="category.php?title=<?= $navItems['slug']; ?>"><?= $navItems['name'];?>  </a>
            </li>
           <?php
         }
      }
      ?>
</div>
  <div class="container">
    <h1>Homestay Mahal</h1>
    <div class="homestay">
      <img src="image/hm1.jpg" alt="Homestay Mahal 1">
      <div class="title">Homestay Mewah</div>
      <div class="price">$500/malam</div>
      <div class="description">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed dapibus tempor dolor, vitae auctor ligula. Nulla facilisi. Suspendisse pharetra feugiat nisl, vel ultrices urna scelerisque et. Donec vel finibus felis.</div>
    </div>
    <div class="homestay">
      <img src="image/hm2.jpg" alt="Homestay Mahal 2">
      <div class="title">Homestay Elite</div>
      <div class="price">$700/malam</div>
      <div class="description">Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Phasellus aliquet lacus non erat pellentesque, et bibendum metus tincidunt. Fusce id pulvinar elit.</div>
    </div>
    <div class="homestay">
      <img src="image/hm3.jpg" alt="Homestay Mahal 3">
      <div class="title">Homestay Mewah Plus</div>
      <div class="price">$900/malam</div>
      <div class="description">In hac habitasse platea dictumst. Ut lobortis magna eu velit rutrum finibus. Vivamus sed laoreet nunc. Ut ultricies volutpat ante, non posuere turpis dignissim vel.</div>
    </div>
  </div>
</body>
</html>