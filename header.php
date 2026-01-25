<?php
include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include_once 'modules/session1.php';


if(!isset($_SESSION['uid']) || $_REQUEST['uhash'] != session_id())
{
exit;
}
else
{ 
    $uid = htmlentities(trim(addslashes($_SESSION['uid'])));
}



$usql = "SELECT * FROM `web_admin` WHERE `id` = '".$uid."'";
$udata = mysqli_fetch_array(mysqli_query($con,$usql));


$inbox_sql = "SELECT * FROM `message` WHERE `reciever_id` = '".$uid."' AND `inbox_deleted` = 'no'";
$db->query($inbox_sql);
$inbox_num = $db->num_rows();

?>
<div align="center" class="col-lg-12">
<div class="row">

  <header style="background-color: #72d8f7; color: white;" id="header" class="header fixed-top d-flex align-items-center">

<i class="bi bi-list toggle-sidebar-btn"></i>
    
    <div align="center" class="search-bar">
      <form class="search-form d-flex align-items-center" method="POST" action="#">
        <input type="text" name="query" placeholder="Search" title="Enter search keyword">
        <button type="submit" title="Search"><i class="bi bi-search"></i></button>
      </form>
    </div><!-- End Search Bar -->



        <div style="text-align: center;alignment-adjust: central;" align="center" class="d-flex align-items-center justify-content-between">
      <a align="center" href="cpanel.php?uhash=<?=session_id();?>" class="logo d-flex align-items-center">
        <img style="margin-left: 20px;" src="assets/img/logo.png" alt="">
        <span align="center" style="color: green;text-align: center;" class="d-none d-lg-block">ExtraGo.iN</span>
      </a>
      
    </div><!-- End Logo -->




    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">



 
        




        <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#">
            <i class="bi bi-search"></i>
          </a>
        </li><!-- End Search Icon-->

        
       




        <li class="nav-item dropdown">

          <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-chat-left-text"></i>
            <span class="badge bg-success badge-number"><?=$inbox_num;?></span>
          </a><!-- End Messages Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow messages">
            <li class="dropdown-header">
              You have <?=$inbox_num;?> new messages
              <a href="show_message.php?type=inbox&uhash=<?=session_id();?>"><span class="badge rounded-pill bg-primary p-2 ms-2">View all</span></a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

          </ul><!-- End Messages Dropdown Items -->

        </li><!-- End Messages Nav -->

        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="assets/img/profile-img.jpg" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2"><?=$udata['admin_name'];?></span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <img width="50" height="50" src="assets/img/profile-img.jpg" alt="Profile" class="rounded-circle"><h6><?=$udata['admin_name'];?></h6>
              
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="profile.php?uhash=<?=session_id();?>">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="change_password.php?uhash=<?=session_id();?>">
                <i class="bi bi-gear"></i>
                <span>Change Password</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="contact_admin.php?uhash=<?=session_id();?>">
                <i class="bi bi-question-circle"></i>
                <span>Need Help?</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="logout.php">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
              </a>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->
</div></div>