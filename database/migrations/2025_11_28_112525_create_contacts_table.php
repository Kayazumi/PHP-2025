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
        Schema::create('contacts', function (Blueprint $table) {
            $table->id('contact_id');
            $table->foreignId('customer_id')->constrained('users', 'user_id');
            $table->string('subject', 255);
            $table->longText('message');
            $table->enum('status', ['pending', 'responded'])->default('pending');
            $table->foreignId('responded_by')->nullable()->constrained('users', 'user_id');
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();

            $table->index('status', 'contacts_status_index');
            $table->index('customer_id', 'contacts_customer_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
