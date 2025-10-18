<?php session_start();  
  require_once("configs/db_config.php");
  $base_url="cpanel";
  // require_once("library/classes/system_log.class.php");
  
  if(isset($_POST["btnSignIn"])){
    
     $username=trim($_POST["txtEmail"]);
     $password=trim($_POST["txtPassword"]);
     //echo $username," ",$password;
     //$result=$db->query("select u.id,u.username,r.name from {$tx}users u,{$tx}roles r where r.id=u.role_id and u.username='$username' and u.password='$password'");
     $result=$db->query("select u.id,u.name,u.password_hash,u.email,u.image,u.phone,u.role_id,r.name role from {$tx}users u,{$tx}roles r where r.id=u.role_id and u.name='$username' or u.email='$username'");
      
         
      $user=$result->fetch_object();

      if($user && password_verify($password,$user->password_hash)){
        
        $_SESSION["uid"]=$user->id;
        $_SESSION["uname"]=$user->name;
        $_SESSION["uimage"]=$user->image;
        $_SESSION["email"]=$user->email;
        $_SESSION["phone"]=$user->phone; 
        $_SESSION["role_id"]=$user->role_id;
        $_SESSION["urole"]=$user->role;

        header("location:home");
      }else{
        echo "Incorrect username or password";
      }
        
        
        
         //  $now=date("Y-m-d H:i:s");
        //  $log=new System_log("","LOGIN","Successfully logged in user : $uid-$_username",$now);
        //  $log->save();
            
  
    }

?>




<!DOCTYPE html>
<html lang="en" class="h-100">

<!-- Added by HTTrack -->
<meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->

<head>
  <!-- Title -->
  <title>Koki - Restaurant Food Admin Dashboard Template</title>

  <!-- Meta -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="author" content="DexignZone">
  <meta name="robots" content="">

  <meta name="keywords" content="	admin dashboard, admin template, administration, analytics, bootstrap, cafe admin, elegant, food, health, kitchen, modern, responsive admin dashboard, restaurant dashboard">
  <meta name="description" content="Boost your Restaurant business with Koki's Bootstrap 5 HTML Template. Our professionally designed admin templates cater specifically to the needs of Food, admin and cafe business, offering visually stunning and functional designs. Choose from a variety of Koki website templates that are perfect for showcasing your menu, promoting your services, and attracting Factory  customers. Partner with DexignZone to create an impressive online presence for your Restaurant. Start driving more traffic and growing your business today">

  <meta property="og:title" content="Koki - Restaurant Food Admin Dashboard Template">
  <meta property="og:description" content="Boost your Restaurant business with Koki's Bootstrap 5 HTML Template. Our professionally designed admin templates cater specifically to the needs of Food, admin and cafe business, offering visually stunning and functional designs. Choose from a variety of Koki website templates that are perfect for showcasing your menu, promoting your services, and attracting Factory  customers. Partner with DexignZone to create an impressive online presence for your Restaurant. Start driving more traffic and growing your business today">
  <meta property="og:image" content="../koki.dexignzone.com/xhtml/social-image.png">
  <meta name="format-detection" content="telephone=no">

  <!-- Mobile Specific -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Favicon icon -->
  <link rel="icon" type="image/png" href="assets/images/favicon.png">
  <link href="assets/css/style.css" rel="stylesheet">

</head>

<body class="h-100">
  <div class="authincation h-100">
    <div class="container h-100">
      <div class="row justify-content-center h-100 align-items-center">
        <div class="col-md-6">
          <div class="authincation-content">
            <div class="row no-gutters">
              <div class="col-xl-12">
                <div class="auth-form">
                  <div class="text-center mb-3">
                    <a href="assets/index.html"><img src="assets/images/logo-full.png" alt=""></a>
                  </div>
                 
                  <h4 class="text-center mb-4">Sign in your account </h4>
                   <?php
                  //  $password="12345";
                  //   $hashed_pass=password_hash($password,PASSWORD_DEFAULT); 
                  //   echo "$hashed_pass";
                  ?>
                  <form action="#" method="post">
                    <div class="form-group">
                      <label class="mb-1"><strong>Email</strong></label>
                      <input type="email" class="form-control" name="txtEmail"  value="saimaislam365@gmail.com">
                    </div>
                    <div class="form-group position-relative">
                      <label class="mb-1"><strong>Password</strong></label>
                      <input type="password" id="dz-password" class="form-control" name="txtPassword" value="12345">
                      <span class="show-pass eye">

                        <i class="fa fa-eye-slash"></i>
                        <i class="fa fa-eye"></i>

                      </span>
                    </div>
                    <div class="form-row d-flex justify-content-between mt-4 mb-2">
                      <div class="form-group">
                        <div class="form-check custom-checkbox ms-1">
                          <input type="checkbox" class="form-check-input" id="basic_checkbox_1">
                          <label class="custom-control-label" for="basic_checkbox_1">Remember my preference</label>
                        </div>
                      </div>
                      <div class="form-group">
                        <a href="assets/page-forgot-password.html">Forgot Password?</a>
                      </div>
                    </div>
                    <div class="text-center">
                      <button type="submit" name="btnSignIn" value="submit" class="btn btn-primary btn-block">Sign Me In</button>
                    </div>
                  </form>
                  <div class="new-account mt-3">
                    <p>Don't have an account? <a class="text-primary" href="<?= $base_url?>/signup.php">Sign up</a></p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>


  <!--**********************************
        Scripts
    ***********************************-->
<!-- jQuery -->
<!-- <script src="asset/plugins/jquery/jquery.min.js"></script> -->
<!-- Bootstrap 4 -->
<!-- <script src="asset/plugins/bootstrap/js/bootstrap.bundle.min.js"></script> -->
<!-- AdminLTE App -->
<!-- <script src="asset/dist/js/adminlte.min.js"></script> -->
<script>
$(function () {

rememberStatus();

$('#txtEmail').on("input",function(){
  remember();
});

$('#txtPassword').on("input",function(){
  remember();
});

$('#chkRemember').click(function () {
  remember();
});

function remember(){
  if ($('#chkRemember').is(':checked')) {
        // save username and password
        localStorage.email = $('#txtEmail').val().trim();
        localStorage.pass = $('#txtPassword').val().trim();
        localStorage.chkbox = $('#chkRemember').val();
    } else {
        localStorage.email = '';
        localStorage.pass = '';
        localStorage.chkbox = '';
    }
}

function rememberStatus(){
    if (localStorage.chkbox && localStorage.chkbox != '') {
      $('#chkRemember').attr('checked', 'checked');
      $('#txtEmail').val(localStorage.email);
      $('#txtPassword').val(localStorage.pass);
    }else {
      $('#chkRemember').removeAttr('checked');
      $('#txtEmail').val('');
      $('#txtPassword').val('');
   }
}

});
  </script>
</body>
</html>

