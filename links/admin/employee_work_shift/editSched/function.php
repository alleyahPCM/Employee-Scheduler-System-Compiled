<?php 

require_once('../../../../dbconfig.php');
session_start();
$retVal = "";
$status = 400;

if (!isset($_GET['working_day'])) {
	$status = 400;
	$retVal = "Please Fill All Required Field";
} else {

$working = implode(',',$_GET['working_day']);
date_default_timezone_set("Asia/Singapore");
$timeToday = date('Y-m-d H:i:s');
$conflict = 0;



$checkstmt = "SELECT EXISTS(SELECT shft.employee_id , shft.shift_id
                        FROM edited_shift shft 
                        WHERE shft.shift_id =".$_GET['shift_id']." AND shft.employee_id =".$_GET['employee_id'].") as existed";

$stmt = "UPDATE shift sh
         SET sh.employee_id =".$_GET['employee_id'].",".
            "sh.working_days ='".$working."',".
            "sh.time_start ='".$_GET['time_start']."',".
            "sh.time_end ='".$_GET['time_end']."' ". 
            "WHERE sh.shift_id = ".$_GET['shift_id'];

$stmt2 = "INSERT INTO `edited_shift`(`shift_id`,`employee_id`,`edit_day`,`edit_time_start`,`edit_time_end`,`date_modified`)
            VALUES (".$_GET['shift_id'].",".
                     $_GET["employee_id"].",'".
                     $working."','".
                     $_GET['time_start']."','".
                     $_GET['time_end']."',".
                     "current_timestamp())";



$stmtchk = "SELECT sh.employee_id ,sh.working_days FROM shift sh WHERE sh.shift_id <> ".$_GET['shift_id']." AND sh.employee_id = ".$_GET['employee_id'];

$query = mysqli_query($conn, $stmtchk);

while($fetch = mysqli_fetch_assoc($query)){

    foreach(explode(',',$working) as $ws){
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
	if(mysqli_query($conn,$stmt2)){

		if (mysqli_query($conn,$stmt)) {
			$status = 200;
		} else {
			$status = 400;
			$retVal = "Creating Schedule Error!";
		}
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