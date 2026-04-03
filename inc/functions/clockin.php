<?php 
	date_default_timezone_set('Asia/Manila'); 
	require_once('../../dbconfig.php'); 
    $retVal = "";
    $isValid = true;
    $status = 400;

    $employee_id = trim($_REQUEST['id']);
	$date = date("Y-m-d");
	$time = date('H:i:s');
	$shift = '';
	$shift_id = -1;
	$shft_stat = '';
	
	$selectSQL = "SELECT s.* FROM shift s, assigned_shift a WHERE a.employee_id = ".$employee_id." AND s.shift_id = a.shift_id";
	$stmt = $conn->query($selectSQL);
	while($row = $stmt->fetch_assoc()) {
		$lines_arr = explode(",",$row['working_days']);
		for ($x = 0; $x < count($lines_arr); $x++) {
			if ($lines_arr[$x] == date('l')) {
				$shift_id = $row['shift_id'];
				$shift = strtotime($row['time_start']);
				break;
			}
		}
	}
	
	if ($shift_id != -1) {
		if ($shift > strtotime($time)) {
			$shft_stat = 'On Time';
		}else { 
			$shft_stat = 'Late';
		}
		
		$insertSQL = "INSERT INTO time_record(shift_id, employee_id, date, time_in, shift_status) values(?,?,?,?,?)";
		$stmt = $conn->prepare($insertSQL);
		$stmt->bind_param("sssss",$shift_id,$employee_id,$date,$time,$shft_stat);
		$stmt->execute();
		$stmt->close();
		$retVal = "Item added successfully.";
		$status = 200;
	} else {
		$retVal = "You have no Scheduled Shift today";
		$status = 400;
	}

    $myObj = array(
        'status' => $status,
        'message' => $retVal  
    );
    $myJSON = json_encode($myObj, JSON_FORCE_OBJECT);
    echo $myJSON;

    $conn->close();
?>