<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerPaymentController extends Controller
{
    public function index()
    {
        $payments = CustomerPayment::with('customer')
            ->latest()
            ->paginate(10);

        return view('customer_payments.index', compact('payments'));
    }

    public function create()
    {
        $customers = Customer::where('is_active', true)
            ->where('total_due', '>', 0)
            ->orderBy('name')
            ->get();

        return view('customer_payments.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'payment_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'payment_method' => ['required', 'in:cash,kpay,wavepay,bank'],
            'notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated) {
            $customer = Customer::whereKey($validated['customer_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($validated['amount'] > $customer->total_due) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'amount' => 'Payment cannot exceed customer outstanding balance.',
                ]);
            }

            CustomerPayment::create([
                'customer_id' => $customer->id,
                'payment_number' => 'PAY-' . now()->format('YmdHis') . '-' . random_int(100, 999),
                'payment_date' => $validated['payment_date'],
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'] ?? null,
            ]);

            $customer->decrement('total_due', $validated['amount']);
        });

        return redirect()
            ->route('customer-payments.index')
            ->with('success', 'Customer payment recorded successfully.');
    }
}
