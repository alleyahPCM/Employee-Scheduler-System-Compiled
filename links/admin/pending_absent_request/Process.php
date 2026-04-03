<?php
session_start();
require_once('../../../dbconfig.php');
$employee_id=$_SESSION['employee_id'];
$status = trim($_REQUEST['stat']);
$id = trim($_REQUEST['id']);
if ($status == 'approve'){
   $checksql = "SELECT e.allowed_leaves, e.employee_id FROM employees e, absence_request ar WHERE ar.request_id = $id AND ar.employee_id = e.employee_id";
   $result = mysqli_query($conn, $checksql);
   if (mysqli_num_rows($result) > 0) {
      $row = mysqli_fetch_assoc($result);
      $allowed_leaves = $row['allowed_leaves'];
      $employee = $row['employee_id'];
   }

   if ($allowed_leaves > 0) {
      $allowed_leaves -= 1;
      mysqli_query($conn, "UPDATE employees SET `allowed_leaves` = $allowed_leaves where `employee_id` = $employee" );
      mysqli_query($conn, "UPDATE absence_request SET `request_status` = 'Approved', `reviewed_by` = ".$_SESSION['employee_id']." where `request_id` =".$id );
      echo 'Request of Leave Approved';
      echo '<script>		document.getElementById('.$id.').remove();
      document.getElementById("addLink").setAttribute("onclick", "refresh()");</script>';
   } else {
      echo 'No Available Leaves Allowed';
      echo '<script>document.getElementById("addLink").setAttribute("onclick", "refresh()");</script>';
   }

}else{
   mysqli_query($conn,"UPDATE absence_request SET request_status = 'Denied', `reviewed_by` = ".$_SESSION['employee_id']." where `request_id` = ".$id);
   header('Location: ../../../index.php?page=links/admin/pending_absent_request');
}
?>