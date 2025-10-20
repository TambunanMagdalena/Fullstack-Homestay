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
   <title>Homestay Mahal</title>
   <link rel="stylesheet" href="css/list.css">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
   <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css">
   <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Cookie" rel="stylesheet" type="text/css">
   <link rel="stylesheet" href="assets/css/bootstrap5.min.css">
   <link rel="stylesheet" href="assets/css/custom.css">    
   <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>
<body>
   <nav>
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

     
      <form action="category.php">
         <input type="text" name="search" value ="<?php if(isset($_GET['search'])){echo $_GET['search']; }?> "class="form-control" placeholder="Search" required>
         <button type="submit" class="fas fa-search"></button>
      </form>
   </nav>

   <!-- navlinks -->


   <!-- navlinks -->
