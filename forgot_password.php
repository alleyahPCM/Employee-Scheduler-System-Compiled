<?php
    if(isset($_GET['employee_id'])) {
        $employee_id = $_GET['employee_id'];
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700" rel="stylesheet">
    <title>Password Reset</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script> 
    <link rel="stylesheet" href="dist/css/login.css">
</head>
<body>
    <div class="form-container">
        <h1>LogTracer</h1>
        <div class="signin-form">
            <form id="changePasswordForm" method="get" onsubmit="changePassword(event)">
                <p>Please Enter Your Credentials</p>
				<div id="message"></div>
                <div class="form-group">
                    <label>PASSWORD</label>
                    <input type="password" class="form-control" name="password" id="password" placeholder="Password" required>
                </div>
                <div class="form-group">
                    <label>CONFIRM PASSWORD</label>
                    <input type="password" class="form-control" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>
                </div>
                <div class="form-group form-group-btn">
                    <input type="submit" name="btnsignin" class="btn btn-primary btn-lg"/>
                </div>
            </form>
        </div>
    </div>
    <script type="text/javascript">
        var xhttp = new XMLHttpRequest();

        function changePassword(e){
            var data = $("#changePasswordForm").serialize();
            var url = "inc/functions/change_password.php";
            var employee_id = <?php echo "'&employee_id=".$employee_id."'"; ?>;
            console.log(employee_id)
            var urlData = url+"?"+data+employee_id;
            xhttp.open("POST", urlData, true);
            xhttp.send();
            xhttp.onreadystatechange = function(){
				if(this.readyState == 4 && this.status == 200){
					var res = JSON.parse(this.responseText);
					if(res["status"] == 200){
                        alert(res["message"]);
						window.location.replace("login.php");
					} else {
						document.getElementById("message").innerHTML = "";
						$("#message").append('<p class="text-warning">'+res["message"]+'</p>');
					}
				}
            };
            e.preventDefault();
        }

    </script>
</body>
</html>