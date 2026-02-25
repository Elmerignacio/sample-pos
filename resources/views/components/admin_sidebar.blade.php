<aside class="sidebar border-r shadow min-h-screen position-fixed h-100 transition-all duration-300" 
       style="width: 250px; z-index: 1000; background-color: #1e3a8a;"> 
    <div class="d-flex flex-column h-100">
        <!-- Sidebar Header with Logo -->
        <div class="sidebar-header p-4 bg-gradient-to-b from-blue-900 to-blue-800 text-white rounded-b-3xl shadow-lg text-center">
            <div class="logo-container mb-3">
                <img src="https://scontent.fmnl3-3.fna.fbcdn.net/v/t39.30808-6/280387389_111477951562025_4606381951101311531_n.png?_nc_cat=111&ccb=1-7&_nc_sid=1d70fc&_nc_eui2=AeFgl6-nf7GP32fkKmvrRIq7TXr7KSC_QP1NevspIL9A_bw3ijWTMBbNJ62ZtJOAo6kVRrrr_QRJRI4uL5Dh1VbC&_nc_ohc=C2Ye1Axlmc8Q7kNvwHW-ma2&_nc_oc=AdnANJLjm-cjQTf6OzRDVIQ-uM740puAnhPFPuIZCdJ6QjSUALEmdDbOIuZieFrNfIo&_nc_zt=23&_nc_ht=scontent.fmnl3-3.fna&_nc_gid=s_ofcCIUIGHKP9fc8mLU1g&oh=00_AfvFvQ0RsM26kkkDMZETerKOe6GgkWju62tdUPzRsRwdew&oe=699CD1CA" 
                     alt="Logo" 
                     class="rounded-circle border border-white border-3 shadow-sm transition-transform" 
                     style="width: 75px; height: 75px; object-fit: cover;">
            </div>
            <h5 class="fw-bold mb-0">Admin Panel</h5>
        </div>

        <!-- Navigation Menu -->
        <ul class="nav flex-column mt-4 px-2">
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center py-3 px-3 transition-all sidebar-link" href="dashboard">
                    <i class="bi bi-speedometer2 fs-5 me-3"></i>
                    <span>Dashboard</span>
                    <span class="active-indicator"></span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center py-3 px-3 transition-all sidebar-link" href="category">
                    <i class="bi bi-list-task fs-5 me-3"></i>
                    <span>Category</span>
                    <span class="active-indicator"></span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center py-3 px-3 transition-all sidebar-link" href="item">
                    <i class="bi bi-box-seam fs-5 me-3"></i>
                    <span>Items</span>
                    <span class="active-indicator"></span>
                </a>
            </li>
             <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center py-3 px-3 transition-all sidebar-link" href="supplier">
                    <i class="bi bi-people fs-5 me-3"></i>
                    <span>Supplier</span>
                    <span class="active-indicator"></span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center py-3 px-3 transition-all sidebar-link" href="employee">
                    <i class="bi bi-people fs-5 me-3"></i>
                    <span>Employees</span>
                    <span class="active-indicator"></span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center py-3 px-3 transition-all sidebar-link" href="transaction">
                    <i class="bi bi-currency-exchange fs-5 me-3"></i>
                    <span>Transaction</span>
                    <span class="active-indicator"></span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center py-3 px-3 transition-all sidebar-link" href="report">
                    <i class="bi bi-bar-chart fs-5 me-3"></i>
                    <span>Reports</span>
                    <span class="active-indicator"></span>
                </a>
            </li>
        </ul>
    </div>
</aside>

<style>
/* Sidebar basics */
.sidebar { display: flex; flex-direction: column; font-family: 'Montserrat', sans-serif; }

/* Logo hover effect */
.logo-container img:hover { transform: scale(1.05); transition: transform 0.3s ease; }

/* Nav link styling */
.sidebar-link { color: #e0e7ff; border-radius: 10px; position: relative; overflow: hidden; }
.sidebar-link:hover { background-color: rgba(255,255,255,0.1); transform: translateX(4px); }
.sidebar-link i { transition: all 0.3s ease; color: #c7d2fe; }
.sidebar-link:hover i { transform: scale(1.15); color: #fff; }

/* Active indicator (small right bar) */
.active-indicator { position: absolute; right: 0; top: 0; width: 4px; height: 100%; background: #60a5fa; border-radius: 0 10px 10px 0; opacity: 0; transition: opacity 0.3s; }
.sidebar-link.active .active-indicator { opacity: 1; }

/* Responsive */
@media (max-width: 991.98px) {
    .sidebar { width: 70px; align-items: center; }
    .sidebar .nav-link span { display: none; }
    .sidebar .nav-link { justify-content: center; padding: 0.5rem !important; }
    .sidebar .nav-link i { margin: 0 !important; }
}
@media (max-width: 767.98px) { .sidebar { transform: translateX(-100%); } .sidebar.show { transform: translateX(0); } }
</style>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">