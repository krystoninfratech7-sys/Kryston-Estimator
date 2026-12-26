<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username', 64)->unique()->after('id');
            }
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['admin', 'staff'])->default('staff')->after('password');
            }
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('role');
            }
            if (!Schema::hasColumn('users', 'must_change_password')) {
                $table->boolean('must_change_password')->default(true)->after('is_active');
            }
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('estimate_no', 40)->unique();
            $table->unsignedInteger('revision')->default(1);
            $table->enum('status', ['draft', 'approved'])->default('draft');
            $table->string('client_name', 150);
            $table->string('client_mobile', 30)->nullable();
            $table->text('client_address')->nullable();
            $table->string('site', 200)->nullable();
            $table->string('project_type', 80)->default('Residential Building');
            $table->string('package', 60)->default('Standard');
            $table->unsignedTinyInteger('levels')->default(1);
            $table->enum('mode', ['quick', 'normal', 'custom'])->default('quick');
            $table->enum('basis', ['components', 'package'])->default('components');
            $table->decimal('floor_area', 12, 2)->default(0);
            $table->string('future_plan', 255)->nullable();
            $table->text('requirement')->nullable();
            $table->longText('floors_json')->nullable();
            $table->longText('extras_json')->nullable();
            $table->longText('totals_json')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->index('client_name');
            $table->index('status');
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->enum('doc_type', ['estimate', 'quotation', 'workorder', 'boq']);
            $table->string('doc_no', 60);
            $table->unsignedInteger('revision')->default(1);
            $table->enum('action', ['saved', 'printed'])->default('saved');
            $table->longText('html_snapshot');
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['doc_type', 'created_at']);
        });

        Schema::create('master_settings', function (Blueprint $table) {
            $table->string('setting_key', 50)->primary();
            $table->longText('value_json');
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 60);
            $table->string('entity_type', 40);
            $table->string('entity_id', 64)->nullable();
            $table->text('details_json')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('master_settings');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('projects');
    }
};
