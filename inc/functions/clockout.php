<?php 
	date_default_timezone_set('Asia/Manila'); 
	require_once('../../dbconfig.php'); 
    $retVal = "";
    $isValid = true;
    $status = 400;

    $employee_id = trim($_REQUEST['id']);
	$date = date("Y-m-d");
	$time = date('H:i:s');
	$total = 0;
	$status;

	$selectSQL = "SELECT tr.time_in, tr.shift_id, tr.time_out, s.time_end FROM time_record tr, shift s WHERE s.shift_id = tr.shift_id AND tr.time_out IS NULL AND tr.employee_id = ".$employee_id." AND tr.date = '".$date."'";
	$stmt2 = $conn->query($selectSQL);
	while($row = $stmt2->fetch_assoc()) {
		$total = date("H:i:s", strtotime("00:00:00") + strtotime($time) - strtotime($row['time_in']));
		$shft_end = strtotime($row['time_end']);
	}
	
	if ($shft_end > strtotime($time)) {
		$tu	= date("H:i:s", strtotime("00:00:00") + $shft_end - strtotime($time));
		$to = 0;
	} else if ($shft_end < strtotime($time)) {
		$tu = 0;
		$to = date("H:i:s", strtotime("00:00:00") + strtotime($time) - $shft_end);
	} else {
		$tu = 0;
		$tu = 0;
	}

	
	$insertSQL = "UPDATE time_record SET total_hours = ?, time_out = ?, undertime = ?, overtime = ? WHERE time_out IS NULL AND date ='".$date."' AND employee_id = ".$employee_id;
	$stmt3 = $conn->prepare($insertSQL);
	$stmt3->bind_param("ssss", $total, $time, $tu, $to);
	$stmt3->execute();
	
	$retVal = "Item added successfully.";
	$status = 200;

    $myObj = array(
        'status' => $status,
        'message' => $retVal  
    );
    $myJSON = json_encode($myObj, JSON_FORCE_OBJECT);
    echo $myJSON;

    $conn->close();
?>
