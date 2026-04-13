<div id="sidebar" class="sidebar text-white p-2">

    <div class="accordion" id="sidebarMenu">

        <!-- Dashboard -->
        <div class="accordion-item bg-primary border-0">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed bg-primary text-white"
                        onclick="expandSidebarAndToggle('dashboardMenu')">
                        <span class="d-flex align-items-center justify-content-start">
                    <i class="bi bi-speedometer2 me-2"></i> <span class="menu-text"> Dashboard </span></span>
                </button>
            </h2>

            <div id="dashboardMenu" class="accordion-collapse collapse"
                 data-bs-parent="#sidebarMenu">
                <div class="accordion-body p-1">
                    <a href="#" class="d-block text-white" style="text-align: center;><span class="menu-text">Overview</span></a>
                    <a href="#" class="d-block text-white" style="text-align: center;><span class="menu-text">Payroll Summary</span></a>
                </div>
            </div>
        </div>

        <!-- Employees -->
        <div class="accordion-item bg-primary border-0">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed bg-primary text-white"
                        onclick="expandSidebarAndToggle('employeeMenu')">
                        <span class="d-flex align-items-center justify-content-start">
                    <i class="bi bi-people me-2"></i> <span class="menu-text"> Employees</span></span>
                </button>
            </h2>

            <div id="employeeMenu" class="accordion-collapse collapse"
                 data-bs-parent="#sidebarMenu">
                <div class="accordion-body p-1">
                    <a href="{{ url('/employees') }}" class="d-block text-white" style="text-align: center;><span class="menu-text">Employee List</span></a>
                    <a href="{{ url('/employees/create') }}" class="d-block text-white" style="text-align: center;><span class="menu-text">Add Employee</span></a>
                </div>
            </div>
        </div>

        <!-- Positions -->
        <div class="accordion-item bg-primary border-0">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed bg-primary text-white"
                        onclick="expandSidebarAndToggle('positionMenu')">
                        <span class="d-flex align-items-center justify-content-start">
                    <i class="bi bi-briefcase me-2"></i> <span class="menu-text"> Positions</span></span>
                </button>
            </h2>

            <div id="positionMenu" class="accordion-collapse collapse"
                 data-bs-parent="#sidebarMenu">
                <div class="accordion-body p-1">
                    <a href="#" class="d-block text-white" style="text-align: center;><span class="menu-text">Add Position</span></a>
                    <a href="#" class="d-block text-white" style="text-align: center;><span class="menu-text">Assign Position</span></a>
                </div>
            </div>
        </div>

    </div>

</div>