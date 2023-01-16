 <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
     <li class=" nav-item {{ mainMenuActive('admin/dashboard') }}"><a href="{{ route('admin.dashboard') }}"><i
                 class="feather icon-home"></i><span class="menu-title" data-i18n="Dashboard">Dashboard</span></a>
     </li>

     <li class=" navigation-header"><span>Import Data</span>
     </li>
     <li class=" nav-item {{ mainMenuActive('admin/customer-import') }}">
         <a href="{{ route('admin.customerImport') }}">
             <i class="feather icon-mail"></i>
             <span class="menu-title">Customer Import</span>
         </a>
     </li>
     <li class=" nav-item {{ mainMenuActive('admin/campaign-import') }}">
         <a href="{{ route('admin.eventImport') }}">
             <i class="feather icon-mail"></i>
             <span class="menu-title">Campaign Import</span>
         </a>
     </li>

     <li class=" navigation-header"><span>Customer Management</span>
     </li>

     <li class=" nav-item {{ mainMenuActive('admin/customer-list') }}">
         <a href="{{ route('admin.customerList') }}">
             <i class="feather icon-mail"></i>
             <span class="menu-title">Customer List</span>
         </a>
     </li>



     <li class=" navigation-header"><span>Reports</span>
     </li>
     <li class=" nav-item {{ mainMenuActive('admin/update-customer-report') }}">
         <a href="{{ route('admin.updateCustomerReport') }}">
             <i class="feather icon-mail"></i>
             <span class="menu-title">Update Customer Report</span>
         </a>
     </li>

     <li class=" nav-item {{ mainMenuActive('admin/report-list') }}">
         <a href="{{ route('admin.customerReportList') }}">
             <i class="feather icon-mail"></i>
             <span class="menu-title">Report Data</span>
         </a>
     </li>
     <li class=" nav-item {{ mainMenuActive('admin/report-bar-chart') }}">
         <a href="{{ route('admin.reportBarChart') }}">
             <i class="feather icon-mail"></i>
             <span class="menu-title">Bar Chart</span>
         </a>
     </li>
     <li class=" nav-item {{ mainMenuActive('admin/report-pie-chart') }}">
         <a href="{{ route('admin.reportPieChart') }}">
             <i class="feather icon-mail"></i>
             <span class="menu-title">Pie Chart</span>
         </a>
     </li>


     <li class=" nav-item {{ mainMenuActive('admin/carrier-route-list') }}">
         <a href="{{ route('admin.carrierRoute') }}">
             <i class="feather icon-mail"></i>
             <span class="menu-title">Carrier Route</span>
         </a>
     </li>


     <li class=" navigation-header"><span>Profile Management</span>
     </li>
     <li class=" nav-item {{ mainMenuActive('admin/update-profile') }}">
         <a href="{{ route('admin.updateProfile') }}">
             <i class="feather icon-mail"></i>
             <span class="menu-title">Edit Profile</span>
         </a>
     </li>
     <li class=" nav-item {{ mainMenuActive('admin/change-password') }}">
         <a href="{{ route('admin.changePassword') }}">
             <i class="feather icon-mail"></i>
             <span class="menu-title">Change Password</span>
         </a>
     </li>

     <li class=" nav-item {{ mainMenuActive('admin/site-setting') }}">
         <a href="{{ route('admin.site-setting.edit',encodeC(1)) }}">
             <i class="feather icon-life-buoy"></i>
             <span class="menu-title">Site Setting</span>
         </a>
     </li>

 </ul>
