<?php

namespace App\Console\Commands;

use App\Services\ExamSessionLifecycleService;
use Illuminate\Console\Command;

class ActivateScheduledExamSessions extends Command
{
    /**
     * Nama dan signature perintah Artisan.
     */
    protected $signature = 'exams:activate-scheduled-sessions';

    /**
     * Deskripsi perintah Artisan.
     */
    protected $description = 'Aktifkan otomatis sesi ujian berstatus terjadwal saat waktu mulai jadwal telah tiba.';

    /**
     * Eksekusi aktivasi otomatis sesi ujian yang waktunya sudah tiba.
     */
    public function handle(ExamSessionLifecycleService $lifecycleService): int
    {
        $activated = $lifecycleService->activateDueScheduledSessions();
        $this->info("Sesi ujian terjadwal yang diaktifkan otomatis: {$activated} sesi.");

        return self::SUCCESS;
    }
}
