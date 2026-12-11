<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use libphonenumber\PhoneNumberUtil;
use libphonenumber\NumberParseException;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::with('phones')
            ->latest()
            ->paginate(10);
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    
    public function store(Request $request)
    {
        // Support both the old single-phone form and the new multiple-phone form.
        $phonesInput = $request->input('phones');

        if (!is_array($phonesInput)) {
            $phonesInput = [$request->input('phone')];
        }

        $phonesInput = array_values(array_filter(
            array_map(fn ($phone) => trim((string) $phone), $phonesInput),
            fn ($phone) => $phone !== ''
        ));

        $request->merge(['phones' => $phonesInput]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phones' => ['nullable', 'array'],
            'phones.*' => [
                'string',
                'max:30',
                'distinct',
                function ($attribute, $value, $fail) {
                    if (!$this->isValidPhoneNumber($value)) {
                        $fail('Please enter a valid phone number with the correct country code.');
                    }
                },
            ],            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string'],
            'total_due' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ],
        
        [
        'phones.*.distinct' => 'This phone number is entered more than once. Please use different phone numbers.',
        ]);

        $phones = $validated['phones'] ?? [];
        unset($validated['phones']);

        // Keep the first phone as the legacy primary phone.
        $validated['phone'] = $phones[0] ?? null;

        $validated['total_due'] = $validated['total_due'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        DB::transaction(function () use ($validated, $phones) {
            $customer = Customer::create($validated);

            foreach ($phones as $index => $phone) {
                $customer->phones()->create([
                    'phone' => $phone,
                    'is_primary' => $index === 0,
                ]);
            }
        });

        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer created successfully.');
    }


    public function show(Customer $customer)
    {
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }


    public function update(Request $request, Customer $customer)
    {
        // Support both the old single-phone form and the new multiple-phone form.
        $phonesInput = $request->input('phones');

        if (!is_array($phonesInput)) {
            $phonesInput = [$request->input('phone')];
        }

        $phonesInput = array_values(array_filter(
            array_map(fn ($phone) => trim((string) $phone), $phonesInput),
            fn ($phone) => $phone !== ''
        ));

        $request->merge(['phones' => $phonesInput]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phones' => ['nullable', 'array'],
            'phones.*' => [
                'string',
                'max:30',
                'distinct',
                function ($attribute, $value, $fail) {
                    if (!$this->isValidPhoneNumber($value)) {
                        $fail('Please enter a valid phone number with the correct country code.');
                    }
                },
            ],            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string'],
            'total_due' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ],
        [
        'phones.*.distinct' => 'This phone number is entered more than once. Please use different phone numbers.',
        ]
        );

        $phones = $validated['phones'] ?? [];
        unset($validated['phones']);

        // Keep the first phone as the legacy primary phone.
        $validated['phone'] = $phones[0] ?? null;

        $validated['total_due'] = $validated['total_due'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        DB::transaction(function () use ($customer, $validated, $phones) {
            $customer->update($validated);

            // Replace this customer's phone list with the submitted list.
            $customer->phones()->delete();

            foreach ($phones as $index => $phone) {
                $customer->phones()->create([
                    'phone' => $phone,
                    'is_primary' => $index === 0,
                ]);
            }
        });

        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        try {
            $customer->delete();

            return redirect()
                ->route('customers.index')
                ->with('success', 'Customer deleted successfully.');

        } catch (\Illuminate\Database\QueryException $e) {

            return redirect()
                ->route('customers.index')
                ->with('error', 'Cannot delete this customer because related sales or payments exist. Please deactivate the customer instead.');
        }
    }


    private function isValidPhoneNumber(string $phone): bool
    {
        try {
            $phoneUtil = PhoneNumberUtil::getInstance();

            // Use Myanmar as the default region for numbers without country code.
            // International numbers starting with + will use their own country code.
            $parsedNumber = $phoneUtil->parse($phone, 'MM');

            return $phoneUtil->isValidNumber($parsedNumber);

        } catch (NumberParseException $e) {
            return false;
        }
    }


}