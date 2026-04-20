<!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
      <img loading="lazy" src="{{ asset('assets/dist/img/admin/AdminLTELogo.png')}}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">VLK |@if (Auth::User()->role_id == 4)Management @else Admin @endif</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img loading="lazy" src="{{ asset('assets/dist/img/profile-pic-avatar.png') }}" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">{{Auth::User()->first_name}}</a>
        </div>
      </div>


      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          @if(Auth::User()->role_id == 3)
          <li class="nav-item">
            <a href="{{url('admin/curriculums')}}" class="nav-link {{request()->is('*curriculum*') ? 'active' : ''}}">
              <i class="nav-icon far fa-folder"></i>
              <p>
                Curriculums
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{url('admin/subscriptions')}}" class="nav-link {{request()->is('*subscriptions*') ? 'active' : ''}}">
              <i class="nav-icon far fa fa-dollar"></i>
              <p>
                Subscriptions
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{url('admin/users-listing')}}" class="nav-link {{request()->is('*listing*') ? 'active' : ''}}">
              <i class="nav-icon far fa fa-users"></i>
              <p>
                Users
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{url('admin/schools')}}" class="nav-link {{request()->is('*schools*') ? 'active' : ''}}">
              <i class="nav-icon fas fa-school"></i>
              <p>
                Schools
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{url('admin/district')}}" class="nav-link {{request()->is('*district*') ? 'active' : ''}}">
              <i class="nav-icon fas fa-landmark"></i>
              <p>
                Districts
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{url('admin/tutorials')}}" class="nav-link {{request()->is('*tutorials*') ? 'active' : ''}}">
              <i class="nav-icon fa fa-youtube-play"></i>
              <p>
                Tutorials
              </p>
            </a>
          </li>
           <li class="nav-item">
            <a href="{{url('admin/blogs')}}" class="nav-link {{request()->is('*blogs*') ? 'active' : ''}}">
              <i class="nav-icon fab fa-blogger-b"></i>
              <p>
                Blogs
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{url('admin/reviews')}}" class="nav-link {{request()->is('*reviews*') ? 'active' : ''}}">
              <i class="nav-icon fas fa-comments"></i>
              <p>
                Reviews
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{url('admin/states')}}" class="nav-link {{request()->is('*states*') ? 'active' : ''}}">
              <i class="nav-icon fa fa-globe"></i>
              <p>
                States
              </p>
            </a>
          </li>
           <li class="nav-item">
            <a href="{{url('admin/switch-classes')}}" class="nav-link {{request()->is('*switch-classes*') ? 'active' : ''}}">
              <i class="nav-icon far fa fa-exchange"></i>
              <p>
                Switch Classes
              </p>
            </a>
          </li>
           <li class="nav-item {{request()->is('*setting*') ? 'menu-open' : ''}} ">
            <a href="#" class="nav-link {{request()->is('*setting*') ? 'active' : ''}}">
              <i class="nav-icon fas fa-gear"></i>
              <p>
                Settings
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{url('admin/logo-setting')}}" class="nav-link {{request()->is('*logo-setting*') ? 'active' : ''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Logo</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('admin/home-first-layout-setting')}}" class="nav-link {{request()->is('*home-first-layout-setting*') ? 'active' : ''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Home Upper Layout</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('admin/home-second-layout-setting')}}" class="nav-link {{request()->is('*home-second-layout-setting*') ? 'active' : ''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Home Lower Layout</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('admin/footer-layout-setting')}}" class="nav-link {{request()->is('*footer-layout-setting*') ? 'active' : ''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Footer Layout</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('admin/about-us-heading-setting')}}" class="nav-link {{request()->is('*about-us-heading-setting*') ? 'active' : ''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>About Us Heading</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('admin/about-us-cards-setting')}}" class="nav-link {{request()->is('*about-us-cards-setting*') ? 'active' : ''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>About Us Cards</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('admin/about-us-our-team-setting')}}" class="nav-link {{request()->is('*about-us-our-team-setting*') ? 'active' : ''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>About Us Our Team</p>
                </a>
              </li>
            </ul>
          </li>
          <li cla
          @elseif(Auth::User()->role_id == 4)
          <li class="nav-item">
            <a href="{{url('district-management/users')}}" class="nav-link {{request()->is('*users*') ? 'active' : ''}}">
              <i class="nav-icon far fa-folder"></i>
              <p>
                Users
              </p>
            </a>
          </li>
          @endif
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
