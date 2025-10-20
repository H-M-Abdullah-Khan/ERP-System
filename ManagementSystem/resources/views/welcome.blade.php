<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #4895ef;
            --primary-dark: #3a0ca3;
            --secondary: #6c757d;
            --success: #4cc9f0;
            --info: #3f37c9;
            --warning: #f72585;
            --danger: #e63946;
            --light: #f8f9fa;
            --dark: #212529;
            --sidebar-bg: #ffffff;
            --card-bg: #ffffff;
            --text-primary: #2d3748;
            --text-secondary: #718096;
            --border-color: #e2e8f0;
            --gradient-primary: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            --gradient-secondary: linear-gradient(135deg, #4cc9f0 0%, #3a0ca3 100%);
            --gradient-success: linear-gradient(135deg, #4ade80 0%, #22c55e 100%);
            --gradient-warning: linear-gradient(135deg, #f97316 0%, #eab308 100%);
            --gradient-danger: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            color: var(--text-primary);
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 10px;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 260px;
            background: var(--sidebar-bg);
            padding-top: 30px;
            transition: all 0.3s ease;
            z-index: 1020;
            box-shadow: var(--shadow);
            border-right: 1px solid var(--border-color);
        }

        .sidebar-header {
            padding: 0 25px 20px;
            border-bottom: 1px solid var(--border-color);
            margin-bottom: 20px;
        }

        .sidebar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary);
            display: flex;
            align-items: center;
        }

        .sidebar-brand i {
            margin-right: 10px;
            font-size: 1.8rem;
        }

        .sidebar-menu {
            padding: 0;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 14px 25px;
            color: var(--text-secondary);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
            margin: 5px 15px;
            border-radius: 12px;
        }

        .menu-item:hover,
        .menu-item.active {
            background: rgba(67, 97, 238, 0.05);
            color: var(--primary);
            border-left: 4px solid var(--primary);
        }

        .menu-item i {
            margin-right: 12px;
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
        }

        .menu-label {
            padding: 20px 25px 10px;
            color: var(--text-secondary);
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 30px;
            transition: all 0.3s ease;
            min-height: 100vh;
        }

        @media (max-width: 992px) {
            .sidebar {
                margin-left: -260px;
            }

            .main-content {
                margin-left: 0;
            }

            .sidebar.active {
                margin-left: 0;
            }

            .main-content.active {
                margin-left: 260px;
            }
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-title {
            font-weight: 700;
            font-size: 2rem;
            color: var(--text-primary);
            margin-bottom: 5px;
        }

        .page-subtitle {
            color: var(--text-secondary);
            font-size: 1rem;
        }

        .header-actions {
            display: flex;
            gap: 15px;
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: var(--shadow);
            margin-bottom: 25px;
            background: var(--card-bg);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .card-header {
            background: white;
            border-bottom: 1px solid var(--border-color);
            padding: 20px 25px;
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-body {
            padding: 25px;
        }

        /* Summary Cards */
        .summary-card {
            border-radius: 16px;
            padding: 25px;
            color: white;
            position: relative;
            overflow: hidden;
            height: 100%;
            transition: transform 0.3s ease;
            box-shadow: var(--shadow);
        }

        .summary-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .summary-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            z-index: 0;
        }

        .summary-card .icon {
            font-size: 2.8rem;
            margin-bottom: 15px;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        .summary-card .count {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 5px;
            position: relative;
            z-index: 1;
        }

        .summary-card .label {
            font-size: 1rem;
            opacity: 0.9;
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
        }

        .summary-card .btn {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            border-radius: 12px;
            padding: 8px 18px;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
        }

        .summary-card .btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .card-quotations {
            background: var(--gradient-primary);
        }

        .card-challans {
            background: var(--gradient-secondary);
        }

        .card-invoices {
            background: var(--gradient-success);
        }

        .card-sales {
            background: var(--gradient-warning);
        }

        /* Charts */
        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }

        .chart-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border-radius: 12px;
            color: var(--text-secondary);
            flex-direction: column;
            border: 1px dashed var(--border-color);
        }

        .chart-placeholder i {
            font-size: 3.5rem;
            margin-bottom: 15px;
            opacity: 0.7;
            color: var(--primary);
        }

        /* Tables */
        .table {
            color: var(--text-primary);
        }

        .table th {
            border-top: none;
            font-weight: 600;
            color: var(--text-secondary);
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 15px 12px;
            border-bottom: 1px solid var(--border-color);
        }

        .table td {
            vertical-align: middle;
            padding: 15px 12px;
            border-color: var(--border-color);
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background: rgba(67, 97, 238, 0.03);
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-pending {
            background: rgba(255, 159, 67, 0.1);
            color: #f97316;
        }

        .badge-approved {
            background: rgba(34, 197, 94, 0.1);
            color: #16a34a;
        }

        .badge-delivered {
            background: rgba(59, 130, 246, 0.1);
            color: #2563eb;
        }

        /* Buttons */
        .btn {
            border-radius: 12px;
            font-weight: 500;
            padding: 10px 20px;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-primary {
            background: var(--gradient-primary);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(67, 97, 238, 0.3);
        }

        .btn-outline-primary {
            border: 1px solid var(--primary);
            color: var(--primary);
            background: transparent;
        }

        .btn-outline-primary:hover {
            background: var(--primary);
            color: white;
        }

        /* Footer Stats */
        .footer-stats {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
        }

        /* Activity List */
        .activity-list {
            list-style: none;
            padding: 0;
        }

        .activity-item {
            display: flex;
            padding: 15px 0;
            border-bottom: 1px solid var(--border-color);
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            flex-shrink: 0;
        }

        .activity-icon.create {
            background: rgba(34, 197, 94, 0.1);
            color: #16a34a;
        }

        .activity-icon.update {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
        }

        .activity-icon.delete {
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
        }

        .activity-content {
            flex: 1;
        }

        .activity-title {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .activity-desc {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .activity-time {
            color: var(--text-secondary);
            font-size: 0.8rem;
        }

        /* Mobile Toggle */
        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--text-primary);
            font-size: 1.5rem;
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1030;
            background: white;
            width: 45px;
            height: 45px;
            border-radius: 12px;
            box-shadow: var(--shadow);
        }

        @media (max-width: 992px) {
            .mobile-toggle {
                display: flex;
                align-items: center;
                justify-content: center;
            }
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeIn 0.5s ease forwards;
        }

        .delay-1 {
            animation-delay: 0.1s;
        }

        .delay-2 {
            animation-delay: 0.2s;
        }

        .delay-3 {
            animation-delay: 0.3s;
        }

        .delay-4 {
            animation-delay: 0.4s;
        }

        /* Pulse Animation */
        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        /* Stats Icons */
        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-right: 15px;
        }

        .stats-icon-warning {
            background: rgba(249, 115, 22, 0.1);
            color: #f97316;
        }

        .stats-icon-success {
            background: rgba(34, 197, 94, 0.1);
            color: #16a34a;
        }

        /* User Profile in Sidebar */
        .user-profile-sidebar {
            padding: 20px;
            border-top: 1px solid var(--border-color);
            margin-top: auto;
            display: flex;
            align-items: center;
        }

        .user-avatar-sidebar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            margin-right: 10px;
        }

        .user-info-sidebar {
            flex: 1;
        }

        .user-name-sidebar {
            font-weight: 600;
            font-size: 0.9rem;
        }

        .user-role-sidebar {
            color: var(--text-secondary);
            font-size: 0.8rem;
        }
    </style>
</head>

<body>
    <!-- Mobile Toggle Button -->
    <button class="mobile-toggle" id="sidebarToggle">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-brand">
                <i class="fas fa-cube"></i> ERP System
            </div>
        </div>

        <div class="sidebar-menu">
            <div class="menu-label">Main</div>
            <a href="{{ route('home') }}" class="menu-item active">
                <i class="fas fa-home"></i>
                <span>Home</span>
            </a>

            <div class="menu-label">Business</div>
            <a href="{{ route('quotations') }}" class="menu-item">
                <i class="fas fa-file-alt"></i>
                <span>Quotations</span>
            </a>
            <a href="{{ route('delivery.challans') }}" class="menu-item">
                <i class="fas fa-truck"></i>
                <span>Delivery Challans</span>
            </a>
            <a href="{{ route('invoices') }}" class="menu-item">
                <i class="fas fa-file-invoice-dollar"></i>
                <span>Invoices</span>
            </a>

            <div class="menu-label">Reports</div>
            <a href="{{ route('reports') }}" class="menu-item">
                <i class="fas fa-chart-bar"></i>
                <span>Reports</span>
            </a>
        </div>

        <div class="user-profile-sidebar">
            <div class="user-avatar-sidebar">A</div>
            <div class="user-info-sidebar">
                <div class="user-name-sidebar">Admin User</div>
                <div class="user-role-sidebar">Administrator</div>
            </div>
            <a href="#" class="text-secondary"><i class="fas fa-sign-out-alt"></i></a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Dashboard Page -->
        <div class="page-header">
            <div>
                <h1 class="page-title">Business Dashboard</h1>
                <p class="page-subtitle">Welcome back, Admin! Here's what's happening with your business today.</p>
            </div>
            <div class="header-actions">
                <button class="btn btn-outline-primary">
                    <i class="fas fa-download me-2"></i> Export Report
                </button>
                <button class="btn btn-primary" id="notificationBtn">
                    <i class="fas fa-bell me-2"></i> Notifications
                </button>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="row">
            <div class="col-xl-3 col-md-6 fade-in">
                <div class="summary-card card-quotations">
                    <div class="icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="count">142</div>
                    <div class="label">Quotations</div>
                    <button class="btn">View All</button>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 fade-in delay-1">
                <div class="summary-card card-challans">
                    <div class="icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <div class="count">89</div>
                    <div class="label">Delivery Challans</div>
                    <button class="btn">View All</button>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 fade-in delay-2">
                <div class="summary-card card-invoices">
                    <div class="icon">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                    <div class="count">76</div>
                    <div class="label">Invoices</div>
                    <button class="btn">View All</button>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 fade-in delay-3">
                <div class="summary-card card-sales">
                    <div class="icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="count">$42,580</div>
                    <div class="label">Total Sales</div>
                    <button class="btn">View Report</button>
                </div>
            </div>
        </div>

        <!-- Charts and Recent Activity -->
        <div class="row mt-4">
            <div class="col-lg-8 fade-in">
                <div class="card">
                    <div class="card-header">
                        <span>Monthly Sales Chart</span>
                        <div>
                            <button class="btn btn-sm btn-outline-primary me-2">This Month</button>
                            <button class="btn btn-sm btn-outline-primary">Last Month</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <div class="chart-placeholder">
                                <i class="fas fa-chart-bar pulse"></i>
                                <p>Monthly Sales Chart (Chart.js)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 fade-in delay-1">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Recent Activity</span>
                        <a href="#" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <ul class="activity-list">
                            <li class="activity-item">
                                <div class="activity-icon create">
                                    <i class="fas fa-plus"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Invoice #INV-1025 Created</div>
                                    <div class="activity-desc">For Tech Solutions Inc</div>
                                    <div class="activity-time">Today, 10:15 AM</div>
                                </div>
                            </li>
                            <li class="activity-item">
                                <div class="activity-icon update">
                                    <i class="fas fa-edit"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Quotation #Q-0841 Updated</div>
                                    <div class="activity-desc">By Sales Manager</div>
                                    <div class="activity-time">Today, 09:45 AM</div>
                                </div>
                            </li>
                            <li class="activity-item">
                                <div class="activity-icon create">
                                    <i class="fas fa-truck"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Delivery #DC-2051 Created</div>
                                    <div class="activity-desc">For Tech Solutions Inc</div>
                                    <div class="activity-time">Yesterday, 04:30 PM</div>
                                </div>
                            </li>
                            <li class="activity-item">
                                <div class="activity-icon update">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Payment Received</div>
                                    <div class="activity-desc">From ABC Corporation</div>
                                    <div class="activity-time">Yesterday, 02:15 PM</div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Quotations and Invoices -->
        <div class="row mt-4">
            <div class="col-md-6 fade-in">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Recent Quotations</span>
                        <a href="#" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Quote No</th>
                                        <th>Customer</th>
                                        <th>Date</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Q-0842</td>
                                        <td>Global Enterprises</td>
                                        <td>12 May 2023</td>
                                        <td>$4,250</td>
                                    </tr>
                                    <tr>
                                        <td>Q-0841</td>
                                        <td>Tech Solutions Inc</td>
                                        <td>11 May 2023</td>
                                        <td>$3,780</td>
                                    </tr>
                                    <tr>
                                        <td>Q-0840</td>
                                        <td>Innovate Co</td>
                                        <td>10 May 2023</td>
                                        <td>$2,150</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 fade-in delay-1">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Recent Invoices</span>
                        <a href="#" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Invoice No</th>
                                        <th>Customer</th>
                                        <th>Date</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>INV-1025</td>
                                        <td>Tech Solutions Inc</td>
                                        <td>15 May 2023</td>
                                        <td>$3,780</td>
                                    </tr>
                                    <tr>
                                        <td>INV-1024</td>
                                        <td>ABC Corporation</td>
                                        <td>14 May 2023</td>
                                        <td>$5,200</td>
                                    </tr>
                                    <tr>
                                        <td>INV-1023</td>
                                        <td>Global Enterprises</td>
                                        <td>13 May 2023</td>
                                        <td>$4,250</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Stats -->
        <div class="footer-stats mt-4 fade-in delay-2">
            <div class="row">
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon stats-icon-warning">
                            <i class="fas fa-truck"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-5">Total Pending Deliveries</div>
                            <div class="text-muted">12 deliveries awaiting shipment</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon stats-icon-success">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-5">Total Revenue</div>
                            <div class="text-muted">$42,580 this month</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Sidebar toggle for mobile
            document.getElementById('sidebarToggle').addEventListener('click', function () {
                document.querySelector('.sidebar').classList.toggle('active');
                document.querySelector('.main-content').classList.toggle('active');
            });

            // SweetAlert notification button
            document.getElementById('notificationBtn').addEventListener('click', function () {
                Swal.fire({
                    title: 'System Notifications',
                    html: `
                        <div class="text-start">
                            <div class="d-flex align-items-center mb-3 p-3 rounded" style="background: rgba(34, 197, 94, 0.1); border-left: 4px solid #16a34a;">
                                <i class="fas fa-check-circle text-success me-3 fs-5"></i>
                                <div>
                                    <div class="fw-bold">Invoice #INV-1024 payment received</div>
                                    <div class="text-muted small">From ABC Corporation - $5,200</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center mb-3 p-3 rounded" style="background: rgba(67, 97, 238, 0.1); border-left: 4px solid #4361ee;">
                                <i class="fas fa-info-circle text-primary me-3 fs-5"></i>
                                <div>
                                    <div class="fw-bold">Quotation #Q-0842 approved by client</div>
                                    <div class="text-muted small">Global Enterprises - $4,250</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center p-3 rounded" style="background: rgba(249, 115, 22, 0.1); border-left: 4px solid #f97316;">
                                <i class="fas fa-exclamation-triangle text-warning me-3 fs-5"></i>
                                <div>
                                    <div class="fw-bold">3 pending deliveries need attention</div>
                                    <div class="text-muted small">Check delivery challans for updates</div>
                                </div>
                            </div>
                        </div>
                    `,
                    icon: 'info',
                    confirmButtonText: 'Mark as Read',
                    confirmButtonColor: '#4361ee',
                    width: '550px'
                });
            });

            // Add animation to cards on scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('fade-in');
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.card, .summary-card').forEach((el) => {
                observer.observe(el);
            });

            // Simulate real-time updates
            setInterval(() => {
                // Randomly update one of the summary cards
                const cards = document.querySelectorAll('.summary-card .count');
                const randomCard = cards[Math.floor(Math.random() * cards.length)];

                if (randomCard) {
                    const currentValue = parseInt(randomCard.textContent.replace('$', '').replace(',', ''));
                    const increment = Math.floor(Math.random() * 5) + 1;
                    const newValue = currentValue + increment;

                    // Animate the value change
                    randomCard.style.transform = 'scale(1.1)';
                    setTimeout(() => {
                        randomCard.textContent = randomCard.textContent.includes('$')
                            ? '$' + newValue.toLocaleString()
                            : newValue.toLocaleString();
                        randomCard.style.transform = 'scale(1)';
                    }, 150);
                }
            }, 5000);
        });
    </script>
</body>

</html>