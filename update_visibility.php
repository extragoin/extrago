<?php
include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include_once 'modules/session1.php';
include_once 'modules/time_ago.php';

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


if (isset($_POST['id'], $_POST['is_visible'], $_POST['uid'], $_POST['uhash'], $_POST['mid'])) {
    $id = (int)$_POST['id'];
    $uid = (int)$_POST['uid'];
    $mid = (int)$_POST['mid'];
    $is_visible = ($_POST['is_visible'] === 'yes') ? 'yes' : 'no';
    $uhash = trim($_POST['uhash']);

    // validate user session hash
    session_start();
    if (!isset($_SESSION['uid']) || $_SESSION['uid'] != $uid) {
        echo "Unauthorized request.";
        exit;
    }

    // update only if user owns the image and manager id matches
    $stmt = $con->prepare("UPDATE images SET is_visible = ? WHERE id = ? AND admin_id = ? AND img_manager_id = ?");
    $stmt->bind_param("siii", $is_visible, $id, $uid, $mid);

    if ($stmt->execute()) {
        echo "Image visibility updated to '$is_visible'.";
    } else {
        echo "Error updating visibility.";
    }

    $stmt->close();
} else {
    echo "Invalid request.";
}
?>
