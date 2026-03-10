<?php 
    include '../../../../dbconfig.php';
    $stmt = "SELECT * FROM employees";
    $query = mysqli_query($conn , $stmt);
?>
<style>
    <?php include "./css/stylesched.css"; ?>
</style>

<div class="cont">
    <div class="contents">
        <div class="form">
            <form id="form1">
                <div class="fieldContainer">
                    <div class="employeeSelect">
                        <label for="employedID">Employee: </label>    
                        <select name="employedID" id="employedID" >
                            <option value='0'>-- Select Employee --</option>
                            <?php 
                                while($fetch = mysqli_fetch_assoc($query)){
                                    if ($fetch['employee_id'] != '0') {
                            ?>	
                                        <option value="<?php echo $fetch['employee_id'] ;?>"><?php echo  $fetch['fname'].' '.$fetch['lname']  ?></option>
                            <?php  
                                    }
                                } 
                            ?>
                        </select>
                    </div>
                    <div class="slctWeek">
                        <label for="working_day">Day : </label>
                        <div class="sw">
                            <div class="w1">
                                <input type="checkbox" name="working_day[]" class="lg" value="Monday"> Monday 
                            </div>
                            <div class="w1">
                                <input type="checkbox" name="working_day[]" class="lg" value="Tuesday"> Tuesday 
                            </div>
                            <div class="w1">
                                <input type="checkbox" name="working_day[]" class="lg" value="Wednesday"> Wednesday 
                            </div>
                            <div class="w1">
                                <input type="checkbox" name="working_day[]" class="lg" value="Thursday"> Thursday 
                            </div>
                            <div class="w1">
                                <input type="checkbox" name="working_day[]" class="lg" value="Friday"> Friday 
                            </div>
                            <div class="w1">
                                <input type="checkbox" name="working_day[]" class="lg" value="Saturday"> Saturday 
                            </div>
                        </div>
                    </div>
                    <div class="timefield">
                        <div class="field">
                            <label for="time_start">Time Start: </label>
                            <input type="time" class="time" name="time_start" id="time_start">
                        </div>
                        <div class="field">
                            <label for="time_start">Time End: </label>
                            <input type="time" class="time" name="time_end" id="time_end">
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
	document.getElementById("confirm").innerHTML = "Create";
	
    var xhttp = new XMLHttpRequest();
    $('#form1').submit(function(e){
        if ($("#employedID").val() == '0' || $("#time_start").val() == '' || $("#time_end").val() == '') {
            alert("Please Fill All Required Field");
        } else {
            var data = $("#form1").serialize();
            console.log(data);
            var url = "./links/admin/employee_work_shift/createSched/function.php";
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