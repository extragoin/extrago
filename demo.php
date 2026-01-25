<?php

include_once 'modules/variables.php';

include_once 'modules/header.php';

include_once 'modules/db_module.php';

include_once 'modules/session1.php';

include_once 'modules/function.php';

session_start();




if(isset($_GET['sdomain']))

{

    $tid =  htmlentities(trim(addslashes($_GET['sdomain'])));

}

else

{

    header("location: https://extrago.in/not_found.php");

    exit;

}







if(isset($_GET['page']))

{

$page =  $con -> real_escape_string(strip_tags(htmlentities(trim(addslashes($_GET['page'])))));

$asql = "SELECT * FROM `themes` WHERE `theme_id`='".$tid."' AND `data_page`='".$page."'";

$aresult = mysqli_query($con,$asql);

$adata = mysqli_fetch_array($aresult);

$pid = $adata['id'];

}

else

{

    $page = "index";

}











if(!isset($page))

{

    $page = 1;

}



if(!isset($nlast))

{

    $nlast = 1;

}

if(!isset($pagination))

{

    $pagination = "";

}

if(!isset($cpagination))

{

    $cpagination = "";

}

if(!isset($cdata))

{

    $cdata = "";

}

if(!isset($pdata))

{

    $pdata = "";

}

if(!isset($cwpagination))

{

    $cwpagination = "";

}

if(!isset($catwisedata))

{

    $catwisedata = "";

}

if(!isset($favicon_data['var_value']))

{

    $favicon_data['var_value'] = "";

}


   
$vsql = "SELECT * FROM `vstore_data` WHERE `theme_id` = '".$tid."'";
$vresult = mysqli_query($con,$vsql);
$result_array = array();

while($row = mysqli_fetch_assoc($vresult)){
     $a[] = showBBcodes($row);
          
}

//print_r($a);
if(isset($a))
{
$var_name = array_column($a,  'var_value', 'var_name');
//$var_name = htmlspecialchars_decode($var_name);
}


?>



<!DOCTYPE html>



<html lang="en">



<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Extrago Demo Website - Extrago.iN</title>
<link href="/logo/extrago_fevicon.png" rel="icon"/>
<?php

$head_ssql = "SELECT `data_code` FROM `head_data` WHERE `theme_id` = '".$tid."'";

$head_sresult = mysqli_query($con,$head_ssql);

while($head_sdata = mysqli_fetch_array($head_sresult))

{

echo htmlspecialchars_decode($head_sdata['data_code']);

}



?>



</head>



<body>


<?php

//header code








$vsql = "SELECT * FROM `themes` WHERE `theme_id`='".$tid."' AND `data_page`='header'";

$db->query($vsql);

$taken = $db->num_rows();

if($taken == 1)

{



$head_sql = "SELECT * FROM `themes` WHERE `theme_id`='".$tid."' AND `data_page`='header'";



$head_result = mysqli_query($con,$head_sql);

while($head_data = mysqli_fetch_array($head_result))

{

    


  

$data = htmlspecialchars_decode($head_data['data_code']);
if(isset($a))
{
$data1 = htmlspecialchars_decode(strtr($data, $var_name));
echo preg_replace('/<\\?.*(\\?>|$)/Us', '',$data1);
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













<?php

//main code


$stag = array('@ip@', '@year@', '@ctime@', '@month@','@day7@');

$rtag = array($_SERVER['REMOTE_ADDR'],date('Y'),date('h:i:sa'),date('m'), date('d')+2);




$vsql = "SELECT * FROM `themes` WHERE `theme_id`='".$tid."' AND `data_page`='".$page."'";

$db->query($vsql);

$taken = $db->num_rows();

if($taken == 1)

{



$head_sql = "SELECT * FROM `themes` WHERE `theme_id`='".$tid."' AND `data_page`='".$page."'";



$head_result = mysqli_query($con,$head_sql);

while($head_data = mysqli_fetch_array($head_result))

{

    

    

  

$data = htmlspecialchars_decode($head_data['data_code']);
if(isset($a))
{
$data1 = htmlspecialchars_decode(strtr($data, $var_name));



$data2 = str_replace($stag,$rtag,$data1);




echo preg_replace('/<\\?.*(\\?>|$)/Us', '',$data2);
}
else
{

$data2 = str_replace($stag,$rtag,$data);



echo preg_replace('/<\\?.*(\\?>|$)/Us', '',$data2);    
}




}

}

else

{

    

}

?>





   























<?php

//footer code



$vsql = "SELECT * FROM `themes` WHERE `theme_id`='".$tid."' AND `data_page`='footer'";

$db->query($vsql);

$taken = $db->num_rows();

if($taken == 1)

{



$head_sql = "SELECT * FROM `themes` WHERE `theme_id`='".$tid."' AND `data_page`='footer'";



$head_result = mysqli_query($con,$head_sql);

while($head_data = mysqli_fetch_array($head_result))

{

    

  

$data = htmlspecialchars_decode($head_data['data_code']);
if(isset($a))
{
$data1 = htmlspecialchars_decode(strtr($data, $var_name));
echo preg_replace('/<\\?.*(\\?>|$)/Us', '',$data1);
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

<?php

$head_ssql = "SELECT `data_code_footer` FROM `head_data` WHERE `theme_id` = '".$tid."'";

$head_sresult = mysqli_query($con,$head_ssql);

while($head_sdata = mysqli_fetch_array($head_sresult))

{

echo htmlspecialchars_decode($head_sdata['data_code_footer']);

}

?>
<hr />

<?php
if(isset($_REQUEST['sid']) && isset($_REQUEST['uhash']))
{
$sid = intval($_REQUEST['sid']);
?>
<h5 style="
  position: fixed;
  bottom: 20px;
  left: 50%;
  transform: translateX(-50%);
  color: white;
  background: blue;
  font-weight: bold;
  border: 1px solid black;
  text-align: center;
  padding: 10px;
  margin: 0;
  z-index: 9999;
">
  <a href="apply_theme.php?sid=<?= $sid; ?>&uhash=<?= session_id(); ?>&tid=<?= $tid; ?>&submit=submit" 
     style="
       color: white;
       background: blue;
       font-weight: bold;
       border: 1px solid red;
       text-align: center;
       padding: 5px;
       text-decoration: none;
       display: inline-block;
     ">
    Apply This Theme
  </a>
</h5>

<?php
}
?>





</body>

</html>

