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

$checkstmt = "SELECT EXISTS(SELECT shft.shift_id
                        FROM edited_shift shft 
                        WHERE shft.shift_id =".$_GET['shift_id'].") as existed";

$stmt = "UPDATE shift sh
         SET ".
            "sh.working_days ='".$working."',".
            "sh.time_start ='".$_GET['time_start']."',".
            "sh.time_end ='".$_GET['time_end']."' ". 
            "WHERE sh.shift_id = ".$_GET['shift_id'];

$stmt2 = "INSERT INTO `edited_shift`(`shift_id`,`edit_day`,`edit_time_start`,`edit_time_end`,`date_modified`, `edited_by`)
            VALUES (".$_GET['shift_id'].", '".$working."', '".$_GET['time_start']."','".$_GET['time_end']."',current_timestamp() , ".$_SESSION['employee_id'].")";



$stmtchk = "SELECT sh.working_days, sh.time_start, sh.time_end FROM shift sh WHERE sh.shift_id = ".$_GET['shift_id'];

$query = mysqli_query($conn, $stmtchk);

while($fetch = mysqli_fetch_assoc($query)){

    if ($fetch['working_days'] == $working && $fetch['time_start'] == $_GET['time_start'] && $fetch['time_end'] == $_GET['time_end']) {
		$conflict = 1;
	}
}

if($conflict){
    $status = 400;
	$retVal = "No Changes Found!";
}
else{
	if(mysqli_query($conn,$stmt2)){

		if (mysqli_query($conn,$stmt)) {
			$status = 200;
			$retVal = "Edit Successful!";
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