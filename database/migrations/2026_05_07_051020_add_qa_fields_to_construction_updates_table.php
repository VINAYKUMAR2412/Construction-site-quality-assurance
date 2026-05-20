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
        Schema::table('construction_updates', function (Blueprint $table) {
            $table->string('qa_inspector_name')->nullable();
            $table->integer('quality_rating')->nullable()->comment('1-5 scale');
            $table->integer('defects_found')->default(0);
            $table->integer('inspections_passed')->default(0);
            $table->integer('inspections_failed')->default(0);
            $table->enum('compliance_status', ['compliant', 'under_review', 'non_compliant'])->default('compliant');
            $table->text('qa_comments')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('construction_updates', function (Blueprint $table) {
            $table->dropColumn([
                'qa_inspector_name',
                'quality_rating',
                'defects_found',
                'inspections_passed',
                'inspections_failed',
                'compliance_status',
                'qa_comments',
            ]);
        });
    }
};
