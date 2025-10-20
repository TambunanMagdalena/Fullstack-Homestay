<?php
include "hider.php";
include "admin/config/dbcon.php";
?>



      <div class="all post">
      <?php
      if (isset($_GET['title'])) {
         $slug = mysqli_real_escape_string($con, $_GET['title']);

         $limit = 5;
         
         $posts = "SELECT * FROM posts WHERE slug='$slug'";
         $posts_run = mysqli_query($con, $posts);

         if(mysqli_num_rows($posts_run) > 0) {
            foreach($posts_run as $postItems) {
               ?>
               <div class="headerpost">
                  <h1><?=$postItems['name'];?></h1>
               </div>

               <div class="container-p">
               
   <div class="post-img">
      <div class="main-img" style="width: 50%;">
         <?php if($postItems['image'] != null) : ?>
            <img src="uploads/posts/<?= $postItems['image'] ?>" style="width: 600px; height: 400px;" alt="<?=$postItems['name'];?>" />
         <?php endif; ?>
      </div>
      <div class="lokasi" style="width: 50%;">
         <h2><?=$postItems['name'];?></h2>
         <h4>Informasi</h4>
         <p>Kabupaten: <?= $postItems['kabupaten']; ?></p>
         <p>Jalan: <?= $postItems['jalan']; ?></p>
         <p>Kecamatan: <?= $postItems['kecamatan']; ?></p>
         <p>Harga: <?= $postItems['harga']; ?></p>
         <p>No Telepon: <?= $postItems['nohp']; ?></p>


      </div>
   </div>

   <div class="gallery">
      <?php if($postItems['image1'] != null) : ?>
         <img src="uploads/posts/<?= $postItems['image1'] ?>" class="gallery-item" alt="<?=$postItems['name'];?>" />
      <?php endif; ?>

      <?php if($postItems['image2'] != null) : ?>
         <img src="uploads/posts/<?= $postItems['image2'] ?>" class="gallery-item" alt="<?=$postItems['name'];?>" />
      <?php endif; ?>

      <?php if($postItems['image3'] != null) : ?>
         <img src="uploads/posts/<?= $postItems['image3'] ?>" class="gallery-item" alt="<?=$postItems['name'];?>" />
      <?php endif; ?>
   </div>


                  <!-- Latest Post --> 
                  <div class="latestpost">
                  
                  </div>

                <!--Letest Post end  -->
                  <div class="description-p">
                     <h3>DESCRIPTION</h3> 
                     <?=$postItems['description'];?>
                  </div>
                  <div class="fasilitas-p">
                     <h3>Fasilitas</h3>
                     <?=$postItems['fasilitas'];?>
                  </div>
                  <div class="map">
                     <h3>Location</h3>
                     <?php
                     $latitude = $postItems['latitude'];
                     $longitude = $postItems['longitude'];
                     ?>
                     <iframe width="100%" height="500" src="https://maps.google.com/maps?q=<?php echo $latitude; ?>,<?php echo $longitude; ?>&output=embed"></iframe>
                  </div>
                  <?php
                  // Ambil data komentar dari database berdasarkan post_id
                  $comments_query = "SELECT * FROM comments WHERE post_id='{$postItems['id']}'";
                  $comments_result = mysqli_query($con, $comments_query);
                  ?>
                
                  <?php
               // Ambil data komentar dari database berdasarkan post_id
               $comments_query = "SELECT * FROM comments WHERE post_id='{$postItems['id']}'";
               $comments_result = mysqli_query($con, $comments_query);
       
               // Memeriksa jumlah komentar
               $total_comments = mysqli_num_rows($comments_result);
               $comments_per_page = 8;
               $total_pages = ceil($total_comments / $comments_per_page);
       
               // Menentukan halaman yang aktif
               $current_page = isset($_GET['page']) ? $_GET['page'] : 1;
               $start = ($current_page - 1) * $comments_per_page;
               $end = $start + $comments_per_page;
       
               // Mengambil data komentar dengan batasan halaman
               $comments_query = "SELECT * FROM comments WHERE post_id='{$postItems['id']}' LIMIT $start, $comments_per_page";
               $comments_result = mysqli_query($con, $comments_query);
               ?>
       
               <h3>Comments</h3>
               <?php
               if (mysqli_num_rows($comments_result) > 0) {
                 while ($comment = mysqli_fetch_assoc($comments_result)) {
                   ?>
                   <div class="comment">
                     <div class="comment-author">
                       <h4><?= $comment['name']; ?></h4>
                     </div>
                     <div class="comment-content">
                       <p><?= $comment['comment']; ?></p>
                     </div>
                   </div>
                   <?php
                 }
               } else {
                 echo "<p>No comments yet.</p>";
               }
             ?>

        <!-- Pagination -->
        <div class="pagination">
          <?php
          for ($i = 1; $i <= $total_pages; $i++) {
            if ($i == $current_page) {
              echo '<span class="current-page">' . $i . '</span>';
            } else {
              echo '<a href="post.php?title=' . $slug . '&page=' . $i . '">' . $i . '</a>';
            }
          }
          ?>
        </div>

             
              <div class="comment-form">
  <h3>Add a Comment</h3>
  <form action="add_comment.php?title=<?= $slug; ?>" method="POST">
    <input type="hidden" name="post_id" value="<?= $postItems['id'] ?>">
    <div>
      <label for="name">Name:</label>
      <input type="text" name="name" required>
    </div>
    <div>
      <label for="comment">Comment:</label>
      <textarea name="comment" rows="4" required></textarea>
    </div>
    <button type="submit">Submit</button>
  </form>
</div>

       

               <?php
               
            }
         } else {
            ?>
            <h4>No Such Post Found</h4>
            <?php
         }
      } else {
         ?>
         <h4>No Such URL Found</h4>
      <?php
      }
      ?>
      </div>
   
   <div id="myModal" class="modal">
      <span class="modal-close">&times;</span>
      <img class="modal-content" id="modalImg" alt="Gallery Image">
   </div>
      <!-- packages -->
      <div class="packages">
      <section class="packages" id="packages">
         <h1>
            MUNGKIN KAMU TERTARIK
         </h1>
       

         <?php
   $limit = 3;
   $posts = "SELECT * FROM posts where category_id = '8' LIMIT $limit";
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
               <p><?= $postItems['description']; ?></p>
            </div>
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
      const galleryItems = document.querySelectorAll('.gallery-item');
      const modal = document.getElementById('myModal');
      const modalImg = document.getElementById('modalImg');
      const span = document.getElementsByClassName('modal-close')[0];

      galleryItems.forEach((item) => {
         item.addEventListener('click', () => {
            modal.style.display = 'block';
            modalImg.src = item.src;
         });
      });

      span.onclick = function() {
         modal.style.display = 'none';
      };

      modal.onclick = function(event) {
         if (event.target === modal) {
            modal.style.display = 'none';
         }
      };

      
   </script>
</html>

<?php
include('futer.php');   
?>

