<?php


 if(time() - $_SESSION['timestamp'] > 1200) { //subtract new timestamp from the old one
    
    session_destroy();
    unset($_SESSION['uid'], $_SESSION['timestamp'], $_SESSION['sid']);
    echo"<script>alert('Time Out');
    window.location.reload(true);
    </script>";
} else {
    $_SESSION['timestamp'] = time(); //set new timestamp
}


?>
