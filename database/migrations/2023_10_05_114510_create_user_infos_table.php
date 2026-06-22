<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_infos', function (Blueprint $table) {
            $table->id();
            $table->string('hear')->nullable();
            $table->string('account')->nullable();
            $table->string('primary_reason_interested_in_equityx')->nullable();
            $table->string('invest_per_year')->nullable();
            $table->string('how_long_invest')->nullable();
            $table->string('investing_style')->nullable();
            $table->string('income_plan')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('country_citizenship')->nullable();
            $table->string('country_residence')->nullable();
            $table->string('account_type')->nullable();
            $table->string('address_line_one')->nullable();
            $table->string('address_line_two')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('zip_code')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('ssn')->nullable();
            $table->string('date_birth')->nullable();
            $table->string('amount_invest')->nullable();
            $table->string('investment_days')->nullable();
            $table->string('start_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_infos');
    }
};
