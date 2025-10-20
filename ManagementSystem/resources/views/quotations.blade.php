<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotations - ERP System</title>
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

        /* Quotation Header */
        .quotation-header {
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

        /* Terms & Conditions */
        .terms-section {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
        }

        .terms-title {
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--text-primary);
        }

        .terms-list {
            list-style-type: none;
            padding-left: 0;
        }

        .terms-list li {
            margin-bottom: 10px;
            padding-left: 20px;
            position: relative;
        }

        .terms-list li:before {
            content: "•";
            color: var(--primary);
            position: absolute;
            left: 0;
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

        /* Total Row */
        .total-row {
            background: rgba(67, 97, 238, 0.05);
            font-weight: 600;
        }

        .grand-total {
            font-size: 1.2rem;
            color: var(--primary);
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
                <i class="fas fa-home"></i>
                <span>Home</span>
            </a>

            <div class="menu-label">Business</div>
            <a href="{{ route('quotations') }}" class="menu-item active">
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
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Page Header -->
        <div class="page-header">
            <div>
                <h1 class="page-title">Quotations Management</h1>
                <p class="page-subtitle">Create and manage quotations for your clients</p>
            </div>
            <div class="header-actions">
                <button class="btn btn-success" id="exportPdfBtn">
                    <i class="fas fa-file-pdf me-2"></i> Export PDF
                </button>
                <button class="btn btn-primary" id="newQuotationBtn">
                    <i class="fas fa-plus me-2"></i> New Quotation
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

        <!-- Quotation Form Card -->
        <div class="card fade-in">
            <div class="card-header">
                <span>Create New Quotation</span>
                <span class="status-badge badge-pending">Draft</span>
            </div>
            <div class="card-body">
                <form id="quotationForm" action="{{ route('quotations.create') }}" method="POST">
                    @csrf
                    
                    <!-- Quotation Header -->
                    <div class="quotation-header">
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
                                    <input type="text" class="client-address-input mt-1" id="customer_address" name="customer_address"
                                        value="" placeholder="Client Address" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label class="form-label">Quotation No.</label>
                                        <input type="text" class="form-control" id="quotation_no" name="quotation_no" 
                                            value="{{ $nextQuotationNo }}" readonly>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Date</label>
                                        <input type="date" class="form-control" id="date" name="date" 
                                            value="{{ date('Y-m-d') }}" required>
                                    </div>
                                </div>
                                
                                <!-- NEW FIELDS: P.R. Number, P.R. Date, Due Date -->
                                <div class="row mb-3">
                                    <div class="col-4">
                                        <label class="form-label">P.R. Number</label>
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
                            </div>
                        </div>
                    </div>

                    <!-- Items Table -->
                    <div class="table-responsive">
                        <table class="items-table">
                            <thead>
                                <tr>
                                    <th width="5%">S.NO</th>
                                    <th width="40%">PARTICULARS</th>
                                    <th width="10%">UNIT</th>
                                    <th width="10%">QTY</th>
                                    <th width="15%">PRICE</th>
                                    <th width="15%">TOTAL</th>
                                    <th width="5%">ACTION</th>
                                </tr>
                            </thead>
                            <tbody id="itemsTableBody">
                                <!-- Items will be dynamically added here -->
                            </tbody>
                            <tfoot>
                                <tr class="total-row">
                                    <td colspan="5" class="text-end fw-bold">Grand Total:</td>
                                    <td class="grand-total fw-bold" id="grandTotal">Rs. 0</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td colspan="7" class="text-center pt-4">
                                        <button type="button" class="btn btn-outline-primary" id="addItemBtn">
                                            <i class="fas fa-plus me-2"></i> Add New Item
                                        </button>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Terms & Conditions -->
                    <div class="terms-section">
                        <div class="terms-title">Other Terms & Conditions:</div>
                        <ul class="terms-list">
                            <li>Our offer is subject to any Force Majeure, beyond our control.</li>
                            <li>Quotation Valid for 1 Week.</li>
                            <li>Delivery at Karachi base.</li>
                            <li>Delivery within 15 working days.</li>
                            <li>Payment 30 Days.</li>
                        </ul>
                    </div>

                    <!-- Action Buttons -->
                    <div class="action-buttons">
                        <button type="button" class="btn btn-outline-primary" id="resetFormBtn">
                            <i class="fas fa-times me-2"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-primary" id="submitQuotationBtn">
                            <i class="fas fa-paper-plane me-2"></i> Submit Quotation
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Existing Quotations -->
        @if($quotations->count() > 0)
        <div class="card mt-4">
            <div class="card-header">
                <span>Existing Quotations</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Quotation No</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>P.R. Number</th>
                                <th>Due Date</th>
                                <th>Total Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($quotations as $quotation)
                            <tr>
                                <td>{{ $quotation->quotation_no }}</td>
                                <td>{{ $quotation->customer_name }}</td>
                                <td>{{ $quotation->date }}</td>
                                <td>{{ $quotation->pr_number ?? '-' }}</td>
                                <td>{{ $quotation->due_date ?? '-' }}</td>
                                <td>Rs. {{ number_format($quotation->grand_total, 2) }}</td>
                                <td>
                                    <span class="status-badge badge-{{ $quotation->status }}">
                                        {{ ucfirst($quotation->status) }}
                                    </span>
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
                <h5 class="mb-0">PDF Preview - Quotation</h5>
                <button class="close-preview" id="closePreview">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="pdf-preview-body" id="pdfPreviewBody">
                <!-- PDF content will be rendered here -->
            </div>
        </div>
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

            // Form submission handling
            document.getElementById('quotationForm').addEventListener('submit', function(e) {
                const items = getItemsData();
                if (items.length === 0) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Missing Items',
                        text: 'Please add at least one item to the quotation.',
                        icon: 'warning',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#4361ee'
                    });
                    return;
                }

                // Add hidden inputs for items
                items.forEach((item, index) => {
                    const itemsContainer = document.createElement('div');
                    itemsContainer.innerHTML = `
                        <input type="hidden" name="items[${index}][description]" value="${item.description}">
                        <input type="hidden" name="items[${index}][quantity]" value="${item.quantity}">
                        <input type="hidden" name="items[${index}][unit]" value="${item.unit}">
                        <input type="hidden" name="items[${index}][unit_price]" value="${item.unit_price}">
                    `;
                    this.appendChild(itemsContainer);
                });
            });
        });

        // Add item to table
        function addItemToTable(item = {}) {
            const tableBody = document.getElementById('itemsTableBody');
            itemCounter++;

            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${itemCounter}</td>
                <td>
                    <input type="text" class="form-control particulars-input" name="item_description" 
                        value="${item.description || ''}" placeholder="Item description" required>
                </td>
                <td>
                    <input type="text" class="form-control unit-input" name="item_unit" 
                        value="${item.unit || ''}" placeholder="Unit" required>
                </td>
                <td>
                    <input type="number" class="form-control qty-input" name="item_quantity" 
                        value="${item.quantity || ''}" placeholder="Qty" min="1" step="0.01" required>
                </td>
                <td>
                    <input type="number" class="form-control price-input" name="item_unit_price" 
                        value="${item.unit_price || ''}" placeholder="Price" min="0" step="0.01" required>
                </td>
                <td>
                    <input type="text" class="form-control total-input" value="0" readonly>
                </td>
                <td>
                    <button type="button" class="delete-btn" onclick="deleteItem(this)">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            `;

            tableBody.appendChild(row);

            // Add event listeners for real-time calculation
            const qtyInput = row.querySelector('.qty-input');
            const priceInput = row.querySelector('.price-input');
            const totalInput = row.querySelector('.total-input');

            const calculateTotal = () => {
                const qty = parseFloat(qtyInput.value) || 0;
                const price = parseFloat(priceInput.value) || 0;
                const total = qty * price;

                totalInput.value = total.toLocaleString();
                updateGrandTotal();
            };

            qtyInput.addEventListener('input', calculateTotal);
            priceInput.addEventListener('input', calculateTotal);

            // Calculate initial total if values exist
            if (item.quantity && item.unit_price) {
                calculateTotal();
            }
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
                    updateGrandTotal();
                }
            });
        }

        // Update serial numbers after deletion
        function updateSerialNumbers() {
            const tableBody = document.getElementById('itemsTableBody');
            const rows = tableBody.querySelectorAll('tr');
            itemCounter = 0;

            rows.forEach((row, index) => {
                itemCounter++;
                row.querySelector('td:first-child').textContent = itemCounter;
            });
        }

        // Update grand total
        function updateGrandTotal() {
            const tableBody = document.getElementById('itemsTableBody');
            const totalInputs = tableBody.querySelectorAll('.total-input');
            let grandTotal = 0;

            totalInputs.forEach(input => {
                const value = input.value.replace(/[^0-9.-]+/g, "");
                const numValue = parseFloat(value) || 0;
                grandTotal += numValue;
            });

            document.getElementById('grandTotal').textContent = `Rs. ${grandTotal.toLocaleString()}`;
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
                const unitPrice = row.querySelector('.price-input').value;

                if (description.trim() && quantity && unit.trim() && unitPrice) {
                    items.push({
                        description: description.trim(),
                        quantity: parseFloat(quantity),
                        unit: unit.trim(),
                        unit_price: parseFloat(unitPrice)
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
                    document.getElementById('pr_number').value = '';
                    document.getElementById('pr_date').value = '';
                    document.getElementById('due_date').value = '';
                    
                    const tableBody = document.getElementById('itemsTableBody');
                    tableBody.innerHTML = '';
                    
                    itemCounter = 0;
                    addNewItem();
                    updateGrandTotal();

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
            const quotationNo = document.getElementById('quotation_no').value;
            const date = document.getElementById('date').value;
            const prNumber = document.getElementById('pr_number').value;
            const prDate = document.getElementById('pr_date').value;
            const dueDate = document.getElementById('due_date').value;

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
                    text: 'Please add items to the quotation before exporting.',
                    icon: 'warning',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#4361ee'
                });
                return;
            }

            // Show loading
            Swal.fire({
                title: 'Generating PDF',
                text: 'Please wait while we generate your quotation PDF...',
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

            // Calculate grand total
            let grandTotal = 0;
            items.forEach(item => {
                grandTotal += item.quantity * item.unit_price;
            });

            // Generate PDF content
            const pdfContent = generatePDFContent({
                company: COMPANY_INFO,
                client: {
                    name: customerName,
                    address: customerAddress
                },
                quotation: {
                    no: quotationNo,
                    date: formatDate(date),
                    pr_number: prNumber,
                    pr_date: formatDate(prDate),
                    due_date: formatDate(dueDate)
                },
                items: items,
                grandTotal: `Rs. ${grandTotal.toLocaleString()}`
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
                    <div style="text-align: center; margin-bottom: 30px; border-bottom: 2px solid #4361ee; padding-bottom: 20px;">
                        <h1 style="color: #4361ee; margin: 0; font-size: 28px;">${data.company.name}</h1>
                        <p style="margin: 5px 0; color: #666; font-size: 14px;">${data.company.description}</p>
                        <p style="margin: 5px 0; color: #666; font-size: 14px;">${data.company.address}</p>
                        <p style="margin: 5px 0; color: #666; font-size: 14px;">☏: ${data.company.phone} ☎: ${data.company.email}</p>
                    </div>
                    
                    <!-- Client Information -->
                    <div style="display: flex; justify-content: space-between; margin-bottom: 30px;">
                        <div style="flex: 1;">
                            <h3 style="margin: 0 0 10px 0; font-size: 18px;">${data.client.name}</h3>
                            <p style="margin: 2px 0; color: #666;">${data.client.address}</p>
                        </div>
                        <div style="flex: 1; text-align: right;">
                            <table style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    <td style="padding: 5px; text-align: left;"><strong>QUOTATION</strong></td>
                                    <td style="padding: 5px;">Quotation No. ${data.quotation.no}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 5px;"></td>
                                    <td style="padding: 5px;">Date: ${data.quotation.date}</td>
                                </tr>
                                ${data.quotation.pr_number ? `
                                <tr>
                                    <td style="padding: 5px;"></td>
                                    <td style="padding: 5px;">P.R. No: ${data.quotation.pr_number}</td>
                                </tr>
                                ` : ''}
                                ${data.quotation.pr_date ? `
                                <tr>
                                    <td style="padding: 5px;"></td>
                                    <td style="padding: 5px;">P.R. Date: ${data.quotation.pr_date}</td>
                                </tr>
                                ` : ''}
                                ${data.quotation.due_date ? `
                                <tr>
                                    <td style="padding: 5px;"></td>
                                    <td style="padding: 5px;">Due Date: ${data.quotation.due_date}</td>
                                </tr>
                                ` : ''}
                            </table>
                        </div>
                    </div>
                    
                    <!-- Items Table -->
                    <table style="width: 100%; border-collapse: collapse; margin-bottom: 30px;">
                        <thead>
                            <tr style="background-color: #f8f9fa;">
                                <th style="padding: 12px; border: 1px solid #ddd; text-align: left;">S.NO</th>
                                <th style="padding: 12px; border: 1px solid #ddd; text-align: left;">PARTICULARS</th>
                                <th style="padding: 12px; border: 1px solid #ddd; text-align: left;">UNIT</th>
                                <th style="padding: 12px; border: 1px solid #ddd; text-align: left;">QTY</th>
                                <th style="padding: 12px; border: 1px solid #ddd; text-align: left;">PRICE</th>
                                <th style="padding: 12px; border: 1px solid #ddd; text-align: left;">TOTAL</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${data.items.map((item, index) => `
                                <tr>
                                    <td style="padding: 10px; border: 1px solid #ddd;">${index + 1}</td>
                                    <td style="padding: 10px; border: 1px solid #ddd;">${item.description}</td>
                                    <td style="padding: 10px; border: 1px solid #ddd;">${item.unit}</td>
                                    <td style="padding: 10px; border: 1px solid #ddd;">${item.quantity}</td>
                                    <td style="padding: 10px; border: 1px solid #ddd;">Rs. ${item.unit_price.toLocaleString()}</td>
                                    <td style="padding: 10px; border: 1px solid #ddd;">Rs. ${(item.quantity * item.unit_price).toLocaleString()}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                    
                    <!-- Grand Total -->
                    <div style="text-align: right; margin-bottom: 30px;">
                        <h3 style="margin: 0;">${data.grandTotal}</h3>
                    </div>
                    
                    <!-- Terms & Conditions -->
                    <div style="margin-top: 40px; border-top: 1px solid #ddd; padding-top: 20px;">
                        <h4 style="margin-bottom: 15px;">Other Terms & Conditions:</h4>
                        <ul style="padding-left: 20px; margin: 0;">
                            <li>Our offer is subject to any Force Majeure, beyond our control.</li>
                            <li>Quotation Valid for 1 Week.</li>
                            <li>Delivery at Karachi base.</li>
                            <li>Delivery within 15 working days.</li>
                            <li>Payment 30 Days.</li>
                        </ul>
                    </div>
                    
                    <!-- Footer -->
                    <div style="margin-top: 50px; text-align: right;">
                        <p>For <strong>GOODWILL TRADING CO</strong></p>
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
                const quotationNo = document.getElementById('quotation_no').value;
                doc.save(`Quotation_${quotationNo}_${customerName.replace(/\s+/g, '_')}.pdf`);

                Swal.fire({
                    title: 'PDF Exported!',
                    text: 'Your quotation has been exported as PDF successfully.',
                    icon: 'success',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#4361ee'
                });
            });
        }
    </script>
</body>

</html>