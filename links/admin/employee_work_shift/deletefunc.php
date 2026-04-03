<?php
include '../../../dbconfig.php';
    $retVal = "Delete failed.";
    $status = 400;


$deleteAssignstmt = "DELETE FROM assigned_shift WHERE shift_id = ".$_GET['shID'];
$stmt = $conn->prepare($deleteAssignstmt);
$stmt->execute();
$stmt->close();


$deleteHistorystmt = "DELETE FROM edited_shift WHERE shift_id = ".$_GET['shID'];

$deleteShift =  "DELETE FROM shift WHERE shift_id = ".$_GET['shID'];

if(mysqli_query($conn , $deleteHistorystmt)){
    if(mysqli_query($conn,$deleteShift)){
        $status = 200;
		$retVal = "Delete Successful!";
    }
    else{
		$status = 400;
		$retVal = "Error: Failed to Delete";
    }
}
else{
	$status = 400;
	$retVal = "Error: Failed to Delete";
}

    $myObj = array(
        'status' => $status,
        'message' => $retVal
    );

    $myJSON = json_encode($myObj, JSON_FORCE_OBJECT);
    echo $myJSON;

?>

