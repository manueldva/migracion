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
        if (Schema::hasColumn('tenants', 'name')) {
            return;
        }

        Schema::table('tenants', function (Blueprint $table) {
            // Basic info
            $table->string('name')->nullable();
            $table->string('slug')->unique()->nullable();
            
            // Business info
            $table->string('business_name', 400)->nullable();
            $table->string('tax_id', 50)->nullable();
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('country', 100)->default('Argentina');
            $table->string('postal_code', 20)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('email')->nullable();
            
            // Branding
            $table->string('logo_path', 500)->nullable();
            $table->string('primary_color', 7)->default('#3490dc');
            $table->string('secondary_color', 7)->default('#38c172');
            
            // Subscription
            $table->foreignId('plan_id')->nullable()->constrained('plans');
            $table->string('subscription_status')->default('trial'); // SQLite doesn't support enum well in migrations sometimes, string is safer
            $table->timestamp('trial_ends_at')->nullable();
            $table->timestamp('subscription_starts_at')->nullable();
            $table->timestamp('subscription_ends_at')->nullable();
            
            // Config
            $table->integer('max_users')->default(5);
            $table->integer('max_storage_mb')->default(1000);
            $table->json('features_override')->nullable();
            
            // Control
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
