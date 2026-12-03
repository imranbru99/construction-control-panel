<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0265_cash', function (Blueprint $table) {
            $table->id();
            $table->string('payer_name');
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->boolean('receipt_sent')->default(false);
            $table->string('currency_code');
            $table->boolean('approved_flag')->default(false);
            $table->text('money_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0265_cash');
    }
};
