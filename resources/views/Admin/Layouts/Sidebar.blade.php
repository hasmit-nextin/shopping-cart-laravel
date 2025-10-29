<aside class="sidebar bg-white shadow-sm">
    <!-- Sidebar Logo -->
    <div class="sidebar-header p-3">
        <h4 class="text-primary">Eshop</h4>
        <button class="btn btn-light d-md-none" id="sidebarToggle"><i class="fas fa-bars"></i></button>
    </div>

    <div class="scrollbar" style="overflow-y:auto; max-height: calc(100vh - 60px);">
        <ul class="nav flex-column p-2">

            <li class="menu-title text-secondary mb-2">Menu...</li>

            <!-- Dashboard -->
            <li class="nav-item mb-2">
                <a href="{{ url('/Admin/dashboard') }}" class="nav-link text-dark">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                    <span class="badge bg-primary float-end">New</span>
                </a>
            </li>

            <!-- Authentication Menu -->
            <li class="nav-item mb-2">
                <a class="nav-link text-dark d-flex justify-content-between align-items-center"
                    data-bs-toggle="collapse" href="#sidebarAuthentication" role="button" aria-expanded="false"
                    aria-controls="sidebarAuthentication">
                    <span><i class="fas fa-user-circle me-2"></i> Authentication</span>
                    <i class="fas fa-chevron-down"></i>
                </a>
                <div class="collapse" id="sidebarAuthentication">
                    <ul class="nav flex-column ms-3 mt-2">
                        <li class="nav-item"><a href="{{ url('/auth/signin') }}" class="nav-link text-dark">Sign In</a>
                        </li>
                        <li class="nav-item"><a href="{{ url('/auth/signup') }}" class="nav-link text-dark">Sign Up</a>
                        </li>
                        <li class="nav-item"><a href="{{ url('/auth/password') }}" class="nav-link text-dark">Reset
                                Password</a></li>
                        <li class="nav-item"><a href="{{ url('/auth/lock-screen') }}" class="nav-link text-dark">Lock
                                Screen</a></li>
                    </ul>
                </div>
            </li>

            <!-- Error Pages -->
            <li class="nav-item mb-2">
                <a class="nav-link text-dark d-flex justify-content-between align-items-center"
                    data-bs-toggle="collapse" href="#sidebarError" role="button" aria-expanded="false"
                    aria-controls="sidebarError">
                    <span><i class="fas fa-exclamation-triangle me-2"></i> Error Pages</span>
                    <i class="fas fa-chevron-down"></i>
                </a>
                <div class="collapse" id="sidebarError">
                    <ul class="nav flex-column ms-3 mt-2">
                        <li class="nav-item"><a href="{{ url('/pages/404') }}" class="nav-link text-dark">404</a></li>
                        <li class="nav-item"><a href="{{ url('/pages/404-alt') }}" class="nav-link text-dark">404
                                Alt</a></li>
                    </ul>
                </div>
            </li>

            <!-- UI Kit -->
            <li class="menu-title text-secondary mt-3 mb-2">UI Kit...</li>
            <li class="nav-item mb-2">
                <a class="nav-link text-dark d-flex justify-content-between align-items-center"
                    data-bs-toggle="collapse" href="#sidebarBaseUI" role="button" aria-expanded="false"
                    aria-controls="sidebarBaseUI">
                    <span><i class="fas fa-layer-group me-2"></i> Base UI</span>
                    <i class="fas fa-chevron-down"></i>
                </a>
                <div class="collapse" id="sidebarBaseUI">
                    <ul class="nav flex-column ms-3 mt-2">
                        <li class="nav-item"><a href="{{ url('/ui/accordion') }}"
                                class="nav-link text-dark">Accordion</a></li>
                        <li class="nav-item"><a href="{{ url('/ui/alerts') }}" class="nav-link text-dark">Alerts</a>
                        </li>
                        <li class="nav-item"><a href="{{ url('/ui/avatar') }}" class="nav-link text-dark">Avatar</a>
                        </li>
                        <li class="nav-item"><a href="{{ url('/ui/badge') }}" class="nav-link text-dark">Badge</a></li>
                        <li class="nav-item"><a href="{{ url('/ui/buttons') }}" class="nav-link text-dark">Buttons</a>
                        </li>
                        <li class="nav-item"><a href="{{ url('/ui/cards') }}" class="nav-link text-dark">Cards</a></li>
                        <!-- Add more UI links here -->
                    </ul>
                </div>
            </li>

            <!-- Other standalone links -->
            <li class="nav-item mb-2">
                <a href="{{ url('/Admin/Users') }}" class="nav-link text-dark">
                    <i class="fas fa-users me-2"></i> Users
                </a>
            </li>
            <!-- Categories -->
            <li class="nav-item mb-2">
                <a href="{{ url('/Admin/Categories') }}" class="nav-link text-dark">
                    <i class="fas fa-list-alt me-2"></i> Categories
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ url('/Admin/Subcategories') }}" class="nav-link text-dark">
                    <i class="fas fa-list-alt me-2"></i> SubCategories
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ url('/Admin/Products') }}" class="nav-link text-dark">
                    <i class="fas fa-list-alt me-2"></i> Product
                </a>
            </li>


            <li class="nav-item mb-2">
                <a href="#" class="nav-link text-dark">
                    <i class="fas fa-shopping-cart me-2"></i> Orders
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="#" class="nav-link text-dark">
                    <i class="fas fa-chart-line me-2"></i> Analytics
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="#" class="nav-link text-dark">
                    <i class="fas fa-cog me-2"></i> Settings
                </a>
            </li>
        </ul>
    </div>
</aside>
