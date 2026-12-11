<?php
require_once __DIR__ . '/../../processor/BillingProcessor.php';

$billingProcessor = new billingProcessor();
$billingProcessor->handleRequest();

error_reporting(E_ALL & ~E_WARNING);

// Get data for display
$filter = $_GET['filter'] ?? 'all';
$startDate = $_GET['start_date'] ?? '';
$endDate = $_GET['end_date'] ?? '';
$sort = $_GET['sort'] ?? 'date_desc';

$payments = $billingProcessor->getPayments($filter, $startDate, $endDate, $sort);
$patients = $billingProcessor->getPatients();
$appointments = $billingProcessor->getAppointments();
$items = $billingProcessor->getItems();

date_default_timezone_set('Asia/Manila');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - EyeSync</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/PapaParse/5.3.2/papaparse.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../../assets/css/admin/sales_record.css">
  <style>
    @keyframes fade-in {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .animate-fade-in {
      animation: fade-in 0.4s ease-out forwards;
    }

    ::-webkit-scrollbar {
      width: 8px;
    }

    ::-webkit-scrollbar-thumb {
      background-color: #4b6d7e;
      border-radius: 8px;
    }

    ::-webkit-scrollbar-track {
      background-color: #e1e1e1;
    }

    .badge {
      display: inline-block;
      padding: 0.25em 0.4em;
      font-size: 75%;
      font-weight: 700;
      line-height: 1;
      text-align: center;
      white-space: nowrap;
      vertical-align: baseline;
      border-radius: 0.25rem;
    }
    
    .badge-primary {
      color: #fff;
      background-color: #0d6efd;
    }
    
    .badge-success {
      color: #fff;
      background-color: #198754;
    }
    
    .badge-danger {
      color: #fff;
      background-color: #dc3545;
    }
    
    .badge-warning {
      color: #000;
      background-color: #ffc107;
    }
    
    .table-container {
      max-height: 500px;
      overflow-y: auto;
    }
    
    .sidebar-icon {
      color: #aabf8b;
    }
  </style>
</head>
<body class="bg-[#e3f0e9] text-gray-900 font-sans min-h-screen">
  <?php if (isset($_SESSION['message'])): ?>
    <div class="fixed top-4 right-4 z-50">
      <div class="px-6 py-4 rounded-md shadow-lg <?= $_SESSION['message_type'] === 'success' ? 'bg-green-500' : 'bg-red-500' ?> text-white">
        <?= $_SESSION['message'] ?>
      </div>
    </div>
    <script>
      setTimeout(() => {
        document.querySelector('.fixed.top-4.right-4').remove();
      }, 3000);
    </script>
    <?php unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
  <?php endif; ?>

  <div class="flex">
    <!-- Sidebar-->
    <aside class="w-64 bg-[#2f4f4f] text-white h-screen p-6 space-y-8 shadow-md sticky top-0">
      <div class="flex items-center space-x-3">
        <i class="fas fa-eye text-3xl text-[#aabf8b]"></i>
        <h2 class="text-2xl font-bold">EyeSync</h2>
      </div>
      <p class="text-xs font-semibold text-[#aabf8b]">Hi, <?php echo htmlspecialchars($_SESSION['firstname'] ?? ''); ?></p>
      <hr class="border-[#4a7c59] mt-2">
      <nav class="space-y-4">
                <a href="dashboard.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#2f4f4f]/90 transition-all">
                    <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
                </a>
                <a href="patients.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#2f4f4f]/90 transition-all">
                    <i class="fas fa-user-circle mr-3 sidebar-icon"></i> Patients
                </a>
                <a href="appointments.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#2f4f4f]/90 transition-all">
                    <i class="fas fa-calendar-check mr-3 sidebar-icon"></i> Appointments
                </a>
                <a href="sales.php" class="flex items-center px-4 py-3 rounded-lg bg-[#4a7c59] text-white font-bold hover:bg-[#3a6a49] transition-all">
                    <i class="fas fa-receipt mr-3 sidebar-icon"></i> Transactions
                </a>
                <a href="admin-items.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#2f4f4f]/90 transition-all">
                    <i class="fas fa-boxes mr-3 sidebar-icon"></i> Inventory
                </a>
                <a href="admin-accounts.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#2f4f4f]/90 transition-all">
                    <i class="fas fa-user-shield mr-3 sidebar-icon"></i> Accounts
                </a>
                <hr class="border-[#4a7c59]">
                <a href="../../processor/logout.php" class="flex items-center px-4 py-3 rounded-lg bg-red-600 hover:bg-red-500 mt-10 text-center transition-all">
                    <i class="fas fa-sign-out-alt mr-3"></i> Log Out
                </a>
            </nav>
    </aside>

    <main class="flex-1 p-10 overflow-y-auto">
      <!-- Header -->
      <div class="bg-[#4a7c59] text-white p-6 rounded-lg mb-6 shadow-md relative overflow-hidden">
        <div class="absolute right-0 top-0 opacity-10">
          <i class="fas fa-file-invoice-dollar text-[120px]" style="transform: rotate(-10deg);"></i>
        </div>
        <h1 class="text-4xl font-bold relative z-10">Payment Records</h1>
        <p class="text-[#e3f0e9] mt-2 relative z-10">
          <i class="fas fa-calendar-day mr-2"></i> <?php echo date("l, F j, Y"); ?>
        </p>
      </div>

      <!-- Filters -->
      <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <form method="GET" class="flex items-center gap-4 w-full md:w-auto">
          <div class="flex items-center gap-4">
            <label for="filter" class="text-sm font-medium text-[#2f4f4f]">Sort by Date Range:</label>
            <select name="filter" id="filter" onchange="this.form.submit()" class="pl-3 pr-8 py-2 border border-[#aabf8b] rounded-full focus:outline-none focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59] bg-[#e3f0e9]/50 appearance-none">
              <option value="all" <?= ($filter ?? '') === 'all' ? 'selected' : '' ?>>All Time</option>
              <option value="week" <?= ($filter ?? '') === 'week' ? 'selected' : '' ?>>This Week</option>
              <option value="month" <?= ($filter ?? '') === 'month' ? 'selected' : '' ?>>This Month</option>
              <option value="year" <?= ($filter ?? '') === 'year' ? 'selected' : '' ?>>This Year</option>
            </select>
          </div>
        </form>
        
        <div class="flex items-center gap-4 w-full md:w-auto">
          <button onclick="exportCSV()" class="bg-[#4a7c59] hover:bg-[#3a6a49] text-white px-4 py-2 rounded-full shadow whitespace-nowrap transition-all flex items-center justify-center gap-2">
            <i class="fas fa-file-csv"></i> Export CSV
          </button>
          <button onclick="exportPDF()" class="bg-[#4a7c59] hover:bg-[#3a6a49] text-white px-4 py-2 rounded-full shadow whitespace-nowrap transition-all flex items-center justify-center gap-2">
            <i class="fas fa-file-pdf"></i> Export PDF
          </button>
        </div>
      </div>

      <!-- Date Range Picker Form -->
      <form method="GET" class="mb-6 bg-white p-4 rounded-lg shadow border border-[#aabf8b]">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
          <div>
            <label for="start_date" class="block text-sm font-medium text-[#2f4f4f] mb-1">Start Date</label>
            <input type="text" id="start_date" name="start_date" class="w-full px-4 py-2 border border-[#aabf8b] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59]" placeholder="Select start date" value="<?= $startDate ? htmlspecialchars($startDate) : '' ?>">
          </div>
          <div>
            <label for="end_date" class="block text-sm font-medium text-[#2f4f4f] mb-1">End Date</label>
            <input type="text" id="end_date" name="end_date" class="w-full px-4 py-2 border border-[#aabf8b] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59]" placeholder="Select end date" value="<?= $endDate ? htmlspecialchars($endDate) : '' ?>">
          </div>
          <div>
            <button type="submit" class="w-full bg-[#4a7c59] hover:bg-[#3a6a49] text-white px-4 py-2 rounded-lg shadow transition-all">
              <i class="fas fa-filter mr-2"></i> Filter
            </button>
          </div>
        </div>
      </form>

      <!-- Tab Navigation -->
      <div class="flex border-b border-[#aabf8b] mb-6">
        <a href="sales.php" class="px-4 py-2 font-medium text-[#2f4f4f] hover:text-[#4a7c59] transition-colors">
          <i class="fas fa-receipt mr-2"></i> Billings
        </a>
        <a href="payment_records.php" class="px-4 py-2 font-medium text-[#4a7c59] border-b-2 border-[#4a7c59] flex items-center">
          <i class="fas fa-file-invoice-dollar mr-2"></i> Sales Record
        </a>
      </div>

      <!-- Payment Table -->
      <div class="overflow-x-auto max-h-[500px] overflow-y-auto bg-white shadow-lg rounded-lg border border-[#aabf8b]">
        <table class="min-w-full text-sm text-left">
          <thead class="bg-[#4a7c59] text-white uppercase tracking-wider text-xs sticky top-0 z-10">
            <tr>
              <th class="px-6 py-4">#</th>
              <th class="px-6 py-4">Patient</th>
              <th class="px-6 py-4">Appointment</th>
              <th class="px-6 py-4">Item</th>
              <th class="px-6 py-4">Total</th>
              <th class="px-6 py-4">Deposit</th>
              <th class="px-6 py-4">Balance</th>
              <th class="px-6 py-4">Status</th>
              <th class="px-6 py-4">Type</th>
              <th class="px-6 py-4">Processed By</th>
              <th class="px-6 py-4">Date</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <?php if (!empty($payments)): ?>
              <?php foreach ($payments as $index => $payment): ?>
                <tr class="hover:bg-cyan-50 cursor-pointer">
                  <td class="px-6 py-4 font-semibold"><?= $index + 1 ?></td>
                  <td class="px-6 py-4"><?= htmlspecialchars($payment['pat_fname'] . ' ' . $payment['pat_lname']) ?></td>
                  <td class="px-6 py-4">#<?= htmlspecialchars($payment['app_id']) ?></td>
                  <td class="px-6 py-4"><?= htmlspecialchars($payment['item_name']) ?></td>
                  <td class="px-6 py-4">₱<?= number_format($payment['payment_total_amount'], 2) ?></td>
                  <td class="px-6 py-4">₱<?= number_format($payment['payment_deposit'], 2) ?></td>
                  <td class="px-6 py-4">₱<?= number_format($payment['payment_balance'], 2) ?></td>
                  <td class="px-6 py-4">
                    <span class="badge <?= $payment['payment_status'] === 'Fully' ? 'badge-success' : 'badge-warning' ?>">
                      <?= htmlspecialchars($payment['payment_status']) ?>
                    </span>
                  </td>
                  <td class="px-6 py-4">
                    <span class="badge <?= $payment['payment_type'] === 'Cash' ? 'badge-primary' : 
                                        ($payment['payment_type'] === 'Card' ? 'badge-info' : 'badge-success') ?>">
                      <?= htmlspecialchars($payment['payment_type']) ?>
                    </span>
                  </td>
                  <td class="px-6 py-4"><?= htmlspecialchars($payment['acc_fname'] . ' ' . $payment['acc_lname']) ?></td>
                  <td class="px-6 py-4"><?= htmlspecialchars(date("Y-m-d H:i:s", strtotime($payment['payment_timestamp']))) ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="12" class="px-4 py-3 text-center text-gray-500">No payment records found</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </main>
  </div>
  <script src="../../assets/js/admin/sales_record.js"></script>
</body>
</html>