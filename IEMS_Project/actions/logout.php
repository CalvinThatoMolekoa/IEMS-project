<?php
session_start();
session_destroy();
header("Location: /IEMS_Project/actions/login.php");
exit;
?>
