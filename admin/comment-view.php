<?php
include "authentication.php";
include "includes/header.php";
?>

<div class="container-fluid px-4">

    <div class="row mt-4">
        <div class="col-md-12">

            <?php include('message.php'); ?>

            <div class="card">
                <div class="card-header">
                    <h4>View Post
                        <a href="post-add.php" class="btn btn-primary float-end">Add Post</a>
                    </h4>
                </div>
                <div class="card-body">

                    <div class="table-responsive">
                        <table id="myDataTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Post_id</th>
                                    <th>Name</th>
                                    <th>Comment</th>
                                    <th>Created At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $comment = "SELECT * FROM comments";
                                $comment_run = mysqli_query($con, $comment);

                                if (mysqli_num_rows($comment_run) > 0) {
                                    foreach ($comment_run as $comment) {
                                ?>
                                        <tr>
                                            <td><?= $comment['id'] ?></td>
                                            <td><?= $comment['post_id'] ?></td>
                                            <td><?= $comment['name'] ?></td>
                                            <td><?= $comment['comment'] ?></td>
                                            <td><?= $comment['created_at'] ?></td>
                                            <td>
                                                <form action="code.php" method="POST">
                                                    <input type="hidden" name="comment_id" value="<?= $comment['id'] ?>">
                                                    <button type="submit" name="comment_delete_btn" class="btn btn-danger">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                <?php
                                    }
                                } else {
                                ?>
                                    <tr>
                                        <td colspan="6">No Record Found</td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?php
include "includes/footer.php";
include "includes/scripts.php";
?>
