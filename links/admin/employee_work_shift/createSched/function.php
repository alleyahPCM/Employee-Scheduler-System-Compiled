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
		$conflict = 0;

		$stmt = "INSERT INTO `shift` (`employee_id`, `working_days`, `time_start`, `time_end`) VALUES (".$_GET['employedID'].",'".$work."','".$time_start."','".$time_end."')";

		$stmtchk = "SELECT sh.employee_id ,sh.working_days FROM shift sh WHERE sh.employee_id = ".$_GET['employedID'];

		$query = mysqli_query($conn, $stmtchk);

		while($fetch = mysqli_fetch_assoc($query)){
			foreach(explode(',',$work) as $ws){
				foreach(explode(',',$fetch['working_days']) as $workdb){
					if(strcmp($ws , $workdb) == 0){
						$conflict = 1;
						break;
					}
				}
			}
		}

		if($conflict){
			$status = 400;
			$retVal = "Conflicting Schedule Detected!";
		}
		else{
			if(mysqli_query($conn , $stmt)){
				$status = 200;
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