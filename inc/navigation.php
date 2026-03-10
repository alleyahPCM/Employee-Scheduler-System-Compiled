<style>
  .main-sidebar .os-content {
    backdrop-filter: brightness(0.8);
  }
  aside.main-sidebar{
	background-image:linear-gradient(rgba(0,0,0,.5), rgba(0,0,0,.5)),url('assets/sidebar.jpg') !important;
    background-repeat:no-repeat;
    background-size:cover;
    background-position:center center;
  }
  [class*="sidebar-dark-"] .sidebar a {
      color: #ffffff;
  }
</style>
<!-- Main Sidebar Container -->
      <aside class="main-sidebar sidebar-dark-navy elevation-4 sidebar-no-expand">
        <!-- Brand Logo -->
        <a href="<?php echo base_url ?>" class="brand-link bg-gradient-navy text-sm text-light">
        <img src="assets/2.jpg" class="brand-image img-circle elevation-3" style="opacity: .8;width: 1.5rem;height: 1.5rem;max-height: unset">
        <span class="brand-text font-weight-light">Web Tracer</span>
        </a>
        <!-- Sidebar -->
        <div class="sidebar os-host os-theme-light os-host-overflow os-host-overflow-y os-host-resize-disabled os-host-transition os-host-scrollbar-horizontal-hidden">
          <div class="os-resize-observer-host observed">
            <div class="os-resize-observer" style="left: 0px; right: auto;"></div>
          </div>
          <div class="os-size-auto-observer observed" style="height: calc(100% + 1px); float: left;">
            <div class="os-resize-observer"></div>
          </div>
          <div class="os-content-glue" style="margin: 0px -8px; width: 249px; height: 646px;"></div>
          <div class="os-padding">
            <div class="os-viewport os-viewport-native-scrollbars-invisible" style="overflow-y: scroll;">
              <div class="os-content" style="padding: 0px 8px; height: 100%; width: 100%;">
                <!-- Sidebar user panel (optional) -->
                <div class="clearfix"></div>
                <!-- Sidebar Menu -->
                <nav class="mt-1">
                   <ul class="nav nav-pills nav-sidebar flex-column text-sm nav-compact nav-flat nav-child-indent nav-collapse-hide-child" data-widget="treeview" role="menu" data-accordion="false">
                    <li class="nav-item dropdown">
                      <a href="./" class="nav-link nav-home">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                          Dashboard
                        </p>
                      </a>
                    </li> 
                    <li class="nav-header">Main</li>
					
					<?php if($_SESSION['auth'] == 'Admin') : ?>
                    <li class="nav-item dropdown">
                      <a href="<?php echo base_url ?>?page=links/admin/employee_work_shift" class="nav-link nav-admin_employee_work_shift">
                        <i class="nav-icon fas fa-calendar-week"></i>
                        <p>
                          Employee Work Shift
                        </p>
                      </a>
                    </li>
                    <li class="nav-item dropdown">
                      <a href="<?php echo base_url ?>?page=links/admin/employee_time_records" class="nav-link nav-admin_employee_time_records">
                        <i class="nav-icon fas fa-th-list"></i>
                        <p>
                          Employee Time Records
                        </p>
                      </a>
                    </li><li class="nav-item dropdown">
                      <a href="<?php echo base_url ?>?page=links/admin/pending_absent_request" class="nav-link nav-admin_pending_absent_request">
                        <i class="nav-icon fas fa-book"></i>
                        <p>
                          Pending Absent Request
                        </p>
                      </a>
                    </li>
                    <li class="nav-header">Maintenance</li>
                    <li class="nav-item dropdown">
                      <a href="<?php echo base_url ?>?page=links/admin/employee_list" class="nav-link nav-admin_employee_list">
                        <i class="nav-icon fas fa-users-cog"></i>
                        <p>
                          Employee List
                        </p>
                      </a>
                    </li>
					<li class="nav-item dropdown">
                      <a href="<?php echo base_url ?>?page=links/admin/settings" class="nav-link nav-admin_settings">
                        <i class="nav-icon fas fa-tools"></i>
                        <p>
                          Settings
                        </p>
                      </a>
                    </li>
					<li class="nav-item dropdown">
                      <a href="<?php echo base_url ?>?page=links/admin/report" class="nav-link nav-admin_report">
                        <i class="nav-icon fas fa-database"></i>
                        <p>
                          Report
                        </p>
                      </a>
                    </li>
					
					<?php else: ?>
					<li class="nav-item dropdown">
                      <a href="<?php echo base_url ?>?page=links/work_shift" class="nav-link nav-work_shift">
                        <i class="nav-icon fas fa-calendar-week"></i>
                        <p>
                          Work Shift
                        </p>
                      </a>
                    </li>
                    <li class="nav-item dropdown">
                      <a href="<?php echo base_url ?>?page=links/time_record" class="nav-link nav-time_record">
                        <i class="nav-icon fas fa-th-list"></i>
                        <p>
                          Time Record
                        </p>
                      </a>
                    </li><li class="nav-item dropdown">
                      <a href="<?php echo base_url ?>?page=links/absent_request" class="nav-link nav-absent_request">
                        <i class="nav-icon fas fa-book"></i>
                        <p>
                          Absent Request
                        </p>
                      </a>
                    </li>
                    <li class="nav-header">Maintenance</li>
					<li class="nav-item dropdown">
                      <a href="<?php echo base_url ?>?page=links/settings" class="nav-link nav-settings">
                        <i class="nav-icon fas fa-tools"></i>
                        <p>
                          Settings
                        </p>
                      </a>
                    </li>
					
					<?php endif; ?>
                  </ul>
                </nav>
                <!-- /.sidebar-menu -->
              </div>
            </div>
          </div>
          <div class="os-scrollbar os-scrollbar-horizontal os-scrollbar-unusable os-scrollbar-auto-hidden">
            <div class="os-scrollbar-track">
              <div class="os-scrollbar-handle" style="width: 100%; transform: translate(0px, 0px);"></div>
            </div>
          </div>
          <div class="os-scrollbar os-scrollbar-vertical os-scrollbar-auto-hidden">
            <div class="os-scrollbar-track">
              <div class="os-scrollbar-handle" style="height: 55.017%; transform: translate(0px, 0px);"></div>
            </div>
          </div>
          <div class="os-scrollbar-corner"></div>
        </div>
        <!-- /.sidebar -->
      </aside>
      <script>
    $(document).ready(function(){
      var page = '<?php echo isset($_GET['page']) ? $_GET['page'] : 'home' ?>';
      var s = '<?php echo isset($_GET['s']) ? $_GET['s'] : '' ?>';
      page = page.replace(/\//g,'_');
	  page = page.replace('links_','');
      console.log(page)	

      if($('.nav-link.nav-'+page).length > 0){
             $('.nav-link.nav-'+page).addClass('active')
        if($('.nav-link.nav-'+page).hasClass('tree-item') == true){
            $('.nav-link.nav-'+page).closest('.nav-treeview').siblings('a').addClass('active')
          $('.nav-link.nav-'+page).closest('.nav-treeview').parent().addClass('menu-open')
        }
        if($('.nav-link.nav-'+page).hasClass('nav-is-tree') == true){
          $('.nav-link.nav-'+page).parent().addClass('menu-open')
        }

      }
      $('.nav-link.active').addClass('bg-gradient-navy')
    })
  </script>