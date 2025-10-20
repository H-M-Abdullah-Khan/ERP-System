<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Challans - ERP System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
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

        .btn-danger {
            background: var(--gradient-danger);
        }

        .btn-success {
            background: var(--gradient-success);
        }

        /* Form Styles */
        .form-label {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        /* Delivery Challan Header */
        .dc-header {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: var(--shadow);
            margin-bottom: 25px;
            border: 1px solid var(--border-color);
        }

        .company-info {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border-color);
        }

        .company-name {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .company-details {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .client-info {
            margin-bottom: 20px;
        }

        .client-name {
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .client-address {
            color: var(--text-secondary);
            margin-bottom: 5px;
        }

        /* Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .items-table th {
            background: rgba(67, 97, 238, 0.05);
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: var(--text-primary);
            border-bottom: 1px solid var(--border-color);
        }

        .items-table td {
            padding: 15px;
            border-bottom: 1px solid var(--border-color);
        }

        .items-table tr:last-child td {
            border-bottom: none;
        }

        .items-table tr:hover {
            background: rgba(67, 97, 238, 0.02);
        }

        /* Delete Button */
        .delete-btn {
            background: transparent;
            border: none;
            color: var(--danger);
            cursor: pointer;
            transition: all 0.3s ease;
            padding: 5px;
            border-radius: 5px;
        }

        .delete-btn:hover {
            background: rgba(239, 68, 68, 0.1);
            transform: scale(1.1);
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

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 20px;
        }

        /* Status Badges */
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

        .badge-rejected {
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
        }

        .badge-delivered {
            background: rgba(76, 201, 240, 0.1);
            color: #0891b2;
        }

        .badge-invoiced {
            background: rgba(147, 51, 234, 0.1);
            color: #7c3aed;
        }

        /* Client Info Inputs */
        .client-input {
            border: none;
            background: transparent;
            font-weight: 600;
            font-size: 1.4rem;
            width: 100%;
            padding: 5px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .client-input:focus {
            background: rgba(67, 97, 238, 0.05);
            outline: none;
        }

        .client-address-input {
            border: none;
            background: transparent;
            color: var(--text-secondary);
            width: 100%;
            padding: 5px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .client-address-input:focus {
            background: rgba(67, 97, 238, 0.05);
            outline: none;
        }

        /* PDF Preview */
        .pdf-preview {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 1050;
            justify-content: center;
            align-items: center;
        }

        .pdf-preview-content {
            background: white;
            width: 90%;
            height: 90%;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .pdf-preview-header {
            padding: 15px 20px;
            background: var(--primary);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .pdf-preview-body {
            flex: 1;
            padding: 20px;
            overflow: auto;
        }

        .close-preview {
            background: transparent;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* Validation Styles */
        .validation-error {
            border-color: #e63946 !important;
            box-shadow: 0 0 0 3px rgba(230, 57, 70, 0.1) !important;
        }

        .error-message {
            color: #e63946;
            font-size: 0.875rem;
            margin-top: 5px;
            display: none;
        }

        /* Auto-save Indicator */
        .auto-save-indicator {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #4cc9f0;
            color: white;
            padding: 10px 15px;
            border-radius: 20px;
            font-size: 0.875rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            display: none;
        }

        /* Loading Overlay */
        .loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
            border-radius: 16px;
            display: none;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid rgba(67, 97, 238, 0.1);
            border-left: 4px solid #4361ee;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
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
            <a href="{{ route('home') }}" class="menu-item">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>

            <div class="menu-label">Business</div>
            <a href="{{ route('quotations') }}" class="menu-item">
                <i class="fas fa-file-alt"></i>
                <span>Quotations</span>
            </a>
            <a href="{{ route('delivery.challans') }}" class="menu-item active">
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
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Page Header -->
        <div class="page-header">
            <div>
                <h1 class="page-title">Delivery Challans</h1>
                <p class="page-subtitle">Manage and create delivery challans for your clients</p>
            </div>
            <div class="header-actions">
                <button class="btn btn-outline-primary">
                    <i class="fas fa-filter me-2"></i> Filter
                </button>
                <button class="btn btn-success" id="exportPdfBtn">
                    <i class="fas fa-file-pdf me-2"></i> Export PDF
                </button>
                <button class="btn btn-primary" id="newDCBtn">
                    <i class="fas fa-plus me-2"></i> New DC
                </button>
            </div>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Delivery Challan Form Card -->
        <div class="card fade-in">
            <div class="card-header">
                <span>Create New Delivery Challan</span>
                <span class="status-badge badge-pending">Draft</span>
            </div>
            <div class="card-body">
                <!-- Loading Overlay -->
                <div class="loading-overlay" id="pdfLoadingOverlay">
                    <div class="spinner"></div>
                </div>

                <form id="deliveryChallanForm" action="{{ route('delivery.challans.create') }}" method="POST">
                    @csrf
                    
                    <!-- Delivery Challan Header -->
                    <div class="dc-header">
                        <div class="company-info">
                            <div class="company-name">Goodwill Trading Company</div>
                            <div class="company-details">
                                General order supplier & contractor<br>
                                House No. S-2/579 Saudabad Malir Town, Karachi<br>
                                ☏: 0332-2341879 ☎: azeemwaqar770@gmail.com
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="client-info">
                                    <input type="text" class="client-input" id="customer_name" name="customer_name"
                                        value="" placeholder="Client Name" required>
                                    <textarea class="client-address-input mt-1" id="customer_address" name="customer_address"
                                        placeholder="Client Address" rows="3" required></textarea>
                                    <input type="text" class="client-address-input mt-1" id="clientNTN" name="client_ntn"
                                        placeholder="N.T.N. No.">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label class="form-label">Challan No.</label>
                                        <input type="text" class="form-control" id="challan_no" name="challan_no" 
                                            value="{{ $nextChallanNo }}" readonly>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Date</label>
                                        <input type="date" class="form-control" id="date" name="date" 
                                            value="{{ date('Y-m-d') }}" readonly>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label class="form-label">P.O. No.</label>
                                        <input type="text" class="form-control" id="po_number" name="po_number" 
                                            value="" placeholder="Enter PO Number" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">P.O. Date</label>
                                        <input type="date" class="form-control" id="po_date" name="po_date" 
                                            value="" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-4">
                                        <label class="form-label">P.R. No.</label>
                                        <input type="text" class="form-control" id="pr_number" name="pr_number" 
                                            value="" placeholder="Enter PR Number">
                                    </div>
                                    <div class="col-4">
                                        <label class="form-label">P.R. Date</label>
                                        <input type="date" class="form-control" id="pr_date" name="pr_date" 
                                            value="">
                                    </div>
                                    <div class="col-4">
                                        <label class="form-label">Due Date</label>
                                        <input type="date" class="form-control" id="due_date" name="due_date" 
                                            value="">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <label class="form-label">Delivery Status</label>
                                        <select class="form-select" id="status" name="status">
                                            <option value="pending">Pending</option>
                                            <option value="in-transit">In Transit</option>
                                            <option value="delivered">Delivered</option>
                                            <option value="cancelled">Cancelled</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Items Table -->
                    <div class="table-responsive">
                        <table class="items-table">
                            <thead>
                                <tr>
                                    <th width="5%">S.NO</th>
                                    <th width="55%">PARTICULARS</th>
                                    <th width="15%">QTY</th>
                                    <th width="15%">UNIT</th>
                                    <th width="10%">ACTION</th>
                                </tr>
                            </thead>
                            <tbody id="itemsTableBody">
                                <!-- Items will be dynamically added here -->
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="5" class="text-center pt-4">
                                        <button type="button" class="btn btn-outline-primary" id="addItemBtn">
                                            <i class="fas fa-plus me-2"></i> Add New Item
                                        </button>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Action Buttons -->
                    <div class="action-buttons">
                        <button type="button" class="btn btn-outline-primary" id="resetFormBtn">
                            <i class="fas fa-times me-2"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-primary" id="submitDCBtn">
                            <i class="fas fa-paper-plane me-2"></i> Submit DC
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Existing Delivery Challans -->
        @if($challans->count() > 0)
        <div class="card mt-4">
            <div class="card-header">
                <span>Existing Delivery Challans</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Challan No</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>PO Number</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($challans as $challan)
                            <tr>
                                <td>{{ $challan->challan_no }}</td>
                                <td>{{ $challan->customer_name }}</td>
                                <td>{{ $challan->date }}</td>
                                <td>{{ $challan->po_number }}</td>
                                <td>
                                    <span class="status-badge badge-{{ $challan->status }}">
                                        {{ ucfirst($challan->status) }}
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary view-dc" data-dc-id="{{ $challan->id }}">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    @if($challan->status == 'pending')
                                    <a href="{{ route('invoices') }}?dc_id={{ $challan->id }}" class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-file-invoice"></i>
                                    </a>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- PDF Preview Modal -->
    <div class="pdf-preview" id="pdfPreview">
        <div class="pdf-preview-content">
            <div class="pdf-preview-header">
                <h5 class="mb-0">PDF Preview - Delivery Challan</h5>
                <button class="close-preview" id="closePreview">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="pdf-preview-body" id="pdfPreviewBody">
                <!-- PDF content will be rendered here -->
            </div>
        </div>
    </div>

    <!-- Auto-save Indicator -->
    <div class="auto-save-indicator" id="autoSaveIndicator">
        <i class="fas fa-save me-2"></i> Auto-saving...
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Company information constant
        const COMPANY_INFO = {
            name: "Goodwill Trading Company",
            description: "General order supplier & contractor",
            address: "House No. S-2/579 Saudabad Malir Town, Karachi",
            phone: "0332-2341879",
            email: "azeemwaqar770@gmail.com"
        };

        let itemCounter = 0;

        document.addEventListener('DOMContentLoaded', function () {
            // Sidebar toggle for mobile
            document.getElementById('sidebarToggle').addEventListener('click', function () {
                document.querySelector('.sidebar').classList.toggle('active');
                document.querySelector('.main-content').classList.toggle('active');
            });

            // Initialize with one empty item
            addNewItem();

            // Add new item row
            document.getElementById('addItemBtn').addEventListener('click', function () {
                addNewItem();
            });

            // Reset form
            document.getElementById('resetFormBtn').addEventListener('click', function () {
                resetForm();
            });

            // Export PDF button
            document.getElementById('exportPdfBtn').addEventListener('click', function () {
                exportToPDF();
            });

            // Close PDF preview
            document.getElementById('closePreview').addEventListener('click', function () {
                document.getElementById('pdfPreview').style.display = 'none';
            });

            // New DC button
            document.getElementById('newDCBtn').addEventListener('click', function () {
                resetForm();
            });

            // Form submission handling - NO NEED FOR HIDDEN INPUTS
            // Laravel will automatically handle the items array from form inputs
        });

        // Add item to table - FIXED: Proper array indexing
        function addItemToTable(item = {}) {
            const tableBody = document.getElementById('itemsTableBody');
            const rowIndex = tableBody.querySelectorAll('tr').length;

            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${rowIndex + 1}</td>
                <td>
                    <input type="text" class="form-control particulars-input" name="items[${rowIndex}][description]" 
                        value="${item.description || ''}" placeholder="Item description" required>
                </td>
                <td>
                    <input type="number" class="form-control qty-input" name="items[${rowIndex}][quantity]" 
                        value="${item.quantity || ''}" placeholder="Qty" min="1" step="0.01" required>
                </td>
                <td>
                    <input type="text" class="form-control unit-input" name="items[${rowIndex}][unit]" 
                        value="${item.unit || ''}" placeholder="Unit" required>
                </td>
                <td>
                    <button type="button" class="delete-btn" onclick="deleteItem(this)">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            `;

            tableBody.appendChild(row);
        }

        // Add new empty item
        function addNewItem() {
            addItemToTable();
        }

        // Delete item from table
        function deleteItem(button) {
            Swal.fire({
                title: 'Delete Item?',
                text: 'Are you sure you want to delete this item?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#dc2626'
            }).then((result) => {
                if (result.isConfirmed) {
                    const row = button.closest('tr');
                    row.remove();
                    updateSerialNumbers();
                }
            });
        }

        // Update serial numbers after deletion
        function updateSerialNumbers() {
            const tableBody = document.getElementById('itemsTableBody');
            const rows = tableBody.querySelectorAll('tr');
            
            rows.forEach((row, index) => {
                row.querySelector('td:first-child').textContent = index + 1;
                
                // Update the input names to maintain proper array indexing
                const descriptionInput = row.querySelector('.particulars-input');
                const qtyInput = row.querySelector('.qty-input');
                const unitInput = row.querySelector('.unit-input');
                
                descriptionInput.name = `items[${index}][description]`;
                qtyInput.name = `items[${index}][quantity]`;
                unitInput.name = `items[${index}][unit]`;
            });
        }

        // Get items data from table
        function getItemsData() {
            const items = [];
            const tableBody = document.getElementById('itemsTableBody');
            const rows = tableBody.querySelectorAll('tr');

            rows.forEach(row => {
                const description = row.querySelector('.particulars-input').value;
                const quantity = row.querySelector('.qty-input').value;
                const unit = row.querySelector('.unit-input').value;

                if (description.trim() && quantity && unit.trim()) {
                    items.push({
                        description: description.trim(),
                        quantity: parseFloat(quantity),
                        unit: unit.trim()
                    });
                }
            });

            return items;
        }

        // Reset form
        function resetForm() {
            Swal.fire({
                title: 'Reset Form?',
                text: 'All current data will be lost.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Reset',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#4361ee'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('customer_name').value = '';
                    document.getElementById('customer_address').value = '';
                    document.getElementById('clientNTN').value = '';
                    document.getElementById('po_number').value = '';
                    document.getElementById('po_date').value = '';
                    document.getElementById('pr_number').value = '';
                    document.getElementById('pr_date').value = '';
                    document.getElementById('due_date').value = '';
                    document.getElementById('status').value = 'pending';
                    
                    const tableBody = document.getElementById('itemsTableBody');
                    tableBody.innerHTML = '';
                    
                    itemCounter = 0;
                    addNewItem();

                    Swal.fire({
                        title: 'Form Reset!',
                        text: 'Form has been reset successfully.',
                        icon: 'success',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#4361ee'
                    });
                }
            });
        }

        // Export to PDF function
        function exportToPDF() {
            const customerName = document.getElementById('customer_name').value;
            const customerAddress = document.getElementById('customer_address').value;
            const clientNTN = document.getElementById('clientNTN').value;
            const challanNo = document.getElementById('challan_no').value;
            const date = document.getElementById('date').value;
            const poNumber = document.getElementById('po_number').value;
            const poDate = document.getElementById('po_date').value;
            const prNumber = document.getElementById('pr_number').value;

            if (!customerName.trim()) {
                Swal.fire({
                    title: 'Missing Information',
                    text: 'Please enter client name before exporting to PDF.',
                    icon: 'warning',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#4361ee'
                });
                return;
            }

            const items = getItemsData();
            if (items.length === 0) {
                Swal.fire({
                    title: 'No Items',
                    text: 'Please add items to the delivery challan before exporting.',
                    icon: 'warning',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#4361ee'
                });
                return;
            }

            // Show loading
            Swal.fire({
                title: 'Generating PDF',
                text: 'Please wait while we generate your delivery challan PDF...',
                icon: 'info',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Format date
            const formatDate = (dateString) => {
                if (!dateString) return '';
                const date = new Date(dateString);
                return date.toLocaleDateString('en-GB');
            };

            // Generate PDF content
            const pdfContent = generatePDFContent({
                company: COMPANY_INFO,
                client: {
                    name: customerName,
                    address: customerAddress,
                    ntn: clientNTN
                },
                dc: {
                    no: challanNo,
                    date: formatDate(date),
                    poNo: poNumber,
                    poDate: formatDate(poDate),
                    prNo: prNumber
                },
                items: items
            });

            // Show PDF preview
            document.getElementById('pdfPreviewBody').innerHTML = pdfContent;
            document.getElementById('pdfPreview').style.display = 'flex';

            // Close loading
            Swal.close();

            // Generate actual PDF after a short delay
            setTimeout(() => {
                generateActualPDF();
            }, 1000);
        }

        // Generate PDF content HTML
        function generatePDFContent(data) {
            return `
                <div style="font-family: Arial, sans-serif; padding: 20px; max-width: 800px; margin: 0 auto;">
                    <!-- Company Header -->
                    <div style="text-align: center; margin-bottom: 30px;">
                        <h1 style="color: #4361ee; margin: 0; font-size: 28px;">${data.company.name}</h1>
                        <p style="margin: 5px 0; color: #666; font-size: 14px;">${data.company.description}</p>
                        <p style="margin: 5px 0; color: #666; font-size: 14px;">${data.company.address}</p>
                        <p style="margin: 5px 0; color: #666; font-size: 14px;">☏: ${data.company.phone} ☎: ${data.company.email}</p>
                    </div>
                    
                    <!-- Title -->
                    <div style="text-align: center; margin-bottom: 30px; border-top: 2px solid #4361ee; border-bottom: 2px solid #4361ee; padding: 10px 0;">
                        <h2 style="margin: 0; color: #4361ee;">DELIVERY CHALLAN</h2>
                    </div>
                    
                    <!-- Client and DC Information -->
                    <div style="display: flex; justify-content: space-between; margin-bottom: 30px;">
                        <div style="flex: 1;">
                            <table style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    <td style="padding: 5px; vertical-align: top; width: 30%;"><strong>Messrs</strong></td>
                                    <td style="padding: 5px; vertical-align: top;">
                                        <strong>${data.client.name}</strong><br>
                                        ${data.client.address}<br>
                                        ${data.client.ntn ? `N.T.N. No. ${data.client.ntn}` : ''}
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div style="flex: 1; text-align: right;">
                            <table style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    <td style="padding: 5px; text-align: right;">Challan No. ${data.dc.no}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 5px; text-align: right;">Date: ${data.dc.date}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 5px; text-align: right;">P.O. No. ${data.dc.poNo}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 5px; text-align: right;">P.O. Date: ${data.dc.poDate}</td>
                                </tr>
                                ${data.dc.prNo ? `
                                <tr>
                                    <td style="padding: 5px; text-align: right;">P.R. No. ${data.dc.prNo}</td>
                                </tr>
                                ` : ''}
                            </table>
                        </div>
                    </div>
                    
                    <!-- Items Table -->
                    <table style="width: 100%; border-collapse: collapse; margin-bottom: 30px; border: 1px solid #ddd;">
                        <thead>
                            <tr style="background-color: #f8f9fa;">
                                <th style="padding: 12px; border: 1px solid #ddd; text-align: left;">S.No</th>
                                <th style="padding: 12px; border: 1px solid #ddd; text-align: left;">Particular</th>
                                <th style="padding: 12px; border: 1px solid #ddd; text-align: left;">Qty</th>
                                <th style="padding: 12px; border: 1px solid #ddd; text-align: left;">Unit</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${data.items.map((item, index) => `
                                <tr>
                                    <td style="padding: 10px; border: 1px solid #ddd;">${index + 1}</td>
                                    <td style="padding: 10px; border: 1px solid #ddd;">${item.description}</td>
                                    <td style="padding: 10px; border: 1px solid #ddd;">${item.quantity}</td>
                                    <td style="padding: 10px; border: 1px solid #ddd;">${item.unit}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                    
                    <!-- Footer -->
                    <div style="margin-top: 50px; text-align: right;">
                        <p>FOR <strong>GOODWILL TRADING COMPANY</strong></p>
                    </div>
                </div>
            `;
        }

        // Generate actual PDF using jsPDF
        function generateActualPDF() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF('p', 'mm', 'a4');

            // Get the PDF content element
            const element = document.getElementById('pdfPreviewBody');

            // Use html2canvas to capture the content
            html2canvas(element, {
                scale: 2,
                useCORS: true,
                logging: false
            }).then(canvas => {
                const imgData = canvas.toDataURL('image/png');
                const imgWidth = 210; // A4 width in mm
                const pageHeight = 295; // A4 height in mm
                const imgHeight = canvas.height * imgWidth / canvas.width;
                let heightLeft = imgHeight;
                let position = 0;

                doc.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
                heightLeft -= pageHeight;

                // Add new pages if content is too long
                while (heightLeft >= 0) {
                    position = heightLeft - imgHeight;
                    doc.addPage();
                    doc.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
                    heightLeft -= pageHeight;
                }

                // Save the PDF
                const customerName = document.getElementById('customer_name').value;
                const challanNo = document.getElementById('challan_no').value;
                doc.save(`Delivery_Challan_${challanNo}_${customerName.replace(/\s+/g, '_')}.pdf`);

                Swal.fire({
                    title: 'PDF Exported!',
                    text: 'Your delivery challan has been exported as PDF successfully.',
                    icon: 'success',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#4361ee'
                });
            });
        }
    </script>
</body>

</html>