<?php
if(!isset($_SESSION['employee_id']) || $_SESSION['auth'] === 'Admin') {
	echo '<script type="text/javascript">window.location.replace("?page=404.html");</script>';
	exit();
}
?>

<link rel="stylesheet" href="<?= base_url ?>plugins/fullcalendar/main.css">
<script src="<?= base_url ?>plugins/fullcalendar/main.js"></script>
<style>
	.cursor-pointer{
		cursor: pointer!important;
	}
	.fc-toolbar-chunk button{
		text-transform: capitalize !important;
	}
	.fc-daygrid-event {
		font-size: 20px;
		cursor: pointer!important;
	}
	.fc-daygrid-event-dot {
		height: 13px;
		border-width: medium;
	}
</style>
<div class="card card-outline rounded-0 card-navy">
	<div class="card-header">
		<h3 class="card-title">Time Records</h3>
	</div>
	<div class="card-body">
        <div class="container-fluid">

			<div id="calendar"></div>
		</div>
	</div>
</div>
<script>
	var events = [];
	$(document).ready(function(){
		<?php
			$arr = array(); $x = 0;
			$s = " select * from time_record where employee_id =".$_SESSION['employee_id'];
			$result = mysqli_query($conn, $s); //executes sql statement (location, sqlcode)
			$num = mysqli_num_rows($result); //determines number of rows retrieved
			while($row = mysqli_fetch_array($result)) {
				$arr[$x] = $row;
				$x++;
			}
			$js_array = json_encode($arr);
			echo 'var data = '.$js_array;
		?>
		
		data.forEach(function (item, index) {
			console.log(item['date'], index);
			var col = (item['shift_status'] == 'Late') ? 'red' : 'blue';
			var event_item = {
				id			   : item['time_record_id'],
				title          : 'Status: ' + item['shift_status'],
				start          : item['date'],
				end          : item['date'],
				color		 : (item['shift_status'] == 'Absent') ? 'orange' : col,
				display : 'list-item'
			}
			events.push(event_item)
		});

		<?php
			$arr = array(); $x = 0;
			$s = " select * from absence_request where employee_id =".$_SESSION['employee_id']." AND request_status = 'Approved'";
			$result = mysqli_query($conn, $s); //executes sql statement (location, sqlcode)
			$num = mysqli_num_rows($result); //determines number of rows retrieved
			while($row = mysqli_fetch_array($result)) {
				$arr[$x] = $row;
				$x++;
			}
			$js_array = json_encode($arr);
			echo 'var absent = '.$js_array;
		?>
		
		absent.forEach(function (item, index) {
			var d = new Date(item['date_end']);
			d.setDate(d.getDate());
			console.log(d);
			var event_item = {
				id			   : 'req'+item['request_id'],
				title          : 'On Leave',
				start          : item['date_start'],
				end          : 	d,
				color		 : 'rgb(92, 184, 92, 0.7)'
			}
			events.push(event_item)
		});

		var date = new Date()
    	var d    = date.getDate(),
        m    = date.getMonth(),
        y    = date.getFullYear()
		var Calendar = FullCalendar.Calendar;
		var calendar = new Calendar(document.querySelector('#calendar'), {
			contentHeight: 620,
			headerToolbar: {
				left  : 'prev,next today',
				center: 'title',
				right : 'prevYear,listMonth,dayGridMonth,nextYear'
			},
			fixedWeekCount: false,
			themeSystem: 'bootstrap',
			//Random default events
			events: events,
			editable  : false,
			droppable : false, // this allows things to be dropped onto the calendar !!!
			drop      : false,
			eventTextColor    : '#000',
			eventClick:function(info){
				var id= info.event.id;
				if (id.startsWith('req') == false) {
					uni_modal("<i class='fa fa-calendar-day'></i> Time Record Detail", "links/time_record/view_record.php?id=" +id);
				}
			},
			noEventsContent: 'No Records Found',
			displayEventTime: false
		});

		calendar.render();
		$(".fc-event-title").attr('style', 'color: black !important');
					console.log(events);
	})
</script>