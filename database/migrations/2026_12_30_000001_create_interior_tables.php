<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interior_estimates', function (Blueprint $table) {
            $table->id();
            $table->string('estimate_no', 40)->unique();
            $table->string('client_name', 150);
            $table->string('client_mobile', 30)->nullable();
            $table->string('site', 200)->nullable();
            $table->string('project_type', 80)->default('Residential Interior');
            $table->longText('items_json')->nullable();
            $table->longText('summary_json')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->index('created_by');
        });

        Schema::create('interior_rate_master', function (Blueprint $table) {
            $table->id();
            $table->string('category', 100)->default('General');
            $table->string('item_name', 180);
            $table->string('unit', 40)->default('Sq.ft.');
            $table->decimal('material_rate', 12, 2)->default(0);
            $table->decimal('labour_rate', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interior_rate_master');
        Schema::dropIfExists('interior_estimates');
    }
};
