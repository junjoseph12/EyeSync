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
  $user_role = $_SESSION['role'];

  require_once '../../controller/AppointmentController.php';
  $appointment = new Appointment();

  error_reporting(E_ALL & ~E_WARNING);
  
  // Get search and sort parameters from URL
  $search = $_GET['search'] ?? '';
  $sort = $_GET['sort'] ?? 'date_desc';
  $appointments = $appointment->getApprovals($search, $sort);

  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);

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
  <?php if (isset($_GET['status']) && isset($_GET['message'])): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: '<?= $_GET['status'] === "success" ? "success" : "error" ?>',
                title: '<?= $_GET['status'] === "success" ? "Success" : "Error" ?>',
                text: "<?= htmlspecialchars($_GET['message']) ?>",
                confirmButtonColor: '#0ea5e9'
            });
        });
    </script>
  <?php endif; ?>
  <body class="bg-[#e3f0e9] text-gray-900">
    <div class="flex">
      <!-- Sidebar-->
      <aside class="w-64 bg-[#2f4f4f] text-white h-screen p-6 space-y-8 shadow-md sticky top-0">
          <div class="flex items-center space-x-3">
              <i class="fas fa-eye text-3xl text-[#aabf8b]"></i>
              <h2 class="text-2xl font-bold">EyeSync</h2>
          </div>
          <p class="text-xs  font-semibold text-[#aabf8b]">Hi, <?php echo $user_name; ?></p>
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
          <a href="approval.php" class="px-4 py-2 font-medium text-[#4a7c59] border-b-2 border-[#4a7c59] flex items-center">
            <i class="fas fa-clock mr-2"></i> Request Approval
          </a>
          <a href="appointments.php" class="px-4 py-2 font-medium text-[#2f4f4f] hover:text-[#4a7c59] transition-colors">
            <i class="fas fa-calendar-check mr-2"></i> Scheduled Appointments
          </a>
          <a href="ready_to_pay.php" class="px-4 py-2 font-medium text-[#2f4f4f] hover:text-[#4a7c59] transition-colors">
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
                    '<?= $row['pat_id'] ?>'
                  )">
                <td class='px-4 py-3'><?= $row['app_id'] ?></td>
                <td class='px-4 py-3'><?= $fullName ?></td>
                <td class='px-4 py-3'><?= $row['app_date'] ?></td>
                <td class='px-4 py-3'><?= $row['app_date_time'] ?></td>
                <td class='px-4 py-3'><?= $row['app_status'] ?></td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($appointments)): ?>
              <tr>
                <td colspan="5" class="px-4 py-3 text-center text-gray-500">No appointments found</td>
              </tr>
            <?php endif; ?>
            </tbody>
          </table>
        </div>
  
        <!-- Appointment Modal -->
        <div id="appointmentModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/30 backdrop-blur-sm transition">
          <div class="relative w-full max-w-4xl max-h-[90vh] mx-4 bg-white rounded-2xl shadow-lg border border-[#aabf8b] p-6 animate-fade-in overflow-y-auto">
            <button onclick="closeModal()" class="absolute top-4 right-4 text-[#2f4f4f] hover:text-[#4a7c59] transition text-2xl">
              <i class="fas fa-times"></i>
            </button>

            <!-- Header -->
            <div class="text-center mb-6">
              <div class="bg-[#e3f0e9] w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-calendar-check text-[#4a7c59] text-2xl"></i>
              </div>
              <h2 class="text-2xl font-bold text-[#214436]">Appointment Details</h2>
              <p class="text-sm text-[#2f4f4f]/70 mt-1">Review and manage this appointment</p>
            </div>

            <!-- Details Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
              <div class="bg-[#f8faf7] p-4 rounded-lg border border-[#e3f0e9]">
                <label class="block text-[#2f4f4f] text-sm font-medium mb-1 flex items-center gap-2">
                  <i class="fas fa-id-card text-[#4a7c59]"></i>
                  Appointment ID
                </label>
                <div id="modalAppId" class="text-[#214436] font-semibold"></div>
              </div>
              
              <div class="bg-[#f8faf7] p-4 rounded-lg border border-[#e3f0e9]">
                <label class="block text-[#2f4f4f] text-sm font-medium mb-1 flex items-center gap-2">
                  <i class="fas fa-user text-[#4a7c59]"></i>
                  Patient Name
                </label>
                <div id="modalName" class="text-[#214436] font-semibold"></div>
              </div>
              
              <div class="bg-[#f8faf7] p-4 rounded-lg border border-[#e3f0e9]">
                <label class="block text-[#2f4f4f] text-sm font-medium mb-1 flex items-center gap-2">
                  <i class="fas fa-calendar-day text-[#4a7c59]"></i>
                  Appointment Date
                </label>
                <div id="modalDate" class="text-[#214436] font-semibold"></div>
              </div>
              
              <div class="bg-[#f8faf7] p-4 rounded-lg border border-[#e3f0e9]">
                <label class="block text-[#2f4f4f] text-sm font-medium mb-1 flex items-center gap-2">
                  <i class="fas fa-clock text-[#4a7c59]"></i>
                  Time
                </label>
                <div id="modalDateTime" class="text-[#214436] font-semibold"></div>
              </div>
              
              <div class="bg-[#f8faf7] p-4 rounded-lg border border-[#e3f0e9]">
                <label class="block text-[#2f4f4f] text-sm font-medium mb-1 flex items-center gap-2">
                  <i class="fas fa-info-circle text-[#4a7c59]"></i>
                  Status
                </label>
                <div id="modalStatus" class="text-[#214436] font-semibold"></div>
              </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 mt-6">
              <form method="POST" action="../../processor/process_approval.php" id="medicalTestForm" class="flex-1">
                <input type="hidden" name="appointment_id" id="modalHiddenAppId">
                <input type="hidden" name="patient_id" id="modalPatientId">
                
                <button type="submit" name="complete" class="w-full bg-[#4a7c59] hover:bg-[#3a6a49] text-white px-4 py-3 rounded-lg font-medium transition-all flex items-center justify-center gap-2">
                  <i class="fas fa-check-circle"></i>
                  Accept Appointment
                </button>
                <br>
                <button type="submit" name="cancel" class="w-full bg-[#FF6B6B] hover:bg-[#e05a5a] text-white px-4 py-3 rounded-lg font-medium transition-all flex items-center justify-center gap-2">
                  <i class="fas fa-times-circle"></i>
                  Cancel Appointment
                </button>
              </form>
            </div>
          </div>
        </div>
      </main>
    </div>
    <script>
        function showModal(app_id, patient_name, app_date, app_date_time, app_status, pat_id) {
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

        // Add confirmation for form submission
        document.getElementById('medicalTestForm').addEventListener('submit', function(e) {
          const buttonClicked = e.submitter;
          
          if (buttonClicked && buttonClicked.name === 'cancel') {
              e.preventDefault();
              
              const form = this; // Save reference
              
              Swal.fire({
                  title: 'Are you sure?',
                  text: "You are about to cancel this appointment!",
                  icon: 'warning',
                  showCancelButton: true,
                  confirmButtonColor: '#0e7490',
                  cancelButtonColor: '#d33',
                  confirmButtonText: 'Yes, cancel it!'
              }).then((result) => {
                  if (result.isConfirmed) {
                      // Create a hidden input to simulate original submitter
                      const hiddenInput = document.createElement('input');
                      hiddenInput.type = 'hidden';
                      hiddenInput.name = 'cancel';
                      hiddenInput.value = '1';
                      form.appendChild(hiddenInput);
                      form.submit();
                  }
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