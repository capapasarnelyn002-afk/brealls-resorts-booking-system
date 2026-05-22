{{-- RECORD PAYMENT --}}
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body">

        <h5 class="fw-bold mb-4">Record Payment</h5>

        <form action="{{ route('management.payments.store', $booking->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            {{-- AMOUNT --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Amount
                </label>

                <input
                    type="number"
                    step="0.01"
                    name="amount"
                    class="form-control"
                    placeholder="Enter payment amount"
                    required
                >
            </div>

            {{-- PAYMENT METHOD --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Method
                </label>

                <select
                    name="method"
                    id="payment_method"
                    class="form-select"
                    required
                >
                    <option value="Cash">Cash</option>
                    <option value="GCash">GCash</option>
                </select>
            </div>

            {{-- PAYMENT DATE --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Payment Date
                </label>

                <input
                    type="date"
                    name="payment_date"
                    class="form-control"

                    value="{{ old(
                        'payment_date',
                        $booking->check_in_date
                            ? \Carbon\Carbon::parse($booking->check_in_date)->format('Y-m-d')
                            : now()->format('Y-m-d')
                    ) }}"

                    min="{{ \Carbon\Carbon::parse($booking->check_in_date)->format('Y-m-d') }}"

                    max="{{ \Carbon\Carbon::parse($booking->check_out_date)->format('Y-m-d') }}"

                    required
                >
            </div>

            {{-- PAYMENT STATUS --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Status
                </label>

                <select
                    name="status"
                    class="form-select"
                    required
                >
                    <option value="Paid">
                        Paid
                    </option>

                    <option value="Partial">
                        Partial
                    </option>
                </select>
            </div>

            {{-- GCash RECEIPT --}}
            <div
                class="mb-3"
                id="receipt_upload"
                style="display:none;"
            >
                <label class="form-label fw-semibold">
                    Upload GCash Receipt
                </label>

                <input
                    type="file"
                    name="receipt"
                    class="form-control"
                    accept="image/*"
                >
            </div>

            {{-- NOTES --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Notes
                </label>

                <textarea
                    name="notes"
                    rows="4"
                    class="form-control"
                    placeholder="Optional notes..."
                ></textarea>
            </div>

            {{-- SUBMIT --}}
            <button
                type="submit"
                class="btn btn-success"
            >
                Save Payment
            </button>

        </form>

    </div>
</div>

{{-- SHOW/HIDE RECEIPT --}}
<script>
    const paymentMethod = document.getElementById('payment_method');
    const receiptUpload = document.getElementById('receipt_upload');

    function toggleReceipt() {

        if (paymentMethod.value === 'GCash') {

            receiptUpload.style.display = 'block';

        } else {

            receiptUpload.style.display = 'none';

        }
    }

    toggleReceipt();

    paymentMethod.addEventListener('change', toggleReceipt);
</script>