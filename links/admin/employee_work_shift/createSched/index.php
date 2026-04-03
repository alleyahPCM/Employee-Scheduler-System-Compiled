<?php 
    include '../../../../dbconfig.php';
    $admin = $_GET['employee_id'];
?>
<style>
    <?php include "./css/stylesched.css"; ?>
</style>



<div class="cont">
    <div class="contents">
        <div class="form">
            <form id="form1">
                <div class="fieldContainer">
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
            admin = <?php echo "'$admin'"; ?>;
            var url = "./links/admin/employee_work_shift/createSched/function.php";
            var urlData = url+"?"+data+"&employee_id="+admin;
            xhttp.open("POST", urlData, true);
            xhttp.send();
            xhttp.onreadystatechange = function(){
                if(this.readyState == 4 && this.status == 200){
                    var res = JSON.parse(this.responseText);
					alert(res["message"]);
                    if(res["status"] == 200){
                        location.reload();
                    }
                }
            };
        }
        e.preventDefault();
    });
</script>