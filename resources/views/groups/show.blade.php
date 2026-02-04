@extends('layouts.app')

@section('title', 'Group Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h3 fw-bold mb-3">{{ $group->name }}</h1>

                <p class="text-muted mb-4">
                    <span class="fw-medium">Created by:</span>
                    {{ optional($group->creator)->name ?? 'Unknown' }}
                </p>

                <div class="mb-4">
                    <h5 class="mb-3">Members</h5>
                    @if($group->members->count())
                        <ul class="list-group">
                            @foreach($group->members as $member)
                                <li class="list-group-item">{{ $member->name }} ({{ $member->email }})</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted">No members in this group.</p>
                    @endif
                </div>

                <a href="{{ route('dashboard') }}" class="btn btn-primary mb-4">
                    <i class="bi bi-arrow-left"></i> Back to Dashboard
                </a>

                <!-- Expense Splitting Section -->
                <div class="card border-primary mt-4">
                    <div class="card-header bg-primary bg-opacity-10">
                        <h5 class="card-title mb-0">Add Expense</h5>
                    </div>
                    <div class="card-body">
                        <form id="expenseForm">
                            <input type="hidden" id="groupId" value="{{ $group->id }}">
                            
                            <div class="mb-3">
                                <label for="expenseAmount" class="form-label">
                                    Total Amount <span class="text-danger">*</span>
                                </label>
                                <input 
                                    type="number" 
                                    id="expenseAmount" 
                                    name="amount" 
                                    step="0.01"
                                    min="0.01"
                                    required
                                    class="form-control"
                                    placeholder="0.00"
                                >
                            </div>

                            <div class="mb-3">
                                <label for="expenseCategory" class="form-label">Category (optional)</label>
                                <input 
                                    type="text" 
                                    id="expenseCategory" 
                                    name="category" 
                                    maxlength="50"
                                    class="form-control"
                                    placeholder="e.g., Food, Travel, Utilities"
                                >
                            </div>

                            <div class="mb-3">
                                <label for="expenseDescription" class="form-label">Description (optional)</label>
                                <textarea 
                                    id="expenseDescription" 
                                    name="description" 
                                    rows="3"
                                    class="form-control"
                                    placeholder="Add a description for this expense"
                                ></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="expenseDate" class="form-label">
                                    Expense Date <span class="text-danger">*</span>
                                </label>
                                <input 
                                    type="date" 
                                    id="expenseDate" 
                                    name="expense_date" 
                                    required
                                    value="{{ date('Y-m-d') }}"
                                    class="form-control"
                                >
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Split Between Members <span class="text-danger">*</span>
                                </label>
                                <div class="mb-2">
                                    @foreach($group->members as $member)
                                        <div class="form-check">
                                            <input 
                                                class="form-check-input member-checkbox" 
                                                type="checkbox" 
                                                value="{{ $member->id }}"
                                                data-name="{{ $member->name }}"
                                                id="member_{{ $member->id }}"
                                            >
                                            <label class="form-check-label" for="member_{{ $member->id }}">
                                                {{ $member->name }} ({{ $member->email }})
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" id="splitEquallyBtn" class="btn btn-link btn-sm p-0">
                                    Split Equally
                                </button>
                            </div>

                            <div id="splitAmountsContainer" class="mb-3 d-none">
                                <label class="form-label">Individual Amounts</label>
                                <div id="splitAmountsList" class="mb-2"></div>
                                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                    <span class="fw-medium">Total Split:</span>
                                    <span id="totalSplitAmount" class="fw-medium">$0.00</span>
                                </div>
                                <p id="splitAmountError" class="text-danger small d-none"></p>
                            </div>

                            <div id="expenseFormError" class="alert alert-danger d-none" role="alert"></div>
                            <div id="expenseFormSuccess" class="alert alert-success d-none" role="alert"></div>

                            <button type="submit" id="createExpenseBtn" class="btn btn-primary w-100">
                                Create Expense
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    const token = localStorage.getItem('auth_token');
    if (!token) {
        window.location.href = '{{ route("login") }}';
        return;
    }

    const expenseForm = document.getElementById('expenseForm');
    const expenseAmount = document.getElementById('expenseAmount');
    const memberCheckboxes = document.querySelectorAll('.member-checkbox');
    const splitAmountsContainer = document.getElementById('splitAmountsContainer');
    const splitAmountsList = document.getElementById('splitAmountsList');
    const totalSplitAmount = document.getElementById('totalSplitAmount');
    const splitAmountError = document.getElementById('splitAmountError');
    const splitEquallyBtn = document.getElementById('splitEquallyBtn');
    const createExpenseBtn = document.getElementById('createExpenseBtn');
    const errorDiv = document.getElementById('expenseFormError');
    const successDiv = document.getElementById('expenseFormSuccess');

    let splitInputs = {};

    // Handle member checkbox changes
    memberCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateSplitAmountsContainer();
        });
    });

    // Update split amounts container visibility and inputs
    function updateSplitAmountsContainer() {
        const selectedMembers = Array.from(memberCheckboxes).filter(cb => cb.checked);
        
        splitInputs = {};
        
        if (selectedMembers.length === 0) {
            splitAmountsContainer.classList.add('d-none');
            splitAmountsList.innerHTML = '';
            totalSplitAmount.textContent = '$0.00';
            return;
        }

        splitAmountsContainer.classList.remove('d-none');
        splitAmountsList.innerHTML = '';

        selectedMembers.forEach(checkbox => {
            const memberId = checkbox.value;
            const memberName = checkbox.dataset.name;
            
            const div = document.createElement('div');
            div.className = 'mb-2';
            
            const label = document.createElement('label');
            label.className = 'form-label small';
            label.textContent = memberName + ':';
            
            const input = document.createElement('input');
            input.type = 'number';
            input.className = 'form-control form-control-sm split-amount-input';
            input.step = '0.01';
            input.min = '0.01';
            input.setAttribute('data-user-id', memberId);
            input.placeholder = '0.00';
            input.value = '';
            
            div.appendChild(label);
            div.appendChild(input);
            splitAmountsList.appendChild(div);

            splitInputs[memberId] = input;
            input.addEventListener('input', updateTotalSplit);
        });

        updateTotalSplit();
    }

    // Update total split amount
    function updateTotalSplit() {
        let total = 0;

        Object.keys(splitInputs).forEach(memberId => {
            const input = splitInputs[memberId];
            if (!input) return;
            const value = parseFloat(input.value);
            if (!isNaN(value) && value >= 0) {
                total += value;
            }
        });

        totalSplitAmount.textContent = '$' + total.toFixed(2);
    }

    // Split equally button
    splitEquallyBtn.addEventListener('click', function() {
        const selectedMembers = Array.from(memberCheckboxes).filter(cb => cb.checked);
        if (selectedMembers.length === 0) {
            alert('Please select at least one member first.');
            return;
        }

        const totalAmount = parseFloat(expenseAmount.value);
        if (!totalAmount || totalAmount <= 0) {
            alert('Please enter a valid expense amount first.');
            return;
        }

        if (Object.keys(splitInputs).length === 0) {
            updateSplitAmountsContainer();
        }

        const splitAmount = totalAmount / selectedMembers.length;
        
        selectedMembers.forEach(checkbox => {
            const memberId = checkbox.value;
            const input = splitInputs[memberId];
            if (input) {
                input.value = splitAmount.toFixed(2);
            }
        });
        
        updateTotalSplit();
    });

    // Update total when expense amount changes
    expenseAmount.addEventListener('input', updateTotalSplit);

    // Handle form submission
    expenseForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        if (!token) {
            window.location.href = '{{ route("login") }}';
            return;
        }

        const selectedMembers = Array.from(memberCheckboxes).filter(cb => cb.checked);
        if (selectedMembers.length === 0) {
            errorDiv.textContent = 'Please select at least one member to split the expense.';
            errorDiv.classList.remove('d-none');
            successDiv.classList.add('d-none');
            return;
        }

        const totalAmount = parseFloat(expenseAmount.value);
        if (!totalAmount || totalAmount <= 0) {
            errorDiv.textContent = 'Please enter a valid expense amount.';
            errorDiv.classList.remove('d-none');
            successDiv.classList.add('d-none');
            return;
        }

        // Collect split amounts
        const splits = [];
        let splitTotal = 0;
        
        selectedMembers.forEach(checkbox => {
            const memberId = checkbox.value;
            const input = splitInputs[memberId];
            const shareAmount = parseFloat(input.value) || 0;
            
            if (shareAmount <= 0) {
                errorDiv.textContent = 'All split amounts must be greater than 0.';
                errorDiv.classList.remove('d-none');
                successDiv.classList.add('d-none');
                return;
            }
            
            splits.push({
                user_id: parseInt(memberId),
                share_amount: shareAmount
            });
            splitTotal += shareAmount;
        });

        // Validate split total matches expense amount
        if (Math.abs(splitTotal - totalAmount) > 0.01) {
            errorDiv.textContent = `The sum of split amounts ($${splitTotal.toFixed(2)}) must equal the expense amount ($${totalAmount.toFixed(2)}).`;
            errorDiv.classList.remove('d-none');
            successDiv.classList.add('d-none');
            return;
        }

        createExpenseBtn.disabled = true;
        createExpenseBtn.textContent = 'Creating...';
        errorDiv.classList.add('d-none');
        successDiv.classList.add('d-none');

        try {
            const formData = {
                group_id: parseInt(document.getElementById('groupId').value),
                amount: totalAmount,
                category: document.getElementById('expenseCategory').value.trim() || null,
                description: document.getElementById('expenseDescription').value.trim() || null,
                expense_date: document.getElementById('expenseDate').value,
                splits: splits
            };

            const response = await fetch('{{ route("api.expenses.create") }}', {
                method: 'POST',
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
                successDiv.textContent = 'Expense created successfully!';
                successDiv.classList.remove('d-none');
                
                // Reset form
                expenseForm.reset();
                document.getElementById('expenseDate').value = '{{ date('Y-m-d') }}';
                memberCheckboxes.forEach(cb => cb.checked = false);
                splitAmountsContainer.classList.add('d-none');
                splitInputs = {};
                totalSplitAmount.textContent = '$0.00';
            } else {
                errorDiv.textContent = data.message || 'Failed to create expense. Please try again.';
                errorDiv.classList.remove('d-none');
            }
        } catch (error) {
            errorDiv.textContent = 'An error occurred while creating the expense. Please try again.';
            errorDiv.classList.remove('d-none');
        } finally {
            createExpenseBtn.disabled = false;
            createExpenseBtn.textContent = 'Create Expense';
        }
    });
})();
</script>
@endsection
