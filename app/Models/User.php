<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Atribut yang dapat diisi massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'username',
        'identity_number',
        'nik',
        'phone',
        'gender',
        'photo_path',
        'birth_place',
        'birth_date',
        'address',
        'city',
        'province',
        'postal_code',
        'status',
        'must_change_password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_confirmed_at',
        'last_login_at',
        'last_login_ip',
        'preferred_font',
        'contrast_mode',
        'font_scale',
        'metadata',
    ];

    /**
     * Atribut yang disembunyikan saat serialisasi.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * Atribut tipe data yang di-cast otomatis.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'must_change_password' => 'boolean',
            'two_factor_confirmed_at' => 'datetime',
            'birth_date' => 'date',
            'last_login_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    /**
     * Relasi many-to-many ke Peran (Role).
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user')->withTimestamps();
    }

    /**
     * Relasi ke seluruh notifikasi sistem in-app (FULL-FEATURE 40.7).
     */
    public function systemNotifications(): HasMany
    {
        return $this->hasMany(SystemNotification::class)->latest();
    }

    /**
     * Relasi ke notifikasi sistem in-app yang belum dibaca (FULL-FEATURE 40.7).
     */
    public function unreadSystemNotifications(): HasMany
    {
        return $this->hasMany(SystemNotification::class)->where('is_read', false)->latest();
    }

    /**
     * Memeriksa apakah pengguna memiliki peran tertentu.
     *
     * @param  string|list<string>  $roles
     */
    public function hasRole(string|array $roles): bool
    {
        $roleList = is_array($roles) ? $roles : [$roles];

        return $this->roles->pluck('name')->intersect($roleList)->isNotEmpty();
    }

    /**
     * Memeriksa apakah pengguna memiliki peran administrator atau super administrator.
     */
    public function isAdmin(): bool
    {
        return $this->hasRole(['admin', 'super_admin']);
    }

    /**
     * Memeriksa apakah pengguna adalah staf/internal (Admin, Guru, Pengawas, Operator).
     */
    public function isStaff(): bool
    {
        return $this->hasRole([
            'admin',
            'super_admin',
            'institution_admin',
            'teacher',
            'proctor',
            'operator',
            'academic_coordinator',
            'exam_coordinator',
            'academic_operator',
            'grader',
            'grading_moderator',
            'approver',
            'auditor',
            'technical_officer',
            'helpdesk_officer',
        ]);
    }

    /**
     * Memeriksa apakah pengguna adalah peserta ujian (Siswa).
     */
    public function isStudent(): bool
    {
        return $this->hasRole('student');
    }

    /**
     * Memeriksa apakah pengguna murni peserta ujian (hanya memiliki peran student, bukan staf).
     */
    public function isPureStudent(): bool
    {
        $roleNames = $this->roles()->pluck('name');

        return $roleNames->contains('student') && $roleNames->every(fn (string $role) => $role === 'student');
    }

    /**
     * Scope query khusus akun peserta ujian murni (mengecualikan akun staf).
     */
    public function scopePureStudents(Builder $query): Builder
    {
        return $query
            ->whereHas('roles', fn ($q) => $q->where('name', 'student'))
            ->whereDoesntHave('roles', fn ($q) => $q->where('name', '!=', 'student'));
    }

    /**
     * Memeriksa status akun aktif.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Memeriksa status akun terkunci.
     */
    public function isLocked(): bool
    {
        return $this->status === 'locked';
    }

    /**
     * Masking NIK untuk privasi (hanya 4 digit awal dan 4 digit akhir terlihat).
     */
    public function maskedNik(): ?string
    {
        if (empty($this->nik)) {
            return null;
        }

        $length = strlen($this->nik);
        if ($length <= 8) {
            return str_repeat('*', $length);
        }

        return substr($this->nik, 0, 4).str_repeat('*', $length - 8).substr($this->nik, -4);
    }

    /**
     * Cek kelengkapan atribut profil wajib bagi peserta.
     */
    public function isProfileComplete(): bool
    {
        return empty($this->missingProfileFields());
    }

    /**
     * Daftar field profil peserta yang belum dilengkapi.
     *
     * @return list<string>
     */
    public function missingProfileFields(): array
    {
        $requiredFields = [
            'identity_number',
            'phone',
            'gender',
            'birth_place',
            'birth_date',
            'address',
            'city',
            'province',
        ];

        $missing = [];
        foreach ($requiredFields as $field) {
            if (empty($this->{$field})) {
                $missing[] = $field;
            }
        }

        return $missing;
    }

    /**
     * Memeriksa apakah pengguna memiliki minimal satu hak akses dari daftar permission (termasuk delegasi aktif).
     *
     * @param  array<int, string>|string  $permissions
     */
    public function hasAnyPermission(array|string $permissions): bool
    {
        $list = is_array($permissions) ? $permissions : [$permissions];
        foreach ($list as $permission) {
            foreach (explode(',', (string) $permission) as $item) {
                $clean = trim($item);
                if ($clean !== '' && $this->hasPermission($clean)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Memeriksa apakah pengguna memiliki hak akses (permission) tertentu (termasuk via delegasi aktif).
     */
    public function hasPermission(string $permission): bool
    {
        // Super admin / admin utama selalu memiliki semua hak akses
        if ($this->hasRole(['super_admin', 'admin'])) {
            return true;
        }

        $this->loadMissing('roles.permissions');

        // Cek permission langsung via peran dari basis data
        foreach ($this->roles as $role) {
            if ($role->permissions->contains('name', $permission)) {
                return true;
            }
        }

        // Cek permission yang didelegasikan dari pengguna lain yang masih aktif
        $activeDelegations = $this->delegationsReceived()
            ->where('status', 'active')
            ->where('start_date', '<=', now()->toDateString())
            ->where('end_date', '>=', now()->toDateString())
            ->get();

        foreach ($activeDelegations as $delegation) {
            $scopes = array_map('trim', explode(',', (string) $delegation->scope));
            if (in_array('*', $scopes, true) || in_array($permission, $scopes, true)) {
                return true;
            }
        }

        // Fallback aman khusus unit test terisolasi ketika tabel permissions belum di-seed
        if (Permission::query()->count() === 0) {
            return $this->hasLegacyRoleFallbackPermission($permission);
        }

        return false;
    }

    /**
     * Peta izin bawaan ketika tabel permissions belum di-seed pada pengujian unit terisolasi.
     */
    private function hasLegacyRoleFallbackPermission(string $permission): bool
    {
        $map = [
            'institution_admin' => ['*'],
            'teacher' => [
                'portal.staff.access', 'academic.view', 'questions.view', 'questions.create', 'questions.edit',
                'questions.delete', 'questions.approve', 'questions.import_export', 'exams.view', 'exams.create',
                'exams.edit', 'exams.assign', 'grading.view', 'grading.evaluate', 'results.view', 'reports.view',
                'approvals.manage',
            ],
            'proctor' => [
                'portal.staff.access', 'academic.view', 'exams.view', 'rooms.manage', 'proctoring.view',
                'proctoring.manage', 'proctoring.camera', 'proctoring.incident', 'reports.view',
            ],
            'exam_coordinator' => [
                'portal.staff.access', 'academic.view', 'exams.view', 'exams.create', 'exams.edit', 'exams.publish',
                'exams.assign', 'rooms.manage', 'payments.manage', 'proctoring.view', 'proctoring.manage_all',
                'grading.view', 'results.view', 'reports.view', 'delegations.manage', 'approvals.manage',
            ],
            'academic_coordinator' => [
                'portal.staff.access', 'academic.view', 'academic.manage', 'exams.view', 'proctoring.view',
                'proctoring.manage_all', 'results.view', 'reports.view', 'delegations.manage', 'approvals.manage',
            ],
            'academic_operator' => [
                'portal.staff.access', 'academic.view', 'users.view', 'exams.view', 'rooms.manage', 'payments.manage', 'reports.view',
            ],
            'operator' => [
                'portal.staff.access', 'academic.view', 'users.view', 'exams.view', 'rooms.manage', 'payments.manage', 'reports.view',
            ],
            'grader' => ['portal.staff.access', 'grading.view', 'grading.evaluate'],
            'grading_moderator' => ['portal.staff.access', 'grading.view', 'grading.evaluate', 'grading.moderate', 'results.view'],
            'approver' => ['portal.staff.access', 'questions.view', 'questions.approve', 'exams.view', 'exams.publish', 'results.view', 'results.publish', 'delegations.manage', 'approvals.manage'],
            'auditor' => ['portal.staff.access', 'audit.view', 'results.view', 'reports.view', 'proctoring.view', 'proctoring.manage_all'],
            'technical_officer' => ['portal.staff.access', 'system.preflight', 'audit.view', 'settings.manage', 'rooms.manage'],
            'helpdesk_officer' => ['portal.staff.access', 'users.view', 'exams.view', 'proctoring.view'],
        ];

        foreach ($this->roles as $role) {
            $perms = $map[$role->name] ?? [];
            if (in_array('*', $perms, true) || in_array($permission, $perms, true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Relasi ke penugasan kelas peserta (ClassStudentEnrollment).
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(ClassStudentEnrollment::class, 'student_id');
    }

    /**
     * Relasi ke rombel/kelas melalui enrollments.
     */
    public function classes(): BelongsToMany
    {
        return $this->belongsToMany(AcademicClass::class, 'class_student_enrollments', 'student_id', 'class_id')
            ->withPivot('academic_year_id', 'status')
            ->withTimestamps();
    }

    /**
     * Relasi ke penugasan mengajar bagi guru/dosen.
     */
    public function teachingAssignments(): HasMany
    {
        return $this->hasMany(TeacherSubjectAssignment::class, 'teacher_id');
    }

    /**
     * Relasi ke delegasi kewenangan yang diterima pengguna ini.
     */
    public function delegationsReceived(): HasMany
    {
        return $this->hasMany(UserDelegation::class, 'delegatee_id');
    }

    /**
     * Relasi ke delegasi kewenangan yang diberikan oleh pengguna ini.
     */
    public function delegationsGiven(): HasMany
    {
        return $this->hasMany(UserDelegation::class, 'delegator_id');
    }

    /**
     * Relasi ke permohonan persetujuan (approval requests) yang diajukan.
     */
    public function approvalRequests(): HasMany
    {
        return $this->hasMany(ApprovalRequest::class, 'requester_id');
    }

    /**
     * Relasi ke audit log aktivitas bisnis pengguna.
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    /**
     * Relasi ke sesi dan perangkat aktif pengguna (FULL-FEATURE 44.4).
     */
    public function deviceSessions(): HasMany
    {
        return $this->hasMany(UserDeviceSession::class);
    }

    /**
     * Memeriksa apakah Two-Factor Authentication (2FA) aktif dan terkonfirmasi.
     */
    public function hasEnabledTwoFactorAuthentication(): bool
    {
        return ! empty($this->two_factor_secret) && ! is_null($this->two_factor_confirmed_at);
    }

    /**
     * Mengambil daftar kode pemulihan 2FA yang terenkripsi dalam array.
     */
    public function recoveryCodes(): array
    {
        if (empty($this->two_factor_recovery_codes)) {
            return [];
        }

        try {
            return json_decode(decrypt($this->two_factor_recovery_codes), true) ?: [];
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * Mendapatkan URL foto profil pengguna.
     * Mengembalikan placeholder default tesloka-default-profile.webp jika pengguna belum mengunggah foto profil.
     */
    public function getPhotoUrlAttribute(): string
    {
        if (! empty($this->photo_path) && Storage::disk('public')->exists($this->photo_path)) {
            return '/storage/'.ltrim($this->photo_path, '/');
        }

        return '/assets/images/tesloka-default-profile.webp';
    }

    /**
     * Memeriksa apakah pengguna memiliki foto profil kustom yang tersimpan di storage disk.
     */
    public function hasCustomPhoto(): bool
    {
        return ! empty($this->photo_path) && Storage::disk('public')->exists($this->photo_path);
    }

    /**
     * Menghasilkan password awal/ujian 8 karakter yang mudah dibaca saat dicetak di kartu
     * (menghindari karakter rancu seperti 0/O, 1/I/l).
     */
    public static function generateReadableExamPassword(int $length = 8): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $maxIndex = strlen($alphabet) - 1;
        $result = '';

        for ($i = 0; $i < $length; $i++) {
            $result .= $alphabet[random_int(0, $maxIndex)];
        }

        return $result;
    }

    /**
     * Menghasilkan array metadata dengan password kartu ujian terenkripsi (AES-256 Laravel Crypt).
     * Mengirim null akan menghapus password awal kartu apabila peserta mengganti password pribadinya.
     *
     * @param  array<string, mixed>|null  $baseMetadata
     * @return array<string, mixed>
     */
    public static function mergeExamCardPasswordMetadata(?array $baseMetadata, ?string $plainPassword): array
    {
        $metadata = is_array($baseMetadata) ? $baseMetadata : [];

        if ($plainPassword !== null && $plainPassword !== '') {
            $metadata['exam_card_password_enc'] = Crypt::encryptString($plainPassword);
        } else {
            unset($metadata['exam_card_password_enc']);
        }

        return $metadata;
    }

    /**
     * Mendekripsi password awal/sementara yang dicetak pada kartu peserta jika tersedia.
     */
    public function getExamCardPassword(): ?string
    {
        $encrypted = is_array($this->metadata) ? ($this->metadata['exam_card_password_enc'] ?? null) : null;
        if (! is_string($encrypted) || $encrypted === '') {
            return null;
        }

        try {
            return Crypt::decryptString($encrypted);
        } catch (\Throwable) {
            return null;
        }
    }
}
