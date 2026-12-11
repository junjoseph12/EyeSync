<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $user_name = $_SESSION['firstname'];
    $user_id = $_SESSION['user_id'];

    require_once '../../controller/PatientsController.php';
    $patient = new Patients();
    
    // Get search and sort parameters
    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $sort = isset($_GET['sort']) ? $_GET['sort'] : 'name_asc';
    $patients = $patient->getPatients($search, $sort);

    $medicalRecords = [];
    foreach ($patients as $row) {
        $pat_id = $row['pat_id'];
        $medicalRecords[$pat_id] = $patient->getMedicalRecordsByPatientId($pat_id);
    }

    if (isset($_SESSION['success'])) {
        echo '<div class="alert alert-success animate-fade-in">' . $_SESSION['success'] . '</div>';
        unset($_SESSION['success']);
    }

    if (isset($_SESSION['error'])) {
        echo '<div class="alert alert-danger animate-fade-in">' . $_SESSION['error'] . '</div>';
        unset($_SESSION['error']);
    }

    date_default_timezone_set('Asia/Manila');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff - EyeSync</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
        body { font-family: 'Poppins', sans-serif; }
    </style>
     <link rel="stylesheet" href="../../assets/css/staff/patients.css">
</head>
<body class="bg-[#e3f0e9] text-gray-900">
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-[#2f4f4f] text-white h-screen p-6 space-y-8 shadow-md sticky top-0">
            <div class="flex items-center space-x-3">
                <i class="fas fa-eye text-3xl text-[#aabf8b]"></i>
                <h2 class="text-2xl font-bold">EyeSync</h2>
            </div>
            <p class="text-xs font-semibold text-[#aabf8b]">Hi, <?php echo htmlspecialchars($user_name); ?></p>
            <hr class="border-[#4a7c59] mt-2">
            <nav class="space-y-4">
                <a href="dashboard.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#2f4f4f]/90 transition-all">
                    <i class="fas fa-tachometer-alt mr-3 sidebar-icon"></i> Dashboard
                </a>
                <a href="patients.php" class="flex items-center px-4 py-3 rounded-lg bg-[#4a7c59] text-white font-bold hover:bg-[#3a6a49] transition-all">
                    <i class="fas fa-user-circle mr-3"></i> Patients
                </a>
                <a href="appointments.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#2f4f4f]/90 transition-all">
                    <i class="fas fa-calendar-check mr-3 sidebar-icon"></i> Appointments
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
                    <i class="fas fa-glasses text-[120px]" style="transform: rotate(-10deg);"></i>
                </div>
                <h1 class="text-4xl font-bold relative z-10">Manage Patients</h1>
                <p class="text-[#e3f0e9] mt-2 relative z-10">
                    <i class="fas fa-calendar-day mr-2"></i> <?php echo date("l, F j, Y"); ?>
                </p>
            </div>
            
            <!-- Search and Sort -->
            <div class="flex justify-between items-center mb-6">
                <form method="GET" action="patients.php" class="flex items-center gap-4 w-full md:w-auto">
                    <div class="relative flex-grow">
                        <input type="text" name="search" placeholder="Search by ID or Name..." value="<?= htmlspecialchars($search) ?>" class="pl-10 pr-4 py-2 rounded-full border border-[#aabf8b] shadow-sm focus:outline-none focus:ring-2 focus:ring-[#4a7c59] bg-[#e3f0e9]/50 w-full">
                        <i class="fas fa-search absolute left-3 top-3 text-[#4a7c59]"></i>
                    </div>
                    <button type="submit" class="bg-[#4a7c59] hover:bg-[#3a6a49] text-white px-4 py-2 rounded-full shadow transition-all">
                        <i class="fas fa-search mr-1"></i> Search
                    </button>
                    <div class="relative">
                        <select name="sort" onchange="this.form.submit()" 
                                class="appearance-none bg-[#e3f0e9] border border-[#aabf8b] rounded-full pl-4 pr-8 py-2 focus:outline-none focus:ring-2 focus:ring-[#4a7c59] text-[#214436] cursor-pointer transition-all">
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
            </div>

            <!-- Patients Table -->
            <div class="overflow-auto max-h-[500px] bg-white shadow-lg rounded-lg border border-[#aabf8b]">
                <table class="min-w-full text-sm text-left">
                    <thead class="bg-[#4a7c59] text-white uppercase tracking-wider text-xs sticky top-0 z-10">
                        <tr>
                            <th class="px-6 py-4">ID</th>
                            <th class="px-6 py-4">Name</th>
                            <th class="px-6 py-4">Date of Birth</th>
                            <th class="px-6 py-4">Gender</th>
                            <th class="px-6 py-4">Phone</th>
                            <th class="px-6 py-4">Email</th>
                            <th class="px-6 py-4">Address</th>
                            <th class="px-6 py-4">Appointment</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-gray-700">
                        <?php if (!empty($patients)): ?>
                            <?php foreach ($patients as $row): ?>
                                <?php
                                $fullName = htmlspecialchars($row['pat_fname']) . " " . 
                                            (!empty($row['pat_initial']) ? htmlspecialchars($row['pat_initial']) . " " : "") . 
                                            htmlspecialchars($row['pat_lname']);
                                ?>
                                <tr>
                                    <td class='px-4 py-3'><?= $row['pat_id'] ?></td>
                                    <td class='px-4 py-3'><?= $fullName ?></td>
                                    <td class='px-4 py-3'><?= $row['pat_dob'] ?></td>
                                    <td class='px-4 py-3'><?= $row['pat_gender'] ?></td>
                                    <td class='px-4 py-3'><?= $row['pat_phone_number'] ?></td>
                                    <td class='px-4 py-3'><?= $row['pat_email'] ?></td>
                                    <td class='px-4 py-3'><?= $row['pat_address'] ?></td>
                                    <td class='px-4 py-3'>
                                        <button 
                                            class="bg-[#2f4f4f] hover:bg-[#1e3e3e] text-white px-3 py-1 rounded-md text-xs shadow"
                                            onclick="openAddModal(
                                                <?= $row['pat_id'] ?>, 
                                                '<?= htmlspecialchars($fullName, ENT_QUOTES) ?>',
                                                '<?= $row['pat_dob'] ?>',
                                                '<?= $row['pat_gender'] ?>',
                                                '<?= $row['pat_phone_number'] ?>',
                                                '<?= $row['pat_email'] ?>',
                                                '<?= $row['pat_address'] ?>',
                                                '<?= $row['pat_occupation'] ?>'
                                            )">
                                            <i class="fas fa-plus mr-1"></i> Add
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="px-4 py-3 text-center text-gray-500">No patients found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Add Appointment Modal -->
    <div id="addAppointmentModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black bg-opacity-50">
        <div class="bg-white p-6 rounded-xl w-[90%] max-w-md shadow-xl animate-fade-in">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-[#214436]">Add Appointment</h2>
                <button onclick="closeAddModal()" class="text-gray-500 hover:text-gray-700 transition-all">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="addAppointmentForm" method="POST" action="../../processor/process_add_appointment.php">
                <input type="hidden" name="pat_id" id="modal_pat_id">
                
                <div class="space-y-2 mb-4 text-[#214436]">
                    <p><strong class="text-[#2f4f4f]">Fullname:</strong> <span id="modal_fullname"></span></p>
                    <p><strong class="text-[#2f4f4f]">Date of Birth:</strong> <span id="modal_dob"></span></p>
                    <p><strong class="text-[#2f4f4f]">Gender:</strong> <span id="modal_gender"></span></p>
                </div>

                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-[#2f4f4f]">Phone:</label>
                        <input type="text" name="pat_phone" id="modal_phone" class="w-full border border-[#aabf8b] rounded px-3 py-2 text-sm focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59]">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#2f4f4f]">Email:</label>
                        <input type="email" name="pat_email" id="modal_email" class="w-full border border-[#aabf8b] rounded px-3 py-2 text-sm focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59]">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#2f4f4f]">Address:</label>
                        <input type="text" name="pat_address" id="modal_address" class="w-full border border-[#aabf8b] rounded px-3 py-2 text-sm focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59]">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-[#2f4f4f]">Occupation:</label>
                        <input type="text" name="pat_occupation" id="modal_occupation" class="w-full border border-[#aabf8b] rounded px-3 py-2 text-sm focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59]">
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeAddModal()" class="px-4 py-2 text-[#214436] hover:text-[#2f4f4f] transition-colors">Cancel</button>
                    <button type="submit" class="bg-[#4a7c59] text-white px-4 py-2 rounded shadow hover:bg-[#3a6a49] transition-colors">
                        <i class="fas fa-calendar-plus mr-1"></i> Save & Add Appointment
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script id="medicalRecordsData" type="application/json">
         <?= json_encode($medicalRecords) ?>
    </script>
     <script src="../../assets/js/staff/patients.js"></script>
</body>
</html>