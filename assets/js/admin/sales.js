// Initialize date pickers
flatpickr("#start_date", {
    dateFormat: "Y-m-d",
    allowInput: true
});

flatpickr("#end_date", {
    dateFormat: "Y-m-d",
    allowInput: true
});

function showItemArrivedModal(orderId, orderData) {
    console.log('Order Data:', orderData); 
    // Set the order ID in the hidden field
    document.getElementById('itemArrivedOrderId').value = orderId;
    
    // Populate all the order details
    document.getElementById('modalOrderId').textContent = orderId;
    document.getElementById('modalOrderFrameType').textContent = orderData.order_frame_type || 'NONE';
    document.getElementById('modalOrderLensType').textContent = orderData.order_lens_type || 'NONE';
    document.getElementById('modalOrderDueDate').textContent = orderData.order_due_date || 'NONE';
    document.getElementById('modalItemOrderStatus').textContent = orderData.order_status || 'NONE';
    document.getElementById('modalOrderSpecialInstruc').textContent = orderData.order_special_instruc || 'None';
    
    // PD Measurements
    document.getElementById('modalOrderPd').textContent = orderData.order_pd || 'NONE';
    document.getElementById('modalOrderPupilSegHt').textContent = orderData.order_pupil_seg_ht || 'NONE';
    
    // Right Eye (OD) details
    document.getElementById('modalOrderOd').textContent = orderData.order_od || 'NONE';
    document.getElementById('modalOrderOdSph').textContent = orderData.order_od_sph || 'NONE';
    document.getElementById('modalOrderOdCyl').textContent = orderData.order_od_cyl || 'NONE';
    document.getElementById('modalOrderOdAxis').textContent = orderData.order_od_axis || 'NONE';
    document.getElementById('modalOrderOdPrism').textContent = orderData.order_od_prism || 'NONE';
    document.getElementById('modalOrderOdAdd').textContent = orderData.order_od_add || 'NONE';
    document.getElementById('modalOrderMonoOd').textContent = orderData.order_mono_od || 'NONE';
    
    // Left Eye (OS) details
    document.getElementById('modalOrderOs').textContent = orderData.order_os || 'NONE';
    document.getElementById('modalOrderOsSph').textContent = orderData.order_os_sph || 'NONE';
    document.getElementById('modalOrderOsCyl').textContent = orderData.order_os_cyl || 'NONE';
    document.getElementById('modalOrderOsAxis').textContent = orderData.order_os_axis || 'NONE';
    document.getElementById('modalOrderOsPrism').textContent = orderData.order_os_prism || 'NONE';
    document.getElementById('modalOrderOsAdd').textContent = orderData.order_os_add || 'NONE';
    document.getElementById('modalOrderMonoOs').textContent = orderData.order_mono_os || 'NONE';
    
    const form = document.getElementById('itemArrivedForm');
    const submitBtn = form.querySelector('button[type="submit"]');

    if (orderData.order_status === 'Received') {
        // Disable the submit button and change its appearance
        submitBtn.disabled = true;
        submitBtn.classList.remove('bg-green-600', 'hover:bg-green-700');
        submitBtn.classList.add('bg-gray-400', 'cursor-not-allowed');
        submitBtn.textContent = 'Already Received';
        
    } else {
        // Ensure button is enabled if status isn't Received
        submitBtn.disabled = false;
        submitBtn.classList.remove('bg-gray-400', 'cursor-not-allowed');
        submitBtn.classList.add('bg-green-600', 'hover:bg-green-700');
        submitBtn.textContent = 'Confirm Item Arrival';
        
        // Remove any existing status message
        const existingMessage = form.querySelector('.text-red-500');
        if (existingMessage) {
            existingMessage.remove();
        }
    }

    // Show the modal
    document.getElementById('itemArrivedModal').classList.remove('hidden');
}

// Function to close the item arrived modal
function closeItemArrivedModal() {
    document.getElementById('itemArrivedModal').classList.add('hidden');
}

function calculateBalance() {
    const displayBalance = document.getElementById('displayBalance');
    const displayleft = document.getElementById('billLeft');
    const displayStatus = document.getElementById('displayStatus');
    const itemStatusElement = document.getElementById('modalOrderStatus');
    const itemStatus = itemStatusElement ? itemStatusElement.textContent : '';
    const updateBtn = document.getElementById('updateBillBtn');
    const amountReceived = parseFloat(document.getElementById('amountReceived').value) || 0;

    const totalAmount = parseFloat(displayBalance.textContent.replace(' ₱', '')) || 0;
    let balance = totalAmount - amountReceived;

    displayStatus.textContent = itemStatus;
    console.log('Total Amount:', totalAmount);
    displayleft.textContent = '₱' + Math.max(0, balance).toFixed(2);
    
    if ((amountReceived >= balance || totalAmount == 0) && itemStatus === 'Received') {
        updateBtn.disabled = false;
        updateBtn.classList.remove('opacity-50', 'cursor-not-allowed');
    } else {
        updateBtn.disabled = true;
        updateBtn.classList.add('opacity-50', 'cursor-not-allowed');
    }
}

function closeUpdateModal() {
    document.getElementById('updateModal').classList.add('hidden');
}

function showModal(appId, patId, item_id, frameType, orderDueDate, balance, total, deposit, fullName, payment_status, order_status, order_id, payment_id) {
    document.getElementById('updateModal').classList.remove('hidden');
    document.getElementById('modalAppID').innerText = appId;
    document.getElementById('modalPatID').innerText = patId;
    document.getElementById('modalFrameCode').innerText = item_id;
    document.getElementById('modalFrameType').innerText = frameType;
    document.getElementById('modalDueDate').innerText = orderDueDate;
    document.getElementById('modalBalance').innerText = balance;
    document.getElementById('displayBalance').textContent = ` ₱${parseFloat(balance).toFixed(2)}`;
    document.getElementById('modalTotalBill').innerText = total;
    document.getElementById('modalDeposit').innerText = deposit;
    document.getElementById('modalName').innerText = fullName;
    document.getElementById('modalPaymentStatus').innerText = payment_status;
    document.getElementById('modalOrderStatus').innerText = order_status;
    document.getElementById('modalPaymentID').innerText = payment_id;
    document.getElementById('modalHiddenPaymentID').value = payment_id;
    document.getElementById('modalHiddenOrderID').value = order_id;
    document.getElementById('modalOrderID').innerText = order_id;
    document.getElementById('billLeft').innerText =  ` ₱${parseFloat(balance).toFixed(2)}`;
    const numericBalance = parseFloat(balance.toString().replace(/[^0-9.-]/g, ''));

    calculateBalance();
    
    if (numericBalance <= 0 && order_status === 'Received') {
        const updateBtn = document.getElementById('updateBillBtn');
        updateBtn.disabled = false;
        updateBtn.classList.remove('opacity-50', 'cursor-not-allowed');
    }
    
    document.getElementById('amountInput').value = '';
    document.getElementById('displayChange').textContent = ' ₱0.00'; 
}

document.addEventListener('DOMContentLoaded', function () {
    const amountReceivedInput = document.getElementById('amountReceived');
    const displayBalance = document.getElementById('displayBalance');
    const displayChange = document.getElementById('displayChange');

    amountReceivedInput.addEventListener('input', function () {
        const balance = parseFloat(displayBalance.textContent.replace(' ₱', '')) || 0;
        const amountReceived = parseFloat(amountReceivedInput.value) || 0;
        const change = amountReceived - balance;

        displayChange.textContent = ` ₱${(change >= 0 ? change : 0).toFixed(2)}`;
    });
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