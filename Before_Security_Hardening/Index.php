<?php
$currentPage = 'home'; 
include("./common/header.php"); 

include_once 'Functions.php';
include_once 'EntityClassLib.php';

?>
<div class="container w-75">
    <h1 class='my-3'>Welcome to Online Registration</h1>
    <p class='fs-5 my-2'>If you have never used this before, you have to <a href="NewUser.php" >sign up</a> first.</p>
    <p class='fs-5 my-2'>If you have already signed up, you can <a href="Login.php" >log in</a> now.</p>
</div>
<?php include('./common/footer.php'); ?>