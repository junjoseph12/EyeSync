 // Password visibility toggle
    function togglePasswordVisibility(fieldId) {
        const field = document.getElementById(fieldId);
        field.type = field.type === 'password' ? 'text' : 'password';
    }

    // Edit modal display
    function showEditModal(id, role, fname, initial, lname, username, email, phone) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_role').value = role;
        document.getElementById('edit_fname').value = fname;
        document.getElementById('edit_initial').value = initial;
        document.getElementById('edit_lname').value = lname;
        document.getElementById('edit_email').value = email;
        document.getElementById('edit_phone_num').value = phone;
        
        // Display current username (readonly)
        document.getElementById('current_username_display').textContent = username;
        document.getElementById('current_username').value = username;
        
        // Clear password fields
        document.getElementById('edit_password').value = '';
        document.getElementById('edit_confirm_password').value = '';
        
        document.getElementById('editModal').classList.remove('hidden');
    }

    // Confirm before deactivating/activating account
    function confirmStatusChange(form) {
        const action = form.querySelector('[name="toggle_status"]').textContent.trim();
        const accountName = form.closest('tr').querySelector('td:first-child').textContent.trim();
        
        Swal.fire({
            title: `Confirm ${action}`,
            text: `Are you sure you want to ${action.toLowerCase()} ${accountName}'s account?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4a7c59',
            cancelButtonColor: '#d33',
            confirmButtonText: `Yes, ${action}`,
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
        
        return false;
    }

    // Tab switching functionality
    document.addEventListener('DOMContentLoaded', function() {
        const accountsTab = document.getElementById('accountsTab');
        const logsTab = document.getElementById('logsTab');
        const accountsSection = document.getElementById('accountsSection');
        const logsSection = document.getElementById('logsSection');
        
        accountsTab.addEventListener('click', function() {
            accountsSection.classList.remove('hidden');
            logsSection.classList.add('hidden');
            accountsTab.classList.add('text-[#4a7c59]', 'border-b-2', 'border-[#4a7c59]');
            accountsTab.classList.remove('text-[#2f4f4f]');
            logsTab.classList.add('text-[#2f4f4f]');
            logsTab.classList.remove('text-[#4a7c59]', 'border-b-2', 'border-[#4a7c59]');
        });
        
        logsTab.addEventListener('click', function() {
            accountsSection.classList.add('hidden');
            logsSection.classList.remove('hidden');
            logsTab.classList.add('text-[#4a7c59]', 'border-b-2', 'border-[#4a7c59]');
            logsTab.classList.remove('text-[#2f4f4f]');
            accountsTab.classList.add('text-[#2f4f4f]');
            accountsTab.classList.remove('text-[#4a7c59]', 'border-b-2', 'border-[#4a7c59]');
        });

        // Add confirmation to all status toggle forms
        document.querySelectorAll('form[action="admin-accounts.php"]').forEach(form => {
            if (form.querySelector('[name="toggle_status"]')) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    confirmStatusChange(this);
                });
            }
        });
        
        // Handle sort dropdown changes
        const sortSelect = document.querySelector('select[name="sort"]');
        if (sortSelect) {
            sortSelect.addEventListener('change', function() {
                this.form.submit();
            });
        }
    });