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

    require_once __DIR__ . '/../../processor/Inventory.php';
    error_reporting(E_ALL & ~E_WARNING);

    $inventory = new Inventory();
    $inventory->handleRequest();

    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $sort = isset($_GET['sort']) ? $_GET['sort'] : 'name_asc';

    $brands = $inventory->getBrands();
    $suppliers = $inventory->getSuppliers();
    $items = $inventory->getItems($search, $sort); 
    $categories = ['Frames', 'Lenses', 'Contact Lenses'];

    // Check for success messages from URL parameters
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
            ::-webkit-scrollbar-thumb { background-color: #4a7c59; border-radius: 8px; }
            ::-webkit-scrollbar-track { background-color:#e1e1e1 }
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
                    <h1 class="text-4xl font-bold relative z-10">Manage Items</h1>
                    <p class="text-[#e3f0e9] mt-2 relative z-10">
                        <i class="fas fa-calendar-day mr-2"></i> <?php echo date("l, F j, Y"); ?>
                    </p>
                </div>
                <div class="max-w-7xl mx-auto">
                    <div class="flex justify-between items-center mb-6">
                        <form method="GET" action="admin-items.php" class="flex items-center gap-2">
                            <div class="relative flex-grow">
                                <input type="text" name="search" placeholder="Search by ID or Name..." value="<?= htmlspecialchars($search) ?>" class="pl-10 pr-4 py-2 border border-[#aabf8b] rounded-full focus:outline-none focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59] w-full bg-[#f0f7f4]">
                                <svg class="absolute left-3 top-2.5 h-5 w-5 text-[#4a7c59]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <button type="submit" class="bg-[#4a7c59] hover:bg-[#3a6a49] text-white px-4 py-2 rounded-full shadow transition-all whitespace-nowrap">
                                <i class="fas fa-search mr-1"></i> Search
                            </button>
                            
                            <div class="relative">
                                <select name="sort" onchange="this.form.submit()" class="appearance-none bg-[#f0f7f4] border border-[#aabf8b] rounded-full pl-4 pr-8 py-2 focus:outline-none focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59] text-[#2f4f4f] cursor-pointer transition-all">
                                    <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Name (A-Z)</option>
                                    <option value="name_desc" <?= $sort === 'name_desc' ? 'selected' : '' ?>>Name (Z-A)</option>
                                    <option value="brand_asc" <?= $sort === 'brand_asc' ? 'selected' : '' ?>>Brand (A-Z)</option>
                                    <option value="brand_desc" <?= $sort === 'brand_desc' ? 'selected' : '' ?>>Brand (Z-A)</option>
                                    <option value="category_asc" <?= $sort === 'category_asc' ? 'selected' : '' ?>>Category (A-Z)</option>
                                    <option value="category_desc" <?= $sort === 'category_desc' ? 'selected' : '' ?>>Category (Z-A)</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-[#4a7c59]">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/>
                                    </svg>
                                </div>
                            </div>
                        </form>
                        
                        <button onclick="openAddInventoryModal()" class="bg-[#4a7c59] hover:bg-[#3a6a49] text-white px-4 py-2 rounded-full shadow whitespace-nowrap transition-all flex items-center">
                            <i class="fas fa-plus mr-2"></i> Add Item
                        </button>            
                    </div>

                    <!-- Tab Navigation -->
                    <div class="flex border-b border-gray-200 mb-6">
                        <a href="admin-items.php" class="px-4 py-2 font-medium text-[#4a7c59] border-b-2 border-[#4a7c59]">Items</a>
                        <a href="admin-brand.php" class="px-4 py-2 font-medium text-gray-500 hover:text-[#4a7c59]">Brand</a>
                        <a href="admin-supplier.php" class="px-4 py-2 font-medium text-gray-500 hover:text-[#4a7c59]">Supplier</a>
                        <div class="flex-grow"></div>
                        <a href="admin-item-history.php" class="px-4 py-2 font-medium text-gray-500 hover:text-[#4a7c59]">Items History</a>
                    </div>

                    <div class="overflow-x-auto max-h-[500px] overflow-y-auto bg-white shadow-lg rounded-lg border border-gray-200">
                        <table class="min-w-full text-sm text-left">
                            <thead class="bg-[#4a7c59] text-white uppercase tracking-wider text-xs sticky top-0 z-10">
                                <tr>
                                    <th class="px-6 py-4 text-left">Item ID</th>
                                    <th class="px-6 py-4 text-left">Name</th>
                                    <th class="px-6 py-4 text-left">Category</th>
                                    <th class="px-6 py-4 text-left">Description</th>
                                    <th class="px-6 py-4 text-left">Quantity</th>
                                    <th class="px-6 py-4 text-left">Price</th>
                                    <th class="px-6 py-4 text-left">Original Price</th>
                                    <th class="px-6 py-4 text-left">Promo</th>
                                    <th class="px-6 py-4 text-left">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-700">
                                <?php if ($items && count($items) > 0): ?>
                                    <?php foreach ($items as $item): ?>
                                        <tr class="border-b hover:bg-[#f0f7f4]">
                                            <td class="px-6 py-4"><?= htmlspecialchars($item['item_id']) ?></td>
                                            <td class="px-6 py-4"><?= htmlspecialchars($item['item_name']) ?></td>
                                            <td class="px-6 py-4"><?= htmlspecialchars($item['item_category']) ?></td>
                                            <td class="px-6 py-4"><?= htmlspecialchars($item['item_description']) ?></td>
                                            <td class="px-6 py-4"><?= htmlspecialchars($item['item_quantity']) ?></td>
                                            <td class="px-6 py-4">₱<?= number_format($item['item_price'], 2) ?></td>
                                            <td class="px-6 py-4">₱<?= number_format($item['item_orig_price'], 2) ?></td>
                                            <td class="px-6 py-4"><?= htmlspecialchars($item['item_promo']) == 'Y' ? 'Yes' : 'No' ?></td>
                                            <td class="px-6 py-4">
                                                <button onclick="openEditModal(
                                                    '<?= htmlspecialchars($item['item_id']) ?>',
                                                    '<?= htmlspecialchars($item['item_name']) ?>',
                                                    '<?= htmlspecialchars($item['item_category']) ?>',
                                                    '<?= htmlspecialchars($item['item_quantity']) ?>',
                                                    '<?= htmlspecialchars($item['item_price']) ?>',
                                                    '<?= htmlspecialchars($item['item_orig_price']) ?>',
                                                    '<?= htmlspecialchars($item['item_promo']) ?>',
                                                    '<?= htmlspecialchars($item['brd_id']) ?>',
                                                    '<?= htmlspecialchars($item['supp_id']) ?>',
                                                    '<?= htmlspecialchars($item['item_lens_types'] ?? '') ?>',
                                                    '<?= htmlspecialchars($item['item_description'] ?? '') ?>'
                                                )" class="text-[#4a7c59] hover:text-[#3a6a49] mr-2"> <i class="fas fa-pen-to-square text-blue-600"></i> Edit</button>
                                                <button onclick="confirmDelete('<?= htmlspecialchars($item['item_id']) ?>', '<?= htmlspecialchars($item['item_name']) ?>', '<?= htmlspecialchars($item['item_category']) ?>')" class="text-red-600 hover:text-red-800"><i class="fas fa-trash text-red-600"></i> Delete</button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="9" class="text-center px-6 py-4">No items found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Add Item Modal -->
                <div id="addInventoryModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-sm transition-all">
                    <div class="relative w-full max-w-4xl max-h-screen overflow-y-auto bg-white rounded-3xl shadow-xl border border-[#aabf8b] p-6 animate-fade-in">
                        <button onclick="closeAddInventoryModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 text-3xl font-bold">
                            &times;
                        </button>

                        <div class="text-center mb-6">
                            <h2 class="text-3xl font-extrabold text-[#2f4f4f] tracking-tight">
                                <i class="fas fa-plus"></i> Add New Inventory Item
                            </h2>

                            <p class="text-md text-gray-500 mt-2">Fill out the form to add a new inventory item.</p>
                        </div>
                        
                        <form method="POST" action="admin-items.php" class="grid grid-cols-1 md:grid-cols-2 gap-6 text-base" id="addItemForm">
                            <!-- Item Name -->
                            <div>
                                <label class="block text-gray-500 font-medium mb-1">Item ID</label>
                                <input type="text" name="item_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            </div>

                            <!-- Item Name -->
                            <div>
                                <label class="block text-gray-500 font-medium mb-1">Item Name</label>
                                <input type="text" name="item_name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            </div>

                            <!-- Quantity -->
                            <div>
                                <label class="block text-gray-500 font-medium mb-1">Quantity</label>
                                <input type="number" name="item_quantity" required min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            </div>

                            <!-- Price -->
                            <div>
                                <label class="block text-gray-500 font-medium mb-1">Price</label>
                                <input type="number" step="0.01" name="item_price" required min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            </div>

                            <!-- Original Price -->
                            <div>
                                <label class="block text-gray-500 font-medium mb-1">Original Price</label>
                                <input type="number" step="0.01" name="item_orig_price" required min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            </div>

                            <!-- Category -->
                            <div>
                                <label class="block text-gray-500 font-medium mb-1">Category</label>
                                <select name="item_category" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    <option value="" disabled selected>Select Category</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Brand -->
                            <div>
                                <label class="block text-gray-500 font-medium mb-1">Brand</label>
                                <select name="item_brand" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    <option value="" disabled selected>Select Brand</option>
                                    <?php foreach ($brands as $brand): ?>
                                        <option value="<?= $brand['brd_id'] ?>"><?= htmlspecialchars($brand['brd_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Supplier -->
                            <div>
                                <label class="block text-gray-500 font-medium mb-1">Supplier</label>
                                <select name="item_supplier" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    <option value="" disabled selected>Select Supplier</option>
                                    <?php foreach ($suppliers as $supplier): ?>
                                        <option value="<?= $supplier['supp_id'] ?>"><?= htmlspecialchars($supplier['supp_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Promo -->
                            <div>
                                <label class="block text-gray-500 font-medium mb-1">Promo Item</label>
                                <select name="item_promo" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    <option value="N">No</option>
                                    <option value="Y">Yes</option>
                                </select>
                            </div>

                            <!-- Description -->
                            <div class="md:col-span-2">
                                <label class="block text-gray-500 font-medium mb-1">Description</label>
                                <textarea name="item_description" required class="w-full px-4 py-2 border border-gray-300 rounded-lg"></textarea>
                            </div>

                            <!-- Lens Type Checkboxes -->
                            <div class="md:col-span-2 border-t border-gray-200 pt-4">
                                <h3 class="text-lg font-semibold text-gray-700 mb-2">Additional Details</h3>
                                <label class="block text-gray-500 font-medium mb-2">Lens Type (Choose multiple)</label>
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                                    <label class="flex items-center"><input type="checkbox" name="lens_types[]" value="Anti-Radiation" class="mr-2"> Anti-Radiation</label>
                                    <label class="flex items-center"><input type="checkbox" name="lens_types[]" value="UV" class="mr-2"> UV</label>
                                    <label class="flex items-center"><input type="checkbox" name="lens_types[]" value="Blue Light" class="mr-2"> Blue Light</label>
                                    <label class="flex items-center"><input type="checkbox" name="lens_types[]" value="Photochromic" class="mr-2"> Photochromic</label>
                                    <label class="flex items-center"><input type="checkbox" name="lens_types[]" value="Polarized" class="mr-2"> Polarized</label>
                                    <label class="flex items-center"><input type="checkbox" name="lens_types[]" value="Anti-Reflective" class="mr-2"> Anti-Reflective</label>
                                    <label class="flex items-center"><input type="checkbox" name="lens_types[]" value="Scratch-Resistant" class="mr-2"> Scratch-Resistant</label>
                                    <label class="flex items-center"><input type="checkbox" name="lens_types[]" value="Plain" class="mr-2"> Plain</label>
                                </div>
                            </div>

                            <!-- Submit -->
                            <div class="md:col-span-2 flex justify-center mt-4">
                                <button type="submit" name="add_inventory" class="w-full bg-[#4a7c59] hover:bg-[#3a6a49] text-white px-4 py-3 rounded-lg font-medium transition-all flex items-center justify-center gap-2">
                                    <i class="fas fa-check-circle"></i> Save Item
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Edit Item Modal -->
                <div id="editModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-sm transition-all">
                    <div class="relative w-full max-w-4xl max-h-screen overflow-y-auto bg-white rounded-3xl shadow-xl border border-[#aabf8b] p-6 animate-fade-in">
                        <button onclick="closeEditModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 text-3xl font-bold">
                            &times;
                        </button>

                        <div class="text-center mb-6">
                            <h2 class="text-3xl font-extrabold text-[#2f4f4f] tracking-tight">
                                <i class="fas fa-pen-to-square"></i> Edit Inventory Item
                            </h2>
                            <p class="text-md text-gray-500 mt-2">Update the form to edit the inventory item.</p>
                        </div>

                        <form method="POST" action="admin-items.php" class="grid grid-cols-1 md:grid-cols-2 gap-6 text-base" id="editItemForm">
                            <input type="hidden" name="item_id" id="edit_item_id">

                            <!-- Item Name -->
                            <div>
                                <label class="block text-gray-500 font-medium mb-1">Item Name</label>
                                <input type="text" name="item_name" id="edit_item_name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            </div>

                            <!-- Quantity -->
                            <div>
                                <label class="block text-gray-500 font-medium mb-1">Quantity</label>
                                <input type="number" name="item_quantity" id="edit_item_quantity" required min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            </div>

                            <!-- Price -->
                            <div>
                                <label class="block text-gray-500 font-medium mb-1">Price</label>
                                <input type="number" step="0.01" name="item_price" id="edit_item_price" required min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            </div>

                            <!-- Original Price -->
                            <div>
                                <label class="block text-gray-500 font-medium mb-1">Original Price</label>
                                <input type="number" step="0.01" name="item_orig_price" id="edit_item_orig_price" required min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            </div>

                            <!-- Category -->
                            <div>
                                <label class="block text-gray-500 font-medium mb-1">Category</label>
                                <select name="item_category" id="edit_item_category" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    <option value="" disabled>Select Category</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Brand -->
                            <div>
                                <label class="block text-gray-500 font-medium mb-1">Brand</label>
                                <select name="item_brand" id="edit_item_brand" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    <option value="" disabled>Select Brand</option>
                                    <?php foreach ($brands as $brand): ?>
                                        <option value="<?= $brand['brd_id'] ?>"><?= htmlspecialchars($brand['brd_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Supplier -->
                            <div>
                                <label class="block text-gray-500 font-medium mb-1">Supplier</label>
                                <select name="item_supplier" id="edit_item_supplier" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    <option value="" disabled>Select Supplier</option>
                                    <?php foreach ($suppliers as $supplier): ?>
                                        <option value="<?= $supplier['supp_id'] ?>"><?= htmlspecialchars($supplier['supp_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Promo -->
                            <div>
                                <label class="block text-gray-500 font-medium mb-1">Promo Item</label>
                                <select name="item_promo" id="edit_item_promo" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    <option value="N">No</option>
                                    <option value="Y">Yes</option>
                                </select>
                            </div>

                            <!-- Description -->
                            <div class="md:col-span-2">
                                <label class="block text-gray-500 font-medium mb-1">Description</label>
                                <textarea name="item_description" id="edit_item_description" required class="w-full px-4 py-2 border border-gray-300 rounded-lg"></textarea>
                            </div>

                            <!-- Lens Type Checkboxes -->
                            <div class="md:col-span-2 border-t border-gray-200 pt-4">
                                <h3 class="text-lg font-semibold text-gray-700 mb-2">Additional Details</h3>
                                <label class="block text-gray-500 font-medium mb-2">Lens Type (Choose multiple)</label>
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                                    <label class="flex items-center"><input type="checkbox" name="lens_types[]" value="Anti-Radiation" class="mr-2"> Anti-Radiation</label>
                                    <label class="flex items-center"><input type="checkbox" name="lens_types[]" value="UV" class="mr-2"> UV</label>
                                    <label class="flex items-center"><input type="checkbox" name="lens_types[]" value="Blue Light" class="mr-2"> Blue Light</label>
                                    <label class="flex items-center"><input type="checkbox" name="lens_types[]" value="Photochromic" class="mr-2"> Photochromic</label>
                                    <label class="flex items-center"><input type="checkbox" name="lens_types[]" value="Polarized" class="mr-2"> Polarized</label>
                                    <label class="flex items-center"><input type="checkbox" name="lens_types[]" value="Anti-Reflective" class="mr-2"> Anti-Reflective</label>
                                    <label class="flex items-center"><input type="checkbox" name="lens_types[]" value="Scratch-Resistant" class="mr-2"> Scratch-Resistant</label>
                                    <label class="flex items-center"><input type="checkbox" name="lens_types[]" value="Plain" class="mr-2"> Plain</label>
                                </div>
                            </div>

                            <!-- Submit -->
                            <div class="md:col-span-2 flex justify-center mt-4">
                                <button type="submit" name="update_inventory" class="w-full bg-[#4a7c59] hover:bg-[#3a6a49] text-white px-4 py-3 rounded-lg font-medium transition-all flex items-center justify-center gap-2">
                                    <i class="fas fa-check-circle"></i> Update Item
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>


        <script>
            // Modal functions
            function openAddInventoryModal() {
                document.getElementById('addInventoryModal').classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function closeAddInventoryModal() {
                document.getElementById('addInventoryModal').classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }

            function openEditModal(itemId, itemName, itemCategory, itemQuantity, itemPrice, itemOrigPrice, itemPromo, brandId, supplierId, lensTypes, itemDescription) {
                // Set basic values
                document.getElementById('edit_item_id').value = itemId;
                document.getElementById('edit_item_name').value = itemName;
                document.getElementById('edit_item_quantity').value = itemQuantity;
                document.getElementById('edit_item_price').value = itemPrice;
                document.getElementById('edit_item_orig_price').value = itemOrigPrice;
                document.getElementById('edit_item_promo').value = itemPromo;
                document.getElementById('edit_item_category').value = itemCategory;
                document.getElementById('edit_item_brand').value = brandId;
                document.getElementById('edit_item_supplier').value = supplierId;
                document.getElementById('edit_item_description').value = itemDescription || '';

                // Handle lens types checkboxes
                const lensTypesArray = lensTypes ? lensTypes.split(',') : [];
                document.querySelectorAll('#editModal input[name="lens_types[]"]').forEach(checkbox => {
                    checkbox.checked = lensTypesArray.includes(checkbox.value);
                });

                // Show modal
                document.getElementById('editModal').classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function closeEditModal() {
                document.getElementById('editModal').classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }

            // Close modals when clicking outside
            window.addEventListener('click', function(event) {
                if (event.target.id === 'addInventoryModal') {
                    closeAddInventoryModal();
                }
                if (event.target.id === 'editModal') {
                    closeEditModal();
                }
            });

            // Close modals with Escape key
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    if (!document.getElementById('addInventoryModal').classList.contains('hidden')) {
                        closeAddInventoryModal();
                    }
                    if (!document.getElementById('editModal').classList.contains('hidden')) {
                        closeEditModal();
                    }
                }
            });

            // Delete confirmation with SweetAlert
            function confirmDelete(itemId, itemName, itemCategory) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Create a form and submit it
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = 'admin-items.php';
                        
                        // Add item_id
                        const idInput = document.createElement('input');
                        idInput.type = 'hidden';
                        idInput.name = 'item_id';
                        idInput.value = itemId;
                        
                        // Add item_name
                        const nameInput = document.createElement('input');
                        nameInput.type = 'hidden';
                        nameInput.name = 'item_name';
                        nameInput.value = itemName;
                        
                        // Add item_category
                        const categoryInput = document.createElement('input');
                        categoryInput.type = 'hidden';
                        categoryInput.name = 'item_category';
                        categoryInput.value = itemCategory;
                        
                        // Add delete flag
                        const deleteInput = document.createElement('input');
                        deleteInput.type = 'hidden';
                        deleteInput.name = 'delete_item';
                        deleteInput.value = '1';
                        
                        form.appendChild(idInput);
                        form.appendChild(nameInput);
                        form.appendChild(categoryInput);
                        form.appendChild(deleteInput);
                        document.body.appendChild(form);
                        form.submit();
                    }
                });
            }

            // Check for success messages and show SweetAlert
            document.addEventListener('DOMContentLoaded', function() {
                const urlParams = new URLSearchParams(window.location.search);
                const success = urlParams.get('success');
                const error = urlParams.get('error');
                
                if (success === 'added') {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Item added successfully',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        // Remove the success parameter from URL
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
                        // Remove the success parameter from URL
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
                        // Remove the success parameter from URL
                        const newUrl = window.location.pathname + window.location.search.replace(/[?&]success=deleted/, '');
                        history.replaceState(null, '', newUrl);
                    });
                }
                if (error === 'item_exists') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Item ID Conflict',
                        text: '<?php echo isset($_SESSION["error_message"]) ? addslashes($_SESSION["error_message"]) : ""; ?>',
                        confirmButtonColor: '#3085d6',
                    }).then(() => {
                        const newUrl = window.location.pathname + window.location.search.replace(/[?&]error=item_exists/, '');
                        history.replaceState(null, '', newUrl);
                        <?php unset($_SESSION['error_message']); ?>
                    });
                }
            });
        </script>
    </body>
</html>