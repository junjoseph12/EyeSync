<?php
session_start();
require_once '../../DBmodel/connection.php';
require_once '../../controller/dashboardController.php';
require_once '../../processor/dashboardProcess.php';

error_reporting(E_ALL & ~E_WARNING);

$db = new Database();
$conn = $db->connect();
$user_name = $_SESSION['firstname'];

$dashboardController = new DashboardController($conn);
$dashboardProcess = new DashboardProcess($dashboardController);

$salesFilter = $_GET['sales_filter'] ?? 'weekly';
$appointmentFilter = $_GET['appointment_filter'] ?? 'weekly';
$dashboardData = $dashboardProcess->processDashboard($salesFilter, $appointmentFilter);

date_default_timezone_set('Asia/Manila');
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Admin - EyeSync</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
        </style>
        <link rel="stylesheet" href="../../assets/css/admin/dashboard.css">
    </head>
    <body class="bg-[#e3f0e9] text-gray-900">
        <div class="flex">
            <!-- Sidebar-->
            <aside class="w-64 bg-[#2f4f4f] text-white h-screen p-6 space-y-8 shadow-md sticky top-0">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-eye text-3xl text-[#aabf8b]"></i>
                    <h2 class="text-2xl font-bold">EyeSync</h2>
                </div>
                <p class="text-xs  font-semibold text-[#aabf8b]">Hi, <?php echo htmlspecialchars($user_name); ?></p>
                <hr class="border-[#4a7c59] mt-2">
                <nav class="space-y-4">
                    <a href="dashboard.php" class="flex items-center px-4 py-3 rounded-lg bg-[#4a7c59] text-white font-bold hover:bg-[#3a6a49] transition-all">
                        <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
                    </a>
                    <a href="patients.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#2f4f4f]/90 transition-all">
                        <i class="fas fa-user-circle mr-3 sidebar-icon"></i> Patients
                    </a>
                    <a href="appointments.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#2f4f4f]/90 transition-all">
                        <i class="fas fa-calendar-check mr-3 sidebar-icon"></i> Appointments
                    </a>
                    <a href="sales.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#2f4f4f]/90 transition-all">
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

            <main class="flex-1 p-10 overflow-y-auto max-h-screen">
                <!-- Header -->
                <div class="bg-[#4a7c59] text-white p-6 rounded-lg mb-6 shadow-md relative overflow-hidden">
                    <div class="absolute right-0 top-0 opacity-10">
                        <i class="fas fa-glasses text-[80px] absolute right-20" style="transform: rotate(-5deg);"></i>
                        <i class="fas fa-glasses text-[100px] absolute right-0 top-6" style="transform: rotate(5deg);"></i>
                    </div>
                    <h1 class="text-4xl font-bold relative z-10">Welcome, <?php echo htmlspecialchars($user_name); ?>!</h1>
                    <p class="text-[#e3f0e9] mt-2 relative z-10">
                        <i class="fas fa-calendar-day mr-2"></i> <?php echo date("l, F j, Y"); ?>
                    </p>
                </div>
                
                <!-- Stats -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-5">
                    <div class="bg-white p-6 rounded-2xl shadow-lg border border-[#aabf8b] card-hover transition-all">
                        <div class="flex items-center mb-3">
                            <div class="bg-[#e3f0e9] p-3 rounded-full mr-4">
                                <i class="fas fa-coins text-[#4a7c59] text-xl"></i>
                            </div>
                            <h2 class="text-xl font-bold text-[#214436]">Total Income</h2>
                        </div>
                        <p class="text-3xl text-[#4a7c59] font-bold pl-16">₱<?php echo number_format($dashboardData['income'], 2); ?></p>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-lg border border-[#aabf8b] card-hover transition-all">
                        <div class="flex items-center mb-3">
                            <div class="bg-[#e3f0e9] p-3 rounded-full mr-4">
                                <i class="fas fa-file-invoice-dollar text-[#FF6B6B] text-xl"></i>
                            </div>
                            <h2 class="text-xl font-bold text-[#214436]">Total Expense</h2>
                        </div>
                        <p class="text-3xl text-[#FF6B6B] font-bold pl-16">₱<?php echo number_format($dashboardData['expense'], 2); ?></p>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-lg border border-[#aabf8b] card-hover transition-all">
                        <div class="flex items-center mb-3">
                            <div class="bg-[#e3f0e9] p-3 rounded-full mr-4">
                                <i class="fas fa-chart-line text-[#2f4f4f] text-xl"></i>
                            </div>
                            <h2 class="text-xl font-bold text-[#214436]">Sales Profit</h2>
                        </div>
                        <p class="text-3xl text-[#2f4f4f] font-bold pl-16">₱<?php echo number_format($dashboardData['profit'], 2); ?></p>
                    </div>
                </div>

                <!-- Main Content Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2 space-y-6">
                    <!-- Sales Chart -->
                    <div class="bg-white p-6 rounded-2xl shadow-lg border border-[#aabf8b] card-hover transition-all">
                        <div class="flex justify-between items-center mb-4">
                            <div class="flex items-center">
                                <i class="fas fa-chart-bar text-[#4a7c59] mr-2"></i>
                                <h2 class="text-lg font-semibold text-[#214436] capitalize"><?php echo $salesFilter; ?> Sales</h2>
                            </div>
                            <form method="GET" id="salesFilterForm">
                                <select name="sales_filter" class="p-2 rounded border border-[#4a7c59] text-[#214436] bg-[#e3f0e9]">
                                    <option value="weekly" <?php if ($salesFilter === 'weekly') echo 'selected'; ?>>Weekly</option>
                                    <option value="monthly" <?php if ($salesFilter === 'monthly') echo 'selected'; ?>>Monthly</option>
                                    <option value="yearly" <?php if ($salesFilter === 'yearly') echo 'selected'; ?>>Yearly</option>
                                </select>
                            </form>
                        </div>
                        <div class="relative h-[400px]">
                        <canvas id="salesChart" 
                            data-labels='<?php echo json_encode(array_reverse($dashboardData['labels'])); ?>'
                            data-sales='<?php echo json_encode(array_reverse($dashboardData['sales'])); ?>'
                            data-label='<?php echo ucfirst($salesFilter); ?> Sales (₱)'>
                        </canvas>
                    </div>
                    </div>
                        <!-- Appointment Stats -->
                        <div class="bg-white p-6 rounded-2xl shadow-lg border border-[#aabf8b] card-hover transition-all">
                            <div class="flex justify-between items-center mb-4">
                                <div class="flex items-center">
                                    <i class="fas fa-calendar-alt text-[#4a7c59] mr-2"></i>
                                    <h2 class="text-lg font-semibold text-[#214436]">Appointment Statistics</h2>
                                </div>
                                <form method="GET" id="appointmentFilterForm" class="flex items-center">
                                    <input type="hidden" name="sales_filter" value="<?php echo $dashboardData['salesFilter']; ?>">
                                    <select name="appointment_filter" class="p-2 rounded border border-[#4a7c59] text-[#214436] bg-[#e3f0e9]">
                                        <option value="today" <?php if ($dashboardData['appointmentFilter'] === 'today') echo 'selected'; ?>>Today</option>
                                        <option value="weekly" <?php if ($dashboardData['appointmentFilter'] === 'weekly') echo 'selected'; ?>>Weekly</option>
                                        <option value="monthly" <?php if ($dashboardData['appointmentFilter'] === 'monthly') echo 'selected'; ?>>Monthly</option>
                                        <option value="yearly" <?php if ($dashboardData['appointmentFilter'] === 'yearly') echo 'selected'; ?>>Yearly</option>
                                    </select>
                                </form>
                            </div>
                    
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div class="bg-white p-4 rounded-xl shadow border border-[#4a7c59]">
                                    <div class="flex items-center mb-2">
                                        <i class="fas fa-calendar mr-2 text-[#4a7c59]"></i>
                                        <h3 class="font-bold text-[#214436]">Total</h3>
                                    </div>
                                    <p class="text-2xl text-[#4a7c59] font-bold"><?php echo $dashboardData['totalAppointments']; ?></p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        <?php echo $dashboardData['appointmentFilter'] === 'today' ? "Today" : ucfirst($dashboardData['appointmentFilter']); ?>
                                    </p>
                                </div>
                                <div class="bg-white p-4 rounded-xl shadow border border-[#4a7c59]">
                                    <div class="flex items-center mb-2">
                                        <i class="fas fa-check-circle mr-2 text-[#4a7c59]"></i>
                                        <h3 class="font-bold text-[#214436]">Completed</h3>
                                    </div>
                                    <p class="text-2xl text-[#4a7c59] font-bold"><?php echo $dashboardData['completedAppointments']; ?></p>
                                    <p class="text-xs text-gray-500 mt-1"><?php echo $dashboardData['appointmentFilter'] === 'today' ? "Today" : ucfirst($dashboardData['appointmentFilter']); ?></p>
                                </div>
                                <div class="bg-white p-4 rounded-xl shadow border border-[#FF6B6B]">
                                    <div class="flex items-center mb-2">
                                        <i class="fas fa-times-circle mr-2 text-[#FF6B6B]"></i>
                                        <h3 class="font-bold text-[#214436]">Canceled</h3>
                                    </div>
                                    <p class="text-2xl text-[#FF6B6B] font-bold"><?php echo $dashboardData['canceledAppointments']; ?></p>
                                    <p class="text-xs text-gray-500 mt-1"><?php echo $dashboardData['appointmentFilter'] === 'today' ? "Today" : ucfirst($dashboardData['appointmentFilter']); ?></p>
                                </div>
                            </div>
                        </div>

                        <!-- Upcoming Appointments -->
                        <div class="bg-white p-6 rounded-2xl shadow-lg border border-[#aabf8b] card-hover transition-all">
                            <div class="flex items-center mb-4">
                                <i class="fas fa-calendar-day text-[#4a7c59] mr-2"></i>
                                <h2 class="text-lg font-semibold text-[#214436]">Upcoming Appointments</h2>
                            </div>
                            <div class="h-[20rem] overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-[#2f4f4f] text-white">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-medium uppercase tracking-wider">ID</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium uppercase tracking-wider">Date/Time</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium uppercase tracking-wider">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <?php foreach ($dashboardData['pendingApprovedAppointments'] as $app): ?>
                                            <tr>
                                                <td class="px-4 py-3">
                                                    <div class="flex items-center">
                                                        <i class="fas fa-clipboard-list mr-2 text-[#4a7c59]"></i>
                                                        <?php echo $app['app_id'] ?? 'N/A'; ?>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3"><?php echo date("M d, h:i A", strtotime($app['app_date_time'])); ?></td>
                                                <td class="px-4 py-3">
                                                    <span class="px-2 py-1 rounded-full text-xs font-bold <?php echo $app['app_status'] === 'Pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800'; ?>">
                                                        <?php echo $app['app_status']; ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- quick, low, top -->
                    <div class="space-y-6">
                        <!-- Inventory Alerts low stocks -->
                        <div class="bg-white p-6 rounded-2xl shadow-lg border border-[#aabf8b] card-hover transition-all">
                            <div class="flex items-center mb-4">
                                <i class="fas fa-exclamation-triangle text-[#FF6B6B] mr-2"></i>
                                <h2 class="text-lg font-semibold text-[#214436]">Low Stock Items</h2>
                            </div>
                            <div class="h-64 overflow-y-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-[#FF6B6B] text-white">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-medium uppercase tracking-wider">Item</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium uppercase tracking-wider">Qty</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <?php foreach ($dashboardData['lowItems'] as $app): ?>
                                            <tr>
                                                <td class="px-4 py-3">
                                                    <div class="flex items-center">
                                                        <i class="fas fa-box-open text-[#4a7c59] mr-2"></i>
                                                        <?php echo $app['item_name']; ?>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3 font-bold text-[#FF6B6B]"><?php echo $app['item_quantity']; ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <!-- Top Products -->
                        <div class="bg-white p-6 rounded-2xl shadow-lg border border-[#aabf8b] card-hover transition-all">
                            <div class="flex items-center mb-4">
                                <i class="fas fa-trophy text-[#4a7c59] mr-2"></i>
                                <h2 class="text-lg font-semibold text-[#214436]">Top Selling Products</h2>
                            </div>
                            <div class="h-64 overflow-y-auto">
                                <?php foreach ($dashboardData['mostSoldItems'] as $index => $item): ?>
                                    <div class="flex items-center justify-between p-3 bg-[#f8faf7] rounded-lg">
                                        <div class="flex items-center">
                                            <span class="bg-[#4a7c59] text-white rounded-full w-6 h-6 flex items-center justify-center mr-3 text-sm">
                                                <?php echo $index + 1; ?>
                                            </span>
                                            <span><?php echo htmlspecialchars($item['item_name']); ?></span>
                                        </div>
                                        <span class="font-bold text-[#4a7c59]"><?php echo $item['sold_count']; ?> sold</span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <!-- Quick Stats -->
                        <div class="bg-white p-6 rounded-2xl shadow-lg border border-[#aabf8b] card-hover transition-all">
                            <div class="flex items-center mb-4">
                                <i class="fas fa-chart-pie text-[#4a7c59] mr-2"></i>
                                <h2 class="text-lg font-semibold text-[#214436]">Quick Stats</h2>
                            </div>
                            <canvas id="profitPieChart" 
                                data-profit='<?php echo max(0, $dashboardData['income'] - $dashboardData['expense']); ?>'
                                data-expense='<?php echo $dashboardData['expense']; ?>'>
                            </canvas>
                        </div>
                    </div>
                </div>

                <!-- Awaiting Order-->
                <div class="gap-6 mt-6">
                    <div class="bg-white p-6 rounded-2xl shadow-lg border border-[#aabf8b] card-hover transition-all">
                        <div class="flex items-center mb-4">
                            <i class="fas fa-clock text-[#FF6B6B] mr-2"></i>
                            <h2 class="text-lg font-semibold text-[#214436]">Awaiting Orders</h2>
                        </div>
                        <div class="h-64 overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-[#aabf8b] text-[#214436]">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium uppercase tracking-wider">Order</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium uppercase tracking-wider">Type</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium uppercase tracking-wider">Due</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php foreach ($dashboardData['awaitingOrders'] as $order): ?>
                                        <tr>
                                            <td class="px-4 py-3">#<?php echo htmlspecialchars($order['order_id']); ?></td>
                                            <td class="px-4 py-3">
                                                <div class="flex items-center">
                                                    <i class="fas fa-glasses mr-2 text-[#4a7c59]"></i>
                                                    <?php echo htmlspecialchars($order['order_frame_type']); ?>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 font-bold text-[#FF6B6B]"><?php echo htmlspecialchars($order['order_due_date']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    <script src="../../assets/js/admin/dashboard.js"></script>
    </body>
</html>