<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_phones', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('phone', 30);
            $table->boolean('is_primary')->default(false);

            $table->timestamps();

            // Same customer cannot save the same phone twice.
            // Different customers can share the same phone number.
            $table->unique(['customer_id', 'phone']);
        });

        // Copy existing customer phone numbers into the new table.
        DB::table('customers')
            ->whereNotNull('phone')
            ->where('phone', '!=', '')
            ->orderBy('id')
            ->get()
            ->each(function ($customer) {
                DB::table('customer_phones')->insert([
                    'customer_id' => $customer->id,
                    'phone' => $customer->phone,
                    'is_primary' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_phones');
    }
};
