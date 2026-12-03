<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0265_party', function (Blueprint $table) {
            $table->id();
            $table->string('account_name');
            $table->string('contact_name');
            $table->decimal('open_balance', 12, 2)->default(0);
            $table->boolean('credit_ok')->default(false);
            $table->date('opened_on')->nullable();
            $table->dateTime('window_start')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0265_party');
    }
};
