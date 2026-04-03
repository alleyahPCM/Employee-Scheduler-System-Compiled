<?php 
	require_once('../../../../dbconfig.php');
	$retVal = "";
	$status = 400;

	if (!isset($_GET['working_day'])) {
		$status = 400;
		$retVal = "Please Fill All Required Field";
	} else {
	
		$work = implode(',', $_GET['working_day']);
		$time_start = $_GET['time_start'];
		$time_end = $_GET['time_end'];
		$employee_id = $_GET['employee_id'];
		$conflict = 0;

		$stmt = "INSERT INTO `shift` (`working_days`, `time_start`, `time_end`, `created_by`) VALUES ('".$work."','".$time_start."','".$time_end."', '".$employee_id."')";

		$stmtchk = "SELECT COUNT(sh.shift_id) AS count FROM shift sh WHERE sh.working_days = '".$work."' AND sh.time_start = '". date('H:i:s', strtotime($_GET['time_start']))."' AND sh.time_end ='".date('H:i:s', strtotime($_GET['time_end']))."'";

		$query = mysqli_query($conn, $stmtchk);

		while($fetch = mysqli_fetch_assoc($query)){
				$conflict = $fetch['count'];

		}

		if($conflict != 0){
			$status = 400;
			$retVal = "Schedule Already Exists!";
		}
		else{
			if(mysqli_query($conn , $stmt)){
				$status = 200;
				$retVal = "Shift Created Successfully!";
			}
			else{
				$status = 400;
				$retVal = "Creating Schedule Error!";
			}
		}
	}

	$myObj = array(
		'status' => $status,
		'message' => $retVal  
	);
	$myJSON = json_encode($myObj, JSON_FORCE_OBJECT);
	echo $myJSON;

	$conn->close();
?>