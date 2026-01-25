<?php
include_once '../modules/variables.php';
include_once '../modules/header.php';
include_once '../modules/session.php';
include_once '../modules/db_module.php';


if(!isset($_SESSION['admin']) || $_GET['hash'] != session_id())
{
header("location: index.php");
exit;
}


$websql = "SELECT * FROM `sdomain`";
$websql_result = mysqli_query($con,$websql);
$sites = mysqli_num_rows($websql_result);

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


<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link " href="admin.php?hash=<?=session_id();?>">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->

   
   


      <li class="nav-heading">Pages</li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="sites.php?hash=<?=session_id();?>">
          <i class="bi bi-menu-button-wide"></i>
          <span>Websites (<?=$sites;?>)</span>
        </a>
      </li><!-- End Profile Page Nav -->
      
      <li class="nav-item">
        <a class="nav-link collapsed" href="users.php?hash=<?=session_id();?>">
          <i class="bi bi-menu-button-wide"></i>
          <span>Registered Users (<?=$users;?>)</span>
        </a>
      </li>
      
 
      <li class="nav-item">
        <a class="nav-link collapsed" href="themes.php?hash=<?=session_id();?>">
          <i class="bi bi-menu-button-wide"></i>
          <span>Themes (<?=$themes;?>)</span>
        </a>
      </li>
      


      <li class="nav-item">
        <a class="nav-link collapsed" href="pages.php?hash=<?=session_id();?>">
          <i class="bi bi-menu-button-wide"></i>
          <span>Pages (<?=$pages;?>)</span>
        </a>
      </li>
      

      <li class="nav-item">
        <a class="nav-link collapsed" href="posts.php?hash=<?=session_id();?>">
          <i class="bi bi-menu-button-wide"></i>
          <span>Posts (<?=$posts;?>)</span>
        </a>
      </li>
      
      
      <li class="nav-item">
        <a class="nav-link collapsed" href="new_theme.php?hash=<?=session_id();?>">
          <i class="bi bi-menu-button-wide"></i>
          <span>Create New Theme</span>
        </a>
      </li>
      

      

      <li class="nav-item">
        <a class="nav-link collapsed" href="encoder.php?hash=<?=session_id();?>">
          <i class="bi bi-menu-button-wide"></i>
          <span>HTML Encoder</span>
        </a>
      </li>
      

      <li class="nav-item">
        <a class="nav-link collapsed" href="decoder.php?hash=<?=session_id();?>">
          <i class="bi bi-menu-button-wide"></i>
          <span>HTML Decoder</span>
        </a>
      </li>
      

      <li class="nav-item">
        <a class="nav-link collapsed" href="md5.php?hash=<?=session_id();?>">
          <i class="bi bi-menu-button-wide"></i>
          <span>MD5 Encoder</span>
        </a>
      </li>
      

      <li class="nav-item">
        <a class="nav-link collapsed" href="phash.php?hash=<?=session_id();?>">
          <i class="bi bi-menu-button-wide"></i>
          <span>Password Hash Encoder</span>
        </a>
      </li>
      


    </ul>

  </aside>