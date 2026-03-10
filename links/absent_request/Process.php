<?php
   session_start();
   require_once('../../dbconfig.php'); 
   
	$retVal = "";
    $isValid = false;
    $status = 400;

   $employee_id=$_SESSION['employee_id'];
   $request_leave = trim($_REQUEST['request_leave']);
   $date_start = trim($_REQUEST["date_start"]);
   $date_end = trim($_REQUEST["date_end"]);
   $reason = trim($_REQUEST["reason"]);
   $valid;
   
	$checkstmt = "SELECT count(request_id) AS count FROM absence_request WHERE (date_start <= '".$date_start."' OR date_start <= '".$date_end."') AND date_end >= '".$date_start."' AND employee_id = ".$employee_id;
	$query = mysqli_query($conn, $checkstmt);
	while($fetch = mysqli_fetch_assoc($query)){
		$valid = $fetch['count'];
	}
   
   if ($valid == '0') {

	   $sql = " INSERT INTO absence_request (employee_id, leave_type,date_start,date_end,reason)
			 VALUES(?,?,?,?,?)";
			 
	   $stmt = mysqli_stmt_init($conn);

	   if(!mysqli_stmt_prepare($stmt,$sql)){
		  die(mysqli_error($conn));
		  $retVal = "Failed to send request";
	   } else {
		   mysqli_stmt_bind_param($stmt,"issss",
		   $employee_id,
		   $request_leave,
		   $date_start,
		   $date_end,
		   $reason);

		   mysqli_stmt_execute($stmt);
		   $status = 200;
		   $retVal = "Success: Request form Sent!";
		   //echo '<script>$("#leavereq")[0].reset();</script>';
	   }
   } else {
	   $retVal = "Error: Request has already been sent with this date!";
   }
   
   
   $myObj = array(
        'status' => $status,
        'message' => $retVal  
    );
    $myJSON = json_encode($myObj, JSON_FORCE_OBJECT);
    echo $myJSON;

    $conn->close();
?>