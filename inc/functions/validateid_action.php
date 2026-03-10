<?php 
	date_default_timezone_set('Asia/Manila'); 
	require_once('../../dbconfig.php'); 
    $retVal = "";
    $isValid = true;
    $status = 400;
    $data1 = []; 
	$clk_stat; 

    $employee_id = trim($_REQUEST['text']);
	$date = date("Y-m-d");

    // Check fields are empty or not
    if($employee_id == ''){
        $isValid = false;
        $retVal = "Please input your ID.";
    }
	
	if (preg_match('/[A-Za-z]/', $employee_id)) {
		$isValid = false;
		$retVal = "Please only input digits!";
	}
	
	$stmt2 = $conn->prepare("SELECT time_out FROM time_record WHERE employee_id = ? AND date = ? AND time_out IS NULL");
	$stmt2->bind_param("ss", $employee_id, $date);
	$stmt2->execute();
	$result2 = $stmt2->get_result();
	$obj2 = mysqli_fetch_object($result2); 
	$stmt2->close();
	if($result2->num_rows > 0){
		$clk_stat = '1';
	} else {
		$clk_stat = '0';
	}

    if($isValid){
		if ($employee_id != '0') {
			$stmt = $conn->prepare("SELECT fname,lname,employee_id FROM employees WHERE employee_id = ?");
			$stmt->bind_param("s", $employee_id);
			$stmt->execute();
			$result = $stmt->get_result();
			$obj = mysqli_fetch_object($result); 
			$stmt->close();
			if($result->num_rows > 0){
				$status = 200;
				$data1 = $obj;
			}else{
				$retVal = "Account does not exist.";
			}
		} else {
			$retVal = "Account does not exist.";
		}
    }

    $myObj = array(
        'status' => $status,
        'data1' => $data1,
		'clk_stat' => $clk_stat,
        'message' => $retVal  
    );
    $myJSON = json_encode($myObj, JSON_FORCE_OBJECT);
    echo $myJSON;

    $conn->close();
?>