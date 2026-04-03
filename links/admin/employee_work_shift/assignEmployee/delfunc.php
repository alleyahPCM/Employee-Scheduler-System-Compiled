<?php 
	require_once('../../../../dbconfig.php');
	session_start();
	$retVal = "";
	$status = 400;

		$stmt = "DELETE FROM assigned_shift WHERE assigned_shift_id = ".$_GET['aid'];

			if(mysqli_query($conn , $stmt)){
				$status = 200;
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