<?php
session_start();
require_once('../../../dbconfig.php'); 

$retVal = "";
$isValid = false;
    $status = 400;

$hash_oldpass = trim($_REQUEST["old_pass"]);
$hash_newpass = trim($_REQUEST["new_pass"]);
$hash_verify = trim($_REQUEST["confirm_pass"]);

$s = "select password from employees where employee_id = ".$_SESSION['employee_id'];

$result = mysqli_query($conn, $s);
$row= mysqli_fetch_array($result);

    if(password_verify ($hash_oldpass, $row["password"]) == true ) {
	$password = password_hash($hash_newpass, PASSWORD_DEFAULT);
	
         if ($hash_newpass == $hash_verify) {
			  mysqli_query($conn,"UPDATE employees set password= '" . $password . "' WHERE employee_id = '" .$_SESSION['employee_id']. "'");
			  $retVal = 'Password Change Successfully!';
		 } else {
			 $status = 200;
			 $retVal = 'Password Does Not Match!';
		 }
	} else {
		 $retVal = 'Invalid Current Password!';
	}
	
	$myObj = array(
        'status' => $status,
        'message' => $retVal  
    );
    $myJSON = json_encode($myObj, JSON_FORCE_OBJECT);
    echo $myJSON;

    $conn->close();

?>

