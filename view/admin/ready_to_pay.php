<?php
  if (session_status() === PHP_SESSION_NONE) {
      session_start();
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
  
  require_once '../../controller/AppointmentController.php';
  $appointment = new Appointment();

  error_reporting(E_ALL & ~E_WARNING);
  
  // Get search and sort parameters from URL
  $search = $_GET['search'] ?? '';
  $sort = $_GET['sort'] ?? 'date_desc';
  $appointments = $appointment->getReadyToPayAppointments($search, $sort);

  require_once '../../controller/ItemController.php';
  $item = new Item();
  $items = $item->getItems();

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
      .btn-primary {
        @apply bg-cyan-600 hover:bg-cyan-500 text-white font-bold py-3 px-8 rounded-full shadow-lg hover:shadow-xl transition transform hover:scale-105;
      }
    </style>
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
  
      <main class="flex-1 p-6 md:p-10 overflow-y-auto h-full">
        <!-- Header -->
        <div class="bg-[#4a7c59] text-white p-6 rounded-lg mb-6 shadow-md relative overflow-hidden">
            <div class="absolute right-0 top-0 opacity-10">
                <i class="fas fa-glasses text-[80px] absolute right-20" style="transform: rotate(-5deg);"></i>
                <i class="fas fa-glasses text-[100px] absolute right-0 top-6" style="transform: rotate(5deg);"></i>
            </div>
            <h1 class="text-4xl font-bold relative z-10">Manage Appointments</h1>
            <p class="text-[#e3f0e9] mt-2 relative z-10">
                <i class="fas fa-calendar-day mr-2"></i> <?php echo date("l, F j, Y"); ?>
            </p>
        </div>
  
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
          <!-- Search Form -->
          <form method="GET" action="approval.php" class="flex items-center gap-4 w-full md:w-auto">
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
            <button type="submit" class="bg-[#4a7c59] hover:bg-[#3a6a49] text-white px-4 py-2 rounded-full shadow transition-all whitespace-nowrap">
              <i class="fas fa-search mr-1"></i> Search
            </button>
            <?php if ($search): ?>
              <a href="approval.php" class="text-[#2f4f4f] hover:text-[#214436] whitespace-nowrap transition-colors">
                <i class="fas fa-times mr-1"></i> Clear
              </a>
            <?php endif; ?>
          </form>
          
          <!-- Sort and Add Appointment -->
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
          <a href="appointments.php" class="px-4 py-2 font-medium text-[#2f4f4f] hover:text-[#4a7c59] transition-colors">
            <i class="fas fa-calendar-check mr-2"></i> Scheduled Appointments
          </a>
          <a href="ready_to_pay.php" class="px-4 py-2 font-medium text-[#4a7c59] border-b-2 border-[#4a7c59] flex items-center">
            <i class="fas fa-money-bill-wave mr-2"></i> Ready for Payment
          </a>
        </div>

        <div class="overflow-x-auto max-h-[500px] overflow-y-auto bg-white shadow-lg rounded-lg border border-gray-200">
          <table class="min-w-full text-sm text-left">
            <thead class="bg-[#4a7c59] text-white uppercase tracking-wider text-xs sticky top-0 z-10">
              <tr>
                <th class="px-4 py-3">Appointment ID</th>
                <th class="px-6 py-3">Name</th>
                <th class="px-6 py-3">Appointment Issued</th>
                <th class="px-6 py-3">Appointment Date</th>
                <th class="px-6 py-3">Appointment Status</th>
                <th class="px-6 py-3">Medical Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
            <?php foreach ($appointments as $row): ?>
              <?php
                $fullName = htmlspecialchars($row['pat_fname']) . " " . 
                            (!empty($row['pat_initial']) ? htmlspecialchars($row['pat_initial']) . " " : "") . 
                            htmlspecialchars($row['pat_lname']);
                $otrTestRecommendations = json_decode($row['otr_test_recommendations_lens'], true);
              ?>
              <tr class='hover:bg-cyan-50 cursor-pointer' 
                  onclick="showModal(
                    '<?= $row['app_id'] ?>', 
                    '<?= $fullName ?>', 
                    '<?= $row['app_date'] ?>', 
                    '<?= $row['app_status'] ?>',
                    '<?= $row['app_med_status'] ?>',
                    '<?= $row['pat_phone_number'] ?>',
                    '<?= $row['pat_email'] ?>',
                    '<?= $row['pat_address'] ?>',
                    '<?= $row['pat_id'] ?>',

                    '<?= $row['fnl_rx_sphere_od'] ?>',
                    '<?= $row['fnl_rx_cylinder_od'] ?>',
                    '<?= $row['fnl_rx_axis_od'] ?>',
                    '<?= $row['fnl_rx_add_od'] ?>',
                    '<?= $row['fnl_rx_prism_od'] ?>',
                    '<?= $row['fnl_rx_va_od'] ?>',

                    '<?= $row['fnl_rx_sphere_os'] ?>',
                    '<?= $row['fnl_rx_cylinder_os'] ?>',
                    '<?= $row['fnl_rx_axis_os'] ?>',
                    '<?= $row['fnl_rx_add_os'] ?>',
                    '<?= $row['fnl_rx_prism_os'] ?>',
                    '<?= $row['fnl_rx_va_os'] ?>',

                    '<?= htmlspecialchars(json_encode($otrTestRecommendations)) ?>'
                  )">
                <td class='px-4 py-3'><?= $row['app_id'] ?></td>
                <td class='px-4 py-3'><?= $fullName ?></td>
                <td class='px-4 py-3'><?= $row['app_date'] ?></td>
                <td class='px-4 py-3'><?= $row['app_date_time'] ?></td>
                <td class='px-4 py-3'><?= $row['app_status'] ?></td>
                <td class='px-4 py-3'><?= $row['app_med_status'] ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
  
        <!-- Appointment Modal -->
        <div id="appointmentModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/30 backdrop-blur-sm transition">
          <div class="relative w-full max-w-6xl max-h-[90vh] mx-4 bg-white rounded-3xl shadow-2xl border border-cyan-100 p-8 animate-fade-in scale-95 hover:scale-100 transform transition-all duration-300 ease-in-out overflow-y-auto">
            <button onclick="closeModal()" class="absolute top-5 right-5 text-gray-400 hover:text-gray-700 transition text-2xl font-bold">
              <i class="fas fa-times"></i>
            </button>

            <div class="text-center mb-8">
              <h2 class="text-3xl font-extrabold text-[#4a7c59] tracking-tight">
                <i class="fas fa-calendar-check mr-2"></i>Appointment Details
              </h2>
              <p class="text-sm text-gray-500 mt-2">Review and manage this appointment's details.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-[15px] mb-8 p-6 bg-[#f8faf5] rounded-xl border border-[#e0e8d9]">
              <div>
                <label class="block text-gray-500 font-medium mb-1">
                  <i class="fas fa-id-card mr-1"></i>Appointment ID
                </label>
                <div id="modalAppId" class="text-gray-900 font-semibold"></div>
              </div>
              <div>
                <label class="block text-gray-500 font-medium mb-1">
                  <i class="fas fa-user mr-1"></i>Full Name
                </label>
                <div id="modalName" class="text-gray-900 font-semibold"></div>
              </div>
              <div>
                <label class="block text-gray-500 font-medium mb-1">
                  <i class="fas fa-calendar-day mr-1"></i>Date
                </label>
                <div id="modalDate" class="text-gray-900 font-semibold"></div>
              </div>
              <div>
                <label class="block text-gray-500 font-medium mb-1">
                  <i class="fas fa-info-circle mr-1"></i>Status
                </label>
                <div id="modalStatus" class="text-gray-900 font-semibold"></div>
              </div>
              <div>
                <label class="block text-gray-500 font-medium mb-1">
                  <i class="fas fa-phone mr-1"></i>Contact Number
                </label>
                <div id="modalContact" class="text-gray-900 font-semibold"></div>
              </div>
              <div>
                <label class="block text-gray-500 font-medium mb-1">
                  <i class="fas fa-envelope mr-1"></i>Email
                </label>
                <div id="modalEmail" class="text-gray-900 font-semibold"></div>
              </div>
              <div>
                <label class="block text-gray-500 font-medium mb-1">
                  <i class="fas fa-map-marker-alt mr-1"></i>Address
                </label>
                <div id="modalAddress" class="text-gray-900 font-semibold"></div>
              </div>
            </div>
            
            <div class="mt-10">
              <form method="POST" action="../../processor/payment.php" value="submit_payment" id="medicalTestForm" class="space-y-6">
                <input type="hidden" name="appointment_id" id="modalHiddenAppId">
                <input type="hidden" name="patient_id" id="modalPatientId">
                <input type="hidden" name="action" value="submit_payment">
              
                <!-- Eye Prescription -->
                <div class="bg-gray-50 p-6 rounded-xl border border-gray-200">
                  <h3 class="text-2xl font-extrabold text-[#4a7c59] tracking-tight mb-4">
                    <i class="fas fa-eye mr-2"></i>Eye Prescription
                  </h3>
                  <div class="mb-6">
                    <h4 class="text-lg font-semibold text-gray-700 mb-3">
                      <i class="fas fa-eye mr-1"></i>OD (Right Eye)
                    </h4>
                    <div class="grid grid-cols-2 md:grid-cols-6 gap-3">
                      <div class="flex flex-col">
                        <label class="font-semibold mb-1 text-gray-500">OD:</label>
                        <input type="text" name="modalOD" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition">
                      </div>
                      <div class="flex flex-col">
                        <label class="font-semibold mb-1 text-gray-500">
                          <i class="fas fa-circle mr-1"></i>Sphere:
                        </label>
                        <input type="text" name="modalSphereOD" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition">
                      </div>
                      <div class="flex flex-col">
                        <label class="font-semibold mb-1 text-gray-500">
                          <i class="fas fa-circle-notch mr-1"></i>Cylinder:
                        </label>
                        <input type="text" name="modalCylinderOD" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition">
                      </div>
                      <div class="flex flex-col">
                        <label class="font-semibold mb-1 text-gray-500">
                          <i class="fas fa-bullseye mr-1"></i>Axis:
                        </label>
                        <input type="text" name="modalAxisOD" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition">
                      </div>
                      <div class="flex flex-col">
                        <label class="font-semibold mb-1 text-gray-500">
                          <i class="fas fa-shapes mr-1"></i>Prism:
                        </label>
                        <input type="text" name="modalPrismOD" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition">
                      </div>
                      <div class="flex flex-col">
                        <label class="font-semibold mb-1 text-gray-500">
                          <i class="fas fa-plus-circle mr-1"></i>Add:
                        </label>
                        <input type="text" name="modalAddOD" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition">
                      </div>
                    </div>
                  </div>
                  
                  <div>
                    <h4 class="text-lg font-semibold text-gray-700 mb-3">
                      <i class="fas fa-eye mr-1"></i>OS (Left Eye)
                    </h4>
                    <div class="grid grid-cols-2 md:grid-cols-6 gap-3">
                      <div class="flex flex-col">
                        <label class="font-semibold mb-1 text-gray-500">OS:</label>
                        <input type="text" name="modalOS" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition">
                      </div>
                      <div class="flex flex-col">
                        <label class="font-semibold mb-1 text-gray-500">
                          <i class="fas fa-circle mr-1"></i>Sphere:
                        </label>
                        <input type="text" name="modalSphereOS" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition">
                      </div>
                      <div class="flex flex-col">
                        <label class="font-semibold mb-1 text-gray-500">
                          <i class="fas fa-circle-notch mr-1"></i>Cylinder:
                        </label>
                        <input type="text" name="modalCylinderOS" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition">
                      </div>
                      <div class="flex flex-col">
                        <label class="font-semibold mb-1 text-gray-500">
                          <i class="fas fa-bullseye mr-1"></i>Axis:
                        </label>
                        <input type="text" name="modalAxisOS" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition">
                      </div>
                      <div class="flex flex-col">
                        <label class="font-semibold mb-1 text-gray-500">
                          <i class="fas fa-shapes mr-1"></i>Prism:
                        </label>
                        <input type="text" name="modalPrismOS" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition">
                      </div>
                      <div class="flex flex-col">
                        <label class="font-semibold mb-1 text-gray-500">
                          <i class="fas fa-plus-circle mr-1"></i>Add:
                        </label>
                        <input type="text" name="modalAddOS" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition">
                      </div>
                    </div>
                  </div>  
                </div>

                <!-- Measurements -->
                <div class="bg-gray-50 p-6 rounded-xl border border-gray-200">
                  <h3 class="text-2xl font-extrabold text-[#4a7c59] tracking-tight mb-4">
                    <i class="fas fa-ruler-combined mr-2"></i>Measurements
                  </h3>
                  <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                    <div class="flex flex-col">
                      <label class="text-gray-600 font-semibold mb-1">
                        <i class="fas fa-arrows-alt-h mr-1"></i>PD (Pupillary Distance):
                      </label>
                      <input type="text" name="pd" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition">
                    </div>
                    <div class="flex flex-col">
                      <label class="text-gray-600 font-semibold mb-1">
                        <i class="fas fa-eye mr-1"></i>Mono OD:
                      </label>
                      <input type="text" name="mono_od" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition">
                    </div>
                    <div class="flex flex-col">
                      <label class="text-gray-600 font-semibold mb-1">
                        <i class="fas fa-eye mr-1"></i>Mono OS:
                      </label>
                      <input type="text" name="mono_os" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition">
                    </div>
                    <div class="flex flex-col">
                      <label class="text-gray-600 font-semibold mb-1">
                        <i class="fas fa-arrows-alt-v mr-1"></i>Pupil/Seg Ht:
                      </label>
                      <input type="text" name="pupil_seg_ht" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition">
                    </div>
                  </div>
                  
                  <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <div class="flex flex-col">
                      <label class="text-gray-600 font-semibold mb-1">
                        <i class="fas fa-arrows-alt-h mr-1"></i>Horizontal Dia (mm):
                      </label>
                      <input type="text" name="horizontal_dia" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition">
                    </div>
                    <div class="flex flex-col">
                      <label class="text-gray-600 font-semibold mb-1">
                        <i class="fas fa-arrows-alt-v mr-1"></i>Vertical Dia (mm):
                      </label>
                      <input type="text" name="vertical_dia" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition">
                    </div>
                    <div class="flex flex-col">
                      <label class="text-gray-600 font-semibold mb-1">
                        <i class="fas fa-bridge mr-1"></i>Nose Bridge (mm):
                      </label>
                      <input type="text" name="nose_bridge" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition">
                    </div>
                  </div>
                </div>

                <!-- Order Details -->
                <div class="bg-gray-50 p-6 rounded-xl border border-gray-200"> 
                  <h3 class="text-2xl font-extrabold text-[#4a7c59] tracking-tight mb-4">
                    <i class="fas fa-clipboard-list mr-2"></i>Order Details
                  </h3>
                  <div class="flex flex-col md:flex-row items-center gap-4 mb-4">
                    <div class="flex items-center gap-2 w-full md:w-1/2">
                      <label for="frame_type" class="block text-sm font-medium text-gray-700 whitespace-nowrap">
                        <i class="fas fa-glasses mr-1"></i>Frame Type:
                      </label>
                      <select id="frame_type" name="frame_type" class="block w-full px-4 py-2 border rounded-md">
                        <option value="">Select Frame Type</option>
                        <?php foreach ($items as $frame): ?>
                          <option 
                            value="<?= htmlspecialchars($frame['item_name']) ?>"
                            data-id="<?= htmlspecialchars($frame['item_id']) ?>"
                            data-price="<?= htmlspecialchars($frame['item_price']) ?>"
                            data-promo="<?= htmlspecialchars($frame['item_promo']) ?>"
                            data-name="<?= htmlspecialchars($frame['item_name']) ?>"
                          >
                            <?= htmlspecialchars($frame['item_name']) ?>
                            <?= !empty($frame['item_promo']) ? '• Promo: ' . htmlspecialchars($frame['item_promo']) : '' ?>
                          </option>
                        <?php endforeach; ?>
                        <option value="other">Other</option>
                      </select>
                    </div>

                    <div class="flex items-center gap-2 w-full md:w-1/2">
                      <span class="text-sm font-medium text-gray-700 whitespace-nowrap">
                        <i class="fas fa-barcode mr-1"></i>Code:
                      </span>
                      <span id="frameCode" class="text-gray-600 text-sm"></span>
                    </div>
                  </div>
                  
                  <div class="mb-4">
                    <label class="block text-gray-600 font-semibold mb-1">
                      <i class="fas fa-glasses mr-1"></i>Lens Type:
                    </label>
                    <div class="mb-2">
                      <div class="text-gray-500 text-sm font-medium inline">
                        <i class="fas fa-lightbulb mr-1"></i>Recommended:
                      </div>
                      <div id="modalreconLens" class="text-gray-600 text-sm italic inline ml-2"></div>
                    </div>
                    <input type="text" name="lensType" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition">
                  </div>
                  
                  <div class="mb-4"> 
                    <label class="block text-gray-600 font-semibold mb-1">
                      <i class="fas fa-comment-dots mr-1"></i>Special Instructions:
                    </label>
                    <textarea name="special_instructions" rows="4" placeholder="Enter any special instructions here..." class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition"></textarea>
                  </div>
                </div>

                <!-- Payment -->
                <div class="bg-gray-50 p-6 rounded-xl border border-gray-200">
                  <h3 class="text-2xl font-extrabold text-[#4a7c59] tracking-tight mb-4">
                    <i class="fas fa-money-bill-wave mr-2"></i>Payment and Jobbing
                  </h3>
                  <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-4">
                    <div class="flex-col">
                      <label for="payment_method" class="text-gray-600 font-semibold mb-1">
                        <i class="fas fa-credit-card mr-1"></i>Payment Method:
                      </label>
                      <select id="payment_method" name="payment_method" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition">
                        <option value="Cash"><i class="fas fa-money-bill-wave mr-1"></i>Cash</option>
                        <option value="Card"><i class="fas fa-credit-card mr-1"></i>Card</option>
                        <option value="Gcash"><i class="fas fa-mobile-alt mr-1"></i>Gcash</option>
                      </select>
                    </div>

                    <div class="flex-col">
                      <label class="text-gray-600 font-semibold mb-1">
                        <i class="fas fa-glasses mr-1"></i>Frame:
                      </label>
                      <div class="relative">
                        <span class="absolute left-3 top-2">₱</span>
                        <input type="number" name="framePrice" step="any" class="w-full pl-8 pr-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition" placeholder="0.00">
                      </div>
                    </div>

                    <div class="flex-col">
                      <label class="text-gray-600 font-semibold mb-1">
                        <i class="fas fa-glasses mr-1"></i>Lens:
                      </label>
                      <div class="relative">
                        <span class="absolute left-3 top-2">₱</span>
                        <input type="number" name="lensPrice" class="w-full pl-8 pr-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition" placeholder="0.00" required>
                      </div>
                    </div>

                    <div class="flex-col">
                      <label class="text-gray-600 font-semibold mb-1">
                        <i class="fas fa-tools mr-1"></i>Jobbing:
                      </label>
                      <div class="relative">
                        <span class="absolute left-3 top-2">₱</span>
                        <input type="number" name="jobbingPrice" class="w-full pl-8 pr-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition" placeholder="0.00">
                      </div>
                    </div>

                    <div class="flex-col">
                      <label class="text-gray-600 font-semibold mb-1">
                        <i class="fas fa-user-md mr-1"></i>PF (Professional Fee):
                      </label>
                      <div class="relative">
                        <span class="absolute left-3 top-2">₱</span>
                        <input type="number" name="pfPrice" class="w-full pl-8 pr-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition" placeholder="0.00" required>
                      </div>
                    </div>

                    <div class="flex-col">
                      <label class="text-gray-600 font-semibold mb-1">
                        <i class="fas fa-percentage mr-1"></i>Discount:
                      </label>
                      <div class="relative">
                        <span class="absolute left-3 top-2">₱</span>
                        <input type="number" name="discountPrice" class="w-full pl-8 pr-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition" placeholder="0.00">
                      </div>
                    </div>

                    <div class="flex-col">
                      <label class="text-gray-600 font-semibold mb-1">
                        <i class="fas fa-calculator mr-1"></i>Total:
                      </label>
                      <div class="relative">
                        <span class="absolute left-3 top-2">₱</span>
                        <input type="number" name="totalPrice" class="w-full pl-8 pr-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition" readonly placeholder="0.00">
                      </div>
                    </div>

                    <div class="flex-col">
                      <label class="text-gray-600 font-semibold mb-1">
                        <i class="fas fa-hand-holding-usd mr-1"></i>Deposit:
                      </label>
                      <div class="relative">
                        <span class="absolute left-3 top-2">₱</span>
                        <input type="number" name="depositPrice" class="w-full pl-8 pr-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition" placeholder="0.00" required>
                      </div>
                    </div>

                    <div class="flex-col">
                      <label class="text-gray-600 font-semibold mb-1">
                        <i class="fas fa-balance-scale mr-1"></i>Balance:
                      </label>
                      <div class="relative">
                        <span class="absolute left-3 top-2">₱</span>
                        <input type="number" name="totalBalance" step="any" class="w-full pl-8 pr-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition" placeholder="0.00">
                      </div>
                    </div>

                    <div class="flex-col">
                      <label class="text-gray-600 font-semibold mb-1">
                        <i class="fas fa-calendar-day mr-1"></i>Due Date:
                      </label>
                      <input type="date" name="due_date" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:border-cyan-500 focus:ring-cyan-500 outline-none transition">
                    </div>
                  </div>
                </div>
                
                <div class="flex flex-col sm:flex-row justify-center gap-4 mt-6">
                  <button name="complete" type="submit" name="mark_as_complete" class="w-full bg-[#4a7c59] hover:bg-[#3a6a49] text-white px-6 py-3 rounded-xl font-semibold transition-all flex items-center justify-center gap-2">
                    <i class="fas fa-check-circle"></i> Mark as Completed
                  </button>
                  <button name="cancel" type="submit" formaction="../../processor/process_approval.php" formnovalidate class="w-full bg-[#FF6B6B] hover:bg-[#e05a5a] text-white px-6 py-3 rounded-xl font-semibold transition-all flex items-center justify-center gap-2">
                    <i class="fas fa-times-circle"></i> Cancel Appointment
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </main>
    </div>
  <script>
    function displayOrNone(value) {
      return value === null || value === undefined || value === '' || value === 'null' ? 'None' : value;
    }

    function showModal(app_id, patient_name, app_date, app_status, med_status, pat_phone_number, pat_email, pat_address, pat_id, fnl_rx_sphere_od, fnl_rx_cylinder_od, fnl_rx_axis_od, fnl_rx_add_od, fnl_rx_prism_od, fnl_rx_va_od, fnl_rx_sphere_os, fnl_rx_cylinder_os, fnl_rx_axis_os, fnl_rx_add_os, fnl_rx_prism_os, fnl_rx_va_os, otrTestRecommendations, ) {
      document.getElementById('modalAppId').textContent = app_id;
      document.getElementById('modalHiddenAppId').value = app_id;
      document.getElementById('modalName').textContent = patient_name;
      document.getElementById('modalDate').textContent = app_date;
      document.getElementById('modalStatus').textContent = app_status;
      document.getElementById('modalPatientId').value = pat_id;
      document.getElementById('modalContact').textContent = pat_phone_number;
      document.getElementById('modalEmail').textContent = pat_email;
      document.getElementById('modalAddress').textContent = pat_address;

      // Set OD (Right Eye) values
      document.querySelector('input[name="modalOD"]').value = fnl_rx_va_od || '';
      document.querySelector('input[name="modalSphereOD"]').value = fnl_rx_sphere_od || '';
      document.querySelector('input[name="modalCylinderOD"]').value = fnl_rx_cylinder_od || '';
      document.querySelector('input[name="modalAxisOD"]').value = fnl_rx_axis_od || '';
      document.querySelector('input[name="modalPrismOD"]').value = fnl_rx_prism_od || '';
      document.querySelector('input[name="modalAddOD"]').value = fnl_rx_add_od || '';

      // Set OS (Left Eye) values
      document.querySelector('input[name="modalOS"]').value = fnl_rx_va_os || '';
      document.querySelector('input[name="modalSphereOS"]').value = fnl_rx_sphere_os || '';
      document.querySelector('input[name="modalCylinderOS"]').value = fnl_rx_cylinder_os || '';
      document.querySelector('input[name="modalAxisOS"]').value = fnl_rx_axis_os || '';
      document.querySelector('input[name="modalPrismOS"]').value = fnl_rx_prism_os || '';
      document.querySelector('input[name="modalAddOS"]').value = fnl_rx_add_os || '';
      
      let formattedRecommendations = '';
      try {
        const recommendations = JSON.parse(otrTestRecommendations);
        const grouped = {};

        recommendations.forEach(item => {
          if (!grouped[item.type]) {
            grouped[item.type] = [];
          }
          grouped[item.type].push(item.value);
        });

        formattedRecommendations = Object.entries(grouped)
          .map(([type, values]) => `${type}: ${values.join(', ')}`)
          .join(', ');
      } catch (e) {
        formattedRecommendations = 'Invalid format';
      }
      document.getElementById('modalreconLens').textContent = formattedRecommendations;
    
      document.getElementById('appointmentModal').classList.remove('hidden');
      document.getElementById('appointmentModal').classList.add('flex');
    }

    function closeModal() {
      document.getElementById('appointmentModal').classList.add('hidden');
      document.getElementById('appointmentModal').classList.remove('flex');
    }

    document.addEventListener('DOMContentLoaded', function() {
      const frameTypeSelect = document.getElementById('frame_type');
      const framePriceInput = document.querySelector('input[name="framePrice"]');
      const frameCodeDiv = document.getElementById('frameCode');

      if (frameTypeSelect) {
        frameTypeSelect.addEventListener('change', function() {
          const selectedOption = this.options[this.selectedIndex];

          // Update frame price
          if (selectedOption && selectedOption.dataset.price) {
            if (framePriceInput) {
              framePriceInput.value = selectedOption.dataset.price;
            }
          } else {
            if (framePriceInput) {
              framePriceInput.value = '';
            }
          }

          // Update frame code
          if (frameCodeDiv) {
            const itemId = selectedOption.getAttribute('data-id');
            frameCodeDiv.textContent = itemId ? itemId : '';
          }

          calculateAll();
        });
      }

      function calculateAll() {
        const framePrice = parseFloat(document.querySelector('input[name="framePrice"]').value) || 0;
        const lensPrice = parseFloat(document.querySelector('input[name="lensPrice"]').value) || 0;
        const jobbingPrice = parseFloat(document.querySelector('input[name="jobbingPrice"]').value) || 0;
        const pfPrice = parseFloat(document.querySelector('input[name="pfPrice"]').value) || 0;
        const discount = parseFloat(document.querySelector('input[name="discountPrice"]').value) || 0;
        const deposit = parseFloat(document.querySelector('input[name="depositPrice"]').value) || 0;

        const subtotal = framePrice + lensPrice + jobbingPrice + pfPrice;
        const total = subtotal - discount;
        const balance = total - deposit;

        document.querySelector('input[name="totalPrice"]').value = total > 0 ? total.toFixed(2) : '0.00';
        document.querySelector('input[name="totalBalance"]').value = balance > 0 ? balance.toFixed(2) : '0.00';
      }

      const calculationInputs = document.querySelectorAll(
        'input[name="framePrice"], ' +
        'input[name="lensPrice"], ' +
        'input[name="jobbingPrice"], ' +
        'input[name="pfPrice"], ' +
        'input[name="discountPrice"], ' +
        'input[name="depositPrice"]'
      );

      calculationInputs.forEach(input => {
        input.addEventListener('input', calculateAll);
      });

      calculateAll();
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