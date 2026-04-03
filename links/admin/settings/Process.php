<?php
session_start();
require_once('../../../dbconfig.php'); 

$retVal = "";
$isValid = false;
$status = 400;

$email = trim($_REQUEST["email"]);
$hash_oldpass = trim($_REQUEST["old_pass"]);
$hash_newpass = trim($_REQUEST["new_pass"]);
$hash_verify = trim($_REQUEST["confirm_pass"]);


$stmt = $conn->prepare("SELECT * FROM employees WHERE email = ? AND employee_id != '" .$_SESSION['employee_id']. "'");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$obj = mysqli_fetch_object($result); 
$stmt->close();
if($result->num_rows == 0){
	mysqli_query($conn,"UPDATE employees set email= '" . $email . "' WHERE employee_id = '" .$_SESSION['employee_id']. "'");

	if ($hash_oldpass != "" && $hash_newpass != "" && $hash_verify != "") {
		$s = "select password from employees where employee_id = ".$_SESSION['employee_id'];

		$result = mysqli_query($conn, $s);
		$row = mysqli_fetch_array($result);
		
		if(password_verify ($hash_oldpass, $row["password"]) == true ) {
			$password = password_hash($hash_newpass, PASSWORD_DEFAULT);
			
			if ($hash_newpass == $hash_verify) {
				mysqli_query($conn,"UPDATE employees set password= '" . $password . "' WHERE employee_id = '" .$_SESSION['employee_id']. "'");
				$status = 200;
				$retVal = 'Settings Changed Successfully!';
			} else {
				$retVal = 'Password Does Not Match!';
			}
		} else {
			$retVal = 'Invalid Current Password!';
		}
	} else {
		$status = 200;
		$retVal = 'Email Changed Successfully!';
	}
} else {
	$retVal = "Email already in use!";
}




	
$myObj = array(
	'status' => $status,
	'message' => $retVal  
);
$myJSON = json_encode($myObj, JSON_FORCE_OBJECT);
echo $myJSON;

$conn->close();

?>

