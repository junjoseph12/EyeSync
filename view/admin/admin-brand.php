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
    $user_id = $_SESSION['user_id'];
    $user_role = $_SESSION['role'];

    if (!isset($_SESSION['user_id'])) {
        echo "<script>
            alert('No account is logged in.');
            window.location.href = '../../processor/logout.php';
        </script>";
        exit();
    }
    $user_name = $_SESSION['firstname'];
    $user_id = $_SESSION['user_id'];
    $user_role = $_SESSION['role'];

    require_once __DIR__ . '/../../processor/Brand.php';

    error_reporting(E_ALL & ~E_WARNING);
    $brand = new Brand();
    $brand->handleFormSubmission();

    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $sort = isset($_GET['sort']) ? $_GET['sort'] : 'name_asc';
    $brands = $brand->getBrands($search, $sort);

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
                <h1 class="text-4xl font-bold relative z-10">Manage Brands</h1>
                <p class="text-[#e3f0e9] mt-2 relative z-10">
                    <i class="fas fa-calendar-day mr-2"></i> <?php echo date("l, F j, Y"); ?>
                </p>
            </div>
            
            <?php if (isset($_SESSION['message'])): ?>
                <div class="mb-4 p-4 rounded-lg <?= $_SESSION['message_type'] === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                    <?= $_SESSION['message'] ?>
                </div>
                <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
            <?php endif; ?>

            <div class="max-w-7xl mx-auto">
                <!-- Search and Add Brand Section -->
                <div class="flex justify-between items-center mb-6">
                    <form method="GET" action="admin-brand.php" class="flex items-center gap-2">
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
                        
                        <!-- Sort Dropdown -->
                        <div class="relative">
                            <select name="sort" onchange="this.form.submit()" class="appearance-none bg-[#f0f7f4] border border-[#aabf8b] rounded-full pl-4 pr-8 py-2 focus:outline-none focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59] text-[#2f4f4f] cursor-pointer transition-all">
                                <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Name (A-Z)</option>
                                <option value="name_desc" <?= $sort === 'name_desc' ? 'selected' : '' ?>>Name (Z-A)</option>
                                <option value="id_asc" <?= $sort === 'id_asc' ? 'selected' : '' ?>>ID (Ascending)</option>
                                <option value="id_desc" <?= $sort === 'id_desc' ? 'selected' : '' ?>>ID (Descending)</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-[#4a7c59]">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/>
                                </svg>
                            </div>
                        </div>
                    </form>
                    
                    <button onclick="openAddBrandModal()" class="bg-[#4a7c59] hover:bg-[#3a6a49] text-white px-4 py-2 rounded-full shadow whitespace-nowrap transition-all flex items-center">
                        <i class="fas fa-plus mr-2"></i> Add Brand
                    </button>
                </div>

                
                <!-- Tab Navigation -->
                <div class="flex border-b border-gray-200 mb-6">
                    <a href="admin-items.php" class="px-4 py-2 font-medium text-gray-500 hover:text-[#4a7c59]">Items</a>
                    <a href="admin-brand.php" class="px-4 py-2 font-medium text-[#4a7c59] border-b-2 border-[#4a7c59]">Brand</a>
                    <a href="admin-supplier.php" class="px-4 py-2 font-medium text-gray-500 hover:text-[#4a7c59]">Supplier</a>
                    <div class="flex-grow"></div>
                    <a href="admin-item-history.php" class="px-4 py-2 font-medium text-gray-500 hover:text-[#4a7c59]">Items History</a>
                </div>


                <!-- Add Brand Modal -->
                <div id="addBrandModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-sm transition-all">
                    <div class="relative w-full max-w-4xl max-h-screen overflow-y-auto bg-white rounded-3xl shadow-xl border border-cyan-300 p-6 animate-fade-in scale-95 hover:scale-100 transform transition-all duration-300 ease-in-out">
                        <button onclick="closeAddBrandModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 text-3xl font-bold">
                            &times;
                        </button>

                        <div class="text-center mb-6">
                            <h2 class="text-3xl font-extrabold text-[#2f4f4f] tracking-tight">
                                <i class="fas fa-plus"></i> Add New Brand
                            </h2>
                            <p class="text-md text-gray-500 mt-2">Fill out the form to add a new brand.</p>
                        </div>

                        <form method="POST" action="admin-brand.php" class="space-y-4">
                            <div>
                                <label class="block text-gray-500 font-medium mb-1">Brand Name</label>
                                <input type="text" name="brd_name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            </div>

                            <div class="flex justify-center mt-4">
                                <button type="submit" name="add_brand" class="w-full bg-[#4a7c59] hover:bg-[#3a6a49] text-white px-4 py-3 rounded-lg font-medium transition-all flex items-center justify-center gap-2">
                                    <i class="fas fa-check-circle"></i> Save Brand
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Brand Table -->
                <div class="overflow-x-auto max-h-[500px] overflow-y-auto bg-white shadow-lg rounded-lg border border-gray-200">
                    <table class="min-w-full text-sm text-left">
                        <thead class="bg-[#4a7c59] text-white uppercase tracking-wider text-xs sticky top-0 z-10">
                            <tr>
                                <th class="px-6 py-4 text-left">Brand ID</th>
                                <th class="px-6 py-4 text-left">Brand Name</th>
                                <th class="px-6 py-4 text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if (!empty($brands)) : ?>
                                <?php foreach ($brands as $brandItem) : ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= htmlspecialchars($brandItem['brd_id']) ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= htmlspecialchars($brandItem['brd_name']) ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="openEditModal('<?= $brandItem['brd_id'] ?>', '<?= htmlspecialchars($brandItem['brd_name'], ENT_QUOTES) ?>')" 
                                                    class="text-[#4a7c59] hover:text-[#3a6a49] mr-2"> <i class="fas fa-pen-to-square text-blue-600"></i>
                                                Edit
                                            </button>
                                            <form method="POST" action="admin-brand.php" class="inline">
                                                <input type="hidden" name="brd_id" value="<?= $brandItem['brd_id'] ?>">
                                                <button type="submit" name="delete_brand" 
                                                        class="text-red-600 hover:text-red-900"
                                                        onclick="return confirm('Are you sure you want to delete this brand?')" class="text-red-600 hover:text-red-800"><i class="fas fa-trash text-red-600"></i>
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="3" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">No brands found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Edit Brand Modal -->
    <div id="editModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-sm transition-all">
        <div class="relative w-full max-w-2xl bg-white rounded-3xl shadow-xl border border-cyan-300 p-6 animate-fade-in">
            <button onclick="closeEditModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 text-3xl font-bold">
                &times;
            </button>
            <div class="text-center mb-6">
                <h2 class="text-3xl font-extrabold text-[#2f4f4f] tracking-tight">
                    <i class="fas fa-pen-to-square mr-2"></i> Edit Brand
                </h2>
                <p class="text-md text-gray-500 mt-2">Update the brand details below.</p>
            </div>

            <form method="POST" action="admin-brand.php" class="space-y-4">
                <input type="hidden" name="brd_id" id="edit_brd_id">
                
                <div>
                    <label class="block text-gray-500 font-medium mb-1">Brand Name</label>
                    <input type="text" name="brd_name" id="edit_brd_name" required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                </div>
                
                <div class="flex justify-center space-x-4 mt-6">
                    <button type="submit" name="update_brand" 
                            class="w-full bg-[#4a7c59] hover:bg-[#3a6a49] text-white px-4 py-3 rounded-lg font-medium transition-all flex items-center justify-center gap-2">
                        <i class="fas fa-check-circle"></i>
                        <span>Update Brand</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Modal functions
        function openAddBrandModal() {
            document.getElementById("addBrandModal").classList.remove("hidden");
            document.body.classList.add("overflow-hidden");
        }

        function closeAddBrandModal() {
            document.getElementById("addBrandModal").classList.add("hidden");
            document.body.classList.remove("overflow-hidden");
        }

        function openEditModal(id, name) {
            document.getElementById("edit_brd_id").value = id;
            document.getElementById("edit_brd_name").value = name;
            document.getElementById("editModal").classList.remove("hidden");
            document.body.classList.add("overflow-hidden");
        }

        function closeEditModal() {
            document.getElementById("editModal").classList.add("hidden");
            document.body.classList.remove("overflow-hidden");
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            const addModal = document.getElementById('addBrandModal');
            const editModal = document.getElementById('editModal');
            
            if (event.target == addModal) {
                closeAddBrandModal();
            }
            if (event.target == editModal) {
                closeEditModal();
            }
        }
    </script>

<script>
    const urlParams = new URLSearchParams(window.location.search);
    const status = urlParams.get('status');
    const message = urlParams.get('message');

    if (status && message) {
        Swal.fire({
            icon: status === 'success' ? 'success' : 'error',
            title: status === 'success' ? 'Success' : 'Error',
            text: decodeURIComponent(message),
            confirmButtonColor: status === 'success' ? '#3085d6' : '#d33'
        }).then(() => {
            // Clean up URL after showing the alert
            window.history.replaceState(null, '', window.location.pathname);
        });
    }
</script>
</body>
</html>