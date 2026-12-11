<?php
    if (session_status() != PHP_SESSION_ACTIVE) {
        @session_start();
    }

    if (!isset($_SESSION['user_id'])) {
        echo "<script>
            alert('No account is logged in.');
            window.location.href = '../../processor/logout.php';
        </script>";
        exit();
    }
    $user_name = $_SESSION['firstname'];

    require_once __DIR__ . '/../../processor/Inventory.php';

    error_reporting(E_ALL & ~E_WARNING);

    $inventory = new Inventory();
    $inventory->handleRequest();

    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $sort = isset($_GET['sort']) ? $_GET['sort'] : 'date_desc';

    $itemHistory = $inventory->getItemHistory($search, $sort);
    $success = isset($_GET['success']) ? $_GET['success'] : '';

    date_default_timezone_set('Asia/Manila');
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Admin - EyeSync</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
        <style>
            .sidebar-icon { color: #aabf8b; }
            body { font-family: 'Poppins', sans-serif; }
            @keyframes fade-in {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .animate-fade-in { animation: fade-in 0.4s ease-out forwards; }
            ::-webkit-scrollbar { width: 8px; }
            ::-webkit-scrollbar-thumb { background-color: #4b6d7e; border-radius: 8px; }
            ::-webkit-scrollbar-track { background-color: #e1e1e1; }
        </style>
    </head>
    <body class="bg-[#f0f7f4] text-gray-900">
        <div class="flex h-screen">
            <aside class="w-64 bg-[#2f4f4f] text-white h-screen p-6 space-y-8 shadow-md sticky top-0">
            <div class="flex items-center space-x-3">
                <i class="fas fa-eye text-3xl text-[#aabf8b]"></i>
                <h2 class="text-2xl font-bold">EyeSync</h2>
            </div>
            <p class="text-xs font-semibold text-[#aabf8b]">Hi, <?php echo $user_name; ?></p>
            <hr class="border-[#4a7c59] mt-2">
            <nav class="space-y-4">
                <a href="dashboard.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#3a5a5a] transition-all">
                    <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
                </a>
                <a href="patients.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#3a5a5a] transition-all">
                    <i class="fas fa-user-circle mr-3 sidebar-icon"></i> Patients
                </a>
                <a href="appointments.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#3a5a5a] transition-all">
                    <i class="fas fa-calendar-check mr-3 sidebar-icon"></i> Appointments
                </a>
                <a href="sales.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#3a5a5a] transition-all">
                    <i class="fas fa-receipt mr-3 sidebar-icon"></i> Transactions
                </a>
                <a href="admin-items.php" class="flex items-center px-4 py-3 rounded-lg bg-[#4a7c59] text-white font-bold hover:bg-[#3a6a49] transition-all">
                    <i class="fas fa-boxes mr-3 sidebar-icon"></i> Inventory
                </a>
                <a href="admin-accounts.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#3a5a5a] transition-all">
                    <i class="fas fa-user-shield mr-3 sidebar-icon"></i> Accounts
                </a>
                <hr class="border-[#4a7c59]">
                <a href="../../processor/logout.php" class="flex items-center px-4 py-3 rounded-lg bg-red-600 hover:bg-red-500 mt-10 text-center transition-all">
                    <i class="fas fa-sign-out-alt mr-3"></i> Log Out
                </a>
            </nav>
        </aside>

            <main class="flex-1 p-10 overflow-y-auto h-full">
                <div class="bg-[#4a7c59] text-white p-6 rounded-lg mb-6 shadow-md relative overflow-hidden">
                    <div class="absolute right-0 top-0 opacity-10">
                        <i class="fas fa-glasses text-[80px] absolute right-20" style="transform: rotate(-5deg);"></i>
                        <i class="fas fa-glasses text-[100px] absolute right-0 top-6" style="transform: rotate(5deg);"></i>
                    </div>
                    <h1 class="text-4xl font-bold relative z-10">Item History Log</h1>
                    <p class="text-[#e3f0e9] mt-2 relative z-10">
                        <i class="fas fa-calendar-day mr-2"></i> <?php echo date("l, F j, Y"); ?>
                    </p>
                </div>
                <div class="max-w-7xl mx-auto">
                    <div class="flex justify-between items-center mb-6">
                        <form method="GET" action="admin-item-history.php" class="flex items-center gap-2">
                            <div class="relative flex-grow">
                                <input type="text" name="search" placeholder="Search by ID or Name..." 
                                    value="<?= htmlspecialchars($search) ?>" 
                                    class="pl-10 pr-4 py-2 border border-[#aabf8b] rounded-full focus:outline-none focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59] w-full bg-[#f0f7f4]">
                                    <svg class="absolute left-3 top-2.5 h-5 w-5 text-[#4a7c59]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                            </div>   
                            <button type="submit" class="bg-[#4a7c59] hover:bg-[#3a6a49] text-white px-4 py-2 rounded-full shadow transition-all whitespace-nowrap">
                                <i class="fas fa-search mr-1"></i> Search
                            </button>
                            
                            <div class="relative">
                                <select name="sort" onchange="this.form.submit()" class="appearance-none bg-[#f0f7f4] border border-[#aabf8b] rounded-full pl-4 pr-8 py-2 focus:outline-none focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59] text-[#2f4f4f] cursor-pointer transition-all">
                                    <option value="date_desc" <?= $sort === 'date_desc' ? 'selected' : '' ?>>Newest First</option>
                                    <option value="date_asc" <?= $sort === 'date_asc' ? 'selected' : '' ?>>Oldest First</option>
                                    <option value="action_asc" <?= $sort === 'action_asc' ? 'selected' : '' ?>>Action (A-Z)</option>
                                    <option value="action_desc" <?= $sort === 'action_desc' ? 'selected' : '' ?>>Action (Z-A)</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/>
                                    </svg>
                                </div>
                            </div>

                            <div class="relative">
                            <select name="action_filter" onchange="this.form.submit()" class="appearance-none bg-[#f0f7f4] border border-[#aabf8b] rounded-full pl-4 pr-8 py-2 focus:outline-none focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59] text-[#2f4f4f] cursor-pointer transition-all">
                                <option value="">All Actions</option>
                                <option value="Added" <?= isset($_GET['action_filter']) && $_GET['action_filter'] === 'Added' ? 'selected' : '' ?>>Added</option>
                                <option value="Updated" <?= isset($_GET['action_filter']) && $_GET['action_filter'] === 'Updated' ? 'selected' : '' ?>>Updated</option>
                                <option value="Deleted" <?= isset($_GET['action_filter']) && $_GET['action_filter'] === 'Deleted' ? 'selected' : '' ?>>Deleted</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/>
                                </svg>
                            </div>
                        </div>
                        </form>
                    </div>

                    <!-- Tab Navigation -->
                    <div class="flex border-b border-gray-200 mb-6">
                        <a href="admin-items.php" class="px-4 py-2 font-medium text-gray-500 hover:text-[#4a7c59]">Items</a>
                        <a href="admin-brand.php" class="px-4 py-2 font-medium text-gray-500 hover:text-[#4a7c59]">Brand</a>
                        <a href="admin-supplier.php" class="px-4 py-2 font-medium text-gray-500 hover:text-[#4a7c59]">Supplier</a>
                        <div class="flex-grow"></div>
                        <a href="admin-item-history.php" class="px-4 py-2 font-medium text-[#4a7c59] border-b-2 border-[#4a7c59]">Items History</a>
                    </div>

                    <div class="overflow-x-auto max-h-[500px] overflow-y-auto bg-white shadow-lg rounded-lg border border-gray-200">
                        <table class="min-w-full text-sm text-left">
                            <thead class="bg-[#4a7c59] text-white uppercase tracking-wider text-xs sticky top-0 z-10">
                                <tr>
                                    <th class="px-6 py-4 text-left">Item ID</th>
                                    <th class="px-6 py-4 text-left">Item Name</th>
                                    <th class="px-6 py-4 text-left">Category</th>
                                    <th class="px-6 py-4 text-left">Action</th>
                                    <th class="px-6 py-4 text-left">Timestamp</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-700">
                                <?php if ($itemHistory && count($itemHistory) > 0): ?>
                                    <?php foreach ($itemHistory as $history): ?>
                                        <tr class="border-b hover:bg-gray-100">
                                            <td class="px-6 py-4"><?= htmlspecialchars($history['item_id']) ?></td>
                                            <td class="px-6 py-4"><?= htmlspecialchars($history['item_name'] ?? 'N/A') ?></td>
                                            <td class="px-6 py-4"><?= htmlspecialchars($history['item_category'] ?? 'N/A') ?></td>
                                            <td class="px-6 py-4">
                                                <span class="px-2 py-1 rounded-full text-xs 
                                                    <?= $history['item_history_action'] === 'Added' ? 'bg-green-100 text-green-800' : 
                                                    ($history['item_history_action'] === 'Updated' ? 'bg-blue-100 text-blue-800' : 
                                                    'bg-red-100 text-red-800') ?>">
                                                    <?= htmlspecialchars($history['item_history_action']) ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4"><?= htmlspecialchars(date('Y-m-d H:i:s', strtotime($history['item_history_date']))) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center px-6 py-4">No history records found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const urlParams = new URLSearchParams(window.location.search);
                const success = urlParams.get('success');
                
                if (success === 'restored') {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Item restored successfully',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        const newUrl = window.location.pathname + window.location.search.replace(/[?&]success=restored/, '');
                        history.replaceState(null, '', newUrl);
                    });
                } else if (success === 'added') {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Item added successfully',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        const newUrl = window.location.pathname + window.location.search.replace(/[?&]success=added/, '');
                        history.replaceState(null, '', newUrl);
                    });
                } else if (success === 'updated') {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Item updated successfully',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        const newUrl = window.location.pathname + window.location.search.replace(/[?&]success=updated/, '');
                        history.replaceState(null, '', newUrl);
                    });
                } else if (success === 'deleted') {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Item deleted successfully',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        const newUrl = window.location.pathname + window.location.search.replace(/[?&]success=deleted/, '');
                        history.replaceState(null, '', newUrl);
                    });
                }
            });
        </script>
    </body>
</html>