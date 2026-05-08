<?php 
error_reporting(0);
session_start();
include_once 'config.php';
unset($_SESSION['UserId']);
unset($_SESSION['User']);
unset($_SESSION['Roll']);
?>
<script language="javascript">
window.location.href="../company/index.php";
</script>