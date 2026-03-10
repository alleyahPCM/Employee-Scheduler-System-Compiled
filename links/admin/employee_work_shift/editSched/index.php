<?php
session_start();
require_once ('../../../../dbconfig.php');
$stmt = "SELECT em.fname , em.lname ,em.employee_id,sh.working_days , sh.time_start , sh.time_end,sh.shift_id 
         FROM employees em ,shift sh WHERE em.employee_id =".$_GET['emID']." AND "."sh.shift_id = ".$_GET['shID'];

$query = mysqli_query($conn , $stmt);


$fetch = mysqli_fetch_assoc($query);

$workingdays = explode(',',$fetch['working_days']);

// var_dump( $workingdays);

$employee_id = $_GET['emID'];
$shift_id = $_GET['shID'];


?>
<style>    
    <?php include '../css/edit.css'; ?>
	[type="checkbox"] {
		vertical-align:middle;
	}
</style>
    <div class="cont">
        <div class="contents">
            <div class="formContainer">
                <form id="form1">
                    <div class="formfield">
                        <label for="employee">Employee: </label>
                        <input type="text" name="employee" id="employee" disabled value="<?php echo $fetch['fname'].' '.$fetch['lname']?>">
                        <div class="daycontainer">
                            <label for="working_day">Day : </label>
                            <div class="weekfield">
                                <div class="wf">
                                    <input id="Monday" type="checkbox" name="working_day[]" class="check" value="Monday" <?php foreach($workingdays as $works){if(strcmp($works , "Monday")== 0){echo 'checked';break;} } ?>> Monday
                                </div>
                                <div class="wf">
                                    <input type="checkbox" name="working_day[]" class="check" value="Tuesday"<?php foreach($workingdays as $works){if(strcmp($works , "Tuesday")== 0){echo 'checked';break;} } ?>> Tuesday
                                </div>
                                <div class="wf">
                                    <input type="checkbox" name="working_day[]" class="check" value="Wednesday" <?php foreach($workingdays as $works){if(strcmp($works , "Wednesday")== 0){echo 'checked';break;} } ?>> Wednesday
                                </div>
                                <div class="wf">
                                    <input type="checkbox" name="working_day[]" class="check" value="Thursday" <?php foreach($workingdays as $works){if(strcmp($works , "Thursday")== 0){echo 'checked';break;} } ?>> Thursday
                                </div>
                                <div class="wf">
                                    <input type="checkbox" name="working_day[]" class="check" value="Friday" <?php foreach($workingdays as $works){if(strcmp($works , "Friday")== 0){echo 'checked';break;} } ?>> Friday
                                </div>
                                <div class="wf">
                                    <input type="checkbox" name="working_day[]" class="check" value="Saturday" <?php foreach($workingdays as $works){if(strcmp($works , "Saturday")== 0){echo 'checked';break;} } ?>> Saturday
                                </div>
                            </div>
                        </div>
                        <div class="timecont">
                            <div class="timefield">
                                <label for="time_start">Time Start: </label>
                                <input type="time" name="time_start" id="time_start" value="<?php echo $fetch['time_start'] ?>">
                            </div>
                            <div class="timefield">
                                <label for="time_start">Time End: </label>
                                <input type="time" name="time_end" id="time_end" value="<?php echo $fetch['time_end'] ?>">
                            </div>
								<input type="hidden" name="shift_id" id="shift_id" value="<?php echo $shift_id; ?>">
								<input type="hidden" name="employee_id" id="employee_id" value="<?php echo $employee_id; ?>">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
	<script>
	document.getElementById("confirm").innerHTML = "Edit";
			var xhttp = new XMLHttpRequest();
			$('#form1').submit(function(e){
				if ($("#time_start").val() == '' || $("#time_end").val() == '') {
					alert("Please Fill All Required Field");
				} else {
					var data = $("#form1").serialize();
					console.log(data);
					var url = "./links/admin/employee_work_shift/editSched/function.php";
					var urlData = url+"?"+data;
					xhttp.open("POST", urlData, true);
					xhttp.send();
					xhttp.onreadystatechange = function(){
						if(this.readyState == 4 && this.status == 200){
							var res = JSON.parse(this.responseText);
							if(res["status"] == 200){
								location.reload();
							} else {
								alert(res["message"]);
							}
						}
					};
				}
				e.preventDefault();
			});
	</script>