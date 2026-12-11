// Add Appointment Modal Functions
function openAddModal(id, fullname, dob, gender, phone, email, address, pat_occupation) {
    document.getElementById('modal_pat_id').value = id;
    document.getElementById('modal_fullname').innerText = fullname;
    document.getElementById('modal_dob').innerText = dob;
    document.getElementById('modal_gender').innerText = gender;
    document.getElementById('modal_phone').value = phone;
    document.getElementById('modal_email').value = email;
    document.getElementById('modal_address').value = address;
    document.getElementById('modal_occupation').value = pat_occupation;
    document.getElementById('addAppointmentModal').classList.remove('hidden');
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
            confirmButtonColor: '#4a7c59'
        });
        sessionStorage.removeItem('alert');
    }
});