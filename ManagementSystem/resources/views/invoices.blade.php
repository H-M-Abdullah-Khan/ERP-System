<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoices - ERP System</title>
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

        /* Invoice Header */
        .invoice-header {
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

        .badge-paid {
            background: rgba(76, 201, 240, 0.1);
            color: #0891b2;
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

        /* Amount in Words */
        .amount-words {
            background: rgba(67, 97, 238, 0.05);
            padding: 15px;
            border-radius: 10px;
            margin: 20px 0;
            font-style: italic;
            border-left: 4px solid var(--primary);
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

        /* Select DC Modal */
        .dc-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1060;
            justify-content: center;
            align-items: center;
        }

        .dc-modal-content {
            background: white;
            width: 80%;
            max-width: 800px;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-xl);
        }

        .dc-modal-header {
            padding: 20px;
            background: var(--primary);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .dc-modal-body {
            padding: 20px;
            max-height: 60vh;
            overflow-y: auto;
        }

        .dc-list-item {
            padding: 15px;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .dc-list-item:hover {
            background: rgba(67, 97, 238, 0.05);
            border-color: var(--primary);
        }

        .dc-list-item.selected {
            background: rgba(67, 97, 238, 0.1);
            border-color: var(--primary);
        }

        .dc-number {
            font-weight: 600;
            color: var(--primary);
        }

        .dc-client {
            font-weight: 500;
        }

        .dc-date {
            color: var(--text-secondary);
            font-size: 0.875rem;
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
            <a href="{{ route('quotations') }}" class="menu-item">
                <i class="fas fa-file-alt"></i>
                <span>Quotations</span>
            </a>
            <a href="{{ route('delivery.challans') }}" class="menu-item">
                <i class="fas fa-truck"></i>
                <span>Delivery Challans</span>
            </a>
            <a href="{{ route('invoices') }}" class="menu-item active">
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
                <h1 class="page-title">Invoice Management</h1>
                <p class="page-subtitle">Create and manage invoices for your clients</p>
            </div>
            <div class="header-actions">
                <button class="btn btn-outline-primary">
                    <i class="fas fa-filter me-2"></i> Filter
                </button>
                <button class="btn btn-success" id="exportPdfBtn">
                    <i class="fas fa-file-pdf me-2"></i> Export PDF
                </button>
                <button class="btn btn-primary" id="newInvoiceBtn">
                    <i class="fas fa-plus me-2"></i> New Invoice
                </button>
            </div>
        </div>

        <!-- Invoice Form Card -->
        <div class="card fade-in">
            <div class="card-header">
                <span>Create New Invoice</span>
                <span class="status-badge badge-pending">Draft</span>
            </div>
            <div class="card-body">
                <!-- Loading Overlay -->
                <div class="loading-overlay" id="pdfLoadingOverlay">
                    <div class="spinner"></div>
                </div>

                <!-- Select DC Button -->
                <div class="row mb-4">
                    <div class="col-12">
                        <button class="btn btn-outline-primary" id="selectDCBtn">
                            <i class="fas fa-truck-loading me-2"></i> Select Delivery Challan
                        </button>
                    </div>
                </div>

                <!-- Invoice Header -->
                <div class="invoice-header">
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
                                <input type="text" class="client-input" id="clientName"
                                    value="" placeholder="Client Name">
                                <input type="text" class="client-address-input mt-1" id="clientAddress1"
                                    value="" placeholder="Address Line 1">
                                <input type="text" class="client-address-input mt-1" id="clientAddress2"
                                    value="" placeholder="Address Line 2">
                                <input type="text" class="client-address-input mt-1" id="clientNTN"
                                    value="" placeholder="N.T.N. No.">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label class="form-label">Invoice No.</label>
                                    <input type="text" class="form-control" id="invoiceNo" value="{{ $nextInvoiceNo }}" readonly>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Date</label>
                                    <input type="date" class="form-control" id="invoiceDate" value="{{ date('Y-m-d') }}" readonly>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label class="form-label">P.O. No.</label>
                                    <input type="text" class="form-control" id="poNo" value="" readonly>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">P.O. Date</label>
                                    <input type="date" class="form-control" id="poDate" value="" readonly>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <label class="form-label">P.R. No.</label>
                                    <input type="text" class="form-control" id="prNo" value="" readonly>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Payment Status</label>
                                    <select class="form-select" id="paymentStatus">
                                        <option value="pending">Pending</option>
                                        <option value="partial">Partial</option>
                                        <option value="paid">Paid</option>
                                        <option value="overdue">Overdue</option>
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
                                <th width="35%">PARTICULARS</th>
                                <th width="10%">QTY</th>
                                <th width="10%">UNIT</th>
                                <th width="15%">UNIT PRICE</th>
                                <th width="15%">TOTAL</th>
                                <th width="10%">ACTION</th>
                            </tr>
                        </thead>
                        <tbody id="itemsTableBody">
                            <!-- Items will be dynamically added here -->
                        </tbody>
                        <tfoot>
                            <tr class="total-row">
                                <td colspan="5" class="text-end fw-bold">Total:</td>
                                <td class="grand-total fw-bold" id="grandTotal">Rs. 0</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Amount in Words -->
                <div class="amount-words" id="amountWords">
                    Amount: Zero rupees only
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <button class="btn btn-outline-primary" id="saveDraftBtn">
                        <i class="fas fa-save me-2"></i> Save Draft
                    </button>
                    <button class="btn btn-primary" id="submitInvoiceBtn">
                        <i class="fas fa-paper-plane me-2"></i> Submit Invoice
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Select DC Modal -->
    <div class="dc-modal" id="dcModal">
        <div class="dc-modal-content">
            <div class="dc-modal-header">
                <h5 class="mb-0">Select Delivery Challan</h5>
                <button class="close-preview" id="closeDcModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="dc-modal-body">
                <div id="dcList">
                    @if($deliveryChallans->count() > 0)
                        @foreach($deliveryChallans as $challan)
                            <div class="dc-list-item" data-id="{{ $challan->id }}">
                                <div class="dc-number">DC No. {{ $challan->challan_no }}</div>
                                <div class="dc-client">{{ $challan->customer_name }}</div>
                                <div class="dc-date">Date: {{ \Carbon\Carbon::parse($challan->date)->format('d/m/Y') }} | P.O. No. {{ $challan->po_number }}</div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-4">
                            <p>No pending delivery challans available.</p>
                            <a href="{{ route('delivery.challans') }}" class="btn btn-primary">Create Delivery Challan</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- PDF Preview Modal -->
    <div class="pdf-preview" id="pdfPreview">
        <div class="pdf-preview-content">
            <div class="pdf-preview-header">
                <h5 class="mb-0">PDF Preview - Invoice</h5>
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

        // Auto-save functionality
        let autoSaveTimeout;

        document.addEventListener('DOMContentLoaded', function () {
            // Sidebar toggle for mobile
            document.getElementById('sidebarToggle').addEventListener('click', function () {
                document.querySelector('.sidebar').classList.toggle('active');
                document.querySelector('.main-content').classList.toggle('active');
            });

            // Initialize with empty items
            initializeItems();

            // Select DC button
            document.getElementById('selectDCBtn').addEventListener('click', function () {
                openDCModal();
            });

            // Close DC modal
            document.getElementById('closeDcModal').addEventListener('click', function () {
                document.getElementById('dcModal').style.display = 'none';
            });

            // Submit invoice button
            document.getElementById('submitInvoiceBtn').addEventListener('click', function () {
                submitInvoice();
            });

            // New invoice button
            document.getElementById('newInvoiceBtn').addEventListener('click', function () {
                createNewInvoice();
            });

            // Export PDF button
            document.getElementById('exportPdfBtn').addEventListener('click', function () {
                exportToPDF();
            });

            // Save Draft button
            document.getElementById('saveDraftBtn').addEventListener('click', function () {
                saveDraft();
            });

            // Close PDF preview
            document.getElementById('closePreview').addEventListener('click', function () {
                document.getElementById('pdfPreview').style.display = 'none';
            });

            // Initialize company info
            document.querySelector('.company-name').textContent = COMPANY_INFO.name;
            document.querySelector('.company-details').innerHTML = `
                ${COMPANY_INFO.description}<br>
                ${COMPANY_INFO.address}<br>
                ☏: ${COMPANY_INFO.phone} ☎: ${COMPANY_INFO.email}
            `;

            // Setup auto-save
            setupAutoSave();

            // Load draft if exists
            loadDraft();

            // Setup DC selection
            setupDCSelection();
        });

        // Initialize items table
        function initializeItems() {
            const tableBody = document.getElementById('itemsTableBody');
            tableBody.innerHTML = '';

            // Add empty row if no items
            if (tableBody.querySelectorAll('tr').length === 0) {
                addNewItem();
            }

            updateGrandTotal();
        }

        // Add item to table
        function addItemToTable(item, index = null) {
            const tableBody = document.getElementById('itemsTableBody');
            const rowNumber = index !== null ? index + 1 : tableBody.querySelectorAll('tr').length + 1;

            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${rowNumber}</td>
                <td>
                    <input type="text" class="form-control particulars-input" value="${item.particulars || ''}" placeholder="Item description">
                </td>
                <td>
                    <input type="number" class="form-control qty-input" value="${item.quantity || 0}" placeholder="Qty" min="0" step="0.01">
                </td>
                <td>
                    <input type="text" class="form-control unit-input" value="${item.unit || ''}" placeholder="Unit">
                </td>
                <td>
                    <input type="number" class="form-control price-input" value="${item.unit_price || 0}" placeholder="Unit Price" min="0" step="0.01">
                </td>
                <td>
                    <input type="text" class="form-control total-input" value="${item.total ? item.total.toLocaleString() : '0'}" readonly>
                </td>
                <td>
                    <button class="delete-btn" onclick="deleteItem(this)">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            `;

            if (index !== null) {
                // Insert at specific position
                const existingRows = tableBody.querySelectorAll('tr');
                if (index < existingRows.length) {
                    tableBody.insertBefore(row, existingRows[index]);
                } else {
                    tableBody.appendChild(row);
                }
            } else {
                tableBody.appendChild(row);
            }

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
                triggerAutoSave();
            };

            qtyInput.addEventListener('input', calculateTotal);
            priceInput.addEventListener('input', calculateTotal);
            
            // Calculate initial total
            calculateTotal();
        }

        // Add new empty item
        function addNewItem() {
            const newItem = {
                particulars: "",
                quantity: 0,
                unit: "",
                unit_price: 0,
                total: 0
            };

            addItemToTable(newItem);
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

                    // Update serial numbers
                    updateSerialNumbers();
                    updateGrandTotal();
                    triggerAutoSave();

                    Swal.fire({
                        title: 'Deleted!',
                        text: 'Item has been deleted successfully.',
                        icon: 'success',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#4361ee'
                    });
                }
            });
        }

        // Update serial numbers after deletion
        function updateSerialNumbers() {
            const tableBody = document.getElementById('itemsTableBody');
            const rows = tableBody.querySelectorAll('tr');

            rows.forEach((row, index) => {
                row.querySelector('td:first-child').textContent = index + 1;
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

            // Update amount in words
            updateAmountInWords(grandTotal);
        }

        // Update amount in words
        function updateAmountInWords(amount) {
            const amountWords = convertNumberToWords(amount);
            document.getElementById('amountWords').textContent = `Amount: ${amountWords}`;
        }

        // Convert number to words (simplified version)
        function convertNumberToWords(num) {
            if (num === 0) return 'Zero rupees only';

            const ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine'];
            const teens = ['Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
            const tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

            let words = '';

            if (num >= 1000) {
                words += convertNumberToWords(Math.floor(num / 1000)) + ' Thousand ';
                num %= 1000;
            }

            if (num >= 100) {
                words += ones[Math.floor(num / 100)] + ' Hundred ';
                num %= 100;
            }

            if (num >= 20) {
                words += tens[Math.floor(num / 10)] + ' ';
                num %= 10;
            } else if (num >= 10) {
                words += teens[num - 10] + ' ';
                num = 0;
            }

            if (num > 0) {
                words += ones[num] + ' ';
            }

            return words.trim() + ' rupees only';
        }

        // Open DC selection modal
        function openDCModal() {
            document.getElementById('dcModal').style.display = 'flex';
        }

        // Setup DC selection
        function setupDCSelection() {
            const dcItems = document.querySelectorAll('.dc-list-item');
            
            dcItems.forEach(item => {
                item.addEventListener('click', function () {
                    const challanId = this.getAttribute('data-id');
                    
                    // Remove selected class from all items
                    document.querySelectorAll('.dc-list-item').forEach(item => {
                        item.classList.remove('selected');
                    });

                    // Add selected class to clicked item
                    this.classList.add('selected');

                    // Load DC data
                    loadDCData(challanId);
                });
            });
        }

// Load DC data into invoice form
function loadDCData(challanId) {
    // Show loading
    document.getElementById('pdfLoadingOverlay').style.display = 'flex';

    // Fetch DC data via AJAX
    fetch(`/api/challan/${challanId}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (!data.success) {
                throw new Error(data.message || 'Failed to load data');
            }

            // Update client information
            document.getElementById('clientName').value = data.challan.customer_name;
            document.getElementById('clientAddress1').value = data.challan.customer_address;
            document.getElementById('clientAddress2').value = '';
            document.getElementById('clientNTN').value = '';

            // Update PO information
            document.getElementById('poNo').value = data.challan.po_number;
            document.getElementById('poDate').value = data.challan.po_date;
            document.getElementById('prNo').value = data.challan.pr_number || '';

            // Store the delivery challan ID for submission
            document.getElementById('selectDCBtn').setAttribute('data-challan-id', challanId);

            // Update items
            const tableBody = document.getElementById('itemsTableBody');
            tableBody.innerHTML = '';

            if (data.items && data.items.length > 0) {
                data.items.forEach((item, index) => {
                    addItemToTable({
                        particulars: item.description,
                        quantity: item.quantity,
                        unit: item.unit,
                        unit_price: 0,
                        total: 0
                    }, index);
                });
            } else {
                addNewItem();
            }

            updateGrandTotal();

            // Close modal
            document.getElementById('dcModal').style.display = 'none';

            // Hide loading
            document.getElementById('pdfLoadingOverlay').style.display = 'none';

            // Show success message
            Swal.fire({
                title: 'DC Loaded!',
                text: `Delivery Challan ${data.challan.challan_no} data has been loaded successfully.`,
                icon: 'success',
                confirmButtonText: 'OK',
                confirmButtonColor: '#4361ee'
            });

            triggerAutoSave();
        })
        .catch(error => {
            console.error('Error loading DC data:', error);
            document.getElementById('pdfLoadingOverlay').style.display = 'none';
            
            Swal.fire({
                title: 'Error!',
                text: 'Failed to load delivery challan data: ' + error.message,
                icon: 'error',
                confirmButtonText: 'OK',
                confirmButtonColor: '#dc2626'
            });
        });
}

// Submit invoice
function submitInvoice() {
    // Get client information
    const clientName = document.getElementById('clientName').value;

    if (!clientName.trim()) {
        Swal.fire({
            title: 'Missing Information',
            text: 'Please enter client name before submitting.',
            icon: 'warning',
            confirmButtonText: 'OK',
            confirmButtonColor: '#4361ee'
        });
        return;
    }

    // Get delivery challan ID
    const deliveryChallanId = document.getElementById('selectDCBtn').getAttribute('data-challan-id');
    
    if (!deliveryChallanId) {
        Swal.fire({
            title: 'Missing Delivery Challan',
            text: 'Please select a delivery challan first.',
            icon: 'warning',
            confirmButtonText: 'OK',
            confirmButtonColor: '#4361ee'
        });
        return;
    }

    // Get items data
    const items = getItemsData();
    
    if (items.length === 0) {
        Swal.fire({
            title: 'Missing Items',
            text: 'Please add at least one item to the invoice.',
            icon: 'warning',
            confirmButtonText: 'OK',
            confirmButtonColor: '#4361ee'
        });
        return;
    }

    // Check if all items have unit prices
    const itemsWithoutPrices = items.filter(item => !item.unit_price || item.unit_price <= 0);
    if (itemsWithoutPrices.length > 0) {
        Swal.fire({
            title: 'Missing Prices',
            text: 'Please enter unit prices for all items.',
            icon: 'warning',
            confirmButtonText: 'OK',
            confirmButtonColor: '#4361ee'
        });
        return;
    }

    Swal.fire({
        title: 'Submit Invoice?',
        html: `Submit invoice for <strong>${clientName}</strong>?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Submit',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#4361ee'
    }).then((result) => {
        if (result.isConfirmed) {
            // Get form data
            const formData = {
                delivery_challan_id: deliveryChallanId,
                items: items,
                payment_status: document.getElementById('paymentStatus').value
            };

            // Submit via AJAX
            fetch('{{ route("invoices.create") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Clear draft after successful submission
                    localStorage.removeItem('invoiceDraft');

                    Swal.fire({
                        title: 'Success!',
                        text: data.message || 'Invoice has been submitted successfully.',
                        icon: 'success',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#4361ee'
                    }).then(() => {
                        // Reload page to get new invoice number
                        window.location.reload();
                    });
                } else {
                    throw new Error(data.message || 'Failed to submit invoice');
                }
            })
            .catch(error => {
                console.error('Error submitting invoice:', error);
                Swal.fire({
                    title: 'Error!',
                    text: error.message || 'Failed to submit invoice. Please try again.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#dc2626'
                });
            });
        }
    });
}

        // Create new invoice
        function createNewInvoice() {
            Swal.fire({
                title: 'Create New Invoice',
                text: 'Start a new invoice from scratch? All current data will be lost.',
                icon: 'info',
                showCancelButton: true,
                confirmButtonText: 'Yes, Create New',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#4361ee'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Clear all items
                    const tableBody = document.getElementById('itemsTableBody');
                    tableBody.innerHTML = '';

                    // Reset client information
                    document.getElementById('clientName').value = '';
                    document.getElementById('clientAddress1').value = '';
                    document.getElementById('clientAddress2').value = '';
                    document.getElementById('clientNTN').value = '';

                    // Reset form fields
                    document.getElementById('poNo').value = '';
                    document.getElementById('poDate').value = '';
                    document.getElementById('prNo').value = '';
                    document.getElementById('paymentStatus').value = 'pending';

                    // Add empty item
                    addNewItem();

                    // Clear draft
                    localStorage.removeItem('invoiceDraft');

                    Swal.fire({
                        title: 'New Invoice Created!',
                        text: 'You can now fill in the details for the new invoice.',
                        icon: 'success',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#4361ee'
                    });
                }
            });
        }

        // Setup auto-save functionality
        function setupAutoSave() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                input.addEventListener('input', triggerAutoSave);
            });
        }

        // Trigger auto-save with debounce
        function triggerAutoSave() {
            clearTimeout(autoSaveTimeout);
            autoSaveTimeout = setTimeout(saveDraft, 1500);

            // Show auto-save indicator
            const indicator = document.getElementById('autoSaveIndicator');
            indicator.style.display = 'block';

            setTimeout(() => {
                indicator.style.display = 'none';
            }, 3000);
        }

        // Save draft to localStorage
        function saveDraft() {
            // Collect all form data
            const formData = {
                clientName: document.getElementById('clientName').value,
                clientAddress1: document.getElementById('clientAddress1').value,
                clientAddress2: document.getElementById('clientAddress2').value,
                clientNTN: document.getElementById('clientNTN').value,
                invoiceNo: document.getElementById('invoiceNo').value,
                invoiceDate: document.getElementById('invoiceDate').value,
                poNo: document.getElementById('poNo').value,
                poDate: document.getElementById('poDate').value,
                prNo: document.getElementById('prNo').value,
                paymentStatus: document.getElementById('paymentStatus').value,
                items: getItemsData()
            };

            // Save to localStorage
            localStorage.setItem('invoiceDraft', JSON.stringify(formData));
            console.log('Draft auto-saved');
        }

        // Load draft from localStorage
        function loadDraft() {
            const draft = localStorage.getItem('invoiceDraft');
            if (draft) {
                Swal.fire({
                    title: 'Load Draft?',
                    text: 'We found an unsaved invoice draft. Would you like to load it?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Load Draft',
                    cancelButtonText: 'Start Fresh',
                    confirmButtonColor: '#4361ee'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const formData = JSON.parse(draft);

                        // Populate form fields
                        document.getElementById('clientName').value = formData.clientName || '';
                        document.getElementById('clientAddress1').value = formData.clientAddress1 || '';
                        document.getElementById('clientAddress2').value = formData.clientAddress2 || '';
                        document.getElementById('clientNTN').value = formData.clientNTN || '';
                        document.getElementById('invoiceNo').value = formData.invoiceNo || '';
                        document.getElementById('invoiceDate').value = formData.invoiceDate || '';
                        document.getElementById('poNo').value = formData.poNo || '';
                        document.getElementById('poDate').value = formData.poDate || '';
                        document.getElementById('prNo').value = formData.prNo || '';
                        document.getElementById('paymentStatus').value = formData.paymentStatus || 'pending';

                        // Load items
                        if (formData.items && formData.items.length > 0) {
                            const tableBody = document.getElementById('itemsTableBody');
                            tableBody.innerHTML = '';

                            formData.items.forEach((item, index) => {
                                addItemToTable(item, index);
                            });

                            updateGrandTotal();
                        }

                        Swal.fire({
                            title: 'Draft Loaded!',
                            text: 'Your invoice draft has been restored.',
                            icon: 'success',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#4361ee'
                        });
                    } else {
                        // Clear draft if user chooses to start fresh
                        localStorage.removeItem('invoiceDraft');
                    }
                });
            }
        }

        // Get items data from table
        function getItemsData() {
            const items = [];
            const tableBody = document.getElementById('itemsTableBody');
            const rows = tableBody.querySelectorAll('tr');

            rows.forEach(row => {
                const particulars = row.querySelector('.particulars-input').value;
                const quantity = parseFloat(row.querySelector('.qty-input').value) || 0;
                const unit = row.querySelector('.unit-input').value;
                const unit_price = parseFloat(row.querySelector('.price-input').value) || 0;
                const total = quantity * unit_price;

                if (particulars.trim() || quantity || unit.trim() || unit_price) {
                    items.push({
                        description: particulars,
                        quantity: quantity,
                        unit: unit,
                        unit_price: unit_price,
                        total: total
                    });
                }
            });

            return items;
        }

        // Export to PDF function
        function exportToPDF() {
            // Get all form data
            const clientName = document.getElementById('clientName').value;

            if (!clientName.trim()) {
                Swal.fire({
                    title: 'Missing Information',
                    text: 'Please enter client name before exporting to PDF.',
                    icon: 'warning',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#4361ee'
                });
                return;
            }

            // Show loading overlay
            document.getElementById('pdfLoadingOverlay').style.display = 'flex';

            // Get items data
            const items = getItemsData();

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
                    name: clientName,
                    address1: document.getElementById('clientAddress1').value,
                    address2: document.getElementById('clientAddress2').value,
                    ntn: document.getElementById('clientNTN').value
                },
                invoice: {
                    no: document.getElementById('invoiceNo').value,
                    date: formatDate(document.getElementById('invoiceDate').value),
                    poNo: document.getElementById('poNo').value,
                    poDate: formatDate(document.getElementById('poDate').value),
                    prNo: document.getElementById('prNo').value
                },
                items: items,
                grandTotal: document.getElementById('grandTotal').textContent,
                amountWords: document.getElementById('amountWords').textContent
            });

            // Show PDF preview
            document.getElementById('pdfPreviewBody').innerHTML = pdfContent;
            document.getElementById('pdfPreview').style.display = 'flex';

            // Hide loading
            document.getElementById('pdfLoadingOverlay').style.display = 'none';

            // Generate actual PDF after a short delay
            setTimeout(() => {
                generateActualPDF();
            }, 1000);
        }

        // Generate PDF content HTML
        function generatePDFContent(data) {
            return `
                <div style="font-family: Arial, sans-serif; padding: 20px; max-width: 800px; margin: 0 auto;">
                    <!-- Title -->
                    <div style="text-align: center; margin-bottom: 30px;">
                        <h1 style="margin: 0; color: #4361ee; font-size: 28px;">BILL / INVOICE</h1>
                    </div>
                    
                    <!-- Client and Invoice Information -->
                    <div style="display: flex; justify-content: space-between; margin-bottom: 30px;">
                        <div style="flex: 1;">
                            <table style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    <td style="padding: 5px; vertical-align: top;"><strong>Messrs</strong></td>
                                </tr>
                                <tr>
                                    <td style="padding: 5px; vertical-align: top;">
                                        <strong>${data.client.name}</strong><br>
                                        ${data.client.address1}<br>
                                        ${data.client.address2}<br>
                                        ${data.client.ntn}
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div style="flex: 1; text-align: right;">
                            <table style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    <td style="padding: 5px; text-align: right;">Invoice No. ${data.invoice.no}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 5px; text-align: right;">Date: ${data.invoice.date}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 5px; text-align: right;">P.O. No. ${data.invoice.poNo}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 5px; text-align: right;">P.O. Date: ${data.invoice.poDate}</td>
                                </tr>
                                ${data.invoice.prNo ? `<tr><td style="padding: 5px; text-align: right;">P.R. No. ${data.invoice.prNo}</td></tr>` : ''}
                            </table>
                        </div>
                    </div>
                    
                    <!-- Items Table -->
                    <table style="width: 100%; border-collapse: collapse; margin-bottom: 30px; border: 1px solid #ddd;">
                        <thead>
                            <tr style="background-color: #f8f9fa;">
                                <th style="padding: 12px; border: 1px solid #ddd; text-align: left;">S. No.</th>
                                <th style="padding: 12px; border: 1px solid #ddd; text-align: left;">Particulars</th>
                                <th style="padding: 12px; border: 1px solid #ddd; text-align: left;">Qty</th>
                                <th style="padding: 12px; border: 1px solid #ddd; text-align: left;">Unit</th>
                                <th style="padding: 12px; border: 1px solid #ddd; text-align: left;">Unit Price</th>
                                <th style="padding: 12px; border: 1px solid #ddd; text-align: left;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${data.items.map((item, index) => `
                                <tr>
                                    <td style="padding: 10px; border: 1px solid #ddd;">${index + 1}</td>
                                    <td style="padding: 10px; border: 1px solid #ddd;">${item.description}</td>
                                    <td style="padding: 10px; border: 1px solid #ddd;">${item.quantity}</td>
                                    <td style="padding: 10px; border: 1px solid #ddd;">${item.unit}</td>
                                    <td style="padding: 10px; border: 1px solid #ddd;">${item.unit_price ? parseInt(item.unit_price).toLocaleString() : '0'}</td>
                                    <td style="padding: 10px; border: 1px solid #ddd;">${(item.quantity * item.unit_price).toLocaleString()}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                    
                    <!-- Amount in Words -->
                    <div style="margin-bottom: 20px;">
                        <p><strong>${data.amountWords}</strong></p>
                    </div>
                    
                    <!-- Total -->
                    <div style="text-align: right; margin-bottom: 30px;">
                        <h3 style="margin: 0;">${data.grandTotal}</h3>
                    </div>
                    
                    <!-- Footer -->
                    <div style="margin-top: 50px; text-align: right;">
                        <p>for <strong>Goodwill Trading Company</strong></p>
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
                const clientName = document.getElementById('clientName').value;
                const invoiceNo = document.getElementById('invoiceNo').value;
                doc.save(`Invoice_${invoiceNo}_${clientName.replace(/\s+/g, '_')}.pdf`);

                Swal.fire({
                    title: 'PDF Exported!',
                    text: 'Your invoice has been exported as PDF successfully.',
                    icon: 'success',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#4361ee'
                });
            });
        }
    </script>
</body>
</html>