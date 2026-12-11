<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$user_name = $_SESSION['firstname'];
$user_id = $_SESSION['user_id'];

require_once '../../controller/paymentController.php';
$sales = new Payment();

error_reporting(E_ALL & ~E_WARNING);

// Get filter and sort parameters
$filter = $_GET['filter'] ?? 'all';
$startDate = $_GET['start_date'] ?? null;
$endDate = $_GET['end_date'] ?? null;
$sort = $_GET['sort'] ?? 'date_desc';

$orderPaymentData = $sales->getOrderAndPayment();

// Function to apply sorting (this would be better handled in the database query)
function applySorting($data, $sort) {
    usort($data, function($a, $b) use ($sort) {
        switch ($sort) {
            case 'date_asc':
                return strtotime($a['payment_timestamp']) <=> strtotime($b['payment_timestamp']);
            case 'name_asc':
                return strcmp($a['pat_fname'], $b['pat_fname']);
            case 'name_desc':
                return strcmp($b['pat_fname'], $a['pat_fname']);
            case 'amount_asc':
                return $a['payment_total_amount'] <=> $b['payment_total_amount'];
            case 'amount_desc':
                return $b['payment_total_amount'] <=> $a['payment_total_amount'];
            case 'date_desc':
            default:
                return strtotime($b['payment_timestamp']) <=> strtotime($a['payment_timestamp']);
        }
    });
    return $data;
}

// Apply sorting
$orderPaymentData = applySorting($orderPaymentData, $sort);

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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/admin/sales.css">
</head>
<body class="bg-[#e3f0e9] text-gray-900 font-sans min-h-screen">
    <div class="flex">
        <!-- Sidebar-->
        <aside class="w-64 bg-[#2f4f4f] text-white h-screen p-6 space-y-8 shadow-md sticky top-0">
            <div class="flex items-center space-x-3">
                <i class="fas fa-eye text-3xl text-[#aabf8b]"></i>
                <h2 class="text-2xl font-bold">EyeSync</h2>
            </div>
            <p class="text-xs font-semibold text-[#aabf8b]">Hi, <?php echo htmlspecialchars($user_name); ?></p>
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
            <h1 class="text-4xl font-bold relative z-10">Billings</h1>
            <p class="text-[#e3f0e9] mt-2 relative z-10">
            <i class="fas fa-calendar-day mr-2"></i> <?php echo date("l, F j, Y"); ?>
            </p>
        </div>

        <!-- Tab Navigation -->
        <div class="flex border-b border-[#aabf8b] mb-6">
            <a href="sales.php" class="px-4 py-2 font-medium text-[#4a7c59] border-b-2 border-[#4a7c59] flex items-center">
                <i class="fas fa-file-invoice-dollar mr-2"></i> Billings
            </a>
            <a href="payment_records.php" class="px-4 py-2 font-medium text-[#2f4f4f] hover:text-[#4a7c59] transition-colors flex items-center">
                <i class="fas fa-clipboard-list mr-2"></i> Sales Record
            </a>
        </div>


        <div class="overflow-x-auto max-h-[500px] overflow-y-auto bg-white shadow-lg rounded-lg border border-[#aabf8b]">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-[#4a7c59] text-white uppercase tracking-wider text-xs sticky top-0 z-10">
                    <tr>
                        <th class="px-6 py-4">#</th>
                        <th class="px-6 py-4">Order ID</th>
                        <th class="px-6 py-4">Billing ID</th>
                        <th class="px-6 py-4">Patient Name</th>
                        <th class="px-6 py-4">Patient Contact</th>
                        <th class="px-6 py-4">Patient Email</th>
                        <th class="px-6 py-4">Due Date</th>
                        <th class="px-6 py-4">Frame Type</th>
                        <th class="px-6 py-4">Frame Code</th>
                        <th class="px-6 py-4">Total Amount</th>
                        <th class="px-6 py-4">Payment Status</th>
                        <th class="px-6 py-4">Item Status</th>
                        <th class="px-6 py-4">Order Status</th>
                        <th class="px-6 py-4">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($orderPaymentData as $index => $row): ?>
                        <?php
                            $fullName = htmlspecialchars($row['pat_fname']) . " " . 
                                        (!empty($row['pat_initial']) ? htmlspecialchars($row['pat_initial']) . " " : "") . 
                                        htmlspecialchars($row['pat_lname']);
                        ?>
                        <tr class="hover:bg-cyan-50 cursor-pointer">
                            <td class="px-6 py-4"><?= $index + 1 ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($row['order_id']) ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($row['payment_id']) ?></td>
                            <td class='px-6 py-4'><?= $fullName ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($row['pat_phone_number'] ?? 'NONE') ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($row['pat_email'] ?? 'NONE') ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($row['order_due_date']) ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($row['order_frame_type']) ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($row['item_id']) ?></td>
                            <td class="px-6 py-4">₱<?= number_format($row['payment_total_amount'], 2) ?></td>
                            <td class="px-6 py-4">
                                <span class="status <?= $row['payment_status'] === 'Fully' ? 'status-fully' : 'status-partially' ?>">
                                    <?= htmlspecialchars($row['payment_status']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="status <?= $row['order_status'] === 'Awaiting' ? 'status-awaiting' : 'status-received' ?>">
                                    <?= htmlspecialchars($row['order_status']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="status <?= $row['order_item_status'] === 'Claimed' ? 'status-claimed' : 'status-unclaimed' ?>">
                                    <?= htmlspecialchars($row['order_item_status']) ?>
                                </span>
                            </td>
                            <td class='px-6 py-4 flex gap-2'>
                                <button onclick="showModal(
                                    '<?= $row['app_id'] ?>',
                                    '<?= $row['pat_id'] ?>',
                                    '<?= $row['item_id'] ?>',
                                    '<?= $row['order_frame_type'] ?>', 
                                    '<?= $row['order_due_date'] ?>', 
                                    '<?= $row['payment_balance'] ?>', 
                                    '<?= $row['payment_total_amount'] ?>', 
                                    '<?= $row['payment_deposit'] ?>', 
                                    '<?= $fullName ?>', 
                                    '<?= $row['payment_status'] ?>',
                                    '<?= $row['order_status'] ?>',
                                    '<?= $row['order_id'] ?>',
                                    '<?= $row['payment_id'] ?>'
                                    )" 
                                    class="bg-[#4a7c59] hover:bg-[#3a6a49] text-white px-3 py-1 rounded-md text-xs shadow transition-all">
                                    Update Bill
                                </button>

                                <!-- New "Item Arrived" Button -->
                                <button onclick="showItemArrivedModal(
                                    '<?= $row['order_id'] ?>', 
                                    {
                                        order_frame_type: '<?= addslashes($row['order_frame_type']) ?>',
                                        order_lens_type: '<?= addslashes($row['order_lens_type'] ?? 'NONE') ?>',
                                        order_due_date: '<?= addslashes($row['order_due_date']) ?>',
                                        order_status: '<?= addslashes($row['order_status']) ?>',
                                        order_special_instruc: `<?= addslashes($row['order_special_instruc'] ?? '') ?>`,
                                        order_pd: '<?= addslashes($row['order_pd'] ?? 'NONE') ?>',
                                        order_pupil_seg_ht: '<?= addslashes($row['order_pupil_seg_ht'] ?? 'NONE') ?>',
                                        order_od: '<?= addslashes($row['order_od'] ?? 'NONE') ?>',
                                        order_od_sph: '<?= addslashes($row['order_od_sph'] ?? 'NONE') ?>',
                                        order_od_cyl: '<?= addslashes($row['order_od_cyl'] ?? 'NONE') ?>',
                                        order_od_axis: '<?= addslashes($row['order_od_axis'] ?? 'NONE') ?>',
                                        order_od_prism: '<?= addslashes($row['order_od_prism'] ?? 'NONE') ?>',
                                        order_od_add: '<?= addslashes($row['order_od_add'] ?? 'NONE') ?>',
                                        order_mono_od: '<?= addslashes($row['order_mono_od'] ?? 'NONE') ?>',
                                        order_os: '<?= addslashes($row['order_os'] ?? 'NONE') ?>',
                                        order_os_sph: '<?= addslashes($row['order_os_sph'] ?? 'NONE') ?>',
                                        order_os_cyl: '<?= addslashes($row['order_os_cyl'] ?? 'NONE') ?>',
                                        order_os_axis: '<?= addslashes($row['order_os_axis'] ?? 'NONE') ?>',
                                        order_os_prism: '<?= addslashes($row['order_os_prism'] ?? 'NONE') ?>',
                                        order_os_add: '<?= addslashes($row['order_os_add'] ?? 'NONE') ?>',
                                        order_mono_os: '<?= addslashes($row['order_mono_os'] ?? 'NONE') ?>'
                                    })" 
                                    class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded-md text-xs shadow transition-all">
                                    Item Arrived
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        </main>
    </div>

    <!-- Update Record Modal -->
    <div id="updateModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/30 backdrop-blur-sm transition">
        <div class="relative w-full max-w-6xl max-h-[90vh] mx-4 bg-white rounded-3xl shadow-2xl border border-[#aabf8b] p-8 animate-fade-in scale-95 hover:scale-100 transform transition-all duration-300 ease-in-out overflow-y-auto">
            <button onclick="closeUpdateModal()" class="absolute top-5 right-5 text-gray-400 hover:text-gray-700 transition text-2xl font-bold">
                &times;
            </button>
            <h2 class="animate-fade-in text-xl font-semibold mb-4">Payment Info</h2>
            <h3 class="animate-fade-in text-lg font-semibold mb-3 text-[#2f4f4f] border-b border-[#aabf8b] pb-2">Patient Information</h3>
            <div class="order-detail animate-fade-in bg-[#e3f0e9] p-4 rounded-lg mb-6">
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <p class="text-sm font-medium text-[#2f4f4f]">Patient ID</p>
                        <p id="modalPatID" class="font-semibold"></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-[#2f4f4f]">Appointment ID</p>
                        <p id="modalAppID" class="font-semibold"></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-[#2f4f4f]">Patient Name</p>
                        <p id="modalName" class="font-semibold"></p>
                    </div>
                </div>
            </div>
            <div class="order-detail animate-fade-in">
                <h3 class="text-lg font-semibold mb-3 text-[#2f4f4f] border-b border-[#aabf8b] pb-2">Order Details</h3>
                <div class="order-detail-grid">
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-[#e3f0e9]">
                        <h4 class="font-medium text-[#2f4f4f] mb-2">Frame Type</h4>
                        <p id="modalFrameType" class="text-gray-600"></p>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-[#e3f0e9]">
                        <h4 class="font-medium text-[#2f4f4f] mb-2">Frame Code</h4>
                        <p id="modalFrameCode" class="text-gray-600"></p>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-[#e3f0e9]">
                        <h4 class="font-medium text-[#2f4f4f] mb-2">Due Date</h4>
                        <p id="modalDueDate" class="text-gray-600"></p>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-[#e3f0e9]">
                        <h4 class="font-medium text-[#2f4f4f] mb-2">Total Bill</h4>
                        <p id="modalTotalBill" class="text-gray-600"></p>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-[#e3f0e9]">
                        <h4 class="font-medium text-[#2f4f4f] mb-2">Deposit</h4>
                        <p id="modalDeposit" class="text-gray-600"></p>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-[#e3f0e9]">
                        <h4 class="font-medium text-[#2f4f4f] mb-2">Balance</h4>
                        <p id="modalBalance" class="text-gray-600"></p>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-[#e3f0e9]">
                        <h4 class="font-medium text-[#2f4f4f] mb-2">Payment Status</h4>
                        <p id="modalPaymentStatus" class="text-gray-600"></p>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-[#e3f0e9]">
                        <h4 class="font-medium text-[#2f4f4f] mb-2">Order Status</h4>
                        <p id="modalOrderStatus" class="text-gray-600"></p>
                    </div>
                </div>
                <div class="mt-10 flex justify-center">
                    <form method="POST" action="../../processor/payment.php" id="billForm" class="space-y-3 w-full max-w-md flex flex-col items-center space-y-3">
                        <input type="hidden" name="payment_id" id="modalHiddenPaymentID">
                        <input type="hidden" name="order_id" id="modalHiddenOrderID">

                        <div class="w-full text-sm text-[#2f4f4f]">
                            <p><strong>Order ID:</strong><span id="modalOrderID"> </span></p>
                            <p><strong>Billing ID:</strong><span id="modalPaymentID"> </span></p>
                        </div>
                        <div class="w-full text-sm text-[#2f4f4f]">
                            <p><strong>Balance:</strong><span id="displayBalance"> 0.00</span></p>
                        </div>
                        <div class="w-full space-y-2">
                            <label for="amountReceived" class="block text-sm font-medium text-[#2f4f4f]">Amount Received </label>
                            <input type="number" step="0.01" id="amountReceived" name="amount_received" placeholder="Enter Amount" class="px-4 py-2 rounded-lg border border-[#aabf8b] focus:border-[#4a7c59] focus:ring-[#4a7c59]" oninput="calculateBalance()">
                        </div>
                        <div class="w-full text-sm text-[#2f4f4f]">
                            <p><strong>Item Status:</strong><span id="displayStatus"> </span></p>
                            <p id="billLeft" class="text-[#2f4f4f]"></p>
                            <p><strong>Change:</strong><span id="displayChange"> 0.00</span></p>
                        </div>
                        <button id="updateBillBtn" disabled type="submit" name="action" value="update_bill" class="w-full bg-[#4a7c59] hover:bg-[#3a6a49] text-white px-4 py-2 rounded-lg font-semibold transition-all">
                            ✅ Update Bill
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Item info -->
    <div id="itemArrivedModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/30 backdrop-blur-sm transition">
        <div class="bg-white p-6 rounded-3xl shadow-2xl border border-[#aabf8b] w-full max-w-4xl relative max-h-[90vh] overflow-y-auto">
            <button onclick="closeItemArrivedModal()" class="absolute top-6 right-6 text-gray-400 hover:text-gray-700 text-3xl font-bold">
                &times;
            </button>
            <h2 class="text-xl font-semibold mb-4">Order Details - Confirm Item Arrival</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Order Information -->
                <div class="bg-[#e3f0e9] p-4 rounded-lg">
                    <h3 class="font-semibold text-lg text-[#2f4f4f] border-b border-[#aabf8b] pb-2 mb-3">Order Information</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm font-medium text-[#2f4f4f]">Order ID</p>
                            <p id="modalOrderId" class="font-semibold"></p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-[#2f4f4f]">Frame Type</p>
                            <p id="modalOrderFrameType" class="font-semibold"></p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-[#2f4f4f]">Lens Type</p>
                            <p id="modalOrderLensType" class="font-semibold"></p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-[#2f4f4f]">Due Date</p>
                            <p id="modalOrderDueDate" class="font-semibold"></p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-[#2f4f4f]">Status</p>
                            <p id="modalItemOrderStatus" class="font-semibold"></p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-[#2f4f4f]">Special Instructions</p>
                            <p id="modalOrderSpecialInstruc" class="font-semibold"></p>
                        </div>
                    </div>
                </div>

                <!-- PD Measurements -->
                <div class="bg-[#e3f0e9] p-4 rounded-lg">
                    <h3 class="font-semibold text-lg text-[#2f4f4f] border-b border-[#aabf8b] pb-2 mb-3">PD Measurements</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm font-medium text-[#2f4f4f]">PD</p>
                            <p id="modalOrderPd" class="font-semibold"></p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-[#2f4f4f]">Pupil Segment Height</p>
                            <p id="modalOrderPupilSegHt" class="font-semibold"></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Eye (OD) Details -->
            <div class="bg-[#e3f0e9] p-4 rounded-lg mb-6">
                <h3 class="font-semibold text-lg text-[#2f4f4f] border-b border-[#aabf8b] pb-2 mb-3">Right Eye (OD) Details</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <p class="text-sm font-medium text-[#2f4f4f]">OD</p>
                        <p id="modalOrderOd" class="font-semibold"></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-[#2f4f4f]">OD SPH</p>
                        <p id="modalOrderOdSph" class="font-semibold"></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-[#2f4f4f]">OD CYL</p>
                        <p id="modalOrderOdCyl" class="font-semibold"></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-[#2f4f4f]">OD AXIS</p>
                        <p id="modalOrderOdAxis" class="font-semibold"></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-[#2f4f4f]">OD PRISM</p>
                        <p id="modalOrderOdPrism" class="font-semibold"></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-[#2f4f4f]">OD ADD</p>
                        <p id="modalOrderOdAdd" class="font-semibold"></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-[#2f4f4f]">Mono OD</p>
                        <p id="modalOrderMonoOd" class="font-semibold"></p>
                    </div>
                </div>
            </div>

            <!-- Left Eye (OS) Details -->
            <div class="bg-[#e3f0e9] p-4 rounded-lg mb-6">
                <h3 class="font-semibold text-lg text-[#2f4f4f] border-b border-[#aabf8b] pb-2 mb-3">Left Eye (OS) Details</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <p class="text-sm font-medium text-[#2f4f4f]">OS</p>
                        <p id="modalOrderOs" class="font-semibold"></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-[#2f4f4f]">OS SPH</p>
                        <p id="modalOrderOsSph" class="font-semibold"></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-[#2f4f4f]">OS CYL</p>
                        <p id="modalOrderOsCyl" class="font-semibold"></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-[#2f4f4f]">OS AXIS</p>
                        <p id="modalOrderOsAxis" class="font-semibold"></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-[#2f4f4f]">OS PRISM</p>
                        <p id="modalOrderOsPrism" class="font-semibold"></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-[#2f4f4f]">OS ADD</p>
                        <p id="modalOrderOsAdd" class="font-semibold"></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-[#2f4f4f]">Mono OS</p>
                        <p id="modalOrderMonoOs" class="font-semibold"></p>
                    </div>
                </div>
            </div>

            <!-- Confirmation Form -->
            <form method="POST" action="../../processor/payment.php" id="itemArrivedForm">
                <input type="hidden" name="order_id" id="itemArrivedOrderId">
                <div class="flex justify-end space-x-4 mt-6">
                    <button type="button" onclick="closeItemArrivedModal()" class="px-4 py-2 border border-[#aabf8b] rounded-md text-[#2f4f4f] hover:bg-[#e3f0e9] transition-all">
                        Cancel
                    </button>
                    <button type="submit" name="action" value="update_order_status" class="px-4 py-2 bg-[#4a7c59] text-white rounded-md hover:bg-[#3a6a49] transition-all">
                        Confirm Item Arrival
                    </button>
                </div>
            </form>
        </div>
    </div>
<script src="../../assets/js/admin/sales.js"></script>
</body>
</html>