@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Loading State -->
<div id="loading" class="text-center py-5">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
    <p class="mt-3 text-muted">Loading dashboard...</p>
</div>

<!-- Error Message -->
<div id="errorMessage" class="alert alert-danger d-none" role="alert"></div>

<!-- Dashboard Content -->
<div id="dashboardContent" class="d-none">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <div class="mb-3 mb-md-0">
            <h1 class="h2 fw-bold mb-2">
                Welcome back, <span id="userName"></span>!
            </h1>
            <p class="text-muted mb-0">
                <span id="userEmail" class="fw-medium"></span>
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('home') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-house"></i> Go to Home
            </a>
            <button id="logoutBtn" class="btn btn-danger btn-sm">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </div>
    </div>

    <!-- Stats Cards Grid -->
    <div class="row g-3 mb-4">
        <!-- Pending Expenses Card -->
        <div class="col-md-4">
            <div class="card border-warning h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Pending Expenses</p>
                            <h3 id="pendingExpensesCount" class="mb-0 text-warning">-</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 rounded p-2">
                            <i class="bi bi-currency-dollar fs-4 text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payments Received Card -->
        <div class="col-md-4">
            <div class="card border-success h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Payments Received</p>
                            <h3 id="paymentsReceivedCount" class="mb-0 text-success">-</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded p-2">
                            <i class="bi bi-check-circle fs-4 text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Groups Card -->
        <div class="col-md-4">
            <div class="card border-info h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">My Groups</p>
                            <h3 id="groupsCount" class="mb-0 text-info">-</h3>
                        </div>
                        <div class="bg-info bg-opacity-10 rounded p-2">
                            <i class="bi bi-people fs-4 text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="row g-4 mb-4">
        <!-- Left Column - Main Content -->
        <div class="col-lg-8">
            <!-- Expense Notifications Section -->
            <div class="card border-warning mb-4">
                <div class="card-header bg-warning bg-opacity-10">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-bell"></i> Expense Notifications
                    </h5>
                </div>
                <div class="card-body">
                    <div id="expenseNotifications">
                        <p class="text-muted text-center py-4 mb-0">Loading notifications...</p>
                    </div>
                </div>
            </div>

            <!-- Payments Received Section -->
            <div class="card border-success mb-4">
                <div class="card-header bg-success bg-opacity-10">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-check-circle"></i> Payments Received
                    </h5>
                </div>
                <div class="card-body">
                    <div id="paymentsReceived">
                        <p class="text-muted text-center py-4 mb-0">Loading payments...</p>
                    </div>
                </div>
            </div>

            <!-- Groups List Section -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-people"></i> My Groups
                    </h5>
                </div>
                <div class="card-body">
                    <div id="groupsList">
                        <p class="text-muted text-center py-4 mb-0">Loading groups...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Sidebar -->
        <div class="col-lg-4">
            <!-- Quick Actions Card -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <button 
                        id="createGroupModalBtn"
                        class="btn btn-primary w-100"
                        data-bs-toggle="modal"
                        data-bs-target="#createGroupModal"
                    >
                        <i class="bi bi-plus-circle"></i> Create New Group
                    </button>
                </div>
            </div>

            <!-- Profile Card -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Profile Information</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted text-uppercase">Name</small>
                        <p id="userNameDisplay" class="mb-0 fw-medium"></p>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted text-uppercase">Email</small>
                        <p id="userEmailDisplay" class="mb-0 fw-medium"></p>
                    </div>
                    <hr>
                    <div>
                        <small class="text-muted text-uppercase">Authentication</small>
                        <p class="mb-0 small text-muted">Sanctum Token</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Account Settings Section -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Account Settings</h5>
        </div>
        <div class="card-body">
            <!-- Profile Update Form -->
            <div class="mb-4">
                <h5 class="mb-3">Update Profile</h5>
                <form id="updateProfileForm">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="updateName" class="form-label">Name</label>
                            <input 
                                type="text" 
                                id="updateName" 
                                name="name" 
                                class="form-control"
                                placeholder="Enter your name"
                            >
                        </div>
                        <div class="col-md-6">
                            <label for="updateEmail" class="form-label">Email</label>
                            <input 
                                type="email" 
                                id="updateEmail" 
                                name="email" 
                                class="form-control"
                                placeholder="Enter your email"
                            >
                        </div>
                    </div>

                    <hr class="my-4">
                    <p class="fw-medium mb-3">Change Password (optional)</p>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="updatePassword" class="form-label">New Password</label>
                            <input 
                                type="password" 
                                id="updatePassword" 
                                name="password" 
                                class="form-control"
                                placeholder="Enter new password"
                            >
                        </div>
                        <div class="col-md-6">
                            <label for="updatePasswordConfirmation" class="form-label">Confirm New Password</label>
                            <input 
                                type="password" 
                                id="updatePasswordConfirmation" 
                                name="password_confirmation" 
                                class="form-control"
                                placeholder="Confirm new password"
                            >
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="updateCurrentPassword" class="form-label">Current Password (required if changing password)</label>
                        <input 
                            type="password" 
                            id="updateCurrentPassword" 
                            name="current_password" 
                            class="form-control"
                            placeholder="Enter current password"
                        >
                    </div>

                    <div id="profileFormError" class="alert alert-danger d-none" role="alert"></div>
                    <div id="profileFormSuccess" class="alert alert-success d-none" role="alert"></div>

                    <button type="submit" id="updateProfileBtn" class="btn btn-primary">
                        Update Profile
                    </button>
                </form>
            </div>

            <!-- Delete Account Section -->
            <hr>
            <div class="alert alert-danger">
                <h6 class="alert-heading">Delete Account</h6>
                <p class="mb-3 small">
                    Once you delete your account, there is no going back. Please be certain. This will permanently delete your account and all associated data.
                </p>
                <button id="deleteAccountBtn" class="btn btn-danger btn-sm">
                    Delete My Account
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Create Group Modal -->
<div class="modal fade" id="createGroupModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create a New Group</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="createGroupForm">
                    <div class="mb-3">
                        <label for="groupName" class="form-label">Group Name</label>
                        <input 
                            type="text" 
                            id="groupName" 
                            name="name" 
                            class="form-control"
                            required
                            placeholder="Enter group name"
                        >
                    </div>

                    <div class="mb-3">
                        <label for="groupMembers" class="form-label">Select Members</label>
                        <select 
                            id="groupMembers" 
                            name="member_ids[]" 
                            multiple
                            size="8"
                            class="form-select"
                        >
                            <option value="" disabled>Loading users...</option>
                        </select>
                        <small class="text-muted">Hold Ctrl (Windows) or Cmd (Mac) to select multiple users</small>
                    </div>

                    <div id="groupFormError" class="alert alert-danger d-none" role="alert"></div>
                    <div id="groupFormSuccess" class="alert alert-success d-none" role="alert"></div>

                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="createGroupBtn" class="btn btn-primary">Create Group</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
(async function() {
    // Prevent redirect loops
    if (sessionStorage.getItem('redirecting')) {
        sessionStorage.removeItem('redirecting');
        return;
    }
    
    const token = localStorage.getItem('auth_token');
    
    if (!token) {
        if (window.location.pathname !== '/login') {
            sessionStorage.setItem('redirecting', 'true');
            window.location.href = '{{ route("login") }}';
        }
        return;
    }

    try {
        // Fetch user data with Authorization header from API endpoint
        const response = await fetch('{{ route("api.user") }}', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'Authorization': 'Bearer ' + token
            }
        });

        if (response.status === 401 || response.status === 403) {
            // Token invalid, clear it and redirect to login
            localStorage.removeItem('auth_token');
            // Prevent redirect loops by checking if we're already redirecting
            if (window.location.pathname !== '/login' && !sessionStorage.getItem('redirecting')) {
                sessionStorage.setItem('redirecting', 'true');
                window.location.href = '{{ route("login") }}';
            }
            return;
        }

        const data = await response.json();
        
        if (data.user) {
            // Display user data
            document.getElementById('userName').textContent = data.user.name;
            document.getElementById('userNameDisplay').textContent = data.user.name;
            document.getElementById('userEmail').textContent = data.user.email;
            document.getElementById('userEmailDisplay').textContent = data.user.email;
            document.getElementById('loading').classList.add('d-none');
            document.getElementById('dashboardContent').classList.remove('d-none');
            
            // Populate profile update form
            document.getElementById('updateName').value = data.user.name;
            document.getElementById('updateEmail').value = data.user.email;
            
            // Update navigation with actual user name
            const navUserName = document.getElementById('navUserName');
            if (navUserName) {
                navUserName.textContent = 'Welcome, ' + data.user.name;
            }

            // Load users for group creation
            await loadUsers();
            
            // Load user's groups
            await loadGroups();
            
            // Load expense notifications
            await loadExpenseNotifications();
            
            // Load payments received
            await loadReceivedPayments();
        }
    } catch (error) {
        document.getElementById('loading').classList.add('d-none');
        document.getElementById('errorMessage').textContent = 'Failed to load dashboard. Please try again.';
        document.getElementById('errorMessage').classList.remove('d-none');
    }
})();

// Logout handler
document.getElementById('logoutBtn').addEventListener('click', async function() {
    const token = localStorage.getItem('auth_token');
    
    if (!token) {
        window.location.href = '{{ route("login") }}';
        return;
    }

    try {
        const response = await fetch('{{ route("logout") }}', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Authorization': 'Bearer ' + token,
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        // Remove token and redirect
        localStorage.removeItem('auth_token');
        window.location.href = '{{ route("login") }}';
    } catch (error) {
        // Even if logout fails, remove token and redirect
        localStorage.removeItem('auth_token');
        window.location.href = '{{ route("login") }}';
    }
});

// Load users for multiselect
async function loadUsers() {
    const token = localStorage.getItem('auth_token');
    if (!token) return;

    try {
        const response = await fetch('{{ route("api.users") }}', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'Authorization': 'Bearer ' + token
            }
        });

        if (response.ok) {
            const data = await response.json();
            const select = document.getElementById('groupMembers');
            if (select) {
                select.innerHTML = '';
                
                if (data.users && data.users.length > 0) {
                    data.users.forEach(user => {
                        const option = document.createElement('option');
                        option.value = user.id;
                        option.textContent = `${user.name} (${user.email})`;
                        select.appendChild(option);
                    });
                } else {
                    const option = document.createElement('option');
                    option.value = '';
                    option.textContent = 'No other users available';
                    option.disabled = true;
                    select.appendChild(option);
                }
            }
        }
    } catch (error) {
        console.error('Error loading users:', error);
    }
}

// Load user's groups
async function loadGroups() {
    const token = localStorage.getItem('auth_token');
    if (!token) return;

    try {
        const response = await fetch('{{ route("api.groups.index") }}', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'Authorization': 'Bearer ' + token
            }
        });

        if (response.ok) {
            const data = await response.json();
            const groupsList = document.getElementById('groupsList');
            const groupsCount = document.getElementById('groupsCount');
            
            if (groupsCount) {
                groupsCount.textContent = data.groups ? data.groups.length : 0;
            }
            
            if (groupsList) {
                if (data.groups && data.groups.length > 0) {
                    groupsList.innerHTML = '';
                    data.groups.forEach(group => {
                        const groupDiv = document.createElement('div');
                        groupDiv.className = 'card mb-3 cursor-pointer';
                        
                        const membersList = group.members.map(m => m.name).join(', ');
                        groupDiv.innerHTML = `
                            <div class="card-body">
                                <h5 class="card-title">${group.name}</h5>
                                <p class="card-text small mb-1">
                                    <span class="fw-medium">Created by:</span> ${group.creator.name}
                                </p>
                                <p class="card-text small mb-0">
                                    <span class="fw-medium">Members:</span> ${membersList}
                                </p>
                            </div>
                        `;

                        // Navigate to group detail page on click
                        const groupDetailUrlTemplate = '{{ route("groups.show", ":id") }}';
                        groupDiv.addEventListener('click', () => {
                            const url = groupDetailUrlTemplate.replace(':id', group.id);
                            window.location.href = url;
                        });

                        groupsList.appendChild(groupDiv);
                    });
                } else {
                    groupsList.innerHTML = '<p class="text-muted text-center py-4 mb-0">You are not a member of any groups yet.</p>';
                }
            }
        }
    } catch (error) {
        console.error('Error loading groups:', error);
        const groupsList = document.getElementById('groupsList');
        if (groupsList) {
            groupsList.innerHTML = '<p class="text-danger text-center py-4 mb-0">Error loading groups.</p>';
        }
    }
}

// Load expense notifications (expenses user owes)
async function loadExpenseNotifications() {
    const token = localStorage.getItem('auth_token');
    if (!token) return;

    try {
        const response = await fetch('{{ route("api.expenses.user") }}', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'Authorization': 'Bearer ' + token
            }
        });

        if (response.ok) {
            const data = await response.json();
            const notificationsContainer = document.getElementById('expenseNotifications');
            const pendingExpensesCount = document.getElementById('pendingExpensesCount');
            
            // Update stats counter
            const pendingCount = data.expenses ? data.expenses.filter(e => !e.is_paid).length : 0;
            if (pendingExpensesCount) {
                pendingExpensesCount.textContent = pendingCount;
            }
            
            if (notificationsContainer) {
                if (data.expenses && data.expenses.length > 0) {
                    notificationsContainer.innerHTML = '';
                    data.expenses.forEach(item => {
                        const notificationDiv = document.createElement('div');
                        notificationDiv.className = 'alert alert-warning mb-3';
                        notificationDiv.setAttribute('data-split-id', item.split_id);
                        
                        let expenseDate = item.expense.expense_date;
                        try {
                            expenseDate = new Date(item.expense.expense_date).toLocaleDateString();
                        } catch (e) {
                            expenseDate = item.expense.expense_date;
                        }
                        const description = item.expense.description ? ` - ${item.expense.description}` : '';
                        const category = item.expense.category ? ` (${item.expense.category})` : '';
                        
                        const groupDetailUrlTemplate = '{{ route("groups.show", ":id") }}';
                        const groupUrl = groupDetailUrlTemplate.replace(':id', item.group.id);
                        
                        // Check if already paid
                        const isPaid = item.is_paid || false;
                        const paymentMethod = item.payment_method || '';
                        const paidAt = item.paid_at ? new Date(item.paid_at).toLocaleDateString() : '';
                        
                        let paymentSection = '';
                        if (isPaid) {
                            paymentSection = `
                                <div class="alert alert-success mt-2 mb-0">
                                    <small><strong>✓ Paid</strong> via ${paymentMethod} on ${paidAt}</small>
                                </div>
                            `;
                        } else {
                            paymentSection = `
                                <div class="mt-2">
                                    <label class="form-label small fw-medium">Pay Using:</label>
                                    <div class="d-grid gap-2">
                                        <button id="payCashBtn-${item.split_id}" class="btn btn-outline-secondary btn-sm">
                                            <i class="bi bi-cash"></i> Cash
                                        </button>
                                        <button id="payUPIBtn-${item.split_id}" class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-phone"></i> UPI
                                        </button>
                                        <button id="payBankBtn-${item.split_id}" class="btn btn-outline-info btn-sm">
                                            <i class="bi bi-bank"></i> Bank Transfer
                                        </button>
                                        <button id="payCardBtn-${item.split_id}" class="btn btn-outline-warning btn-sm">
                                            <i class="bi bi-credit-card"></i> Card
                                        </button>
                                    </div>
                                    <div id="cashPaymentSection-${item.split_id}" class="mt-2 d-none">
                                        <label class="form-label small">Confirm Cash Payment:</label>
                                        <button id="confirmCashBtn-${item.split_id}" class="btn btn-success btn-sm w-100">
                                            <i class="bi bi-check-circle"></i> Mark as Paid (Cash)
                                        </button>
                                    </div>
                                </div>
                            `;
                        }
                         
                        notificationDiv.innerHTML = `
                            <div class="d-flex justify-content-between align-items-start gap-3">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <h6 class="mb-0">
                                            ${isPaid ? 'Paid' : 'You owe'} $${parseFloat(item.share_amount).toFixed(2)}
                                        </h6>
                                        ${isPaid ? '<span class="badge bg-success">Paid</span>' : '<span class="badge bg-warning">Pending</span>'}
                                    </div>
                                    <div class="small">
                                        <p class="mb-1"><strong>Group:</strong> ${item.group.name}</p>
                                        <p class="mb-1"><strong>Paid by:</strong> ${item.expense.paid_by.name}</p>
                                        <p class="mb-2"><strong>Date:</strong> ${expenseDate}${category}${description}</p>
                                    </div>
                                    ${paymentSection}
                                </div>
                                <a href="${groupUrl}" class="btn btn-warning btn-sm">
                                    View Group
                                </a>
                            </div>
                        `;
                        
                        notificationsContainer.appendChild(notificationDiv);
                        
                        // Add event listeners for payment if not paid
                        if (!isPaid) {
                            // Cash payment button
                            const payCashBtn = document.getElementById(`payCashBtn-${item.split_id}`);
                            const cashPaymentSection = document.getElementById(`cashPaymentSection-${item.split_id}`);
                            const confirmCashBtn = document.getElementById(`confirmCashBtn-${item.split_id}`);
                            
                            payCashBtn.addEventListener('click', function() {
                                // Hide other payment buttons and show cash confirmation
                                payCashBtn.classList.add('d-none');
                                document.getElementById(`payUPIBtn-${item.split_id}`).classList.add('d-none');
                                document.getElementById(`payBankBtn-${item.split_id}`).classList.add('d-none');
                                document.getElementById(`payCardBtn-${item.split_id}`).classList.add('d-none');
                                cashPaymentSection.classList.remove('d-none');
                            });
                            
                            confirmCashBtn.addEventListener('click', async function() {
                                confirmCashBtn.disabled = true;
                                confirmCashBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
                                
                                try {
                                    const token = localStorage.getItem('auth_token');
                                    const response = await fetch(`{{ route("api.expenses.split.pay", ":id") }}`.replace(':id', item.split_id), {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'Accept': 'application/json',
                                            'Authorization': 'Bearer ' + token,
                                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                        },
                                        body: JSON.stringify({
                                            payment_method: 'Cash'
                                        })
                                    });
                                    
                                    const data = await response.json();
                                    
                                    if (response.ok) {
                                        // Reload notifications
                                        await loadExpenseNotifications();
                                        // Reload received payments (for the original payer)
                                        await loadReceivedPayments();
                                    } else {
                                        alert(data.message || 'Failed to mark as paid. Please try again.');
                                        confirmCashBtn.disabled = false;
                                        confirmCashBtn.innerHTML = '<i class="bi bi-check-circle"></i> Mark as Paid (Cash)';
                                    }
                                } catch (error) {
                                    alert('An error occurred. Please try again.');
                                    confirmCashBtn.disabled = false;
                                    confirmCashBtn.innerHTML = '<i class="bi bi-check-circle"></i> Mark as Paid (Cash)';
                                }
                            });
                            
                            // UPI payment button - redirect to payment gateway
                            const payUPIBtn = document.getElementById(`payUPIBtn-${item.split_id}`);
                            payUPIBtn.addEventListener('click', function() {
                                const paymentGatewayUrl = '{{ route("payments.gateway", ":id") }}'.replace(':id', item.split_id);
                                window.location.href = paymentGatewayUrl;
                            });
                            
                            // Bank Transfer payment button - redirect to payment gateway
                            const payBankBtn = document.getElementById(`payBankBtn-${item.split_id}`);
                            payBankBtn.addEventListener('click', function() {
                                const paymentGatewayUrl = '{{ route("payments.gateway", ":id") }}'.replace(':id', item.split_id);
                                window.location.href = paymentGatewayUrl;
                            });
                            
                            // Card payment button - redirect to payment gateway
                            const payCardBtn = document.getElementById(`payCardBtn-${item.split_id}`);
                            payCardBtn.addEventListener('click', function() {
                                const paymentGatewayUrl = '{{ route("payments.gateway", ":id") }}'.replace(':id', item.split_id);
                                window.location.href = paymentGatewayUrl;
                            });
                        }
                    });
                } else {
                    notificationsContainer.innerHTML = '<p class="text-muted text-center py-4 mb-0">You have no pending expenses to pay.</p>';
                }
            }
        }
    } catch (error) {
        console.error('Error loading expense notifications:', error);
        const notificationsContainer = document.getElementById('expenseNotifications');
        if (notificationsContainer) {
            notificationsContainer.innerHTML = '<p class="text-danger">Error loading notifications.</p>';
        }
    }
}

// Load payments received by the user
async function loadReceivedPayments() {
    const token = localStorage.getItem('auth_token');
    if (!token) return;

    try {
        const response = await fetch('{{ route("api.expenses.received") }}', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'Authorization': 'Bearer ' + token
            }
        });

        if (response.ok) {
            const data = await response.json();
            const paymentsContainer = document.getElementById('paymentsReceived');
            const paymentsReceivedCount = document.getElementById('paymentsReceivedCount');
            
            // Update stats counter
            if (paymentsReceivedCount) {
                paymentsReceivedCount.textContent = data.payments ? data.payments.length : 0;
            }
            
            if (paymentsContainer) {
                if (data.payments && data.payments.length > 0) {
                    paymentsContainer.innerHTML = '';
                    data.payments.forEach(payment => {
                        const paymentDiv = document.createElement('div');
                        paymentDiv.className = 'alert alert-success mb-3';
                        
                        let expenseDate = payment.expense.expense_date;
                        try {
                            expenseDate = new Date(payment.expense.expense_date).toLocaleDateString();
                        } catch (e) {
                            expenseDate = payment.expense.expense_date;
                        }
                        const description = payment.expense.description ? ` - ${payment.expense.description}` : '';
                        const category = payment.expense.category ? ` (${payment.expense.category})` : '';
                        
                        let paidAt = '';
                        try {
                            paidAt = new Date(payment.paid_at).toLocaleDateString();
                        } catch (e) {
                            paidAt = payment.paid_at;
                        }
                        
                        const groupDetailUrlTemplate = '{{ route("groups.show", ":id") }}';
                        const groupUrl = groupDetailUrlTemplate.replace(':id', payment.group.id);
                        
                        paymentDiv.innerHTML = `
                            <div class="d-flex justify-content-between align-items-start gap-3">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <h6 class="mb-0">
                                            Received $${parseFloat(payment.share_amount).toFixed(2)}
                                        </h6>
                                        <span class="badge bg-success">Received</span>
                                    </div>
                                    <div class="small">
                                        <p class="mb-1"><strong>From:</strong> ${payment.paid_by_user.name} (${payment.paid_by_user.email})</p>
                                        <p class="mb-1"><strong>Group:</strong> ${payment.group.name}</p>
                                        <p class="mb-1"><strong>Expense:</strong> ${expenseDate}${category}${description}</p>
                                        <p class="mb-1"><strong>Payment Method:</strong> ${payment.payment_method}</p>
                                        <p class="mb-0"><strong>Paid on:</strong> ${paidAt}</p>
                                    </div>
                                </div>
                                <a href="${groupUrl}" class="btn btn-success btn-sm">
                                    View Group
                                </a>
                            </div>
                        `;
                        
                        paymentsContainer.appendChild(paymentDiv);
                    });
                } else {
                    paymentsContainer.innerHTML = '<p class="text-muted text-center py-4 mb-0">You have not received any payments yet.</p>';
                }
            }
        }
    } catch (error) {
        console.error('Error loading received payments:', error);
        const paymentsContainer = document.getElementById('paymentsReceived');
        if (paymentsContainer) {
            paymentsContainer.innerHTML = '<p class="text-danger">Error loading payments.</p>';
        }
    }
}

// Modal functionality for group creation
// Reset form when modal is hidden (closed via any method: cancel, close button, backdrop click, etc.)
const createGroupModalEl = document.getElementById('createGroupModal');
if (createGroupModalEl) {
    createGroupModalEl.addEventListener('hidden.bs.modal', function() {
        const form = document.getElementById('createGroupForm');
        if (form) {
            form.reset();
        }
        const errorDiv = document.getElementById('groupFormError');
        const successDiv = document.getElementById('groupFormSuccess');
        if (errorDiv) errorDiv.classList.add('d-none');
        if (successDiv) successDiv.classList.add('d-none');
    });
}

// Handle group creation form
const createGroupForm = document.getElementById('createGroupForm');
if (createGroupForm) {
    createGroupForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const token = localStorage.getItem('auth_token');
        if (!token) {
            window.location.href = '{{ route("login") }}';
            return;
        }

        const submitBtn = document.getElementById('createGroupBtn');
        const errorDiv = document.getElementById('groupFormError');
        const successDiv = document.getElementById('groupFormSuccess');
        
        // Get selected member IDs
        const memberSelect = document.getElementById('groupMembers');
        const selectedMembers = Array.from(memberSelect.selectedOptions).map(option => parseInt(option.value));
        
        if (selectedMembers.length === 0) {
            errorDiv.textContent = 'Please select at least one member for the group.';
            errorDiv.classList.remove('d-none');
            successDiv.classList.add('d-none');
            return;
        }

        const groupName = document.getElementById('groupName').value.trim();
        if (!groupName) {
            errorDiv.textContent = 'Please enter a group name.';
            errorDiv.classList.remove('d-none');
            successDiv.classList.add('d-none');
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Creating...';
            errorDiv.classList.add('d-none');
            successDiv.classList.add('d-none');

        try {
            const response = await fetch('{{ route("api.groups.create") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token,
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    name: groupName,
                    member_ids: selectedMembers
                })
            });

            const data = await response.json();

            if (response.ok) {
                successDiv.textContent = 'Group created successfully!';
                successDiv.classList.remove('d-none');
                
                // Reset form
                createGroupForm.reset();
                
                // Reload groups list
                await loadGroups();
                
                // Close modal after 1.5 seconds
                setTimeout(() => {
                    const modalEl = document.getElementById('createGroupModal');
                    if (modalEl) {
                        const modal = bootstrap.Modal.getInstance(modalEl);
                        if (modal) {
                            modal.hide();
                        }
                    }
                    successDiv.classList.add('d-none');
                }, 1500);
            } else {
                errorDiv.textContent = data.message || 'Failed to create group. Please try again.';
                errorDiv.classList.remove('d-none');
            }
        } catch (error) {
            errorDiv.textContent = 'An error occurred while creating the group. Please try again.';
            errorDiv.classList.remove('d-none');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Create Group';
        }
    });
}

// Handle profile update form
const updateProfileForm = document.getElementById('updateProfileForm');
if (updateProfileForm) {
    updateProfileForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const token = localStorage.getItem('auth_token');
        if (!token) {
            window.location.href = '{{ route("login") }}';
            return;
        }

        const submitBtn = document.getElementById('updateProfileBtn');
        const errorDiv = document.getElementById('profileFormError');
        const successDiv = document.getElementById('profileFormSuccess');
        
        const formData = {
            name: document.getElementById('updateName').value.trim(),
            email: document.getElementById('updateEmail').value.trim(),
            password: document.getElementById('updatePassword').value,
            password_confirmation: document.getElementById('updatePasswordConfirmation').value,
            current_password: document.getElementById('updateCurrentPassword').value,
        };

        // Only include password fields if password is being changed
        if (!formData.password) {
            delete formData.password;
            delete formData.password_confirmation;
            delete formData.current_password;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Updating...';
            errorDiv.classList.add('d-none');
            successDiv.classList.add('d-none');

        try {
            const response = await fetch('{{ route("api.user.update") }}', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token,
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(formData)
            });

            const data = await response.json();

            if (response.ok) {
                successDiv.textContent = 'Profile updated successfully!';
                successDiv.classList.remove('d-none');
                
                // Update displayed user info
                if (data.user) {
                    document.getElementById('userName').textContent = data.user.name;
                    document.getElementById('userNameDisplay').textContent = data.user.name;
                    document.getElementById('userEmail').textContent = data.user.email;
                    document.getElementById('userEmailDisplay').textContent = data.user.email;
                    
                    // Update form fields
                    document.getElementById('updateName').value = data.user.name;
                    document.getElementById('updateEmail').value = data.user.email;
                    
                    // Update navigation
                    const navUserName = document.getElementById('navUserName');
                    if (navUserName) {
                        navUserName.textContent = 'Welcome, ' + data.user.name;
                    }
                }
                
                // Clear password fields
                document.getElementById('updatePassword').value = '';
                document.getElementById('updatePasswordConfirmation').value = '';
                document.getElementById('updateCurrentPassword').value = '';
            } else {
                let errorMessage = data.message || 'Failed to update profile. Please try again.';
                if (data.errors) {
                    const errorMessages = Object.values(data.errors).flat();
                    errorMessage = errorMessages.join(', ');
                }
                errorDiv.textContent = errorMessage;
                errorDiv.classList.remove('d-none');
            }
        } catch (error) {
            errorDiv.textContent = 'An error occurred while updating your profile. Please try again.';
            errorDiv.classList.remove('hidden');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Update Profile';
        }
    });
}

// Handle account deletion
const deleteAccountBtn = document.getElementById('deleteAccountBtn');
if (deleteAccountBtn) {
    deleteAccountBtn.addEventListener('click', async function() {
        const token = localStorage.getItem('auth_token');
        if (!token) {
            window.location.href = '{{ route("login") }}';
            return;
        }

        // Double confirmation
        const confirmMessage = 'Are you absolutely sure? This will permanently delete your account and all associated data. This action cannot be undone.';
        const secondConfirm = 'Type "DELETE" to confirm account deletion:';
        
        if (!confirm(confirmMessage)) {
            return;
        }
        
        const userInput = prompt(secondConfirm);
        if (userInput !== 'DELETE') {
            alert('Account deletion cancelled. You must type "DELETE" to confirm.');
            return;
        }

        if (!confirm('Final confirmation: Are you sure you want to delete your account?')) {
            return;
        }

        deleteAccountBtn.disabled = true;
        deleteAccountBtn.textContent = 'Deleting...';

        try {
            const response = await fetch('{{ route("api.user.delete") }}', {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token,
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });

            if (response.ok) {
                // Remove token and redirect to home
                localStorage.removeItem('auth_token');
                alert('Your account has been deleted successfully.');
                window.location.href = '{{ route("home") }}';
            } else {
                const data = await response.json();
                alert('Failed to delete account: ' + (data.message || 'Unknown error'));
                deleteAccountBtn.disabled = false;
                deleteAccountBtn.textContent = 'Delete My Account';
            }
        } catch (error) {
            alert('An error occurred while deleting your account. Please try again.');
            deleteAccountBtn.disabled = false;
            deleteAccountBtn.textContent = 'Delete My Account';
        }
    });
}
</script>
@endsection

