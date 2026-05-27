<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Account;
use App\Models\AccountCharge;
use App\Models\ClassLevel;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FinanceController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        $school = $user?->currentSchool();

        if (! $school) {
            return redirect()->route('superadmin.index');
        }

        return view('dashboard.finance', [
            'school' => $school,
            'accounts' => $school->accounts()->with('classLevels')->latest()->get(),
            'classLevels' => ClassLevel::all(),
            'pendingCharges' => AccountCharge::where('school_id', $school->id)->where('status', 'pending')->with(['account', 'student', 'classLevel'])->latest()->get(),
            'recentPayments' => $school->payments()->latest()->limit(20)->get(),
        ]);
    }

    public function storeAccount(Request $request)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        $school = $user?->currentSchool();

        if (! $school) {
            return redirect()->route('superadmin.index');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50'],
            'amount' => ['required', 'numeric', 'min:0'],
            'schedule' => ['required', 'in:one_time,weekly,monthly,termly,yearly'],
            'scope' => ['required', 'in:whole_school,selected_classes'],
            'class_level_ids' => ['required_if:scope,selected_classes', 'array'],
            'class_level_ids.*' => ['exists:class_levels,id'],
            'description' => ['nullable', 'string'],
        ]);

        $account = Account::create([
            'school_id' => $school->id,
            'name' => $data['name'],
            'code' => $data['code'] ?? null,
            'amount' => $data['amount'],
            'schedule' => $data['schedule'],
            'scope' => $data['scope'],
            'description' => $data['description'] ?? null,
        ]);

        if ($data['scope'] === 'selected_classes') {
            $account->classLevels()->sync($data['class_level_ids']);
            $students = $school->users()
                ->where('role', 'student')
                ->whereIn('class_level_id', $data['class_level_ids'])
                ->get();
        } else {
            $students = $school->users()->where('role', 'student')->get();
        }

        foreach ($students as $student) {
            AccountCharge::create([
                'school_id' => $school->id,
                'account_id' => $account->id,
                'student_id' => $student->id,
                'class_level_id' => $student->class_level_id,
                'amount' => $account->amount,
                'status' => 'pending',
                'due_at' => now(),
                'logged_by' => Auth::id(),
                'notes' => 'Charge generated for account ' . $account->name,
            ]);
        }

        Activity::record(Auth::id(), 'account.created', 'Account', $account->id, [
            'schedule' => $account->schedule,
            'scope' => $account->scope,
            'amount' => $account->amount,
            'charges' => $students->count(),
        ]);

        return back()->with('status', 'Finance account created and pending charges generated for ' . $students->count() . ' students.');
    }

    public function storePayment(Request $request)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        $school = $user?->currentSchool();

        if (! $school) {
            return redirect()->route('superadmin.index');
        }

        $data = $request->validate([
            'account_id' => ['required', 'exists:accounts,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'paid_at' => ['required', 'date'],
            'student_id' => ['nullable', 'exists:users,id'],
            'staff_id' => ['nullable', 'exists:users,id'],
            'notes' => ['nullable', 'string'],
        ]);

        $receiptSerial = 'SCH' . $school->id . '-' . now()->format('YmdHis');

        $pendingCharge = null;
        if (! empty($data['student_id']) && ! empty($data['account_id'])) {
            $pendingCharge = AccountCharge::where('school_id', $school->id)
                ->where('account_id', $data['account_id'])
                ->where('student_id', $data['student_id'])
                ->where('status', 'pending')
                ->first();
        }

        if ($pendingCharge) {
            $pendingCharge->update([
                'status' => 'paid',
                'paid_at' => $data['paid_at'],
                'receipt_serial' => $receiptSerial,
                'logged_by' => Auth::id(),
                'notes' => $data['notes'] ?? null,
            ]);

            Activity::record(Auth::id(), 'charge.paid', 'AccountCharge', $pendingCharge->id, [
                'receipt_serial' => $receiptSerial,
                'amount' => $pendingCharge->amount,
            ]);
        }

        $payment = Payment::create([
            'school_id' => $school->id,
            'account_id' => $data['account_id'],
            'student_id' => $data['student_id'] ?? null,
            'staff_id' => $data['staff_id'] ?? null,
            'amount' => $data['amount'],
            'paid_at' => $data['paid_at'],
            'receipt_serial' => $receiptSerial,
            'logged_by' => Auth::id(),
            'notes' => $data['notes'] ?? null,
        ]);

        Activity::record(Auth::id(), 'payment.recorded', 'Payment', $payment->id, [
            'receipt_serial' => $payment->receipt_serial,
            'amount' => $payment->amount,
        ]);

        return back()->with('status', 'Payment recorded successfully.');
    }
}
