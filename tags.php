<?php
include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include_once 'modules/session1.php';

session_start();

if(!isset($_SESSION['uid']) || $_REQUEST['uhash'] != session_id())
{
header("location: logout.php");
exit;
}
else
{ 
    $uid = htmlentities(trim(addslashes($_SESSION['uid'])));
}
$msg = isset($msg) ? $msg : '';
$page = isset($page) ? $page : '1';
$last = isset($last) ? $last : '1';




$string = 'The lazy fox jumped over the fence';

if (str_contains($string, 'lazy')) {
    echo "The string 'lazy' was found in the string\n";
}

if (str_contains($string, 'Lazy')) {
    echo 'The string "Lazy" was found in the string';
} else {
    echo '"Lazy" was not found because the case does not match';
}








//homepage post data
$post_sql = "SELECT * FROM `posts` WHERE `site_id` = '".$sid."' AND `is_visible` = 'yes' AND `is_deleted` = 'no' order by `id` DESC";
$post_result = mysqli_query($con,$post_sql);




$db->query($post_sql);

$ld = $db->num_rows();

if($ld >=1)
{
if(isset($_GET['seepage']) && is_numeric($_GET['seepage']))
{
$page = strip_tags(htmlentities(trim(addslashes($_GET['seepage']))));
}
else
{
$page =1;
}

$sqldata = "".$post_sql."";

$db->query($sqldata);
$sqlrows = $db->num_rows();

$npage_rows = 40;
$nlast = ceil($sqlrows/$npage_rows);

if($page < 1)
{
$page = 1;
}
elseif($page > $nlast)
{
$page = $nlast;
}
$nmax = 'limit ' . ($page-1) * $npage_rows. ',' .$npage_rows;



$pdata = '';

$sqldata_p = mysqli_query($con,("".$post_sql." ".$nmax.""));

$titles = array();
while($title_ar = mysqli_fetch_array($sqldata_p)) 
{
  $titles[] = $title_ar;
}



$i = (($page-1) * $npage_rows) +1;



$y = 0;

    foreach($titles as $title) 
    {
        

 
    
    
    
  
    

$pdata .= '<div style="padding: 10px;" 
    class="col-sm-6">
    
   
    
     <div class="row">
    
    <div style="width: 30%;" class="imgWrap1 col-6 col-xs-12 col-lg-6">
    <img src="post_images/'.$title['img'].'" width="250" height="200" />
    </div>
    
    <div style="width: 70%;" class="col-6 col-xs-12 col-lg-6">
        
        <p class="h4"><a href="home.php?sdomain='.$sdomain.'&page=details&nid='.$title['id'].'">'.$title['title'].'</a>
        </p>
        
        </div>
        
        </div>
        
        <hr/>
     
    </div> ';


++$y;

  ++$i;    
}



$pdata .= ""; 
     




$pagination = '<br />

<div align="center" style="text-align: center;" class="container">
<p class="h4">';


if($page ==1)
{
}
else
{
$nprev = $page-1;
$pagination .= "<a href='".$_SERVER['PHP_SELF']."?sdomain=".$sdomain."&seepage=".$nprev."&sid=".$sid."'><<-Previous Page</a> -";
}
if($page == $nlast)
{
}
else
{
$nnext = $page+1;
$pagination .= "- <a href='".$_SERVER['PHP_SELF']."?sdomain=".$sdomain."&seepage=".$nnext."&sid=".$sid."'>Next Page->></a>";
}
}
else
{
$pagination .= "<div class='error' align='center'><b>No Data Available</b></div>";
}



$pagination .= '<br /><p align="center" style="text-align: center;" class="h2">
<div style="color: black;">(Page '.$page.' of '.$nlast.')</div></p> 
<br />
  
  
  </p>
  </div>
  <br />';
  
  



//category name data
$cat_sql = "SELECT * FROM `cat` WHERE `site_id` = '".$sid."' AND `is_visible` = 'yes' AND `is_deleted` = 'no' order by `id` DESC";
$cat_result = mysqli_query($con,$cat_sql);




$db->query($cat_sql);

$ld = $db->num_rows();

if($ld >=1)
{
if(isset($_GET['seepage']) && is_numeric($_GET['seepage']))
{
$page = strip_tags(htmlentities(trim(addslashes($_GET['seepage']))));
}
else
{
$page =1;
}

$sqldata = "".$cat_sql."";

$db->query($sqldata);
$sqlrows = $db->num_rows();

$npage_rows = 40;
$nlast = ceil($sqlrows/$npage_rows);

if($page < 1)
{
$page = 1;
}
elseif($page > $nlast)
{
$page = $nlast;
}
$nmax = 'limit ' . ($page-1) * $npage_rows. ',' .$npage_rows;



$cdata = '';

$sqldata_p = mysqli_query($con,("".$cat_sql." ".$nmax.""));

$titles = array();
while($title_ar = mysqli_fetch_array($sqldata_p)) 
{
  $titles[] = $title_ar;
}



$i = (($page-1) * $npage_rows) +1;



$y = 0;

    foreach($titles as $title) 
    {
        

 
    
    
    
  
    

$cdata .= '<div align="center" style="width:30%;padding:12px;margin: 4px; background:lightgrey;" 
    class="col-sm-2">
      <b>
        
        <a href="home.php?sdomain='.$sdomain.'&page=category&cid='.$title['id'].'&sid='.$sid.'">'.$title['cat_name'].'</a>
        </b>
        
      </div>
        ';


++$y;

  ++$i;    
}



$cdata .= ""; 
     




$cpagination = '<br />

<div align="center" style="text-align: center;" class="container">
<p class="h4">';


if($page ==1)
{
}
else
{
$nprev = $page-1;
$cpagination .= "<a href='".$_SERVER['PHP_SELF']."?sdomain=".$sdomain."&page=category&seepage=".$nprev."&sid=".$sid."'><<-Previous Page</a> -";
}
if($page == $nlast)
{
}
else
{
$nnext = $page+1;
$cpagination .= "- <a href='".$_SERVER['PHP_SELF']."?sdomain=".$sdomain."&page=category&seepage=".$nnext."&sid=".$sid."'>Next Page->></a>";
}
}
else
{
$cpagination .= "<div class='error' align='center'><b>No Category Added</b></div>";
}



$cpagination .= '<br />
  
  
  </p>
  </div>
  <br />';
  






//category wise data
$catwise_sql = "SELECT * FROM `posts` WHERE `site_id` = '".$sid."' AND `cat_id` = '".$cid."' AND `is_visible` = 'yes' AND `is_deleted` = 'no' order by `id` DESC";
$catwise_result = mysqli_query($con,$catwise_sql);




$db->query($catwise_sql);

$ld = $db->num_rows();

if($ld >=1)
{
if(isset($_GET['seepage']) && is_numeric($_GET['seepage']))
{
$page = strip_tags(htmlentities(trim(addslashes($_GET['seepage']))));
}
else
{
$page =1;
}

$sqldata = "".$catwise_sql."";

$db->query($sqldata);
$sqlrows = $db->num_rows();

$npage_rows = 40;
$nlast = ceil($sqlrows/$npage_rows);

if($page < 1)
{
$page = 1;
}
elseif($page > $nlast)
{
$page = $nlast;
}
$nmax = 'limit ' . ($page-1) * $npage_rows. ',' .$npage_rows;



$catwisedata = '';

$sqldata_p = mysqli_query($con,("".$catwise_sql." ".$nmax.""));

$titles = array();
while($title_ar = mysqli_fetch_array($sqldata_p)) 
{
  $titles[] = $title_ar;
}



$i = (($page-1) * $npage_rows) +1;



$y = 0;

    foreach($titles as $title) 
    {
        

 
    
    
    
  
    

$catwisedata .= '<div style="padding: 10px;" 
    class="col-sm-6">
    
   
    
     <div class="row">
    
    <div style="width: 30%;" class="imgWrap1 col-6 col-xs-12 col-lg-6">
    <img src="post_images/'.$title['img'].'" width="250" height="200" />
    </div>
    
    <div style="width: 70%;" class="col-6 col-xs-12 col-lg-6">
        
        <p class="h4"><a href="home.php?sdomain='.$sdomain.'&page=details&nid='.$title['id'].'">'.$title['title'].'</a>
        </p>
        
        </div>
        
        </div>
        
        <hr/>
     
    </div> ';


++$y;

  ++$i;    
}



$catwisedata .= ""; 
     




$cwpagination = '<br />

<div align="center" style="text-align: center;" class="container">
<p class="h4">';


if($page ==1)
{
}
else
{
$nprev = $page-1;
$cwpagination .= "<a href='".$_SERVER['PHP_SELF']."?page=category&sdomain=".$sdomain."&seepage=".$nprev."&sid=".$sid."&cid=".$cid."'><<-Previous Page</a> -";
}
if($page == $nlast)
{
}
else
{
$nnext = $page+1;
$cwpagination .= "- <a href='".$_SERVER['PHP_SELF']."?page=category&sdomain=".$sdomain."&seepage=".$nnext."&sid=".$sid."&cid=".$cid."'>Next Page->></a>";
}
}
else
{
$cwpagination .= "<div class='error' align='center'><b>No Data in this Category</b></div>";
}



$cwpagination .= '</p>
  </div>
  <br />';
  












//html data main
$html_sql = "SELECT * FROM `site_data` WHERE `site_id` = '".$sid."' AND `page_id` = '".$pid."' order by `serial` ASC";
$html_result = mysqli_query($con,$html_sql);
while($html_data = mysqli_fetch_array($html_result))
{
$data = htmlspecialchars_decode(base64_decode($html_data['data_code']));


if(isset($a))
{
$data1 = strtr($data, $var_name);

if($pd_data['video_link'] != "")
{
$video = 'Video : <br/><br/> <iframe width="280" height="245" src="'.$pd_data['video_link'].'">
</iframe>';
}else {
    $video = "";
}

$post_url = urlencode("http://".$subdomain_data['subdomain'].".extrago.in/home.php?sdomain=".$subdomain_data['subdomain']."&page=details&nid=".$pd_data['id']."");
$website_url = urlencode("http://extrago.in");
$whatsapp_url = urlencode($wg_data['var_value']);
$share = '    
    <div align="center" class="col-xs-12"><p class="h3">
    Share To  :  <a href="https://www.facebook.com/sharer/sharer.php?u='.$post_url.'" target="_blank">Facebook</a>
        , <a href="whatsapp://send?text=%0a '.$pd_data['title'].' %0a '.$post_url.' %0a ---------------------------------------- %0a Join whatsapp Group - '.$whatsapp_url.'         %0a ---------------------------------------- %0a Create Your Website Today with - '.$website_url.' 100% Free. "       data-action="share/whatsapp/share"  
        target="_blank">Whatsapp</a></p>
        </div>
';

$stag = array('%sdomain%', '@sdomain@', '@ip@', '@year@', '@ctime@','@page_id@','@sitename@','@sitename_upper@',
'@top_5_post@','@post_img@','@post_title@','@post_details@','@views@','@post_video@','@post_manager@','@pagination@','@cat_manager@','@cat_pagination@',
'@cat_title@','@cat_post_manager@','@cat_post_pagination@','@share_url@','@post_url@','@website_url@');

$rtag = array($subdomain_data['subdomain'],$subdomain_data['subdomain'], $_SERVER['REMOTE_ADDR'], date('Y'),date('h:i:sa'),
$pid,$sitename,$sitename_upper,$groupConcat,$pd_data['img'],$pd_data['title'],showBBcodes(nl2br($pd_data['description'])),
$pd_data['visits'],$video,$pdata,$pagination,$cdata,$cpagination,$cat_title,$catwisedata,$cwpagination,$share,$post_url,$website_url);


$data2 = str_replace($stag,$rtag,$data1);




echo preg_replace('/<\\?.*(\\?>|$)/Us', '',$data2);



}
else
{
echo preg_replace('/<\\?.*(\\?>|$)/Us', '',$data);
}
}
?>




















<?php
//footer code

if($page_data['allow_footer'] == 'yes')
{

$hsql = "SELECT * FROM `pages` WHERE `site_id` = '".$sid."' AND `page_type` = 'footer'";
$hresult = mysqli_query($con,$hsql);
$hdata = mysqli_fetch_array($hresult);
$hid = $hdata['id'];



$foot_sql = "SELECT * FROM `site_data` WHERE `site_id` = '".$sid."' AND `page_id` = '".$hid."' order by `serial` ASC";

$foot_result = mysqli_query($con,$foot_sql);
while($foot_data = mysqli_fetch_array($foot_result))
{

$data = htmlspecialchars_decode(base64_decode($foot_data['data_code']));

    
if(isset($a))
{
$data1 = strtr($data, $var_name);


//$data2 = str_replace("%sdomain%",$subdomain_data['subdomain'],$data1);
$stag = array('%sdomain%', '@sdomain@', '@ip@', '@year@', '@ctime@','@page_id@','@sitename@','@sitename_upper@',
'@top_5_post@','@post_img@','@post_title@','@post_details@','@post_manager@','@pagination@','@cat_manager@','@cat_pagination@',
'@cat_title@','@cat_post_manager@','@cat_post_pagination@');
$rtag = array($subdomain_data['subdomain'],$subdomain_data['subdomain'], $_SERVER['REMOTE_ADDR'], date('Y'),date('h:i:sa'),
$pid,$sitename,$sitename_upper,$groupConcat,$pd_data['img'],$pd_data['title'],nl2br($pd_data['description']),$pdata,$pagination,
$cdata,$cpagination,$cat_title,$catwisedata,$cwpagination);


$data2 = str_replace($stag,$rtag,$data1);



echo preg_replace('/<\\?.*(\\?>|$)/Us', '',$data2);

}
else
{
echo preg_replace('/<\\?.*(\\?>|$)/Us', '',$data);
}
}
}
else
{
    
}

?>

<?php    include 'admin_footer.php';
if(isset($_GET['session']) && $_GET['session'] == session_id())
{
    echo "<div style='background:lightgrey;border: 3px solid green;margin:5px;padding:10px;' class='OK' align='center'>
Only Admin Can See This : <b><a href='cpanel.php'>Edit This Website</a></b></div>";
}
?>



</body>
</html>
