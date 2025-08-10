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
                  href="{{url('/')}}"
                >
                  <i class="fas fa-home"></i>
                  <p>Dashboard</p>
                 
                </a>
               
              </li>
              
              
              <li class="nav-item">
                <a data-bs-toggle="collapse" href="#userprofile">
                  <i class="fas fa-th-list"></i>
                  <p>Profile</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse" id="userprofile">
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
                <a data-bs-toggle="collapse" href="#sidebarLayouts">
                  <i class="fas fa-th-list"></i>
                  <p>My Genealogy</p>
                  <span class="caret"></span>
                </a>
                
                 <div class="collapse" id="sidebarLayouts">
                  <ul class="nav nav-collapse">
                    <li>
                      <a href="{{route('MyGenealogy.mydirect')}}">
                        <span class="sub-item">My Direct</span>
                      </a>
                    </li>
                    <li>
                      <a href="{{route('MyGenealogy.tree')}}">
                        <span class="sub-item">My Tree</span>
                      </a>
                    </li>
                    <li>
                      <a href="{{route('MyGenealogy.levelwiseDetail')}}">
                        <span class="sub-item">Level wise Detail</span>
                      </a>
                    </li>
                 <!--   <li>
                      <a href="sidebar-style-2.html">
                        <span class="sub-item">All Member List</span>
                      </a>
                    </li> 
                    <li>
                      <a href="sidebar-style-2.html">
                        <span class="sub-item">Fresh Business List</span>
                      </a>
                    </li>
                    <li>
                      <a href="sidebar-style-2.html">
                        <span class="sub-item">Rank Achievers List</span>
                      </a>
                    </li> -->
                    
                    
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

                      <a href="{{route('user.monthlytransection')}}">
                        <span class="sub-item">Transection History</span>
                      </a>
                    </li>
                  
                <!--  <li>
                      <a href="{{route('user.mbonustransection')}}">
                        <span class="sub-item">Monthly Bonus Transections</span>
                      </a>
                    </li>
                  
                    
                  <li>
                      <a href="{{route('user.refbonustransection')}}">
                        <span class="sub-item">Referral Amount Transections</span>
                      </a>
                    </li> -->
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
                      <a href="{{route('purchage.package')}}">
                        <span class="sub-item">Purchase Request</span>
                      </a>
                    </li>
                    <li>
                      <a href="{{route('purchage.history')}}">
                        <span class="sub-item">Purchase Request History</span>
                      </a>
                    </li>
                  </ul>
                </div>
              </li>
              <li class="nav-item">
                <a
                  href="{{route('user.kyc')}}"
                >
                  <i class="fas fa-user"></i>
                  <p>Kyc</p>
                 
                </a>
               
              </li>
               <li class="nav-item">
                <a
                  href="{{route('withdraw.form')}}"
                >
<i class="fas fa-money-bill"></i>
                  <p>Withdraw</p>
                 
                </a>
               
              </li>
             
             
              
              
              
            </ul>
          </div>
        </div>
      
      <!-- End Sidebar -->