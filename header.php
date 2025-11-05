<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Online Shopping</title>

<!-- Google font -->
<link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,700" rel="stylesheet">
<!-- Bootstrap -->
<link type="text/css" rel="stylesheet" href="css/bootstrap.min.css"/>
<!-- Slick -->
<link type="text/css" rel="stylesheet" href="css/slick.css"/>
<link type="text/css" rel="stylesheet" href="css/slick-theme.css"/>
<!-- nouislider -->
<link type="text/css" rel="stylesheet" href="css/nouislider.min.css"/>
<!-- Font Awesome Icon -->
<link rel="stylesheet" href="css/font-awesome.min.css">
<!-- Custom stylesheet -->
<link type="text/css" rel="stylesheet" href="css/style.css"/>
<link type="text/css" rel="stylesheet" href="css/accountbtn.css"/>

<style>
    body {
        font-family: 'Montserrat', sans-serif;
        background: #f7f9fc;
    }
    #navigation {
        background: linear-gradient(45deg, #ff9966, #ff5e62);
        box-shadow: 0 3px 6px rgba(0,0,0,.1);
    }
    #header {
        background: linear-gradient(45deg, #0f2027, #203a43, #2c5364);
        padding: 10px 0;
    }
    #top-header {
        background: linear-gradient(90deg, #141E30, #243B55);
        font-size: 13px;
        padding: 5px 0;
    }
    #footer, #bottom-footer {
        background: linear-gradient(45deg, #348AC7, #7474BF);
        color: #fff;
    }
    .footer-links li a { color: #e1e1e1; transition: .3s; }
    .footer-links li a:hover { color: #fff; text-decoration: underline; }

    .header-logo font {
        font-size: 30px;
        font-weight: 700;
        letter-spacing: 1px;
    }
    .header-search input {
        border-radius: 25px 0 0 25px;
        padding: 12px 15px;
    }
    .header-search .search-btn {
        border-radius: 0 25px 25px 0;
        background: linear-gradient(45deg, #FF4E50, #F9D423);
        border: none;
        transition: 0.3s;
    }
    .header-search .search-btn:hover {
        transform: scale(1.05);
        opacity: .9;
    }
    .dropdownn-content {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0px 5px 20px rgba(0,0,0,0.1);
        margin-top: 10px;
    }
    .dropdownn-content a {
        padding: 10px 15px;
        color: #333;
        display: block;
        transition: 0.2s;
    }
    .dropdownn-content a:hover {
        background: #f7f7f7;
        color: #ff5e62;
    }
    .cart-dropdown {
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0,0,0,.1);
    }
    .cart-btns a {
        background: linear-gradient(45deg, #36D1DC, #5B86E5);
        color: #fff !important;
        border-radius: 8px;
        transition: .3s;
    }
    .cart-btns a:hover {
        transform: scale(1.05);
    }
    /* Modal Styling */
    .modal-content {
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0,0,0,.2);
    }
    .modal-header {
        background: linear-gradient(45deg, #141E30, #243B55);
        color: #fff;
        border-radius: 12px 12px 0 0;
    }
</style>
</head>
<body>

<!-- HEADER -->
<header>
<!-- TOP HEADER -->
<div id="top-header">
<div class="container">
<ul class="header-links pull-right">
<li><a href="#"><i class="fa fa-inr"></i> IDR</a></li>
<li>
<?php
 include "db.php";
 if(isset($_SESSION["uid"])){
    $sql = "SELECT first_name FROM user_info WHERE user_id='$_SESSION[uid]'";
    $query = mysqli_query($con,$sql);
    $row=mysqli_fetch_array($query);
    echo '
       <div class="dropdownn">
          <a href="#" class="dropdownn" data-toggle="modal" data-target="#myModal" >
          <i class="fa fa-user-o"></i> Hi, '.$row["first_name"].'</a>
          <div class="dropdownn-content">
            <a href="" data-toggle="modal" data-target="#profile"><i class="fa fa-user-circle"></i> My Profile</a>
            <a href="logout.php"><i class="fa fa-sign-out"></i> Logout</a>
          </div>
        </div>';
 }else{ 
    echo '
    <div class="dropdownn">
      <a href="#" class="dropdownn" data-toggle="modal" data-target="#myModal" >
      <i class="fa fa-user-o"></i> My Account</a>
      <div class="dropdownn-content">
        <a href="" data-toggle="modal" data-target="#Modal_login"><i class="fa fa-sign-in"></i> Login</a>
        <a href="" data-toggle="modal" data-target="#Modal_register"><i class="fa fa-user-plus"></i> Register</a>
      </div>
    </div>';
 }
?>
</li>
</ul>
</div>
</div>
<!-- /TOP HEADER -->

<!-- MAIN HEADER -->
<div id="header">
<div class="container">
<div class="row">
<!-- LOGO -->
<div class="col-md-3">
<div class="header-logo">
<a href="#" class="logo">
<font style="color: #fff;">Onlinee Shop</font>
</a>
</div>
</div>
<!-- /LOGO -->

<!-- SEARCH BAR -->
<div class="col-md-6">
<div class="header-search">
<form>
<select class="input-select">
<option value="0">All Categories</option>
<option value="1">Men</option>
<option value="1">Women </option>
</select>
<input class="input" id="search" type="text" placeholder="Search here">
<button type="submit" id="search_btn" class="search-btn">Cari</button>
</form>
</div>
</div>
<!-- /SEARCH BAR -->

<!-- ACCOUNT -->
<div class="col-md-3 clearfix">
<div class="header-ctn">
<!-- Cart -->
<div class="dropdown">
<a class="dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
<i class="fa fa-shopping-cart"></i>
<span>Your Cart</span>
<div class="badge qty">0</div>
</a>
<div class="cart-dropdown">
<div class="cart-list" id="cart_product"></div>
<div class="cart-btns">
<a href="cart.php" style="width:100%;"><i class="fa fa-edit"></i> Edit Cart</a>
</div>
</div>
</div>
<!-- /Cart -->

<!-- Menu Toggle -->
<div class="menu-toggle">
<a href="#">
<i class="fa fa-bars"></i>
<span>Menu</span>
</a>
</div>
<!-- /Menu Toggle -->
</div>
</div>
<!-- /ACCOUNT -->
</div>
</div>
</div>
<!-- /MAIN HEADER -->
</header>
<!-- /HEADER -->

<nav id='navigation'>
<div class="container" id="get_category_home"></div>
</nav>

<!-- LOGIN MODAL -->
<div class="modal fade" id="Modal_login" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4>Login</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
      <?php include "login_form.php"; ?>
      </div>
    </div>
  </div>
</div>

<!-- REGISTER MODAL -->
<div class="modal fade" id="Modal_register" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4>Register</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
      <?php include "register_form.php"; ?>
      </div>
    </div>
  </div>
</div>
