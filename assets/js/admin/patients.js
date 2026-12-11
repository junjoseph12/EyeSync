const medicalRecords = JSON.parse(document.getElementById('medicalRecordsData').textContent);

function showModal(appId, fullName, date, status, medStatus, patId) {
    document.getElementById('modalName').innerText = fullName;
    document.getElementById('medicalModal').classList.remove('hidden');

    const tbody = document.getElementById('modalMedicalData');
    tbody.innerHTML = '';

    const records = medicalRecords[patId];
    if (!records || records.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4" class="px-4 py-2 text-center text-gray-500">No records found.</td></tr>';
    } else {
        records.forEach(row => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="px-4 py-2">${row.app_id}</td>
                <td class="px-4 py-2">${row.pat_id}</td>
                <td class="px-4 py-2">${row.med_rec_date}</td>
                <td class="px-4 py-3">
                    <button onclick="fetchMedicalRecord(${row.pat_id}, ${row.app_id})" class="bg-[#4a7c59] hover:bg-[#3a6a49] text-white text-xs shadow px-4 py-2 rounded">
                        View Details
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
        });
    }
}

function openAddModal(id, fullname, dob, gender, phone, email, address, pat_occupation) {
    // Set current datetime in Asia/Manila timezone
    const now = new Date();
    const options = {
        timeZone: 'Asia/Manila',
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
        hour12: true
    };
    
    // Format as YYYY-MM-DD HH:MM for database
    const formattedDateTime = now.toLocaleString('en-US', {
        timeZone: 'Asia/Manila',
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
        hour12: false
    }).replace(/(\d+)\/(\d+)\/(\d+), (\d+:\d+)/, '$3-$1-$2 $4');
    
    document.getElementById('modal_pat_id').value = id;
    document.getElementById('modal_fullname').innerText = fullname;
    document.getElementById('modal_dob').innerText = dob;
    document.getElementById('modal_gender').innerText = gender;
    document.getElementById('modal_phone').value = phone;
    document.getElementById('modal_email').value = email;
    document.getElementById('modal_address').value = address;
    document.getElementById('modal_occupation').value = pat_occupation;
    
    // Set the current datetime value
    document.getElementById('current_datetime').value = formattedDateTime;
    
    document.getElementById('addAppointmentModal').classList.remove('hidden');
}

function fetchMedicalRecord(pat_id, app_id) {
    fetch('../../processor/get_medical_record.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: `pat_id=${pat_id}&app_id=${app_id}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            document.getElementById('detailedMedicalContent').innerHTML = '<p>Error loading data.</p>';
        } else {
            const fullName = `${data.pat_fname} ${data.pat_initial ? data.pat_initial + '.' : ''} ${data.pat_lname}`;
            const formattedLens = formatLensRecommendations(data.otr_test_recommendations_lens);

            // Render the data inside the modal content
            document.getElementById('detailedMedicalContent').innerHTML = `
                <!-- Patient Information  Section -->
                <h2 class="text-2xl font-semibold mb-4 text-cyan-800">Detailed Medical Record</h2>
                <h3 class="text-lg font-semibold mb-3 text-cyan-700 border-b pb-2">Patient Infromation</h3>
                <div class="bg-cyan-50 p-4 rounded-lg mb-6">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Patient ID</p>
                            <p class="font-semibold">${data.pat_id}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Patient Name</p>
                            <p class="font-semibold">${fullName}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Appointment ID</p>
                            <p class="font-semibold">${data.app_id}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Record Date</p>
                            <p class="font-semibold">${data.med_rec_date}</p>
                        </div>
                    </div>
                </div>

                <!-- Patient Reasons Section -->
                <div class="medical-detail animate-fade-in">
                    <h3 class="text-lg font-semibold mb-3 text-cyan-700 border-b pb-2">Patient Reasons</h3>
                    <div class="medical-detail-grid">
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <h4 class="font-medium text-gray-700 mb-2">Visual Needs</h4>
                            <p class="text-gray-600">${data.med_rec_visual_needs}</p>
                        </div>
                    
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <h4 class="font-medium text-gray-700 mb-2">Chief Complaint</h4>
                            <p class="text-gray-600">${data.med_rec_chief_complaint}</p>
                        </div>
                    </div>
                </div>

                <!-- Medical History Section -->
                <div class="medical-detail animate-fade-in">
                    <h3 class="text-lg font-semibold mb-3 text-cyan-700 border-b pb-2">Medical History</h3>
                    <div class="medical-detail-grid">
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <h4 class="font-medium text-gray-700 mb-2">Ocular History</h4>
                            <p class="text-gray-600">${data.med_rec_ocular_history}</p>
                        </div>
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <h4 class="font-medium text-gray-700 mb-2">Medical History</h4>
                            <p class="text-gray-600">${data.med_rec_medical_history}</p>
                        </div>
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <h4 class="font-medium text-gray-700 mb-2">Family History</h4>
                            <p class="text-gray-600">${data.med_rec_family_history}</p>
                        </div>
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <h4 class="font-medium text-gray-700 mb-2">Ophithalmoscopy</h4>
                            <p class="text-gray-600">${data.med_rec_ophithalmoscopy}</p>
                        </div>
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <h4 class="font-medium text-gray-700 mb-2">Old Rex OD</h4>
                            <p class="text-gray-600">${data.med_rec_old_rex_od}</p>
                        </div>
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <h4 class="font-medium text-gray-700 mb-2">Old Rex OS</h4>
                            <p class="text-gray-600">${data.med_rec_old_rex_os}</p>
                        </div>
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <h4 class="font-medium text-gray-700 mb-2">Ishihara Test Result</h4>
                            <p class="text-gray-600">${data.med_rec_ishihara_test_result}</p>
                        </div>
                    </div>
                </div>
                         
                <!-- vacc Section -->
                <div class="medical-detail animate-fade-in">
                    <h3 class="text-lg font-semibold mb-3 text-cyan-700 border-b pb-2">Test Results</h3>
                    <div class="medical-detail-grid">
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <h4 class="font-medium text-gray-700 mb-2">Visual Acuity (CC)</h4>
                            <div class="space-y-1">
                                <p class="text-sm">Far OD: ${data.vacc_far_od || 'None'}</p>
                                <p class="text-sm">Far OS: ${data.vacc_far_os || 'None'}</p>
                                <p class="text-sm">Far OU: ${data.vacc_far_ou || 'None'}</p>
                            </div>
                                <div class="space-y-1">
                                <p class="text-sm">Near OD: ${data.vacc_near_od || 'None'}</p>
                                <p class="text-sm">Near OS: ${data.vacc_near_os || 'None'}</p>
                                <p class="text-sm">Near OU: ${data.vacc_near_ou || 'None'}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-sm">PH OD: ${data.vacc_ph_od || 'None'}</p>
                                <p class="text-sm">PH OS: ${data.vacc_ph_os || 'None'}</p>
                            </div>
                        </div>
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <h4 class="font-medium text-gray-700 mb-2">Visual Acuity (SC)</h4>
                            <div class="space-y-1">
                                <p class="text-sm">Far OD: ${data.vasc_far_od || 'None'}</p>
                                <p class="text-sm">Far OS: ${data.vasc_far_os || 'None'}</p>
                                <p class="text-sm">Far OU: ${data.vasc_far_ou || 'None'}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-sm">Near OD: ${data.vasc_near_od || 'None'}</p>
                                <p class="text-sm">Near OS: ${data.vasc_near_os || 'None'}</p>
                                <p class="text-sm">Near OU: ${data.vasc_near_ou || 'None'}</p>
                            </div>
                        </div>
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <h4 class="font-medium text-gray-700 mb-2">Pupillary Distance</h4>
                            <div class="space-y-1">
                                <p class="text-sm">Far OD: ${data.pd_far_od || 'None'}</p>
                                <p class="text-sm">Far OS: ${data.pd_far_os || 'None'}</p>
                                <p class="text-sm">Far OU: ${data.pd_far_ou || 'None'}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-sm">Near OD: ${data.pd_near_od || 'None'}</p>
                                <p class="text-sm">Near OS: ${data.pd_near_os || 'None'}</p>
                                <p class="text-sm">Near OU: ${data.pd_near_ou || 'None'}</p>
                            </div>
                        </div>
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <h4 class="font-medium text-gray-700 mb-2">Refraction</h4>
                            <div class="space-y-1">
                                <p class="text-sm">OD Grade: ${data.rfn_od_grade || 'None'}</p>
                                <p class="text-sm">OS Grade: ${data.rfn_os_grade || 'None'}</p>
                                <p class="text-sm">ADD: ${data.rfn_add || 'None'}</p>
                                <p class="text-sm">VA: ${data.rfn_va || 'None'}</p>
                                <p class="text-sm">OD: ${data.rfn_od || 'None'}</p>
                                <p class="text-sm">OS: ${data.rfn_os || 'None'}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- final Section -->
                <div class="medical-detail animate-fade-in">
                    <h3 class="text-lg font-semibold mb-3 text-cyan-700 border-b pb-2">Final Prescription</h3>
                    <div class="medical-detail-grid">
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <h4 class="font-medium text-gray-700 mb-2">Right Eye (OD)</h4>
                            <div class="space-y-1">
                                <p class="text-sm">Sphere: ${data.fnl_rx_sphere_od || 'None'}</p>
                                <p class="text-sm">Cylinder: ${data.fnl_rx_cylinder_od || 'None'}</p>
                                <p class="text-sm">Axis: ${data.fnl_rx_axis_od || 'None'}</p>
                                <p class="text-sm">ADD: ${data.fnl_rx_add_od || 'None'}</p>
                                <p class="text-sm">Prism: ${data.fnl_rx_prism_od || 'None'}</p>
                                <p class="text-sm">VA: ${data.fnl_rx_va_od || 'None'}</p>
                            </div>
                        </div>
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <h4 class="font-medium text-gray-700 mb-2">Left Eye (OS)</h4>
                            <div class="space-y-1">
                                <p class="text-sm">Sphere: ${data.fnl_rx_sphere_os || 'None'}</p>
                                <p class="text-sm">Cylinder: ${data.fnl_rx_cylinder_os || 'None'}</p>
                                <p class="text-sm">Axis: ${data.fnl_rx_axis_os || 'None'}</p>
                                <p class="text-sm">ADD: ${data.fnl_rx_add_os || 'None'}</p>
                                <p class="text-sm">Prism: ${data.fnl_rx_prism_os || 'None'}</p>
                                <p class="text-sm">VA: ${data.fnl_rx_va_os || 'None'}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- other Section -->
                <div class="medical-detail animate-fade-in">
                    <h3 class="text-lg font-semibold mb-3 text-cyan-700 border-b pb-2">Other Tests & Recommendations</h3>
                    <div class="space-y-4">
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <h4 class="font-medium text-gray-700 mb-2">Diagnosis</h4>
                            <p class="text-gray-600">${data.otr_test_diagnosis || 'None'}</p>
                        </div>

                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <h4 class="font-medium text-gray-700 mb-2">Management Plan</h4>
                            <p class="text-gray-600">${data.otr_test_management_plan || 'None'}</p>
                        </div>

                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <h4 class="font-medium text-gray-700 mb-2">Lens Recommendations</h4>
                            <p class="text-gray-600">${formattedLens || 'None'}</p>
                        </div>
                    </div>
                </div>

                <!-- remarks Section -->
                <div class="medical-detail animate-fade-in">
                    <h3 class="text-lg font-semibold mb-3 text-cyan-700 border-b pb-2">Additional Remarks</h3>
                    <div class="bg-white p-4 rounded-lg shadow-sm">
                        <p class="text-gray-600">${data.med_rec_remarks || 'None'}</p>
                    </div>
                </div>
            `;
        }

        document.getElementById('detailedMedicalModal').classList.remove('hidden');
    })
    .catch(err => {
        document.getElementById('detailedMedicalContent').innerHTML = '<p>Failed to fetch data.</p>';
        document.getElementById('detailedMedicalModal').classList.remove('hidden');
    });
}

function formatLensRecommendations(recommendations) {
    if (!recommendations) return 'None';
    
    const lensData = typeof recommendations === 'string' ? JSON.parse(recommendations) : recommendations;

    const grouped = {};
    for (const item of lensData) {
        if (!grouped[item.type]) {
            grouped[item.type] = [];
        }
        grouped[item.type].push(item.value);
    }

    const formatted = Object.entries(grouped)
        .map(([type, values]) => `${type}: ${values.join(', ')}`)
        .join(' | ');

    return formatted;
}

function closeMedicalModal() {
    document.getElementById('medicalModal').classList.add('hidden');
}

function closeDetailedMedicalModal() {
    document.getElementById('detailedMedicalModal').classList.add('hidden');
}

function closeAddModal() {
    document.getElementById('addAppointmentModal').classList.add('hidden');
}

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