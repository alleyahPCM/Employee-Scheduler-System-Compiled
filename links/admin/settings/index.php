<?php
if(!isset($_SESSION['employee_id']) || $_SESSION['auth'] === 'Employee') {
	echo '<script type="text/javascript">window.location.replace("?page=404.html");</script>';
	exit();
}

    $s = " select * from employees where employee_id =".$_SESSION['employee_id']; //data will be used

    $result = mysqli_query($conn, $s); //executes sql statement (location, sqlcode)
    $num = mysqli_num_rows($result); //determines number of rows retrieved


    $row = mysqli_fetch_array($result);
	if($result->num_rows > 0){
    
?>

<style>
input, label {
    display:block;
}
.fgroup {
	margin: 5px 0 5px 0;
}

#changePass {
	margin-top: 20px;
}
</style>

<div class="card card-outline rounded-0 card-navy">
	<div class="card-header">
		<h3 class="card-title">User Settings</h3>
	</div>
	<div class="card-body">
		<div class="container-fluid">
			<div id="msg"></div>
				<div class="fgroup">
					<label for="employee_id">Employee ID</label>
					<input type="text" name="employee_id" id="employee_id" class="form-control" value="<?php echo $row['employee_id'];?>" disabled>
				</div>
				<div class="fgroup">
					<label for="firstname">First Name</label>
					<input type="text" name="firstname" id="firstname" class="form-control" value="<?php echo $row['fname'];?>" disabled>
				</div>
				<div class="fgroup">
					<label for="firstname">Middle Name</label>
					<input type="text" name="firstname" id="firstname" class="form-control" value="<?php echo $row['mname'];?>" disabled>
				</div>
				<div class="fgroup">
					<label for="lastname">Last Name</label>
					<input type="text" name="lastname" id="lastname" class="form-control" value="<?php echo $row['lname'];?>" disabled>
				</div>
				<div class="fgroup">
					<label for="workyear">Work Year</label>
					<input type="text" name="workyear" id="workyear" class="form-control" value="<?php echo $row['work_year'];?>" disabled>
				</div>
				<div class="fgroup">
					<label for="allowedleaves">Allowed Leaves</label>
					<input type="text" name="allowedleaves" id="allowedleaves" class="form-control" value="<?php echo $row['allowed_leaves'];?>" disabled>
				</div>
				<div class="fgroup">
					<label for="position">Position</label>
					<input type="text" name="position" id="position" class="form-control" value="<?php echo $row['position'];?>" disabled>
				</div>
				<div class="fgroup">
					<label for="authority">Department</label>
					<input type="text" name="authority" id="authority" class="form-control" value="<?php echo $row['department'];?>" disabled>
				</div>
				<div class="fgroup">
					<label for="authority">Authority</label>
					<input type="text" name="authority" id="authority" class="form-control" value="<?php echo $row['authority'];?>" disabled>
				</div>
				<hr>
				<form id="changePass">	
					<div class="fgroup">
						<label for="email">Email</label>
						<input type="email" name="email" id="email" class="form-control" value="<?php echo $row['email'];?>" required>
						<br>
						<label >Change Password <small><i>Leave this blank if you dont want to change the password.</i></small></label>
						<label for="old_pass">Current Password</label>
						<input type="password" name="old_pass" id="old_pass" class="form-control" autocomplete="off">
						<br>
						<label for="new_pass">New Password</label>
						<input type="password" name="new_pass" id="new_pass" class="form-control" autocomplete="off">
						<br>
						<label for="confirm_pass">Confirm Password</label>
						<input type="password" name="confirm_pass" id="confirm_pass" class="form-control" autocomplete="off">
					</div>
				</form>
				</div>
		</div>
	<div class="card-footer">
			<div class="col-md-12">
				<div class="row" style="float: right;">
					<button type="submit" class="btn btn-sm btn-primary" form="changePass" onclick="modal(event)">Update</button>
				</div>
			</div>
		</div>
</div>

<?php
}
?>

<script>
	function modal(e){
        e.preventDefault();
        var data = $("#changePass").serialize();
        var url = "links/admin/settings/Process.php";
        var urlData = url+"?"+data;
        xhttp.open("POST", urlData, true);
        xhttp.send();
        xhttp.onreadystatechange = function(){
          if(this.readyState == 4 && this.status == 200){
			var res = JSON.parse(this.responseText);
			alert(res["message"]);
			if(res["status"] == 200){
				location.reload();
            }
			$("#changePass")[0].reset();  
          }
        };
    }
</script>