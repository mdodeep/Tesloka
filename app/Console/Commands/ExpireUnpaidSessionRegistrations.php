<?php

namespace App\Console\Commands;

use App\Services\ExamSessionRegistrationService;
use Illuminate\Console\Command;

class ExpireUnpaidSessionRegistrations extends Command
{
    /**
     * Nama dan signature perintah Artisan.
     */
    protected $signature = 'exams:expire-unpaid-registrations';

    /**
     * Deskripsi perintah Artisan.
     */
    protected $description = 'Hapus peserta pendaftaran mandiri yang melewati batas waktu pembayaran agar kuota sesi terbuka kembali.';

    /**
     * Eksekusi pembersihan pendaftaran kedaluwarsa.
     */
    public function handle(ExamSessionRegistrationService $registrationService): int
    {
        $deleted = $registrationService->purgeExpiredUnpaidParticipants();
        $this->info("Pendaftaran sesi kedaluwarsa dibersihkan: {$deleted} peserta.");

        return self::SUCCESS;
    }
}
