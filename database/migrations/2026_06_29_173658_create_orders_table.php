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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('external_id')->unique();
            $table->foreignId('affiliate_id')->constrained()->cascadeOnDelete();
            $table->decimal('total_value', 10, 2);
            $table->string('status')->default('pending');
            $table->timestamp('ordered_at');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['affiliate_id', 'status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
