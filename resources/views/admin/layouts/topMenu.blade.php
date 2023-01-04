 <ul class="nav navbar-nav float-right">


     {{-- <li class="dropdown dropdown-notification nav-item"><a class="nav-link nav-link-label" href="#"
             data-toggle="dropdown"><i class="ficon feather icon-bell"></i><span
                 class="badge badge-pill badge-primary badge-up">5</span></a>

     </li> --}}
     <li class="dropdown dropdown-user nav-item"><a class="dropdown-toggle nav-link dropdown-user-link" href="#"
             data-toggle="dropdown">
             <div class="user-nav d-sm-flex d-none"><span class="user-name text-bold-600">
                     {{ Auth()->guard('admin')->user()->first_name }}
                     {{ Auth()->guard('admin')->user()->last_name }}</span>

             </div><span><img class="round" src="@if (Auth()->guard('admin')->user()->profile_image!='')
                 {{asset('public/uploads')}}/profile/original/{{ Auth()->guard('admin')->user()->profile_image }}
             @else
                 {{asset('grow-more')}}/ui/images/cust-2.png
             @endif" alt="avatar" height="40" width="40"></span>
         </a>
         <div class="dropdown-menu dropdown-menu-right">
             <a class="dropdown-item" href="{{ route('admin.updateProfile') }}"><i class="feather icon-user"></i> Edit
                 Profile</a>
             <a class="dropdown-item" href="{{ route('admin.changePassword') }}"><i class="feather icon-mail"></i>
                 Change Password</a>

             <div class="dropdown-divider"></div><a class="dropdown-item" href="{{ route('admin.logout') }}"><i
                     class="feather icon-power"></i> Logout</a>
         </div>
     </li>
 </ul>
