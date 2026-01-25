<?php
include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include_once 'modules/session1.php';


if(isset($_GET['sdomain']))
{
    $sdomain =  mysqli_real_escape_string($con, htmlentities(trim(addslashes($_GET['sdomain']))));
    $subdomain_sql = "SELECT * FROM `sdomain` WHERE `subdomain` = '".$sdomain."'";
$subdomain_data = mysqli_fetch_array(mysqli_query($con,$subdomain_sql));

$sid = $subdomain_data['id'];
$db->query($subdomain_sql);
if($db->num_rows() != 1)
{
  header("location: http://extrago.in/not_found.php");
  exit;
}


$admin_id = $subdomain_data['admin_id'];

$email_sql = "SELECT `email` FROM `web_admin` WHERE `id` = '".$admin_id."'";
$email_data = mysqli_fetch_array(mysqli_query($con,$email_sql));
$email_id = $email_data['email'];


}
else
{
  header("location: http://extrago.in/not_found.php");
  exit;
}



if(isset($_POST['submit']))
{
$name    = isset($_REQUEST['username']) ? htmlentities($_REQUEST['username']) : '';
$email   = isset($_REQUEST['email'])    ? htmlentities($_REQUEST['email'])    : '';
$mobile  = isset($_REQUEST['mobile'])   ? htmlentities($_REQUEST['mobile'])   : '';
$subject  = isset($_REQUEST['mobile'])   ? htmlentities($_REQUEST['subject'])   : '';
$message = isset($_REQUEST['message'])  ? htmlentities($_REQUEST['message'])  : '';

$date = date("l jS \of F Y h:i:s A") . "<br>";

$toemail = $email_id;


if(!filter_var($email, FILTER_VALIDATE_EMAIL))
{
echo "<div style='text-align:center; border: 3px solid green;margin:10px;padding:10px;' class='OK'>
 <h2><b>Please Enter a Valid email address</b></h2></div></br>";
}
else
{
    
    
$message = "<b>Enquiry From ".$subdomain_data['subdomain'].".".$subdomain_data['domain']."</b><table style'border:5px solid green;margin:10px;padding:30px;background:lightblue;'>
<tr><td></td></tr>
<tr><td><b>Name:</b></td><td> ".$name." </td></tr>
<tr><td><b>email:</b></td><td> ".$email." </td></tr>
<tr><td><b>mobile:</b></td><td> ".$mobile." </td></tr>
<tr><td><b>Subject:</b></td><td> ".$subject." </td></tr>
<tr><td><b>Message:</b></td><td> ".$message." </td></tr>
<tr><td><b>Submission Date:</b></td><td> ".$date." </td></tr>
</table>";



$subject = "Enquiry From Your Website";
$from = "admin@extrago.in";
$headers  = "From: " . strip_tags($from) . "\r\n";
$headers .= "Reply-To: " . strip_tags($email) . "\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";

mail($toemail,$subject,$message,$headers);

echo "<div align='center' style='border: 3px solid green;padding:10px;' class='OK'>
 <h2><b>Enquiry Sent Successfully</b></h2></div></br>";

echo "<script>alert('Enquiry Sent Successfully');
window.location.replace('https://".$subdomain_data['subdomain'].".".$subdomain_data['domain']."')
</script>";



}
}










if(isset($_POST['toursubmit']))
{
$location = htmlentities($_REQUEST['location']);
$indate = htmlentities($_REQUEST['check_in']);
$exitdate = htmlentities($_REQUEST['check_out']);
$days = htmlentities($_REQUEST['days']);
$member = htmlentities($_REQUEST['member']);
$mobile = htmlentities($_REQUEST['mobile']);

$date = date("l jS \of F Y h:i:s A") . "<br>";

$toemail = $email_id;


if(!filter_var($toemail, FILTER_VALIDATE_EMAIL))
{
echo "<div style='text-align:center; border: 3px solid green;margin:10px;padding:10px;' class='OK'>
 <h2><b>Invalid email address</b></h2></div></br>";
}
else
{
    
    
$message = "<b>Tour and Hotel Enquiry From ".$subdomain_data['subdomain'].".".$subdomain_data['domain']."</b>
<br/>
<span>The following enquiry is created by a user at your website.</span>
<table style'border:5px solid green;margin:10px;padding:30px;background:lightblue;'>
<tr><td></td></tr>
<tr><td><b>Location:</b></td><td> ".$location." </td></tr>
<tr><td><b>Check In Date:</b></td><td> ".$indate." </td></tr>
<tr><td><b>Check Out Date:</b></td><td> ".$exitdate." </td></tr>
<tr><td><b>Total Days in visit:</b></td><td> ".$days." </td></tr>
<tr><td><b>Total Members:</b></td><td> ".$member." </td></tr>
<tr><td><b>User Mobile Number is :</b></td><td> ".$mobile." </td></tr>
<tr><td><b>Enquiry Submission Date:</b></td><td> ".$date." </td></tr>
</table>";



$subject = "Travel and Hotel Enquiry From Your Website";
$from = "admin@extrago.in";
$headers  = "From: " . strip_tags($from) . "\r\n";
$headers .= "Reply-To: " . strip_tags($email) . "\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";

mail($toemail,$subject,$message,$headers);

echo "<div align='center' style='border: 3px solid green;padding:10px;' class='OK'>
 <h2><b>Enquiry Sent Successfully</b></h2></div></br>";

echo "<script>alert('Enquiry Sent Successfully');
window.location.replace('https://".$subdomain_data['subdomain'].".".$subdomain_data['domain']."')
</script>";



}
}













?>