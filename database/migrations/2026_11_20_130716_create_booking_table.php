<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('bookings')) {
            return;
        }

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('room', 150)->index();
            $table->date('date')->index();
            $table->string('start_time', 20);
            $table->unsignedInteger('participants')->default(1);
            $table->json('guest_list')->nullable();
            $table->string('purpose', 500);
            $table->string('service_tier', 50)->default('Reguler')->index();
            $table->json('extras')->nullable();
            $table->unsignedBigInteger('tier_fee')->default(0);
            $table->unsignedBigInteger('extras_total')->default(0);
            $table->unsignedBigInteger('total_cost')->default(0);

            // Identitas pemohon / pengunjung & pencatatan pendaftaran oleh admin
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('user_name', 255)->index();
            $table->unsignedBigInteger('registered_for_user_id')->nullable()->index();
            $table->string('registered_by', 255)->nullable()->index();
            $table->unsignedBigInteger('registered_by_id')->nullable()->index();

            // Status peminjaman & closing
            $table->string('status', 50)->default('Sedang Dipakai')->index();
            $table->string('closed_at', 50)->nullable();
            $table->string('finished_at', 50)->nullable();
            $table->string('closed_by', 255)->nullable();

            $table->timestamps();

            if (Schema::hasTable('users')) {
                $table->foreign('user_id')
                    ->references('id')
                    ->on('users')
                    ->nullOnDelete();

                $table->foreign('registered_for_user_id')
                    ->references('id')
                    ->on('users')
                    ->nullOnDelete();

                $table->foreign('registered_by_id')
                    ->references('id')
                    ->on('users')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};