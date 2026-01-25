<?php
include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/session1.php';
include_once 'modules/db_module.php';


if(!isset($_SESSION['uid']) || $_REQUEST['uhash'] != session_id())
{
exit;
}
else
{ 
    $uid = htmlentities(trim(addslashes($_SESSION['uid'])));
}



$websql = "SELECT * FROM `sdomain` WHERE `admin_id` = '".$uid."' order by `id` ASC limit 100";
$webresult = mysqli_query($con,$websql);
$sites = mysqli_num_rows($webresult);


$inbox_sql = "SELECT * FROM `message` WHERE `reciever_id` = '".$uid."' AND `inbox_deleted` = 'no'";
$db->query($inbox_sql);
$inbox_num = $db->num_rows();



$pmsql = "SELECT * FROM `data_manager` WHERE `admin_id` = '".$uid."' AND `manager_type` = 'post'";
$pmresult = mysqli_query($con,$pmsql);
$pm_num = mysqli_num_rows($pmresult);


$imsql = "SELECT * FROM `data_manager` WHERE `admin_id` = '".$uid."' AND `manager_type` = 'image'";
$imresult = mysqli_query($con,$imsql);
$im_num = mysqli_num_rows($imresult);


$prsql = "SELECT * FROM `data_manager` WHERE `admin_id` = '".$uid."' AND `manager_type` = 'product'";
$prresult = mysqli_query($con,$prsql);
$pr_num = mysqli_num_rows($prresult);





$websql = "SELECT * FROM `web_admin`";
$websql_result = mysqli_query($con,$websql);
$users = mysqli_num_rows($websql_result);


$websql = "SELECT * FROM `pages`";
$websql_result = mysqli_query($con,$websql);
$pages = mysqli_num_rows($websql_result);


$websql = "SELECT * FROM `theme_cat`";
$websql_result = mysqli_query($con,$websql);
$themes = mysqli_num_rows($websql_result);


$websql = "SELECT * FROM `posts`";
$websql_result = mysqli_query($con,$websql);
$posts = mysqli_num_rows($websql_result);



?>


<aside style="background-color: #72d8f7; color: white;" id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link " href="cpanel.php?uhash=<?=session_id();?>">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->

   
   


      <li class="nav-heading">Pages</li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="sites.php?uhash=<?=session_id();?>">
          <i class="bi bi-display-fill"></i>
          <span>Websites (<?=$sites;?>)</span>
        </a>
      </li><!-- End Profile Page Nav -->
      
      
      <li class="nav-item">
        <a class="nav-link collapsed" href="cdomain.php?uhash=<?=session_id();?>">
          <i class="bi bi-gear-fill"></i>
          <span>Own Domain Name</span>
        </a>
      </li><!-- End Profile Page Nav -->
      

      <li class="nav-item">
        <a class="nav-link collapsed" href="dynamic_tags.php?uhash=<?=session_id();?>">
          <i class="bi bi-gear-fill"></i>
          <span>ExtraGo Dynamic Tags</span>
        </a>
      </li><!-- End Profile Page Nav -->
      

      <li class="nav-item">
        <a class="nav-link collapsed" href="dynamic_content.php?uhash=<?=session_id();?>">
          <i class="bi bi-gear-fill"></i>
          <span>ExtraGo Dynamic Content</span>
        </a>
      </li><!-- End Profile Page Nav -->
      


      <li class="nav-item">
        <a class="nav-link collapsed" href="post_manager.php?uhash=<?=session_id();?>">
          <i class="ri-chat-private-line"></i>
          <span>Post/Blog Manager (<?=$pm_num;?>)</span>
        </a>
      </li>




      <li class="nav-item">
        <a class="nav-link collapsed" href="image_manager.php?uhash=<?=session_id();?>">
          <i class="bi bi-card-image"></i>
          <span>Image Manager (<?=$im_num;?>)</span>
        </a>
      </li>
      
      
      <li class="nav-item">
        <a class="nav-link collapsed" href="mailform_tag.php?uhash=<?=session_id();?>">
          <i class="bi bi-messenger"></i>
          <span>Mail Form Creation</span>
        </a>
      </li>
      
      
      <li class="nav-item">
        <a class="nav-link collapsed" href="show_message.php?type=inbox&uhash=<?=session_id();?>">
          <i class="bi bi-messenger"></i>
          <span>Messages (<?=$inbox_num;?>)</span>
        </a>
      </li>
      
 
  
      <li class="nav-item">
        <a class="nav-link collapsed" href="security.php?uhash=<?=session_id();?>">
          <i class="bi bi-server"></i>
          <span>Login Security</span>
        </a>
      </li>
      
 




      <li class="nav-item">
        <a class="nav-link collapsed" href="profile.php?uhash=<?=session_id();?>">
          <i class="bi bi-person"></i>
          <span>My Profile</span>
        </a>
      </li>
      
      
      <li class="nav-item">
        <a class="nav-link collapsed" href="change_password.php?uhash=<?=session_id();?>">
           <i class="bi bi-gear"></i>
          <span>Change Password</span>
        </a>
      </li>
      
      
      <li class="nav-item">
        <a class="nav-link collapsed" href="contact_admin.php?uhash=<?=session_id();?>">
          <i class="bi bi-question-circle"></i>
          <span>Need Help?</span>
        </a>
      </li>
      
      
      <li class="nav-item">
        <a class="nav-link collapsed" href="logout.php">
         <i class="bi bi-box-arrow-right"></i>
          <span>Log Out</span>
        </a>
      </li>
      
      

    </ul>

  </aside>