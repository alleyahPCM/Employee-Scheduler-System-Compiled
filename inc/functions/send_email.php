<?php
    // Import PHPMailer classes into the global namespace 
    use PHPMailer\PHPMailer\PHPMailer; 
    use PHPMailer\PHPMailer\SMTP; 
    use PHPMailer\PHPMailer\Exception; 

    // Include library files 
    require 'PHPMailer/Exception.php'; 
    require 'PHPMailer/PHPMailer.php'; 
    require 'PHPMailer/SMTP.php'; 

    //Create an instance; passing `true` enables exceptions
    $mail = new PHPMailer(true);

    include_once('../../dbconfig.php'); 
    $retVal = "";
    $status = 400;

    $employee_id = trim($_REQUEST['employee_id']);


    $stmt = $conn->prepare("SELECT * FROM employees WHERE employee_id = ?");
    $stmt->bind_param("s", $employee_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $obj = mysqli_fetch_object($result); 
    $stmt->close();
    if($result->num_rows > 0){
        $data = $obj;
        $email = $obj->email;

        try {
            //Server settings
            $mail->isSMTP();                                                       //Send using SMTP
            $mail->Host       = 'smtp.gmail.com';                                  //Set the SMTP server to send through
            $mail->SMTPAuth   = true;                                              //Enable SMTP authentication
            $mail->Username   = 'logtracerofficial@gmail.com';                     //SMTP username
            $mail->Password   = 'dwwkpnnsxendgnbj';                                //SMTP password
            $mail->SMTPSecure = 'tls';            //Enable implicit TLS encryption
            $mail->Port       = 587;              //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

            //Recipients
            $mail->setFrom('logtracerofficial@gmail.com', 'LogTracer');
            $mail->addAddress($email);               //Name is optional

            $dir = basename(dirname(__DIR__, 2));
            $url = 'http://localhost/'.$dir.'/forgot_password.php?employee_id='.$employee_id;

            //Content
            $mail->isHTML(true);                                  //Set email format to HTML
            $mail->Subject = 'Password Reset';
            $mail->Body    = 'Reset your password <a href="'.$url.'">here</a>.';
            $mail->AltBody = 'Reset your password <a href="'.$url.'">here</a>.';

            $mail->send();
            $retVal = "Recovery Email Sent!";
            $status = 200;
        } catch (Exception $e) {
            $retVal = "Email could not be sent!";
        }

    } else {
        $retVal = "Invalid Employee ID!";
    }


    $myObj = array(
        'status' => $status,
        'message' => $retVal
    );

    $myJSON = json_encode($myObj, JSON_FORCE_OBJECT);
    echo $myJSON;
?>