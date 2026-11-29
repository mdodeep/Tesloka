<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom mode navigasi soal pada ujian, kuota & pendaftaran mandiri pada sesi,
     * serta batas waktu pembayaran & sumber pendaftaran pada peserta sesi.
     */
    public function up(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            if (! Schema::hasColumn('exams', 'navigation_mode')) {
                $table->string('navigation_mode', 32)->default('free')->after('randomize_options');
            }
        });

        Schema::table('exam_sessions', function (Blueprint $table) {
            if (! Schema::hasColumn('exam_sessions', 'max_participants')) {
                $table->unsignedInteger('max_participants')->nullable()->after('delivery_mode');
            }
            if (! Schema::hasColumn('exam_sessions', 'allow_self_registration')) {
                $table->boolean('allow_self_registration')->default(false)->after('max_participants');
            }
        });

        Schema::table('exam_participants', function (Blueprint $table) {
            if (! Schema::hasColumn('exam_participants', 'enrolled_via')) {
                $table->string('enrolled_via', 32)->default('staff')->after('status');
            }
            if (! Schema::hasColumn('exam_participants', 'payment_expires_at')) {
                $table->timestamp('payment_expires_at')->nullable()->after('enrolled_via');
                $table->index(['payment_expires_at', 'exam_session_id'], 'exam_participants_payment_expiry_idx');
            }
        });
    }

    /**
     * Kembalikan perubahan skema Revision 10.
     */
    public function down(): void
    {
        Schema::table('exam_participants', function (Blueprint $table) {
            if (Schema::hasColumn('exam_participants', 'payment_expires_at')) {
                $table->dropIndex('exam_participants_payment_expiry_idx');
                $table->dropColumn('payment_expires_at');
            }
            if (Schema::hasColumn('exam_participants', 'enrolled_via')) {
                $table->dropColumn('enrolled_via');
            }
        });

        Schema::table('exam_sessions', function (Blueprint $table) {
            if (Schema::hasColumn('exam_sessions', 'allow_self_registration')) {
                $table->dropColumn('allow_self_registration');
            }
            if (Schema::hasColumn('exam_sessions', 'max_participants')) {
                $table->dropColumn('max_participants');
            }
        });

        Schema::table('exams', function (Blueprint $table) {
            if (Schema::hasColumn('exams', 'navigation_mode')) {
                $table->dropColumn('navigation_mode');
            }
        });
    }
};
