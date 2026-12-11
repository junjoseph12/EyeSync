<?php
  if (session_status() === PHP_SESSION_NONE) {
      session_start();
  }
  $user_name = $_SESSION['firstname'];
  $user_id = $_SESSION['user_id'];
  
  require_once '../../controller/AppointmentController.php';
  $appointment = new Appointment();

  error_reporting(E_ALL & ~E_WARNING);
  
  // Get search and sort parameters from URL
  $search = $_GET['search'] ?? '';
  $sort = $_GET['sort'] ?? 'date_desc';
  $appointments = $appointment->getAppointments($search, $sort);

  if (isset($_SESSION['success'])) {
      echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
      unset($_SESSION['success']);
  }

  if (isset($_SESSION['error'])) {
      echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
      unset($_SESSION['error']);
  }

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
    <link rel="stylesheet" href="../../assets/css/admin/appointment.css">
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
              <a href="dashboard.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#2f4f4f]/90 transition-all">
                  <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
              </a>
              <a href="patients.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#2f4f4f]/90 transition-all">
                  <i class="fas fa-user-circle mr-3 sidebar-icon"></i> Patients
              </a>
              <a href="appointments.php" class="flex items-center px-4 py-3 rounded-lg bg-[#4a7c59] text-white font-bold hover:bg-[#3a6a49] transition-all">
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
  
      <main class="flex-1 p-10 overflow-y-auto">
        <!-- Header -->
        <div class="bg-[#4a7c59] text-white p-6 rounded-lg mb-6 shadow-md relative overflow-hidden">
            <div class="absolute right-0 top-0 opacity-10">
                <i class="fas fa-glasses text-[120px]" style="transform: rotate(-10deg);"></i>
            </div>
            <h1 class="text-4xl font-bold relative z-10">Manage Appointments</h1>
            <p class="text-[#e3f0e9] mt-2 relative z-10">
                <i class="fas fa-calendar-day mr-2"></i> <?php echo date("l, F j, Y"); ?>
            </p>
        </div>
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
          <form method="GET" action="appointments.php" class="flex items-center gap-4 w-full md:w-auto">
            <div class="relative flex-grow">
                <input type="text" 
                      name="search" 
                      value="<?= htmlspecialchars($search) ?>" 
                      placeholder="Search appointments..." 
                      class="pl-10 pr-4 py-2 border border-[#aabf8b] rounded-full focus:outline-none focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59] w-full bg-[#e3f0e9]/50">
                <svg class="absolute left-3 top-2.5 h-5 w-5 text-[#4a7c59]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <button type="submit" class="bg-[#4a7c59] hover:bg-[#3a6a49] text-white px-4 py-2 rounded-full shadow transition-all">
                <i class="fas fa-search mr-1"></i> Search
            </button>
            <?php if ($search): ?>
                <a href="appointments.php" class="text-[#2f4f4f] hover:text-[#214436] whitespace-nowrap transition-colors">
                    <i class="fas fa-times mr-1"></i> Clear
                </a>
            <?php endif; ?>
          </form>
          
          <div class="flex items-center gap-4 w-full md:w-auto">
              <div class="relative">
                  <label for="sort" class="sr-only">Sort by</label>
                  <select id="sort" name="sort" onchange="window.location.href='?search=<?= urlencode($search) ?>&sort='+this.value" 
                          class="appearance-none bg-[#e3f0e9] border border-[#aabf8b] rounded-full pl-4 pr-8 py-2 focus:outline-none focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59] text-[#214436] cursor-pointer transition-all">
                      <option value="date_desc" <?= $sort === 'date_desc' ? 'selected' : '' ?>>Date (Newest First)</option>
                      <option value="date_asc" <?= $sort === 'date_asc' ? 'selected' : '' ?>>Date (Oldest First)</option>
                      <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Name (A-Z)</option>
                      <option value="name_desc" <?= $sort === 'name_desc' ? 'selected' : '' ?>>Name (Z-A)</option>
                      <option value="id_asc" <?= $sort === 'id_asc' ? 'selected' : '' ?>>ID (Low to High)</option>
                      <option value="id_desc" <?= $sort === 'id_desc' ? 'selected' : '' ?>>ID (High to Low)</option>
                  </select>
                  <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-[#4a7c59]">
                      <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                          <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/>
                      </svg>
                  </div>
              </div>
              
              <a href="../../appointment.php" 
                class="bg-[#4a7c59] hover:bg-[#3a6a49] text-white px-4 py-2 rounded-full shadow whitespace-nowrap transition-all flex items-center">
                  <i class="fas fa-plus mr-2"></i> Add Appointment
              </a>
          </div>
        </div>

        <!-- Tab Navigation -->
        <div class="flex border-b border-[#aabf8b] mb-6">
          <a href="approval.php" class="px-4 py-2 font-medium text-[#2f4f4f] hover:text-[#4a7c59] transition-colors">
              <i class="fas fa-clock mr-2"></i> Request Approval
          </a>
          <a href="appointments.php" class="px-4 py-2 font-medium text-[#4a7c59] border-b-2 border-[#4a7c59] flex items-center">
              <i class="fas fa-calendar-check mr-2"></i> Scheduled Appointments
          </a>
          <a href="ready_to_pay.php" class="px-4 py-2 font-medium text-[#2f4f4f] hover:text-[#4a7c59] transition-colors">
              <i class="fas fa-money-bill-wave mr-2"></i> Ready for Payment
          </a>
        </div>

        <div class="overflow-x-auto max-h-[500px] overflow-y-auto bg-white shadow-lg rounded-lg border border-[#aabf8b]">
          <table class="min-w-full text-sm text-left">
            <thead class="bg-[#4a7c59] text-white uppercase tracking-wider text-xs sticky top-0 z-10">
              <tr>
                <th class="px-6 py-4">Appointment ID</th>
                <th class="px-6 py-4">Name</th>
                <th class="px-6 py-4">Appointment Issued</th>
                <th class="px-6 py-4">Appointment Date</th>
                <th class="px-6 py-4">Appointment Status</th>
                <th class="px-6 py-4">Medical Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              <?php foreach ($appointments as $row): ?>
                <?php
                  $fullName = htmlspecialchars($row['pat_fname']) . " " . 
                              (!empty($row['pat_initial']) ? htmlspecialchars($row['pat_initial']) . " " : "") . 
                              htmlspecialchars($row['pat_lname']);
                ?>
                <tr class='hover:bg-cyan-50 cursor-pointer' 
                    onclick="showModal(
                      '<?= $row['app_id'] ?>',
                      '<?= $fullName ?>',
                      '<?= $row['app_date'] ?>',
                      '<?= $row['app_date_time'] ?>',
                      '<?= $row['app_status'] ?>',
                      '<?= $row['app_med_status'] ?>',
                      '<?= $row['pat_id'] ?>'
                    )">
                  <td class='px-6 py-4'><?= $row['app_id'] ?></td>
                  <td class='px-6 py-4'><?= $fullName ?></td>
                  <td class='px-6 py-4'><?= $row['app_date'] ?></td>
                  <td class='px-6 py-4'><?= $row['app_date_time'] ?></td>
                  <td class='px-6 py-4'><?= $row['app_status'] ?></td>
                  <td class='px-6 py-4'><?= $row['app_med_status'] ?></td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($appointments)): ?>
                <tr>
                  <td colspan="6" class="px-4 py-3 text-center text-gray-500">No appointments found</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
  
        <!-- Appointment Modal -->
        <div id="appointmentModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/30 backdrop-blur-sm transition">
          <div class="relative w-full max-w-6xl max-h-[90vh] mx-4 bg-white rounded-3xl shadow-2xl border border-[#aabf8b] p-8 animate-fade-in scale-95 hover:scale-100 transform transition-all duration-300 ease-in-out overflow-y-auto">
            <button onclick="closeModal()" class="absolute top-5 right-5 text-gray-400 hover:text-gray-700 transition text-2xl font-bold">
              &times;
            </button>
  
            <div class="text-center mb-8">
              <h2 class="text-3xl font-extrabold text-[#4a7c59] tracking-tight">📅 Appointment Details</h2>
              <p class="text-sm text-gray-500 mt-2">Review and manage this appointment's details.</p>
            </div>
  
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-[15px]">
              <div>
                <label class="block text-gray-500 font-medium mb-1">Appointment ID</label>
                <div id="modalAppId" class="text-gray-900 font-semibold"></div>
              </div>
              <div>
                <label class="block text-gray-500 font-medium mb-1">Full Name</label>
                <div id="modalName" class="text-gray-900 font-semibold"></div>
              </div>
              <div>
                <label class="block text-gray-500 font-medium mb-1">Date</label>
                <div id="modalDate" class="text-gray-900 font-semibold"></div>
              </div>
              <div>
                <label class="block text-gray-500 font-medium mb-1">Status</label>
                <div id="modalStatus" class="text-gray-900 font-semibold"></div>
              </div>
              <div>
                <label class="block text-gray-500 font-medium mb-1">Date & Time</label>
                <div id="modalDateTime" class="text-gray-900 font-semibold"></div>
              </div>
              <div>
                <label class="block text-gray-500 font-medium mb-1">Medical Status</label>
                <div id="modalMedStatus" class="text-gray-900 font-semibold"></div>
              </div>
            </div>
            
            <div class="flex justify-center space-x-6 mt-10">
              <form method="POST" action="../../processor/process_medical_test.php" id="medicalTestForm" class="space-y-3 w-full">
                <input type="hidden" name="appointment_id" id="modalHiddenAppId">
                <input type="hidden" name="patient_id" id="modalPatientId">

                <!-- Medical Test Section -->
                <div>
                  <div class="text-center mb-10">
                    <h2 class="text-4xl font-extrabold text-[#4a7c59]">📝 Medical Test</h2>
                    <p class="text-gray-500 mt-2">Enter the necessary details for the medical test.</p>
                  </div>
                  <div>
                    <div class="grid grid-cols-5 md:grid-cols-1 gap-6">
                      <div class="flex flex-col">
                        <label class="text-gray-600 font-semibold mb-1">Visual Needs</label>
                        <input type="text" name="visual_needs" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition" required>
                      </div>
                      <div class="flex flex-col">
                        <label class="text-gray-600 font-semibold mb-1">Chief Complaint</label>
                        <input type="text" name="chief_complaint" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition" required>
                      </div>
                      <div class="flex flex-col">
                        <label class="text-gray-600 font-semibold mb-1">Ocular History</label>
                        <input type="text" name="ocular_history" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition">
                      </div>
                      <div class="flex flex-col">
                        <label class="text-gray-600 font-semibold mb-1">Medical History</label>
                        <input type="text" name="medical_history" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition">
                      </div>
                      <div class="flex flex-col">
                        <label class="text-gray-600 font-semibold mb-1">Family History</label>
                        <input type="text" name="family_history" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition">
                      </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                      <div class="flex flex-col">
                        <label class="text-gray-600 font-semibold mb-1">Ophthalmoscopy</label>
                        <input type="text" name="ophthalmoscopy" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition">
                      </div>
                      <div class="flex flex-col">
                        <label class="text-gray-600 font-semibold mb-1">Ishihara Test Result</label>
                        <input type="text" name="ishihara_test_result" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition">
                      </div>  
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                      <div class="flex flex-col">
                        <label class="text-gray-600 font-semibold mb-1">Old RX OD</label>
                        <input type="text" name="old_rex_od" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition">
                      </div>
                      <div class="flex flex-col">
                        <label class="text-gray-600 font-semibold mb-1">Old RX OS</label>
                        <input type="text" name="old_rex_os" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition">
                      </div>
                      <div class="flex flex-col">
                        <label class="text-gray-600 font-semibold mb-1">Remarks</label>
                        <input type="text" name="remarks" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#4a7c59] focus:ring-[#4a7c59] outline-none transition">
                      </div>
                    </div>
                  </div>
                </div>
                
                <!-- Eye Test Section -->
                <div>
                  <div class="text-center mb-8">
                    <h2 class="text-3xl font-extrabold text-[#4a7c59] tracking-tight">📝 Eye Test</h2>
                    <p class="text-sm text-gray-500 mt-2">Enter the Eye test details below and mark as complete.</p>
                  </div>
                  <div class="space-y-4">           
                    <!-- VACC TEST -->
                    <div>
                      <h1 class="text-lg font-semibold text-[#4a7c59] mb-2">VACC Test</h1><hr class="mb-4">
                      <div class="grid grid-cols-3 md:grid-cols-1 gap-4">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                          <div><label class="block text-gray-500 font-medium mb-1">FAR OD</label><input type="text" name="vacc_far_od" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></div>
                          <div><label class="block text-gray-500 font-medium mb-1">NEAR OD</label><input type="text" name="vacc_near_od" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></div>
                          <div><label class="block text-gray-500 font-medium mb-1">PH OD</label><input type="text" name="vacc_ph_od" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                          <div><label class="block text-gray-500 font-medium mb-1">FAR OS</label><input type="text" name="vacc_far_os" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></div>
                          <div><label class="block text-gray-500 font-medium mb-1">NEAR OS</label><input type="text" name="vacc_near_os" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></div>
                          <div><label class="block text-gray-500 font-medium mb-1">PH OS</label><input type="text" name="vacc_ph_os" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                          <div><label class="block text-gray-500 font-medium mb-1">FAR OU</label><input type="text" name="vacc_far_ou" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></div>
                          <div><label class="block text-gray-500 font-medium mb-1">NEAR OU</label><input type="text" name="vacc_near_ou" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></div>
                        </div>                          
                      </div>
                    </div>

                    <!-- VASC TEST -->
                    <div>
                      <h1 class="text-lg font-semibold text-[#4a7c59] mb-2">VASC Test</h1><hr class="mb-4">
                      <div class="grid grid-cols-3 md:grid-cols-1 gap-4">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                          <div><label class="block text-gray-500 font-medium mb-1">FAR OD</label><input type="text" name="vasc_far_od" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></div>
                          <div><label class="block text-gray-500 font-medium mb-1">FAR OS</label><input type="text" name="vasc_far_os" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></div>
                          <div><label class="block text-gray-500 font-medium mb-1">FAR OU</label><input type="text" name="vasc_far_ou" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">       
                          <div><label class="block text-gray-500 font-medium mb-1">NEAR OD</label><input type="text" name="vasc_near_od" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></div>               
                          <div><label class="block text-gray-500 font-medium mb-1">NEAR OS</label><input type="text" name="vasc_near_os" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></div>
                          <div><label class="block text-gray-500 font-medium mb-1">NEAR OU</label><input type="text" name="vasc_near_ou" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></div>
                        </div>
                      </div>
                    </div>

                    <!-- PD -->
                    <div>
                      <h1 class="text-lg font-semibold text-[#4a7c59] mb-2">PD</h1><hr class="mb-4">
                      <div class="grid grid-cols-3 md:grid-cols-1 gap-4">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                          <div><label class="block text-gray-500 font-medium mb-1">FAR OD</label><input type="text" name="pd_far_od" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></div>
                          <div><label class="block text-gray-500 font-medium mb-1">FAR OS</label><input type="text" name="pd_far_os" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></div>
                          <div><label class="block text-gray-500 font-medium mb-1">FAR OU</label><input type="text" name="pd_far_ou" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                          <div><label class="block text-gray-500 font-medium mb-1">NEAR OD</label><input type="text" name="pd_near_od" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></div>
                          <div><label class="block text-gray-500 font-medium mb-1">NEAR OS</label><input type="text" name="pd_near_os" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></div>
                          <div><label class="block text-gray-500 font-medium mb-1">NEAR OU</label><input type="text" name="pd_near_ou" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></div>
                        </div>
                      </div>
                    </div>

                    <!-- Refraction Result -->
                    <div id="refraction-conditions">
                      <h1 class="text-lg font-semibold text-[#4a7c59] mb-2">Refraction</h1>
                      <hr class="mb-4">
                      <!-- Inputs -->
                      <div>
                        <div class="grid grid-cols-1 md:grid-cols-6 gap-6 mt-4">
                          <div>
                            <h2 class="block text-gray-500 font-medium mb-1">OD (Right Eye)</h2>
                            <input type="text" name="rfn_od_grade" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                          </div>
                          <div>
                            <label class="block text-gray-500 font-medium mb-1">OS (Left Eye)</label>
                            <input type="text" name="rfn_os_grade" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                          </div>
                          <div>
                            <label class="block text-gray-500 font-medium mb-1">Add</label>
                            <input type="text" name="rfn_add" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                          </div>
                          <div>
                            <label class="block text-gray-500 font-medium mb-1">VA</label>
                            <input type="text" name="rfn_va" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                          </div>
                          <div>
                            <label class="block text-gray-500 font-medium mb-1">OD</label>
                            <input type="text" name="rfn_od" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                          </div>
                          <div>
                            <label class="block text-gray-500 font-medium mb-1">OS</label>
                            <input type="text" name="rfn_os" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Trial Frame -->
                    <div id="trial-frame-conditions">
                      <h1 class="text-lg font-semibold text-[#4a7c59] mb-2">Trial Frame</h1>
                      <hr class="mb-4">
                      <!-- Inputs -->
                      <div>
                        <div class="grid grid-cols-1 md:grid-cols-6 gap-6 mt-4">
                          <div>
                            <h2 class="block text-gray-500 font-medium mb-1">OD (Right Eye)</h2>
                            <input type="text" name="trial_od_grade" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                          </div>
                          <div>
                            <label class="block text-gray-500 font-medium mb-1">OS (Left Eye)</label>
                            <input type="text" name="trial_os_grade" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                          </div>
                          <div>
                            <label class="block text-gray-500 font-medium mb-1">Add</label>
                            <input type="text" name="trial_add" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                          </div>
                          <div>
                            <label class="block text-gray-500 font-medium mb-1">VA</label>
                            <input type="text" name="trial_va" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                          </div>
                          <div>
                            <label class="block text-gray-500 font-medium mb-1">OD</label>
                            <input type="text" name="trial_od" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                          </div>
                          <div>
                            <label class="block text-gray-500 font-medium mb-1">OS</label>
                            <input type="text" name="trial_os" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                     
                <!-- Final RX -->
                <div>
                  <div>
                    <br><h1 class="text-lg font-semibold text-[#4a7c59] mb-2">Final Prescription</h1>
                    <hr class="mb-4">
                    <div class="col-span-2">
                      <h2 class="text-md font-medium text-gray-700 mb-2">OD (Right Eye)</h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-6 gap-6 mt-4">
                      <!-- OD Inputs -->
                      <div>
                        <label class="block text-gray-500 font-medium mb-1">Sphere (OD)</label>
                        <input type="text" name="fnl_sphere_od" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                      </div>
                      <div>
                        <label class="block text-gray-500 font-medium mb-1">Cylinder (OD)</label>
                        <input type="text" name="fnl_cylinder_od" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                      </div>
                      <div>
                        <label class="block text-gray-500 font-medium mb-1">Axis (OD)</label>
                        <input type="text" name="fnl_axis_od" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                      </div>
                      <div>
                        <label class="block text-gray-500 font-medium mb-1">ADD (OD)</label>
                        <input type="text" name="fnl_add_od" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                      </div>
                      <div>
                        <label class="block text-gray-500 font-medium mb-1">Prism (OD)</label>
                        <input type="text" name="fnl_prism_od" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                      </div>
                      <div>
                        <label class="block text-gray-500 font-medium mb-1">VA (OD)</label>
                        <input type="text" name="fnl_va_od" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                      </div>
                    </div>
                    <div class="col-span-2 mt-6">
                      <h2 class="text-md font-medium text-gray-700 mb-2">OS (Left Eye)</h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-6 gap-6 mt-4">
                      <!-- OS Inputs -->
                      <div>
                        <label class="block text-gray-500 font-medium mb-1">Sphere (OS)</label>
                        <input type="text" name="fnl_sphere_os" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                      </div>
                      <div>
                        <label class="block text-gray-500 font-medium mb-1">Cylinder (OS)</label>
                        <input type="text" name="fnl_cylinder_os" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                      </div>
                      <div>
                        <label class="block text-gray-500 font-medium mb-1">Axis (OS)</label>
                        <input type="text" name="fnl_axis_os" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                      </div>
                      <div>
                        <label class="block text-gray-500 font-medium mb-1">ADD (OS)</label>
                        <input type="text" name="fnl_add_os" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                      </div>
                      <div>
                        <label class="block text-gray-500 font-medium mb-1">Prism (OS)</label>
                        <input type="text" name="fnl_prism_os" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                      </div>
                      <div>
                        <label class="block text-gray-500 font-medium mb-1">VA (OS)</label>
                        <input type="text" name="fnl_va_os" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Other test -->
                <div>
                  <div>
                    <br><h1 class="text-lg font-semibold text-[#4a7c59] mb-2">Other Test</h1>
                    <hr class="mb-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                      <div>
                        <label class="block text-gray-500 font-medium mb-1">Other clinical Test</label>
                        <input type="text" name="otr_test_clinic" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                      </div>
                      <div>
                        <label class="block text-gray-500 font-medium mb-1">Diagnosis</label>
                        <input type="text" name="otr_test_diagnosis" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                      </div>
                      <div>
                        <label class="block text-gray-500 font-medium mb-1">Management and Plan</label>
                        <input type="text" name="otr_management_plan" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                      </div>
                      <div>
                        <label class="block text-gray-500 font-medium mb-1">Pal</label>
                        <input type="text" name="otr_pal" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                      </div>
                      <div>
                        <label class="block text-gray-500 font-medium mb-1">Recommendation </label>
                        <div>
                          <label class="block text-gray-500 font-medium mb-1">SV</label>
                          <div class="grid grid-cols-1 md:grid-cols-4 gap-2 mb-4">
                            <label><input type="checkbox" name="SvReco[]" value="Multi-Coated"> MC</label>
                            <label><input type="checkbox" name="SvReco[]" value="UC"> UC</label>
                            <label><input type="checkbox" name="SvReco[]" value="UV"> UV</label>
                            <label><input type="checkbox" name="SvReco[]" value="Photochromic"> Photochromic</label>
                          </div>
                          <label class="block text-gray-500 font-medium mb-1">BV</label>
                          <div class="grid grid-cols-1 md:grid-cols-5 gap-2 mb-4">
                            <label><input type="checkbox" name="BvReco[]" value="FT"> FT</label>
                            <label><input type="checkbox" name="BvReco[]" value="DVK"> DVK</label>
                            <label><input type="checkbox" name="BvReco[]" value="MC"> MC</label>
                            <label><input type="checkbox" name="BvReco[]" value="UV"> UV</label>
                            <label><input type="checkbox" name="BvReco[]" value="Photchormic"> Photchormic</label>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <button name="complete" type="submit" name="mark_as_complete" class="w-full bg-[#4a7c59] hover:bg-[#3a6a49] text-white px-4 py-2 rounded-lg font-semibold transition-all flex items-center justify-center gap-2"><i class="fas fa-check-circle"></i>Mark as Completed</button>
                <button name="cancel" type="submit" formnovalidate formaction="../../processor/process_approval.php" class="w-full bg-[#FF6B6B] hover:bg-[#e05a5a] text-white px-4 py-2 rounded-lg font-semibold transition-all flex items-center justify-center gap-2"><i class="fas fa-times-circle"></i>Cancel Appointment</button>
              </form>
            </div>
          </div>
        </div>
      </main>
    </div>
    <script>
      function showModal(app_id, patient_name, app_date, app_date_time, app_status, med_status, pat_id) {
        document.getElementById('modalAppId').textContent = app_id;
        document.getElementById('modalHiddenAppId').value = app_id;
        document.getElementById('modalName').textContent = patient_name;
        document.getElementById('modalDate').textContent = app_date;
        document.getElementById('modalDateTime').textContent = app_date_time || 'Not set';
        document.getElementById('modalStatus').textContent = app_status;
        document.getElementById('modalPatientId').value = pat_id;

        document.getElementById('appointmentModal').classList.remove('hidden');
        document.getElementById('appointmentModal').classList.add('flex');
      }

      function closeModal() {
        document.getElementById('appointmentModal').classList.add('hidden');
        document.getElementById('appointmentModal').classList.remove('flex');
      }

      document.addEventListener('DOMContentLoaded', function () {
        const urlParams = new URLSearchParams(window.location.search);
        const status = urlParams.get('status');

        if (status === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'Saved!',
                text: 'Medical test data saved successfully!',
                confirmButtonColor: '#3085d6'
            });
        } else if (status === 'error') {
            const errorMessage = urlParams.get('message') || 'Something went wrong.';
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: decodeURIComponent(errorMessage),
                confirmButtonColor: '#d33'
            });
        }
      });

      document.addEventListener("DOMContentLoaded", function () {
          const alertData = sessionStorage.getItem('alert');
          if (alertData) {
              const alert = JSON.parse(alertData);
              Swal.fire({
                  icon: alert.status,
                  title: alert.title,
                  text: alert.message,
                  confirmButtonColor: '#0ea5e9'
              });
              sessionStorage.removeItem('alert');
          }
      });
    </script>
  </body>
</html>