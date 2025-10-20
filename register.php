<?php
session_start();
if(isset($_SESSION['auth']))
{
    $_SESSION['message'] = "You are already logged In";
    header("Location: index.php");
    exit(0);
}
include('includes/header.php');
include('includes/navbar.php');

?>
<div class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
    

                <?php include('message.php'); ?>

               <div class="card">
                <div class="card-header">
                    <h4>Registe r</h4>
                </div>
                <div class="card-body">

                <form action="registercode.php" method="POST">
                <div class="form-group mb-3">
                        <label>First Name</label>
                        <input required type="text" name="fname" placeholder ="enter first name "class="form-control">
                    </div>
                    <div class="form-group mb-3">
                        <label>Last Name</label>
                        <input required type="text" name="lname" placeholder ="enter last name "class="form-control">
                    </div>
                    <div class="form-group mb-3">
                        <label>Email ID</label>
                        <input required type="email" name="email" placeholder ="enter email address "class="form-control">
                    </div>
                    <div class="form-group mb-3">
                        <label>Password</label>
                        <input required type="password" name="password" placeholder ="enter password "class="form-control">
                    </div>
                    <div class="form-group mb-3">
                        <label>Confirm Password</label>
                        <input required type="password" name="cpassword" placeholder ="enter confirm password "class="form-control">
                    </div>
                    <div class="form-group mb-3">
                        <button type = "submit" name="register_btn" class="btn btn-primary">Register Now</button>
                    </div>
                    </form>
                </div>
               </div>
            </div>
        </div>
    </div>
</div>
<?php
include('includes/footer.php');
?>