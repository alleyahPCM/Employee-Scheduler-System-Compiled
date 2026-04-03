<?php
	session_start();
	if(isset($_SESSION["employee_id"])){
        header("Location: index.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700" rel="stylesheet">
    <title>Login</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script> 
    <link rel="stylesheet" href="dist/css/login.css">
</head>
<body>
    <div class="form-container">
        <h1>LogTracer</h1>
        <div class="signin-form">
            <form id="signinForm" method="get" onsubmit="signinSubmit(event)">
                <p>Please Enter Your Credentials</p>
				<div id="message"></div>
                <div class="form-group">
                    <label>EMPLOYEE ID</label>
                    <input type="number" class="form-control" name="employee_id" id="employee_id" placeholder="Employee ID" required>
                </div>
                <div class="form-group">
                    <label>PASSWORD</label>
                    <input type="password" class="form-control" name="password" id="password" placeholder="Password" required>
                    <a onclick="forgotPassword(event)">Forgot Password?</a>
                </div>
                <div class="form-group form-group-btn">
                    <input type="submit" name="btnsignin" class="btn btn-primary btn-lg"/>
                </div>
            </form>
        </div>
    </div>
    <script type="text/javascript">
        var xhttp = new XMLHttpRequest();

        function signinSubmit(e){
            var data = $("#signinForm").serialize();
            var url = "inc/functions/signin_action.php";
            var urlData = url+"?"+data;
            xhttp.open("POST", urlData, true);
            xhttp.send();
            xhttp.onreadystatechange = function(){
				if(this.readyState == 4 && this.status == 200){
					var res = JSON.parse(this.responseText);
					if(res["status"] == 200){
						window.location.replace("index.php");
					} else {
						document.getElementById("message").innerHTML = "";
						$("#message").append('<p class="text-warning">'+res["message"]+'</p>');
					}
				}
            };
            e.preventDefault();
        }


        function forgotPassword(e) {
            var employee_id = document.getElementById('employee_id').value;
            console.log(employee_id);
            if (employee_id != "") {
                var url = "inc/functions/send_email.php";
                var urlData = url+"?employee_id="+employee_id;
                xhttp.open("POST", urlData, true);
                xhttp.send();
                xhttp.onreadystatechange = function(){
                    if(this.readyState == 4 && this.status == 200){
                        var res = JSON.parse(this.responseText);
                        document.getElementById("message").innerHTML = "";
                        if(res["status"] == 200){
                            alert('Recovery Email Sent!');
                        } else {
                            $("#message").append('<p class="text-warning">'+res["message"]+'</p>');
                        }
                    }
                };
                e.preventDefault();

            } else {
                document.getElementById("message").innerHTML = "";
                $("#message").append('<p class="text-warning">Employee ID Required! Please Input your Employee ID before Clicking on "Forgot Password"</p>');
            }
        }
    </script>
</body>
</html>