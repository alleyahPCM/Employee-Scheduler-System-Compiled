<?php
session_start();
require_once('../../../dbconfig.php');
$employee_id=$_SESSION['employee_id'];
$status = trim($_REQUEST['stat']);
$id = trim($_REQUEST['id']);
if ($status == 'approve'){
   mysqli_query($conn, "UPDATE absence_request SET `request_status` = 'Approved' where `request_id` =".$id );
   echo 'Request of Leave Approved';
   echo '<script>document.getElementById("addLink").setAttribute("onclick", "refresh()");</script>';
}else{
   mysqli_query($conn,"UPDATE absence_request SET request_status = 'Denied' where `request_id` = ".$id);
   header('Location: ../../../index.php?page=links/admin/pending_absent_request');
}
?>