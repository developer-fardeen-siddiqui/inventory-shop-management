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
        Schema::create('shops', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('shop_name', 150);
            $table->string('shop_code', 30)->unique();
            $table->string('business_type', 30)->default('other')->index();
            $table->string('gst_number', 15)->nullable();
            $table->string('pan_number', 10)->nullable();
            $table->string('phone', 15);
            $table->string('alternate_phone', 15)->nullable();
            $table->string('email', 150)->nullable()->unique();
            $table->text('address');
            $table->foreignId('country_id')->nullable()->constrained('countries')->nullOnDelete();
            $table->foreignId('state_id')->constrained('states')->restrictOnDelete();
            $table->foreignId('city_id')->constrained('cities')->restrictOnDelete();
            $table->string('postal_code', 10)->nullable();
            $table->string('logo', 255)->nullable();
            $table->string('currency', 10)->default('INR');
            $table->string('timezone', 100)->default('Asia/Kolkata');
            $table->date('financial_year_start')->nullable();
            $table->date('financial_year_end')->nullable();
            $table->string('status', 20)->default('active')->index();
            $table->unsignedBigInteger('created_by')->nullable()->index();
            $table->unsignedBigInteger('updated_by')->nullable()->index();
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
            $table->index(['owner_id', 'shop_code', 'status']);
            $table->index(['city_id', 'state_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shops');
    }
};
