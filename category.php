<?php
include('hider.php');
?>

<div class="homestay-box">
   <Br>
<H1>List Homestay</H1>
</div>
 
   
   <div class="homestays-container">
   <?php 
   if (!empty($search) && mysqli_num_rows($searchResult) > 0) {
       while ($postItems = mysqli_fetch_array($searchResult)) {
           ?>
           <div class="homestay">
               <a href="post.php?title=<?= $postItems['slug'];?>" class="text-decoration-none">
                   <img src="uploads/posts/<?= $postItems['image'] ?>" />
                   <div class="title"><?= $postItems['name'];?></div>
                   <label class="text-dark me-2">Posted On: <?= date('d-M-Y', strtotime($postItems['created_at'])); ?></label>
                   <?= $postItems['description']; ?>
               </a>
           </div>
           <?php
       }
   } elseif (!empty($search) && mysqli_num_rows($searchResult) === 0) {
       ?>
       <h4>No Post Available</h4>
       <?php
   } elseif (isset($_GET["title"])) {
       $slug = mysqli_real_escape_string($con, $_GET["title"]);
       $limit = 8;

       if (isset($_GET['page'])) {
          $page = $_GET['page'];
       } else {
          $page = 1;
       }

       $offset = ($page - 1) * $limit;

       $category = "SELECT id,slug FROM categories WHERE slug='$slug' ";
       $category_run = mysqli_query($con, $category);

       if (mysqli_num_rows($category_run) > 0) {
          $categoryItem = mysqli_fetch_array($category_run);
          $category_id = $categoryItem['id'];

          $posts = "SELECT * FROM posts WHERE category_id='$category_id' LIMIT $offset, $limit ";
          $posts_run = mysqli_query($con, $posts);
          

          if (mysqli_num_rows($posts_run) > 0) {
             while ($postItems = mysqli_fetch_array($posts_run)) {
                ?>
                <div class="homestay">
                   <a href="post.php?title=<?= $postItems['slug'];?>" class="text-decoration-none">
                      <img src="uploads/posts/<?= $postItems['image'] ?>" />
                      <div class="title"><?= $postItems['name']; ?></div>
                      <label class="text-dark me-2">Posted On: <?= date('d-M-Y', strtotime($postItems['created_at'])); ?></label>
                     <div class="description"> <?= $postItems['description']; ?> </div>
                   </a>
                </div>
                <?php
             }

             $post = "SELECT COUNT(*) FROM posts WHERE category_id='$category_id'";
             $posts_run = mysqli_query($con, $post);
             $total_rows = mysqli_fetch_array($posts_run);
             $total_page = ceil($total_rows[0] / $limit);
          ?>
         
          <?php
          } else {
             ?>
             <h4>No Post Available</h4>
             <?php
          }
       } else {
          ?>
          <h4>No Such Category Found</h4>
          <?php
       }
    } else {
       ?>
       <h4>No Such URL Found</h4>
       <?php
    }
    ?>
 </div>
 <!-- Bagian pagination -->
 <?php if (!empty($_GET["search"])) { ?>
            <p></p>
         <?php } else { ?>
            <div class="pagination">
               <div class="pagination fixed-pagination">
                  <a href="?title=<?= $slug ?>&page=<?= $total_page ?>">First</a>
                  <?php
                  for ($i = $total_page; $i >= 1; $i--) {
                     echo '<a href="?title=' . $slug . '&page=' . $i . '">' . $i . '</a>';
                  }
                  ?>
                  <a href="?title=<?= $slug ?>&page=1">Last</a>
               </div>
            </div>
         <?php } ?>


<?php
include('futer.php');   
?>

