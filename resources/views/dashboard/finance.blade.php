@extends('layouts.app')

@section('content')
<div class="card mb-2">
    <h1>Finance</h1>
    <p>Track school accounts, payments, receipts and pending charges across students and classes.</p>
</div>
<div class="modal fade" id="createAccountModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card mb-2">
                    <h2>Create Finance Account</h2>
                    <form method="POST" action="{{ route('finance.storeAccount') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label>Name</label>
                                <input class="form-control" type="text" name="name" required />
                            </div>
                            <div class="col-md-6">
                                <label>Code</label>
                                <input class="form-control" type="text" name="code" />
                            </div>
                            <div class="col-md-4">
                                <label>Amount</label>
                                <input class="form-control" type="number" name="amount" step="0.01" required />
                            </div>
                            <div class="col-md-4">
                                <label>Schedule</label>
                                <select class="form-select" name="schedule" required>
                                    <option value="one_time">One Time</option>
                                    <option value="weekly">Weekly</option>
                                    <option value="monthly">Monthly</option>
                                    <option value="termly">Every Term</option>
                                    <option value="yearly">Annually</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label>Scope</label>
                                <select class="form-select" name="scope" id="account-scope" required>
                                    <option value="whole_school">Whole School</option>
                                    <option value="selected_classes">Selected Classes</option>
                                </select>
                            </div>
                            <div class="col-12" id="class-selection" style="display:none;">
                                <label>Classes</label>
                                <select class="form-select" name="class_level_ids[]" multiple>
                                    @foreach($classLevels as $classLevel)
                                    <option value="{{ $classLevel->id }}">{{ $classLevel->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label>Description</label>
                                <textarea class="form-control" name="description"></textarea>
                            </div>
                            <div class="col-12 text-end">
                                <button class="btn btn-primary" type="submit">Create Account</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="recordPaymentModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Record Payment</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card mb-2">
                    <form method="POST" action="{{ route('finance.storePayment') }}" class="row g-3">
                        @csrf
                        <div class="col-md-4">
                            <label>Account</label>
                            <select class="form-select" name="account_id" required>
                                @foreach($accounts as $account)
                                <option value="{{ $account->id }}">{{ $account->name }} ({{ ucfirst(str_replace('_', ' ', $account->schedule)) }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>Amount</label>
                            <input class="form-control" type="number" step="0.01" name="amount" required />
                        </div>
                        <div class="col-md-4">
                            <label>Paid At</label>
                            <input class="form-control" type="date" name="paid_at" value="{{ now()->toDateString() }}" required />
                        </div>
                        <div class="col-md-4">
                            <label>Student</label>
                            <select class="form-select" name="student_id">
                                <option value="">-- Optional --</option>
                                @foreach($school->users()->where('role', 'student')->get() as $student)
                                <option value="{{ $student->id }}">{{ $student->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>Staff Payment To</label>
                            <select class="form-select" name="staff_id">
                                <option value="">-- Optional --</option>
                                @foreach($school->users()->whereIn('role', ['non_teaching_staff', 'teacher'])->get() as $staff)
                                <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>Notes</label>
                            <input class="form-control" type="text" name="notes" />
                        </div>
                        <div class="col-12 text-end">
                            <button class="btn btn-primary" type="submit">Record Payment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card mb-2">
    <div class="d-flex justify-content-between mb-3">
        <h2>Recent Payments</h2>
        <div class="">
            <button type="button" class="btn btn-sm btn-danger me-1" data-bs-toggle="modal" data-bs-target="#createAccountModal">
                Create Account
            </button>
            <button type="button" class="btn btn-sm btn-warning me-1" data-bs-toggle="modal" data-bs-target="#recordPaymentModal">
                Record Payment
            </button>
            <a href="{{ route('finance.index') }}" class="btn btn-sm btn-primary">View All</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Receipt</th>
                    <th>Amount</th>
                    <th>Account</th>
                    <th>Student</th>
                    <th>Logged By</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentPayments as $payment)
                <tr>
                    <td>{{ $payment->receipt_serial }}</td>
                    <td>{{ $payment->amount }}</td>
                    <td>{{ $payment->account->name }}</td>
                    <td>{{ optional($payment->student)->name ?? optional($payment->staff)->name ?? 'N/A' }}</td>
                    <td>{{ optional($payment->logger)->name }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    document.getElementById('account-scope').addEventListener('change', function() {
        document.getElementById('class-selection').style.display = this.value === 'selected_classes' ? 'block' : 'none';
    });
</script>
@endsection