<?php
if (!isset($_SESSION['employee_id']) || $_SESSION['auth'] === 'Admin') {
	echo '<script type="text/javascript">window.location.replace("?page=404.html");</script>';
	exit();
}
?>

<style>
	input,
	label {
		display: block;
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
		<h3 class="card-title">Absent Requests</h3>
	</div>
	<div class="card-body">
		<div class="container-fluid">
			<div id="msg"></div>
			<form id="leavereq">
				<div class="fgroup">
					<label for="request">Leave type</label>
					<select name="request_leave" id="request_leave" class="form-control">
						<option class="option1" value="">Select</option>
						<option value="Annual leave">Annual leave</option>
						<option value="1/2 Annual Leave">1/2 Annual Leave</option>
						<option value="1/4 Annual Leave">1/4 Annual Leave</option>
						<option value="Vacation Leave">Vacation Leave</option>
						<option value="Medical Leave">Medical Leave </option>
					</select>
				</div><br>
				<div class="fgroup">
					<label>
						<h6>Date Range</h6>
					</label>
					<label for="date_start">Date Start</label>
					<input type="date" id="date_start" name="date_start" class="form-control"
						style="margin-bottom: 10px;" onkeydown="return false">
					<label for="date_end">Date End</label>
					<input type="date" id="date_end" name="date_end" class="form-control" onkeydown="return false">
				</div><br>
				<div class="fgroup">
					<label for="reason">Reason For Request</label>
					<textarea id="reason" name="reason" rows="6" cols="68" placeholder="Enter Text here...."
						maxlength="200" class="form-control"></textarea>
				</div>
			</form>
		</div>
	</div>
	<div class="card-footer">
		<div class="col-md-12">
			<div class="row" style="float: right;">
				<button type="submit" class="btn btn-sm btn-primary" form="leavereq"
					onclick="modal(event)">Submit</button>
			</div>
		</div>
	</div>
</div>

<script>
	function modal(e) {
		e.preventDefault();
		if (document.getElementById("request_leave").value != '' && document.getElementById("reason").value != '' && document.getElementById("date_start").value != '' && document.getElementById("date_end").value != '') {
			var start_date = document.getElementById("date_start").value;
			var end_date = document.getElementById("date_end").value;


			if (start_date > end_date) {

				alert("Error: Start date must not be greater than End date");

			} else {

				var data = $("#leavereq").serialize();
				var url = "links/absent_request/Process.php";
				var urlData = url + "?" + data;
				xhttp.open("POST", urlData, true);
				xhttp.send();
				xhttp.onreadystatechange = function () {
					if (this.readyState == 4 && this.status == 200) {
						var res = JSON.parse(this.responseText);
						alert(res["message"]);
						$("#changePass")[0].reset();
					}
				};
			}
		} else {
			alert("Fields cannot be empty!");
		}
	}

</script>