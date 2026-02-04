@extends('layouts.app')

@section('title', 'Payment Gateway')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white">
                <h4 class="card-title mb-0">
                    <i class="bi bi-credit-card"></i> Complete Payment
                </h4>
            </div>
            <div class="card-body p-4">
                <!-- Payment Details -->
                <div class="mb-4">
                    <h5 class="mb-3">Payment Details</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <td class="fw-medium">Group:</td>
                                    <td>{{ $expenseSplit->expense->group->name }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Expense Description:</td>
                                    <td>{{ $expenseSplit->expense->description ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Category:</td>
                                    <td>{{ $expenseSplit->expense->category ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Paid By:</td>
                                    <td>{{ $expenseSplit->expense->payer->name }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Amount to Pay:</td>
                                    <td class="fw-bold text-success fs-5">₹{{ number_format($expenseSplit->share_amount, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Loading State -->
                <div id="loading" class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3 text-muted">Initializing payment...</p>
                </div>

                <!-- Error Message -->
                <div id="errorMessage" class="alert alert-danger d-none" role="alert"></div>

                <!-- Payment Form -->
                <div id="paymentForm" class="d-none">
                    <form id="razorpayForm">
                        <input type="hidden" id="expenseSplitId" value="{{ $expenseSplit->id }}">
                        <input type="hidden" id="amount" value="{{ $expenseSplit->share_amount }}">
                        <input type="hidden" id="paymentId" value="">
                        <input type="hidden" id="orderId" value="">
                        
                        <div class="d-grid gap-2">
                            <button type="submit" id="payButton" class="btn btn-primary btn-lg">
                                <i class="bi bi-credit-card"></i> Pay ₹{{ number_format($expenseSplit->share_amount, 2) }}
                            </button>
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Back to Dashboard
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Success Message -->
                <div id="successMessage" class="alert alert-success d-none" role="alert">
                    <h5 class="alert-heading">
                        <i class="bi bi-check-circle"></i> Payment Successful!
                    </h5>
                    <p class="mb-0">Your payment has been processed successfully. Redirecting to dashboard...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Razorpay Checkout Script -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
(function() {
    const token = localStorage.getItem('auth_token');
    if (!token) {
        window.location.href = '{{ route("login") }}';
        return;
    }

    const expenseSplitId = document.getElementById('expenseSplitId').value;
    const amount = parseFloat(document.getElementById('amount').value);
    const loadingDiv = document.getElementById('loading');
    const paymentForm = document.getElementById('paymentForm');
    const errorMessage = document.getElementById('errorMessage');
    const successMessage = document.getElementById('successMessage');
    const payButton = document.getElementById('payButton');
    const razorpayForm = document.getElementById('razorpayForm');

    // Create Razorpay order on page load
    async function initializePayment() {
        try {
            const response = await fetch('{{ route("api.payments.create-order") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token,
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    expense_split_id: parseInt(expenseSplitId),
                    amount: amount
                })
            });

            const data = await response.json();

            if (response.ok && data.success) {
                document.getElementById('paymentId').value = data.payment_id;
                document.getElementById('orderId').value = data.order_id;
                
                loadingDiv.classList.add('d-none');
                paymentForm.classList.remove('d-none');
            } else {
                loadingDiv.classList.add('d-none');
                errorMessage.textContent = data.message || 'Failed to initialize payment. Please try again.';
                errorMessage.classList.remove('d-none');
            }
        } catch (error) {
            loadingDiv.classList.add('d-none');
            errorMessage.textContent = 'An error occurred while initializing payment. Please try again.';
            errorMessage.classList.remove('d-none');
        }
    }

    // Handle form submission
    razorpayForm.addEventListener('submit', async function(e) {
        e.preventDefault();

        const orderId = document.getElementById('orderId').value;
        const paymentId = document.getElementById('paymentId').value;

        if (!orderId) {
            errorMessage.textContent = 'Payment order not initialized. Please refresh the page.';
            errorMessage.classList.remove('d-none');
            return;
        }

        const options = {
            key: '{{ $razorpayKey }}',
            amount: (amount * 100).toFixed(0), // Amount in paise
            currency: 'INR',
            name: '{{ config("app.name") }}',
            description: 'Payment for expense split',
            order_id: orderId,
            handler: async function(response) {
                // Payment successful, verify it
                payButton.disabled = true;
                payButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Verifying...';

                try {
                    const verifyResponse = await fetch('{{ route("api.payments.verify") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'Authorization': 'Bearer ' + token,
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            razorpay_payment_id: response.razorpay_payment_id,
                            razorpay_order_id: response.razorpay_order_id,
                            razorpay_signature: response.razorpay_signature,
                            payment_id: paymentId
                        })
                    });

                    const verifyData = await verifyResponse.json();

                    if (verifyResponse.ok && verifyData.success) {
                        paymentForm.classList.add('d-none');
                        successMessage.classList.remove('d-none');
                        
                        // Redirect to dashboard after 2 seconds
                        setTimeout(() => {
                            window.location.href = '{{ route("dashboard") }}';
                        }, 2000);
                    } else {
                        errorMessage.textContent = verifyData.message || 'Payment verification failed. Please contact support.';
                        errorMessage.classList.remove('d-none');
                        payButton.disabled = false;
                        payButton.innerHTML = '<i class="bi bi-credit-card"></i> Pay ₹' + amount.toFixed(2);
                    }
                } catch (error) {
                    errorMessage.textContent = 'An error occurred while verifying payment. Please contact support.';
                    errorMessage.classList.remove('d-none');
                    payButton.disabled = false;
                    payButton.innerHTML = '<i class="bi bi-credit-card"></i> Pay ₹' + amount.toFixed(2);
                }
            },
            prefill: {
                name: '{{ $expenseSplit->user->name ?? "" }}',
                email: '{{ $expenseSplit->user->email ?? "" }}',
            },
            theme: {
                color: '#1b1b18'
            },
            modal: {
                ondismiss: function() {
                    // User closed the payment modal
                    payButton.disabled = false;
                }
            }
        };

        const razorpay = new Razorpay(options);
        razorpay.open();
    });

    // Initialize payment on page load
    initializePayment();
})();
</script>
@endsection
