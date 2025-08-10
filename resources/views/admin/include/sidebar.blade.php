<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

        <div class="sidebar-logo">
          <!-- Logo Header -->
          <div class="logo-header" data-background-color="dark">
            <a href="index.html" class="logo">
              <img
                src="https://grenergyworld.com/assets/images/logo.png"
                alt="navbar brand"
                class="navbar-brand"
                height="20"
              />
            </a>
            <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar">
                <i class="gg-menu-right"></i>
              </button>
              <button class="btn btn-toggle sidenav-toggler">
                <i class="gg-menu-left"></i>
              </button>
            </div>
            <button class="topbar-toggler more">
              <i class="gg-more-vertical-alt"></i>
            </button>
          </div>
          <!-- End Logo Header -->
        </div>
        <div class="sidebar-wrapper scrollbar scrollbar-inner">
          <div class="sidebar-content">
            <ul class="nav nav-secondary">
              <li class="nav-item active">
                <a
                  href="{{route('admin.index')}}"
                >
                  <i class="fas fa-home"></i>
                  <p>Dashboard</p>
                  
                </a>
               
              </li>
             
              
              <li class="nav-item">
                <a data-bs-toggle="collapse" href="#sidebarLayouts">
                  <i class="fas fa-th-list"></i>
                  <p>Profile</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse" id="sidebarLayouts">
                  <ul class="nav nav-collapse">
                    <li>
                      <a href="{{route('user.profile')}}">
                        <span class="sub-item">My Profile</span>
                      </a>
                    </li>
                    
                  </ul>
                </div>
              </li>
              <li class="nav-item">
                <a data-bs-toggle="collapse" href="#user">
                  <i class="fas fa-th-list"></i>
                  <p>User Management</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse" id="user">
                  <ul class="nav nav-collapse">
                    <li>
                      <a href="{{route('admin.alluser')}}">
                        <span class="sub-item">All User</span>
                      </a>
                    </li>
                    
                  </ul>
                </div>
              </li>
              <li class="nav-item">
                <a data-bs-toggle="collapse" href="#forms">
                  <i class="fas fa-pen-square"></i>
                  <p>Transection</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse" id="forms">
                  <ul class="nav nav-collapse">
                    <li>
                      <a href="{{route('admin.monthlytransection')}}">
                        <span class="sub-item">All Transections</span>
                      </a>
                    </li>
                  </ul>
                </div>
              </li>
              <li class="nav-item">
                <a data-bs-toggle="collapse" href="#tables">
                  <i class="fas fa-table"></i>
                  <p>Purchase</p>
                  <span class="caret"></span> 
                </a>
                <div class="collapse" id="tables">
                  <ul class="nav nav-collapse">
                  <li>
                      <a href="{{route('admin.allpackage')}}">
                        <span class="sub-item">All Packages</span>
                      </a>
                    </li>
                    <li>
                      <a href="{{route('admin.allpurchage')}}">
                        <span class="sub-item">Purchase Request</span>
                      </a>
                    </li>
                    
                  </ul>
                </div>
              </li>
               <li class="nav-item">
                <a
                  href="{{route('admin.withdraw.index')}}"
                >
                  <i class="fas fa-home"></i>
                  <p>Withdraw Request</p>
                  
                </a>
               
              </li>
             
              
              
              
            </ul>
          </div>
        </div>
      
      <!-- End Sidebar -->