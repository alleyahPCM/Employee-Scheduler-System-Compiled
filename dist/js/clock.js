var id = '';
const input_value = $("#text");

$(document).ready(function () {
	var span = document.getElementById('time');

	function time() {
		var d = new Date();
		var s = d.getSeconds();
		var m = d.getMinutes();
		var h = d.getHours();
		var ampm = h >= 12 ? 'pm' : 'am';
		h = h % 12;
		h = h ? h : 12;
		m = m < 10 ? '0'+m : m;
		s = s < 10 ? '0'+s : s;
		span.innerHTML = h + ':' + m + ':' + s + ' ' + ampm;
	}

	setInterval(time, 1000);
	
	
	$(".calc").click(function () {
		let value = $(this).val();
		field(value);
	});
	
	function field(value) {
		if (input_value.val().length != '6') {
			input_value.val(input_value.val() + value);
		}
	}
	
	$("#clear").click(function() {clear(); 	$("#alert").slideUp(500);});
	
	$("#enter").click(function () {
	    $("#alert").slideDown(500); // use slide down for animation
    });
});

function clear() {
	id = '';
	input_value.val("");
	document.getElementById("enter").disabled = false;
	document.getElementById("enter").style.opacity = null;
	document.getElementById("enter").style.background = null;
	$("#text").removeAttr('disabled');
	$("#clockbutton").attr('disabled','disabled');
	var butt = document.getElementById("clockbutton");
	butt.innerHTML = ''; 
	var icon = document.createElement('i');
	icon.className = "fa fa-sign-in fa-5x";
	var label = document.createElement('p');
	label.style.fontSize = "25px";
	label.style.marginTop = "12px";
	label.innerHTML = "Clock In";
	document.getElementById("clockbutton").appendChild(icon);
	document.getElementById("clockbutton").appendChild(label);
	butt.setAttribute('onclick', 'clockin(event)');
}

var xhttp = new XMLHttpRequest();
function validateID(e){
	var data = $("#validate").serialize();
    var url = "inc/functions/validateid_action.php";
	var urlData = url+"?"+data;
	xhttp.open("POST", urlData, true);
	xhttp.send();
	xhttp.onreadystatechange = function(){
		if(this.readyState == 4 && this.status == 200){
			var res = JSON.parse(this.responseText);
			if(res["status"] == 200){
				$('#alert').removeClass("alert-danger");
				$('#alert').removeClass("alert-success");
				id = res['data1']['employee_id'];
				console.log(id);
				var mes = document.getElementById("message");
				var butt = document.getElementById("clockbutton");
				butt.innerHTML = ''; 
				mes.innerHTML = "ID is Valid! Hello " + res["data1"]["fname"] + " " + res["data1"]["lname"] + ".";
				mes.style.color = "#198754";
				document.getElementById("enter").disabled = true;
				document.getElementById("enter").style.opacity = "0.5";
				document.getElementById("enter").style.background = "none";
				$("#text").attr('disabled','disabled');
				$("#clockbutton").removeAttr('disabled');
				document.getElementById("clockbutton").removeAttribute('disabled');
				$('#alert').addClass("alert-success");
				if (res["clk_stat"] == '0') {
					var icon = document.createElement('i');
					icon.className = "fa fa-sign-in fa-5x";
					var label = document.createElement('p');
					label.style.fontSize = "25px";
					label.style.marginTop = "12px";
					label.innerHTML = "Clock In";
					document.getElementById("clockbutton").appendChild(icon);
					document.getElementById("clockbutton").appendChild(label);
					butt.setAttribute('onclick', 'clockin(event)');
				} else {
					var icon = document.createElement('i');
					icon.className = "fa fa-sign-out fa-5x";
					var label = document.createElement('p');
					label.style.fontSize = "25px";
					label.style.marginTop = "12px";
					label.innerHTML = "Clock Out";
					document.getElementById("clockbutton").appendChild(icon);
					document.getElementById("clockbutton").appendChild(label);
					butt.setAttribute('onclick', 'clockout(event)');
				}
			} else {
				var mes = document.getElementById("message");
				mes.innerHTML = res["message"];
				mes.style.color = "#ff3c41"
				mes.style.fontFace = "Bold"
				$('#alert').addClass("alert-danger");
			}
		}
	};
	e.preventDefault();
	
}


function clockin(e){
	var url = "inc/functions/clockin.php?id="+id;
	xhttp.open("POST", url, true);
	xhttp.send();
	xhttp.onreadystatechange = function(){
		if(this.readyState == 4 && this.status == 200){
			$('#alert').removeClass("alert-danger");
			$('#alert').removeClass("alert-success");
			var res = JSON.parse(this.responseText);
			if(res["status"] == 200){
				$('#alert').addClass("alert-success");
				$('#message').text('Successfully Clocked In!');
				var butt = document.getElementById("clockbutton");
				butt.innerHTML = ''; 
				var icon = document.createElement('i');
				icon.className = "fa fa-sign-out fa-5x";
				var label = document.createElement('p');
				label.style.fontSize = "25px";
				label.style.marginTop = "12px";
				label.innerHTML = "Clock Out";
				document.getElementById("clockbutton").appendChild(icon);
				document.getElementById("clockbutton").appendChild(label);
				butt.setAttribute('onclick', 'clockout(event)');
			} else {
				$('#alert').addClass("alert-danger");
				$('#message').text(res["message"]);
				document.getElementById("message").style.color = "#ff3c41";
			}
		}
	};
	e.preventDefault();
}

function clockout(e){
	var url = "inc/functions/clockout.php?id="+id;
	xhttp.open("POST", url, true);
	xhttp.send();
	xhttp.onreadystatechange = function(){
		if(this.readyState == 4 && this.status == 200){
			$('#alert').removeClass("alert-danger");
			$('#alert').removeClass("alert-success");
			var res = JSON.parse(this.responseText);
			if(res["status"] == 200){
				$('#alert').addClass("alert-success");
				$('#message').text('Successfully Clocked Out!');
				var butt = document.getElementById("clockbutton");
				butt.innerHTML = ''; 
				var icon = document.createElement('i');
				icon.className = "fa fa-sign-in fa-5x";
				var label = document.createElement('p');
				label.style.fontSize = "25px";
				label.style.marginTop = "12px";
				label.innerHTML = "Clock In";
				document.getElementById("clockbutton").appendChild(icon);
				document.getElementById("clockbutton").appendChild(label);
				butt.setAttribute('onclick', 'clockin(event)');
				clear();
				setTimeout(function(){$("#alert").slideUp(500);}, 2000);
			}
		}
	};
	e.preventDefault();
}