<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            if (!Schema::hasColumn('documents', 'application_type')) $table->string('application_type', 80)->nullable()->after('user_id');
            if (!Schema::hasColumn('documents', 'teacher_reviewed_by')) $table->foreignId('teacher_reviewed_by')->nullable()->after('reviewed_by')->constrained('users')->nullOnDelete();
            if (!Schema::hasColumn('documents', 'teacher_review_note')) $table->text('teacher_review_note')->nullable();
            if (!Schema::hasColumn('documents', 'teacher_reviewed_at')) $table->timestamp('teacher_reviewed_at')->nullable();
            if (!Schema::hasColumn('documents', 'registrar_reviewed_by')) $table->foreignId('registrar_reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            if (!Schema::hasColumn('documents', 'registrar_review_note')) $table->text('registrar_review_note')->nullable();
            if (!Schema::hasColumn('documents', 'registrar_reviewed_at')) $table->timestamp('registrar_reviewed_at')->nullable();
        });

        // Existing approvals are retained; new applications use the two-stage process.
        Schema::table('documents', function (Blueprint $table) {
            // No destructive status rewrite is performed.
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            foreach (['application_type','teacher_review_note','teacher_reviewed_at','registrar_review_note','registrar_reviewed_at'] as $column) {
                if (Schema::hasColumn('documents', $column)) $table->dropColumn($column);
            }
            if (Schema::hasColumn('documents', 'teacher_reviewed_by')) $table->dropConstrainedForeignId('teacher_reviewed_by');
            if (Schema::hasColumn('documents', 'registrar_reviewed_by')) $table->dropConstrainedForeignId('registrar_reviewed_by');
        });
    }
};
