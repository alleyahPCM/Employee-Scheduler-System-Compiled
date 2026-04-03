<?php 
	require_once('../../../../dbconfig.php');
	session_start();
	$retVal = "";
	$status = 400;

		$stmt = "INSERT INTO `assigned_shift` (`shift_id`, `employee_id`, `assigned_by`) VALUES ('".$_GET['sid']."','".$_GET['eid']."','".$_SESSION['employee_id']."')";

			if(mysqli_query($conn , $stmt)){
				$status = 200;
				$retVal = "Shift Created Successfully!";
			}
			else{
				$status = 400;
			}

	$myObj = array(
		'status' => $status,
	);
	$myJSON = json_encode($myObj, JSON_FORCE_OBJECT);
	echo $myJSON;

	$conn->close();
?>