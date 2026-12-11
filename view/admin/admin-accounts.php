<?php
session_start();
require_once __DIR__ . '/../../processor/AccountProcessor.php';

error_reporting(E_ALL & ~E_WARNING);

// Initialize processor
$accountProcessor = new AccountProcessor();

// Handle form submissions
$accountProcessor->handleRequest();

// Get accounts and logs for display
$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? '';
$accounts = $accountProcessor->getAccounts($search, $sort);
$logs = $accountProcessor->getLogHistory();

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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/admin/accounts.css">
</head>
<body class="bg-[#e3f0e9] text-gray-900 font-sans min-h-screen">

<?php
// Display SweetAlert notifications if they exist in session
if (isset($_SESSION['swal'])) {
    echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: '".addslashes($_SESSION['swal']['title'])."',
                text: '".addslashes($_SESSION['swal']['text'])."',
                icon: '".$_SESSION['swal']['icon']."',
                confirmButtonColor: '#4a7c59',
            });
        });
    </script>";
    unset($_SESSION['swal']);
}
?>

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
            <a href="sales.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#2f4f4f]/90 transition-all">
                <i class="fas fa-receipt mr-3 sidebar-icon"></i> Transactions
            </a>
            <a href="admin-items.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#2f4f4f]/90 transition-all">
                <i class="fas fa-boxes mr-3 sidebar-icon"></i> Inventory
            </a>
            <a href="admin-accounts.php" class="flex items-center px-4 py-3 rounded-lg bg-[#4a7c59] text-white font-bold hover:bg-[#3a6a49] transition-all">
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
                <i class="fas fa-user-shield text-[120px]" style="transform: rotate(-10deg);"></i>
            </div>
            <h1 class="text-4xl font-bold relative z-10">Accounts Management</h1>
            <p class="text-[#e3f0e9] mt-2 relative z-10">
                <i class="fas fa-calendar-day mr-2"></i> <?php echo date("l, F j, Y"); ?>
            </p>
        </div>

        <!-- Search and Add Account -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
            <form method="GET" action="admin-accounts.php" class="flex items-center gap-4 w-full md:w-auto">
                <div class="relative flex-grow">
                    <input type="text" 
                          name="search" 
                          value="<?= htmlspecialchars($search) ?>" 
                          placeholder="Search by name, username or email..." 
                          class="pl-10 pr-4 py-2 border border-[#aabf8b] rounded-full focus:outline-none focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59] w-full bg-[#e3f0e9]/50">
                    <i class="fas fa-search absolute left-3 top-2.5 text-[#4a7c59]"></i>
                </div>
                <button type="submit" class="bg-[#4a7c59] hover:bg-[#3a6a49] text-white px-4 py-2 rounded-full shadow transition-all">
                    <i class="fas fa-search mr-1"></i> Search
                </button>
                <?php if ($search): ?>
                    <a href="admin-accounts.php" class="text-[#2f4f4f] hover:text-[#214436] whitespace-nowrap transition-colors">
                        <i class="fas fa-times mr-1"></i> Clear
                    </a>
                <?php endif; ?>
            </form>
            
            <div class="flex items-center gap-4 w-full md:w-auto">
                <div class="relative">
                    <label for="sort" class="sr-only">Sort by</label>
                    <select id="sort" name="sort" onchange="window.location.href='?search=<?= urlencode($search) ?>&sort='+this.value" 
                            class="appearance-none bg-[#e3f0e9] border border-[#aabf8b] rounded-full pl-4 pr-8 py-2 focus:outline-none focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59] text-[#214436] cursor-pointer transition-all">
                        <option value="">Sort by...</option>
                        <option value="name_asc" <?= ($sort == 'name_asc') ? 'selected' : '' ?>>Name (A-Z)</option>
                        <option value="name_desc" <?= ($sort == 'name_desc') ? 'selected' : '' ?>>Name (Z-A)</option>
                        <option value="role_asc" <?= ($sort == 'role_asc') ? 'selected' : '' ?>>Role (A-Z)</option>
                        <option value="role_desc" <?= ($sort == 'role_desc') ? 'selected' : '' ?>>Role (Z-A)</option>
                        <option value="username_asc" <?= ($sort == 'username_asc') ? 'selected' : '' ?>>Username (A-Z)</option>
                        <option value="username_desc" <?= ($sort == 'username_desc') ? 'selected' : '' ?>>Username (Z-A)</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-[#4a7c59]">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/>
                        </svg>
                    </div>
                </div>
                
                <button onclick="document.getElementById('modal').classList.remove('hidden')" 
                    class="bg-[#4a7c59] hover:bg-[#3a6a49] text-white px-4 py-2 rounded-full shadow whitespace-nowrap transition-all flex items-center justify-center gap-2">
                    <i class="fas fa-plus mr-2"></i> Add Account
                </button>
            </div>
        </div>
        
        <!-- Tab Navigation -->
        <div class="flex border-b border-[#aabf8b] mb-6">
            <button id="accountsTab" class="px-4 py-2 font-medium text-[#4a7c59] border-b-2 border-[#4a7c59] flex items-center">
                <i class="fas fa-users mr-2"></i> Accounts
            </button>
            <button id="logsTab" class="px-4 py-2 font-medium text-[#2f4f4f] hover:text-[#4a7c59] transition-colors flex items-center">
                <i class="fas fa-history mr-2"></i> Login Logs
            </button>
        </div>

        <!-- Register Modal -->
        <div id="modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/30 backdrop-blur-sm transition">
            <div class="relative w-full max-w-2xl max-h-[90vh] mx-4 bg-white rounded-3xl shadow-2xl border border-[#aabf8b] p-8 animate-fade-in scale-95 hover:scale-100 transform transition-all duration-300 ease-in-out overflow-y-auto">
                <button onclick="document.getElementById('modal').classList.add('hidden')" class="absolute top-5 right-5 text-gray-400 hover:text-gray-700 transition text-2xl font-bold">
                    &times;
                </button>
                <div class="text-center mb-8">
                    <h2 class="text-3xl font-extrabold text-[#4a7c59] tracking-tight">Register New Account</h2>
                    <p class="text-sm text-gray-500 mt-2">Fill in the details to create a new account</p>
                </div>
                
                <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex flex-col">
                        <label class="text-gray-600 font-semibold mb-1">First Name</label>
                        <input type="text" name="fname" placeholder="First Name" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition">
                    </div>
                    
                    <div class="flex flex-col">
                        <label class="text-gray-600 font-semibold mb-1">Initial</label>
                        <input type="text" name="initial" placeholder="Initial" maxlength="1" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition">
                    </div>
                    
                    <div class="flex flex-col">
                        <label class="text-gray-600 font-semibold mb-1">Last Name</label>
                        <input type="text" name="lname" placeholder="Last Name" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition">
                    </div>
                    
                    <div class="flex flex-col">
                        <label class="text-gray-600 font-semibold mb-1">Username</label>
                        <input type="text" name="username" placeholder="Username" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition">
                    </div>
                    
                    <div class="flex flex-col">
                        <label class="text-gray-600 font-semibold mb-1">Password</label>
                        <input type="password" name="password" placeholder="Password" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition">
                    </div>
                    
                    <div class="flex flex-col">
                        <label class="text-gray-600 font-semibold mb-1">Confirm Password</label>
                        <input type="password" name="confirm_password" placeholder="Confirm Password" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition">
                    </div>
                    
                    <div class="flex flex-col">
                        <label class="text-gray-600 font-semibold mb-1">Email Address</label>
                        <input type="email" name="email" placeholder="Email Address" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition">
                    </div>
                    
                    <div class="flex flex-col">
                        <label class="text-gray-600 font-semibold mb-1">Phone Number</label>
                        <input type="text" name="phone_num" placeholder="Phone Number" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition">
                    </div>
                    
                    <div class="flex flex-col">
                        <label class="text-gray-600 font-semibold mb-1">Role</label>
                        <select name="role" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition">
                            <option value="Admin">Admin</option>
                            <option value="Staff">Staff</option>
                        </select>
                    </div>
                    
                    <div class="col-span-1 md:col-span-2">
                        <button type="submit" class="w-full bg-[#4a7c59] hover:bg-[#3a6a49] text-white px-4 py-3 rounded-xl font-semibold transition-all flex items-center justify-center gap-2">
                            <i class="fas fa-user-plus"></i> Register Account
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit Account Modal -->
        <div id="editModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/30 backdrop-blur-sm transition">
                <div class="relative w-full max-w-2xl max-h-[90vh] mx-4 bg-white rounded-3xl shadow-2xl border border-[#aabf8b] p-8 animate-fade-in scale-95 hover:scale-100 transform transition-all duration-300 ease-in-out overflow-y-auto">
                <button onclick="document.getElementById('editModal').classList.add('hidden')" class="absolute top-5 right-5 text-gray-400 hover:text-gray-700 transition text-2xl font-bold">
                    &times;
                </button>
                <div class="text-center mb-8">
                    <h2 class="text-3xl font-extrabold text-[#4a7c59] tracking-tight">Edit Account</h2>
                    <p class="text-sm text-gray-500 mt-2">Update the account details below</p>
                </div>
                
                <form method="POST" action="admin-accounts.php" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <input type="hidden" name="edit_id" id="edit_id">
                    <input type="hidden" name="edit_role" id="edit_role">
                    
                    <!-- Personal Information -->
                    <div class="flex flex-col">
                        <label class="text-gray-600 font-semibold mb-1">First Name</label>
                        <input type="text" name="edit_fname" id="edit_fname" placeholder="First Name" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition">
                    </div>
                    
                    <div class="flex flex-col">
                        <label class="text-gray-600 font-semibold mb-1">Initial</label>
                        <input type="text" name="edit_initial" id="edit_initial" placeholder="Initial" maxlength="1" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition">
                    </div>
                    
                    <div class="flex flex-col">
                        <label class="text-gray-600 font-semibold mb-1">Last Name</label>
                        <input type="text" name="edit_lname" id="edit_lname" placeholder="Last Name" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition">
                    </div>
                    
                    <div class="flex flex-col">
                        <label class="text-gray-600 font-semibold mb-1">Email</label>
                        <input type="email" name="edit_email" id="edit_email" placeholder="Email" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition">
                    </div>
                    
                    <div class="flex flex-col">
                        <label class="text-gray-600 font-semibold mb-1">Phone Number</label>
                        <input type="text" name="edit_phone_num" id="edit_phone_num" placeholder="Phone Number" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition">
                    </div>
                    
                    <!-- Account Credentials -->
                    <div class="flex flex-col md:col-span-2">
                        <label class="text-gray-600 font-semibold mb-1">Current Username</label>
                        <div class="px-4 py-3 bg-gray-100 rounded-xl" id="current_username_display"></div>
                        <input type="hidden" name="current_username" id="current_username">
                    </div>
                    
                    <div class="flex flex-col">
                        <label class="text-gray-600 font-semibold mb-1">New Username</label>
                        <input type="text" name="edit_username" id="edit_username" placeholder="Leave blank to keep current" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition">
                    </div>
                    
                    <div class="flex flex-col relative">
                        <label class="text-gray-600 font-semibold mb-1">New Password</label>
                        <input type="password" name="edit_password" id="edit_password" placeholder="Leave blank to keep current" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition">
                        <button type="button" onclick="togglePasswordVisibility('edit_password')" class="absolute right-3 top-10 text-gray-500 hover:text-gray-700">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    
                    <div class="flex flex-col relative">
                        <label class="text-gray-600 font-semibold mb-1">Confirm New Password</label>
                        <input type="password" name="edit_confirm_password" id="edit_confirm_password" placeholder="Required if changing password" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition">
                        <button type="button" onclick="togglePasswordVisibility('edit_confirm_password')" class="absolute right-3 top-10 text-gray-500 hover:text-gray-700">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    
                    <div class="col-span-1 md:col-span-2">
                        <button type="submit" name="update_account" class="w-full bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-3 rounded-xl font-semibold transition-all flex items-center justify-center gap-2">
                            <i class="fas fa-save"></i> Update Account
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Accounts Table -->
        <div id="accountsSection" class="overflow-x-auto max-h-[500px] overflow-y-auto bg-white shadow-lg rounded-lg border border-[#aabf8b]">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-[#4a7c59] text-white uppercase tracking-wider text-xs sticky top-0 z-10">
                    <tr>
                        <th class="px-6 py-4">Full Name</th>
                        <th class="px-6 py-4">Role</th>
                        <th class="px-6 py-4">Username</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Phone</th>
                        <th class="px-6 py-4 text-center">Account Status</th>
                        <th class="px-6 py-4 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (!empty($accounts)): ?>
                        <?php foreach ($accounts as $account): ?>
                            <?php 
                            $name = $account['acc_fname'] . 
                                   ($account['acc_initial'] ? ' ' . $account['acc_initial'] . '.' : '') . 
                                   ' ' . $account['acc_lname'];
                            ?>
                            <tr class="hover:bg-cyan-50">
                                <td class="px-6 py-4"><?= htmlspecialchars($name) ?></td>
                                <td class="px-6 py-4"><?= htmlspecialchars($account['acc_role']) ?></td>
                                <td class="px-6 py-4"><?= htmlspecialchars($account['acc_username']) ?></td>
                                <td class="px-6 py-4"><?= htmlspecialchars($account['acc_email']) ?></td>
                                <td class="px-6 py-4"><?= htmlspecialchars($account['acc_phone_num']) ?></td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-block px-2 py-1 rounded-full text-xs font-semibold <?= $account['acc_status'] == 'Active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                        <?= htmlspecialchars($account['acc_status']) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center space-x-2">
                                    <!-- Edit button -->
                                    <button class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-md transition-all" 
                                        onclick="showEditModal(
                                            '<?= $account['acc_id'] ?>',
                                            '<?= $account['acc_role'] ?>',
                                            '<?= addslashes($account['acc_fname']) ?>',
                                            '<?= addslashes($account['acc_initial']) ?>',
                                            '<?= addslashes($account['acc_lname']) ?>',
                                            '<?= addslashes($account['acc_username']) ?>',
                                            '<?= addslashes($account['acc_email']) ?>',
                                            '<?= addslashes($account['acc_phone_num']) ?>'
                                        )">
                                        <i class="fas fa-edit mr-1"></i> Edit
                                    </button>
                                    
                                    <!-- Toggle Status button -->
                                    <form method="POST" class="inline">
                                        <input type="hidden" name="account_id" value="<?= $account['acc_id'] ?>">
                                        <input type="hidden" name="current_status" value="<?= $account['acc_status'] ?>">
                                        <?php if ($account['acc_status'] == 'Active'): ?>
                                            <button type="submit" name="toggle_status" class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-md transition-all">
                                                <i class="fas fa-ban mr-1"></i> Deactivate
                                            </button>
                                        <?php else: ?>
                                            <button type="submit" name="toggle_status" class="bg-green-500 hover:bg-green-600 text-white px-3 py-2 rounded-md transition-all">
                                                <i class="fas fa-check mr-1"></i> Activate
                                            </button>
                                        <?php endif; ?>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">No accounts found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Logs Table -->
        <div id="logsSection" class="hidden overflow-x-auto max-h-[500px] overflow-y-auto bg-white shadow-lg rounded-lg border border-[#aabf8b]">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-[#4a7c59] text-white uppercase tracking-wider text-xs sticky top-0 z-10">
                    <tr>
                        <th class="px-6 py-4">User</th>
                        <th class="px-6 py-4">Username</th>
                        <th class="px-6 py-4">Login Time</th>
                        <th class="px-6 py-4">Logout Time</th>
                        <th class="px-6 py-4">Duration</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (!empty($logs)): ?>
                        <?php foreach ($logs as $log): ?>
                            <tr class="hover:bg-cyan-50">
                                <td class="px-6 py-4"><?= htmlspecialchars($log['acc_fname'] . ' ' . $log['acc_lname']) ?></td>
                                <td class="px-6 py-4"><?= htmlspecialchars($log['acc_username']) ?></td>
                                <td class="px-6 py-4"><?= htmlspecialchars($log['login_time']) ?></td>
                                <td class="px-6 py-4"><?= htmlspecialchars($log['logout_time'] ?: 'Still logged in') ?></td>
                                <td class="px-6 py-4">
                                    <?php 
                                    if ($log['logout_time']) {
                                        $login = new DateTime($log['login_time']);
                                        $logout = new DateTime($log['logout_time']);
                                        $interval = $login->diff($logout);
                                        echo $interval->format('%Hh %Im %Ss');
                                    } else {
                                        echo '-';
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">No logs found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

<script src="../../assets/js/admin/accounts.js"></script>
</body>
</html>