<?php
include '../../../dbconfig.php';



$deleteHistorystmt = "DELETE FROM edited_shift 
               WHERE shift_id = ".$_GET['shID'].
               " AND employee_id = ".$_GET["emID"];

$deleteShift =  "DELETE FROM shift WHERE shift_id = ".$_GET['shID'];


if(mysqli_query($conn , $deleteHistorystmt)){
    if(mysqli_query($conn,$deleteShift)){
        header("Location: ../../../index.php?page=links/admin/employee_work_shift");
    }
    else{
        echo "failed to delete Shift";
        ?> <a href="../../../index.php?page=links/admin/employee_work_shift">return</a> <?php
    }
}
else{
    echo "failed to delete History of the Shift";
    ?> <a href="../../../index.php?page=links/admin/employee_work_shift">return</a> <?php
}

