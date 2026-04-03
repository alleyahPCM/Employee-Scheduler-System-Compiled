<style>
  .user-img{
        position: absolute;
        height: 27px;
        width: 27px;
        object-fit: cover;
        left: -7%;
        top: -12%;
  }
  .btn-rounded{
        border-radius: 50px;
  }
  .dropdown-item {
	  cursor: pointer!important;
  }
</style>
<!-- Navbar -->
      <nav class="main-header navbar navbar-expand navbar-light shadow text-sm">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
          <li class="nav-item">
          <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
          </li>
          <li class="nav-item d-none d-sm-inline-block">
            <a href="<?php echo base_url ?>" class="nav-link">WebTracer</a>
          </li>
        </ul>
        <!-- Right navbar links -->
        <ul class="navbar-nav ml-auto">
          <!-- Messages Dropdown Menu -->
          <li class="nav-item">
            <div class="btn-group nav-link">
                  <button type="button" class="btn btn-rounded badge badge-light dropdown-toggle dropdown-icon" data-toggle="dropdown">
                    <span><img src="assets/1.png" class="img-circle elevation-2 user-img"></span>
                    <span class="ml-3"> <?php echo $_SESSION['user_fname'].' ';
                    if ($_SESSION['user_mname'] != NULL) {
                      echo $_SESSION['user_mname'].'. ';
                    }
                    echo $_SESSION['user_lname'];?></span>
                    <span class="sr-only">Toggle Dropdown</span>
                  </button>
                  <div class="dropdown-menu" role="menu">
                    <a class="dropdown-item" href="<?php if ($_SESSION['auth'] == 'Admin') {echo base_url.'?page=links/admin/settings';} else {echo base_url.'?page=links/settings'; } ?>"><span class="fa fa-user"></span> My Account</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" onclick="signoutClick(event)"><span class="fas fa-sign-out-alt"></span> Logout</a>
                  </div>
              </div>
          </li>
          <li class="nav-item">
            
          </li>
        </ul>
      </nav>
      <!-- /.navbar -->
<script type="text/javascript">
var xhttp = new XMLHttpRequest();

function signoutClick(e){
    var url = "inc/functions/signout_action.php";
    xhttp.open("GET", url, true);
    xhttp.send();
    xhttp.onreadystatechange = function(){
        if(this.readyState == 4 && this.status == 200){
            var res = JSON.parse(this.responseText);
            if(res["status"] == 200){
                window.location.replace('login.php');
            }
        }
    };
}

</script>