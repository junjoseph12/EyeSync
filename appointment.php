<?php 
session_start();

if (isset($_SESSION['role'])) {
    $preserved_role = $_SESSION['role'];
}

if (isset($preserved_role)) {
    $_SESSION['role'] = $preserved_role;
}

date_default_timezone_set('Asia/Manila');
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <title>Appointment Form | EyeSync Optical Clinic</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <script src="https://cdn.tailwindcss.com"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
            body {
                font-family: 'Poppins', sans-serif;
                background-color: #e3f0e9;
            }
            .form-card {
                border: 1px solid #aabf8b;
                transition: all 0.3s ease;
            }
            .form-card:hover {
                box-shadow: 0 10px 25px -5px rgba(42, 100, 74, 0.2);
            }
        </style>
    </head>
    <body class="min-h-screen">
        <!-- Header -->
        <header class="bg-[#2f4f4f] text-white py-4 px-6 shadow-md">
            <div class="flex items-center space-x-3">
                <i class="fas fa-eye text-2xl text-[#aabf8b]"></i>
                <div>
                    <h1 class="text-2xl font-bold">EyeSync Optical Clinic</h1>
                    <p class="text-sm text-[#aabf8b]">Appointment Form: <?php echo htmlspecialchars($_SESSION['role'] ?? 'Customer'); ?></p>
                </div>
            </div>
        </header>

        <main class="p-6">
            <div class="max-w-6xl mx-auto bg-white p-8 rounded-2xl shadow-md mb-6 form-card">
                <div class="flex items-center mb-6">
                    <i class="fas fa-calendar-plus text-2xl text-[#4a7c59] mr-3"></i>
                    <h2 class="text-2xl font-bold text-[#214436]">Schedule New Appointment</h2>
                </div>

                <form action="processor/submit_appointment.php" method="POST" id="appointment-form">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Personal Information Section -->
                        <div class="md:col-span-2">
                            <div class="flex items-center mb-4">
                                <i class="fas fa-user-circle text-[#4a7c59] mr-2"></i>
                                <h3 class="text-lg font-semibold text-[#214436]">Personal Information</h3>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label for="first_name" class="block text-sm font-medium text-[#2f4f4f] mb-1">
                                        <i class="fas fa-signature text-xs text-[#4a7c59] mr-1"></i> First Name
                                    </label>
                                    <input type="text" id="first_name" name="first_name" required placeholder="First Name" 
                                        class="w-full px-4 py-2 border border-[#aabf8b] rounded-lg focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59]" />
                                </div>

                                <div>
                                    <label for="last_name" class="block text-sm font-medium text-[#2f4f4f] mb-1">
                                        <i class="fas fa-signature text-xs text-[#4a7c59] mr-1"></i> Last Name
                                    </label>
                                    <input type="text" id="last_name" name="last_name" required placeholder="Last Name" 
                                        class="w-full px-4 py-2 border border-[#aabf8b] rounded-lg focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59]" />
                                </div>
                                
                                <div>
                                    <label for="middle_initial" class="block text-sm font-medium text-[#2f4f4f] mb-1">
                                        <i class="fas fa-signature text-xs text-[#4a7c59] mr-1"></i> Middle Initial
                                    </label>
                                    <input type="text" id="middle_initial" name="middle_initial" maxlength="1" placeholder="M.I." 
                                        class="w-full px-4 py-2 border border-[#aabf8b] rounded-lg focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59]" />
                                </div>
                            </div>
                        </div>

                        <!-- Contact & Demographics -->
                        <div>
                            <div class="flex items-center mb-4">
                                <i class="fas fa-address-card text-[#4a7c59] mr-2"></i>
                                <h3 class="text-lg font-semibold text-[#214436]">Contact Details</h3>
                            </div>
                            
                            <div class="space-y-4">
                                <div>
                                    <label for="contact_number" class="block text-sm font-medium text-[#2f4f4f] mb-1">
                                        <i class="fas fa-mobile-alt text-xs text-[#4a7c59] mr-1"></i> Contact Number
                                    </label>
                                    <input type="number" id="contact_number" name="contact_number" required placeholder="0912 345 6789" 
                                        class="w-full px-4 py-2 border border-[#aabf8b] rounded-lg focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59]" />
                                </div>

                                <div>
                                    <label for="email" class="block text-sm font-medium text-[#2f4f4f] mb-1">
                                        <i class="fas fa-envelope text-xs text-[#4a7c59] mr-1"></i> Email
                                    </label>
                                    <input type="email" id="email" name="email" required placeholder="patient@example.com" 
                                        class="w-full px-4 py-2 border border-[#aabf8b] rounded-lg focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59]" />
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center mb-4">
                                <i class="fas fa-user-tag text-[#4a7c59] mr-2"></i>
                                <h3 class="text-lg font-semibold text-[#214436]">Demographics</h3>
                            </div>
                            
                            <div class="space-y-4">
                                <div>
                                    <label for="gender" class="block text-sm font-medium text-[#2f4f4f] mb-1">
                                        <i class="fas fa-venus-mars text-xs text-[#4a7c59] mr-1"></i> Gender
                                    </label>
                                    <select id="gender" name="gender" required 
                                        class="w-full px-4 py-2 border border-[#aabf8b] rounded-lg focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59]">
                                        <option value="">Select Gender</option>
                                        <option value="M">Male</option>
                                        <option value="F">Female</option>
                                        <option value="O">Other</option>
                                    </select>
                                </div>
                        
                                <div>
                                    <label for="dob" class="block text-sm font-medium text-[#2f4f4f] mb-1">
                                        <i class="fas fa-birthday-cake text-xs text-[#4a7c59] mr-1"></i> Date of Birth
                                    </label>
                                    <input type="date" id="dob" name="dob" required 
                                        class="w-full px-4 py-2 border border-[#aabf8b] rounded-lg focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59]" />
                                </div>
                            </div>
                        </div>

                        <!-- Address & Occupation -->
                        <div>
                            <div class="flex items-center mb-4">
                                <i class="fas fa-home text-[#4a7c59] mr-2"></i>
                                <h3 class="text-lg font-semibold text-[#214436]">Address</h3>
                            </div>
                            
                            <div>
                                <label for="home_address" class="block text-sm font-medium text-[#2f4f4f] mb-1">
                                    <i class="fas fa-map-marker-alt text-xs text-[#4a7c59] mr-1"></i> Home Address
                                </label>
                                <input type="text" id="home_address" name="home_address" placeholder="123 Main St, City" required 
                                    class="w-full px-4 py-2 border border-[#aabf8b] rounded-lg focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59]" />
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center mb-4">
                                <i class="fas fa-briefcase text-[#4a7c59] mr-2"></i>
                                <h3 class="text-lg font-semibold text-[#214436]">Occupation</h3>
                            </div>
                            
                            <div>
                                <label for="occupation" class="block text-sm font-medium text-[#2f4f4f] mb-1">
                                    <i class="fas fa-user-tie text-xs text-[#4a7c59] mr-1"></i> Occupation
                                </label>
                                <input type="text" id="occupation" name="occupation" placeholder="e.g., Teacher, Engineer" required 
                                    class="w-full px-4 py-2 border border-[#aabf8b] rounded-lg focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59]" />
                            </div>
                        </div>

                        <!-- Appointment Details -->
                        <div class="md:col-span-2">
                            <div class="flex items-center mb-4">
                                <i class="fas fa-calendar-check text-[#4a7c59] mr-2"></i>
                                <h3 class="text-lg font-semibold text-[#214436]">Appointment Details</h3>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="app_date_time" class="block text-sm font-medium text-[#2f4f4f] mb-1">
                                        <i class="fas fa-clock text-xs text-[#4a7c59] mr-1"></i> Date & Time
                                    </label>
                                    <input type="datetime-local" id="app_date_time" name="app_date_time" required 
                                        class="w-full px-4 py-2 border border-[#aabf8b] rounded-lg focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59]" />
                                </div>
                                
                                <div>
                                    <label for="remarks" class="block text-sm font-medium text-[#2f4f4f] mb-1">
                                        <i class="fas fa-sticky-note text-xs text-[#4a7c59] mr-1"></i> Service Type
                                    </label>
                                    <select name="remarks" required 
                                        class="w-full px-4 py-2 border border-[#aabf8b] rounded-lg focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59]">
                                        <option value="">-- Select Service --</option>
                                        <option value="Eye Exam">Eye Exam</option>
                                        <option value="Prescription Glasses">Prescription Glasses</option>
                                        <option value="Contact Lens Fitting">Contact Lens Fitting</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-between items-center">
                        <button onclick="window.location.href='<?php
                            if (isset($_SESSION['role'])) {
                                if ($_SESSION['role'] === 'Admin') {
                                    echo 'view/admin/appointments.php';
                                } elseif ($_SESSION['role'] === 'Staff') {
                                    echo 'view/staff/appointments.php';
                                }
                            } else {
                                echo 'LandingPage.php';
                            }
                            ?>'" 
                            type="button" 
                            class="px-6 py-2 bg-[#e3f0e9] text-[#2f4f4f] rounded-lg hover:bg-[#d0e0d8] font-medium transition-all">
                            <i class="fas fa-arrow-left mr-2"></i> Back
                        </button>
                        <button type="submit" 
                            class="px-6 py-2 bg-[#4a7c59] text-white rounded-lg hover:bg-[#3a6a49] font-semibold transition-all">
                            <i class="fas fa-calendar-plus mr-2"></i> Schedule Appointment
                        </button>
                    </div>
                </form>
            </div>
        </main>

        <footer class="text-center text-[#2f4f4f] text-sm py-6 mt-10">
            © 2025 EyeSync Optical Clinic. All rights reserved.
        </footer>

        <script>
            <?php if (isset($_SESSION['swal'])): ?>
                Swal.fire({
                    icon: '<?= $_SESSION['swal']['icon'] ?>',
                    title: '<?= $_SESSION['swal']['title'] ?>',
                    text: '<?= $_SESSION['swal']['text'] ?>',
                    footer: '<?= $_SESSION['swal']['footer'] ?>',
                    confirmButtonColor: '#4a7c59'
                });
                <?php unset($_SESSION['swal']); ?>
            <?php endif; ?>

            document.getElementById('appointment-form').addEventListener('submit', function (e) {
                e.preventDefault(); 

                Swal.fire({
                    title: 'Confirm Appointment?',
                    text: "Please confirm that all details are correct.",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#4a7c59',
                    cancelButtonColor: '#FF6B6B',
                    confirmButtonText: 'Yes, Schedule It',
                    cancelButtonText: 'Cancel',
                    customClass: {
                        popup: 'border border-[#aabf8b]'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        e.target.submit();
                    }
                });
            });
        </script>
    </body>
</html>