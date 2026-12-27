<?php

namespace App\Livewire;

use App\Data\HomeCareCatalog;
use App\Models\User;
use App\Notifications\VerifyPendingEmailNotification;
use App\Services\AiAgentService;
use App\Services\TriageService;
use App\Support\GmailRule;
use Closure;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Livewire\Component;

class HealthConsultation extends Component
{
    public string $symptom = '';
    public ?int $consultationId = null;
    public string $urgencyLevel = 'LOW';
    public string $urgencyLabel = 'Keluhan Awal — Pencegahan & Perawatan Mandiri';
    public string $status = 'AI_ASSISTED';

    public string $authMode = 'login'; // 'login' | 'register' | 'verify'
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $authError = '';
    public string $authNotice = '';
    public string $unverifiedEmail = '';

    public string $consultantReply = '';
    public string $queueFilter = 'ALL'; // 'ALL' | 'ESCALATED' | 'RESOLVED'

    // Mode kerja sejajar: 'agent' | 'catalog' | 'medications' | 'account'
    public string $workspaceMode = 'agent';
    public string $agentTab = 'chat'; // 'chat' | 'queue' | 'guides'
    public string $catalogTab = 'conditions'; // 'conditions' | 'kit'
    public string $accountTab = 'profile'; // 'profile' | 'settings'
    public string $catalogSearch = '';
    public string $catalogUrgencyFilter = 'ALL'; // 'ALL' | 'LOW' | 'MEDIUM' | 'HIGH'
    public string $selectedConditionSlug = 'demam-ringan';

    // Tab khusus obat
    public string $medSearch = '';
    public string $selectedMedSlug = 'paracetamol';

    // Profil & Pengaturan user
    public string $profileName = '';
    public string $profileStatus = '';
    public string $profileError = '';
    public string $prefDefaultMode = 'agent'; // 'agent' | 'catalog' | 'medications'
    public bool $prefRedFlagBanner = true;
    public bool $prefIncludeTimestamps = true;
    public string $currentPassword = '';
    public string $newPassword = '';
    public string $newPassword_confirmation = '';
    public string $passwordStatus = '';
    public string $passwordError = '';

    // Verifikasi & Ganti Gmail
    public string $pendingEmailInput = '';
    public string $emailChangePassword = '';
    public string $emailChangeStatus = '';
    public string $emailChangeError = '';

    // Log Pemantauan Gejala Berkala (per konsultasi)
    public string $vitalTemp = '';
    public string $vitalPain = '';
    public string $vitalNote = '';
    public string $vitalStatus = '';

    public function mount(): void
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Guard ketat: akun yang belum verifikasi Gmail (kecuali demo konsultan bila perlu) tidak boleh masuk workspace
            if ($user && ! $user->hasVerifiedEmail()) {
                $pending = (string) $user->email;
                Auth::logout();
                request()->session()->invalidate();
                request()->session()->regenerateToken();

                $this->unverifiedEmail = $pending;
                $this->email = $pending;
                $this->authMode = 'verify';
                $this->authError = 'Gmail Anda belum terverifikasi. Silakan cek kotak masuk/spam lalu klik link verifikasi sebelum login.';
                return;
            }

            $this->hydrateUserAccountState();
        }
    }

    private function hydrateUserAccountState(): void
    {
        $user = Auth::user();
        if (! $user) {
            return;
        }

        $this->profileName = (string) $user->name;

        $rawPrefs = session("ceksehat_prefs_{$user->id}", []);
        $savedPrefs = is_array($rawPrefs) ? $rawPrefs : [];

        $defaultMode = $savedPrefs['default_mode'] ?? 'agent';
        $this->prefDefaultMode = in_array($defaultMode, ['agent', 'catalog', 'medications'], true)
            ? $defaultMode
            : 'agent';
        $this->prefRedFlagBanner = (bool) ($savedPrefs['red_flag_banner'] ?? true);
        $this->prefIncludeTimestamps = (bool) ($savedPrefs['include_timestamps'] ?? true);

        $this->workspaceMode = $this->prefDefaultMode;
    }

    public function addVitalLog(): void
    {
        if (! Auth::check() || ! $this->consultationId) {
            return;
        }

        $this->vitalStatus = '';

        $this->validate([
            'vitalTemp' => ['nullable', 'numeric', 'min:33', 'max:43'],
            'vitalPain' => ['nullable', 'integer', 'min:0', 'max:10'],
            'vitalNote' => ['nullable', 'string', 'max:200'],
        ]);

        if ($this->vitalTemp === '' && $this->vitalPain === '' && trim($this->vitalNote) === '') {
            $this->vitalStatus = 'Isi minimal suhu, skala nyeri, atau catatan.';
            return;
        }

        $key = "ceksehat_vitals_{$this->consultationId}";
        $raw = session($key, []);
        $logs = is_array($raw) ? $raw : [];

        $logs[] = [
            'time' => now()->format('d M H:i'),
            'temp' => $this->vitalTemp !== '' ? number_format((float) $this->vitalTemp, 1) . '°C' : '-',
            'pain' => $this->vitalPain !== '' ? "{$this->vitalPain}/10" : '-',
            'note' => trim($this->vitalNote),
        ];

        session()->put($key, $logs);
        $this->reset(['vitalTemp', 'vitalPain', 'vitalNote']);
        $this->vitalStatus = 'Log pantauan tersimpan.';
    }

    public function setWorkspaceMode(string $mode): void
    {
        $this->workspaceMode = in_array($mode, ['agent', 'catalog', 'medications', 'account'], true) ? $mode : 'agent';
        if ($this->workspaceMode === 'account' && Auth::check()) {
            $this->profileName = (string) Auth::user()->name;
            $this->profileStatus = '';
            $this->profileError = '';
            $this->passwordStatus = '';
            $this->passwordError = '';
            $this->emailChangeStatus = '';
            $this->emailChangeError = '';
        }
    }

    public function selectMedication(string $slug): void
    {
        $exists = collect(HomeCareCatalog::medications())->contains('slug', $slug);
        if ($exists) {
            $this->selectedMedSlug = $slug;
        }
    }

    public function setAccountTab(string $tab): void
    {
        $this->accountTab = in_array($tab, ['profile', 'settings'], true) ? $tab : 'profile';
        $this->profileStatus = '';
        $this->profileError = '';
        $this->passwordStatus = '';
        $this->passwordError = '';
        $this->emailChangeStatus = '';
        $this->emailChangeError = '';
    }

    public function saveProfile(): void
    {
        if (! Auth::check()) {
            return;
        }

        $this->profileStatus = '';
        $this->profileError = '';

        $data = $this->validate([
            'profileName' => ['required', 'string', 'min:2', 'max:100'],
        ]);

        $cleanName = trim($data['profileName']);

        DB::table('users')
            ->where('id', Auth::id())
            ->update([
                'name' => $cleanName,
                'updated_at' => now(),
            ]);

        Auth::user()->name = $cleanName;
        $this->profileStatus = 'Profil berhasil diperbarui.';
    }

    public function resendVerificationEmail(): void
    {
        $this->profileStatus = '';
        $this->profileError = '';
        $this->authNotice = '';
        $this->authError = '';

        // Bisa dipakai baik oleh user yang sedang login maupun yang tertahan di gate verifikasi
        $user = Auth::user();
        $targetEmail = '';

        if (! $user) {
            $targetEmail = GmailRule::normalize($this->unverifiedEmail !== '' ? $this->unverifiedEmail : $this->email);

            if (! GmailRule::isValidGmail($targetEmail)) {
                $this->authError = 'Masukkan alamat @gmail.com yang valid untuk mengirim ulang verifikasi.';
                return;
            }

            $user = User::where('email', $targetEmail)->first();
        } else {
            $targetEmail = (string) $user->email;
        }

        if (! $user) {
            $this->authNotice = 'Jika Gmail terdaftar dan belum terverifikasi, link baru akan dikirim.';
            return;
        }

        if ($user->hasVerifiedEmail()) {
            $msg = 'Gmail Anda sudah terverifikasi. Silakan langsung login.';
            if (Auth::check()) {
                $this->profileStatus = $msg;
            } else {
                $this->authNotice = $msg;
                $this->authMode = 'login';
            }
            return;
        }

        $key = 'verify-resend:' . sha1($targetEmail . '|' . request()->ip());
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            $msg = "Terlalu sering kirim ulang. Tunggu {$seconds} detik.";
            if (Auth::check()) {
                $this->profileError = $msg;
            } else {
                $this->authError = $msg;
            }
            return;
        }
        RateLimiter::hit($key, 120);

        $user->sendEmailVerificationNotification();
        $successMsg = 'Link verifikasi baru telah dikirim ke ' . $user->email . '.';

        if (Auth::check()) {
            $this->profileStatus = $successMsg;
        } else {
            $this->authNotice = $successMsg;
        }
    }

    public function requestEmailChange(): void
    {
        $this->emailChangeStatus = '';
        $this->emailChangeError = '';

        $user = Auth::user();
        if (! $user) {
            return;
        }

        $newGmail = GmailRule::normalize($this->pendingEmailInput);

        $this->validate([
            'pendingEmailInput' => ['required', 'string', 'max:255'],
            'emailChangePassword' => ['required', 'string'],
        ]);

        if (! Hash::check($this->emailChangePassword, $user->password)) {
            $this->emailChangeError = 'Password saat ini salah.';
            return;
        }

        if (! GmailRule::isValidGmail($newGmail)) {
            $this->emailChangeError = 'Email baru wajib menggunakan alamat @gmail.com yang valid.';
            return;
        }

        if ($newGmail === GmailRule::normalize($user->email)) {
            $this->emailChangeError = 'Gmail baru sama dengan Gmail yang sedang aktif.';
            return;
        }

        $exists = User::where('email', $newGmail)
            ->orWhere(function ($q) use ($newGmail, $user) {
                $q->where('pending_email', $newGmail)->whereKeyNot($user->getKey());
            })
            ->exists();

        if ($exists) {
            $this->emailChangeError = 'Alamat Gmail tersebut sudah terdaftar atau sedang menunggu verifikasi.';
            return;
        }

        $plainToken = Str::random(40);

        $user->forceFill([
            'pending_email' => $newGmail,
            'pending_email_token' => $plainToken,
            'pending_email_expires_at' => now()->addMinutes(30),
        ])->save();

        (new User())->forceFill(['email' => $newGmail])
            ->notify(new VerifyPendingEmailNotification($newGmail, $plainToken));

        $this->emailChangePassword = '';
        $this->emailChangeStatus = "Link verifikasi dikirim ke {$newGmail}. Email aktif belum berubah sampai diverifikasi.";
    }

    public function savePreferences(): void
    {
        if (! Auth::check()) {
            return;
        }

        $this->profileStatus = '';
        $this->profileError = '';

        $defaultMode = in_array($this->prefDefaultMode, ['agent', 'catalog', 'medications'], true)
            ? $this->prefDefaultMode
            : 'agent';

        session()->put('ceksehat_prefs_' . Auth::id(), [
            'default_mode' => $defaultMode,
            'red_flag_banner' => (bool) $this->prefRedFlagBanner,
            'include_timestamps' => (bool) $this->prefIncludeTimestamps,
        ]);

        $this->profileStatus = 'Preferensi pengaturan tersimpan.';
    }

    public function updatePassword(): void
    {
        if (! Auth::check()) {
            return;
        }

        $this->passwordStatus = '';
        $this->passwordError = '';

        $this->validate([
            'currentPassword' => ['required', 'string'],
            'newPassword' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $userRow = DB::table('users')->where('id', Auth::id())->first();
        if (! $userRow || ! Hash::check($this->currentPassword, $userRow->password)) {
            $this->passwordError = 'Password saat ini tidak sesuai.';
            return;
        }

        DB::table('users')
            ->where('id', Auth::id())
            ->update([
                'password' => Hash::make($this->newPassword),
                'updated_at' => now(),
            ]);

        $this->reset(['currentPassword', 'newPassword', 'newPassword_confirmation']);
        $this->passwordStatus = 'Password berhasil diperbarui.';
    }

    public function setAgentTab(string $tab): void
    {
        $this->agentTab = in_array($tab, ['chat', 'queue', 'guides'], true) ? $tab : 'chat';
    }

    public function setCatalogTab(string $tab): void
    {
        $this->catalogTab = in_array($tab, ['conditions', 'kit'], true) ? $tab : 'conditions';
    }

    public function setCatalogUrgencyFilter(string $level): void
    {
        $this->catalogUrgencyFilter = in_array($level, ['ALL', 'LOW', 'MEDIUM', 'HIGH'], true) ? $level : 'ALL';
    }

    public function selectCondition(string $slug): void
    {
        $exists = collect(HomeCareCatalog::conditions())->contains('slug', $slug);
        if ($exists) {
            $this->selectedConditionSlug = $slug;
        }
    }

    public function consultConditionWithAgent(string $title): void
    {
        $this->symptom = "Saya mengalami {$title}. Mohon cara menghadapi gejala dan tanda bahaya yang perlu diperhatikan.";
        $this->workspaceMode = 'agent';
        $this->agentTab = 'chat';
    }

    public function switchAuthMode(string $mode): void
    {
        $this->authMode = in_array($mode, ['login', 'register', 'verify'], true) ? $mode : 'login';
        $this->authError = '';
        $this->authNotice = '';
        $this->resetValidation();
    }

    public function setQueueFilter(string $filter): void
    {
        $this->queueFilter = in_array($filter, ['ALL', 'ESCALATED', 'RESOLVED'], true) ? $filter : 'ALL';
    }

    public function loginDemo(string $email): void
    {
        if (! app()->environment(['local', 'testing'])) {
            $this->authError = 'Akun demo dinonaktifkan di luar lingkungan lokal.';
            return;
        }

        $this->authError = '';
        $this->authNotice = '';

        if (! Auth::attempt(['email' => $email, 'password' => 'password123'])) {
            $this->authError = 'Akun demo gagal masuk. Pastikan seeder sudah dijalankan.';
            return;
        }

        request()->session()->regenerate();
        $this->resetWorkspaceState();
        $this->hydrateUserAccountState();
    }

    public function login(): void
    {
        $this->authError = '';
        $this->authNotice = '';

        $credentials = $this->validate([
            'email' => ['required', 'string', 'max:150'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $normalizedEmail = GmailRule::normalize($credentials['email']);
        $key = 'login:' . sha1($normalizedEmail . '|' . request()->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            $this->authError = "Terlalu banyak percobaan masuk. Coba lagi dalam {$seconds} detik.";
            return;
        }

        if (! GmailRule::isValidGmail($normalizedEmail)) {
            RateLimiter::hit($key, 60);
            $this->authError = 'Login wajib menggunakan akun @gmail.com yang valid.';
            return;
        }

        if (! Auth::attempt(['email' => $normalizedEmail, 'password' => $credentials['password']])) {
            RateLimiter::hit($key, 60);
            $this->authError = 'Email atau password tidak sesuai.';
            return;
        }

        $user = Auth::user();

        // BLOKIR LOGIN jika Gmail belum terverifikasi
        if (! $user || ! $user->hasVerifiedEmail()) {
            $unverified = $user?->email ?? $normalizedEmail;

            Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();

            $this->unverifiedEmail = $unverified;
            $this->email = $unverified;
            $this->password = '';
            $this->authMode = 'verify';
            $this->authError = 'Akun belum terverifikasi. Cek inbox/spam Gmail Anda lalu klik link verifikasi sebelum login.';
            return;
        }

        RateLimiter::clear($key);
        request()->session()->regenerate();
        $this->resetWorkspaceState();
        $this->hydrateUserAccountState();
    }

    public function register(): void
    {
        $this->authError = '';
        $this->authNotice = '';

        $normalizedEmail = GmailRule::normalize($this->email);
        $key = 'register:' . sha1($normalizedEmail . '|' . request()->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            $this->authError = "Terlalu banyak percobaan daftar. Coba lagi dalam {$seconds} detik.";
            return;
        }

        RateLimiter::hit($key, 60);

        $data = $this->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => [
                'required',
                'string',
                'max:150',
                'unique:users,email',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (! GmailRule::isValidGmail(GmailRule::normalize((string) $value))) {
                        $fail('Pendaftaran wajib menggunakan alamat @gmail.com yang valid.');
                    }
                },
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $payload = [
            'name' => trim($data['name']),
            'email' => $normalizedEmail,
            'password' => Hash::make($data['password']),
        ];

        if (Schema::hasColumn('users', 'role')) {
            $payload['role'] = 'patient';
        }

        $user = User::create($payload);
        event(new Registered($user));

        RateLimiter::clear($key);

        // JANGAN Auth::login($user) sebelum Gmail terverifikasi
        $this->reset(['name', 'password', 'password_confirmation']);
        $this->unverifiedEmail = $normalizedEmail;
        $this->email = $normalizedEmail;
        $this->authMode = 'verify';
        $this->authNotice = 'Akun berhasil dibuat. Silakan cek inbox/spam Gmail Anda dan klik link verifikasi sebelum bisa login.';
    }

    public function logout(): void
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        $this->resetWorkspaceState();
        $this->authError = '';
        $this->authNotice = '';
        $this->unverifiedEmail = '';
        $this->authMode = 'login';
    }

    private function resetWorkspaceState(): void
    {
        $this->reset([
            'name',
            'email',
            'password',
            'password_confirmation',
            'consultationId',
            'symptom',
            'consultantReply',
            'queueFilter',
            'catalogSearch',
            'catalogUrgencyFilter',
            'medSearch',
            'profileName',
            'profileStatus',
            'profileError',
            'currentPassword',
            'newPassword',
            'newPassword_confirmation',
            'passwordStatus',
            'passwordError',
            'pendingEmailInput',
            'emailChangePassword',
            'emailChangeStatus',
            'emailChangeError',
            'vitalTemp',
            'vitalPain',
            'vitalNote',
            'vitalStatus',
        ]);
        $this->workspaceMode = 'agent';
        $this->agentTab = 'chat';
        $this->catalogTab = 'conditions';
        $this->accountTab = 'profile';
        $this->selectedConditionSlug = 'demam-ringan';
        $this->selectedMedSlug = 'paracetamol';
        $this->urgencyLevel = 'LOW';
        $this->urgencyLabel = 'Keluhan Awal — Pencegahan & Perawatan Mandiri';
        $this->status = 'AI_ASSISTED';
        $this->prefDefaultMode = 'agent';
        $this->prefRedFlagBanner = true;
        $this->prefIncludeTimestamps = true;
    }

    public function setQuickSymptom(string $text): void
    {
        $this->symptom = $text;
    }

    public function newSession(): void
    {
        $this->consultationId = null;
        $this->symptom = '';
        $this->consultantReply = '';
        $this->vitalStatus = '';
        $this->urgencyLevel = 'LOW';
        $this->urgencyLabel = 'Keluhan Awal — Pencegahan & Perawatan Mandiri';
        $this->status = 'AI_ASSISTED';
    }

    public function sendSymptom(TriageService $triage, AiAgentService $aiAgent): void
    {
        if (! Auth::check()) {
            $this->authError = 'Silakan masuk terlebih dahulu untuk memulai konsultasi.';
            return;
        }

        $this->validate([
            'symptom' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        $cleanSymptom = trim($this->symptom);
        $urgency = $triage->evaluate($cleanSymptom);

        $guides = DB::table('health_guides')->get();
        $guidesContext = $guides->map(
            fn ($g) => "- {$g->title}: Pencegahan ({$g->prevention_steps}) | Red flags ({$g->red_flags})"
        )->implode("\n");

        $rawVitals = $this->consultationId ? session("ceksehat_vitals_{$this->consultationId}", []) : [];
        $vitalLogs = is_array($rawVitals) ? $rawVitals : [];

        $historyMessages = $this->consultationId
            ? DB::table('messages')->where('consultation_id', $this->consultationId)->orderBy('id')->get()->all()
            : [];

        $aiReply = $aiAgent->generateGuidance($cleanSymptom, $urgency, $guidesContext, $vitalLogs, $historyMessages);

        $userId = Auth::id();
        $initialStatus = $urgency['should_escalate'] ? 'ESCALATED' : 'AI_ASSISTED';

        if ($this->consultationId) {
            $existing = DB::table('consultations')
                ->where('id', $this->consultationId)
                ->where('user_id', $userId)
                ->first();

            if (! $existing) {
                $this->newSession();
                return;
            }

            $nextStatus = $existing->status === 'ESCALATED' || $urgency['should_escalate']
                ? 'ESCALATED'
                : 'AI_ASSISTED';

            DB::table('consultations')
                ->where('id', $existing->id)
                ->update([
                    'urgency_level' => $urgency['level'],
                    'status' => $nextStatus,
                    'updated_at' => now(),
                ]);

            $targetId = $existing->id;
            $this->status = $nextStatus;
        } else {
            $targetId = DB::table('consultations')->insertGetId([
                'user_id' => $userId,
                'title' => mb_substr($cleanSymptom, 0, 60),
                'urgency_level' => $urgency['level'],
                'status' => $initialStatus,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->consultationId = $targetId;
            $this->status = $initialStatus;
        }

        DB::table('messages')->insert([
            [
                'consultation_id' => $targetId,
                'sender_role' => 'user',
                'content' => $cleanSymptom,
                'urgency_tag' => $urgency['level'],
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'consultation_id' => $targetId,
                'sender_role' => 'ai',
                'content' => $aiReply,
                'urgency_tag' => $urgency['level'],
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $this->urgencyLevel = $urgency['level'];
        $this->urgencyLabel = $urgency['label'];
        $this->symptom = '';
    }

    public function escalateConsultation(): void
    {
        if (! Auth::check() || ! $this->consultationId) {
            return;
        }

        $updated = DB::table('consultations')
            ->where('id', $this->consultationId)
            ->where('user_id', Auth::id())
            ->update([
                'status' => 'ESCALATED',
                'updated_at' => now(),
            ]);

        if ($updated) {
            $this->status = 'ESCALATED';

            DB::table('messages')->insert([
                'consultation_id' => $this->consultationId,
                'sender_role' => 'consultant',
                'content' => 'Sesi Anda telah diteruskan ke antrean konsultasi langsung. Siapkan catatan durasi gejala dan suhu tubuh (jika ada) untuk mempermudah diskusi.',
                'urgency_tag' => 'CONSULTANT',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function replyAsConsultant(): void
    {
        if (! Auth::check() || ! $this->consultationId) {
            return;
        }

        if (Auth::user()->email !== 'konsultan@demo.id') {
            return;
        }

        $this->validate([
            'consultantReply' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        DB::table('messages')->insert([
            'consultation_id' => $this->consultationId,
            'sender_role' => 'consultant',
            'content' => trim($this->consultantReply),
            'urgency_tag' => 'CONSULTANT',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('consultations')
            ->where('id', $this->consultationId)
            ->update([
                'status' => 'RESOLVED',
                'updated_at' => now(),
            ]);

        $this->status = 'RESOLVED';
        $this->consultantReply = '';
    }

    public function openConsultation(int $id): void
    {
        if (! Auth::check()) {
            return;
        }

        $query = DB::table('consultations')->where('id', $id);

        if (Auth::user()->email !== 'konsultan@demo.id') {
            $query->where('user_id', Auth::id());
        }

        $consultation = $query->first();

        if (! $consultation) {
            return;
        }

        $this->workspaceMode = 'agent';
        $this->agentTab = 'chat';
        $this->consultationId = $consultation->id;
        $this->urgencyLevel = $consultation->urgency_level;
        $this->status = $consultation->status;
        $this->urgencyLabel = match ($consultation->urgency_level) {
            'HIGH' => 'Segera ke Fasilitas Kesehatan / IGD',
            'MEDIUM' => 'Pantau Ketat & Pertimbangkan Konsultasi',
            default => 'Keluhan Awal — Pencegahan & Perawatan Mandiri',
        };
    }

    public function render()
    {
        $guides = DB::table('health_guides')->orderBy('id')->get();
        $isConsultant = Auth::check() && Auth::user()->email === 'konsultan@demo.id';

        $consultations = collect();
        $queueCounts = ['ALL' => 0, 'ESCALATED' => 0, 'RESOLVED' => 0];
        $userSessionCount = 0;

        if (Auth::check()) {
            $userSessionCount = DB::table('consultations')->where('user_id', Auth::id())->count();
            $baseQuery = DB::table('consultations');

            if ($isConsultant) {
                $baseQuery->whereIn('status', ['ESCALATED', 'RESOLVED']);
                $queueCounts['ALL'] = (clone $baseQuery)->count();
                $queueCounts['ESCALATED'] = (clone $baseQuery)->where('status', 'ESCALATED')->count();
                $queueCounts['RESOLVED'] = (clone $baseQuery)->where('status', 'RESOLVED')->count();

                if ($this->queueFilter !== 'ALL') {
                    $baseQuery->where('status', $this->queueFilter);
                }
            } else {
                $baseQuery->where('user_id', Auth::id());
            }

            $consultations = $baseQuery->orderByDesc('updated_at')->get();
        }

        $messages = (Auth::check() && $this->consultationId)
            ? DB::table('messages')
                ->where('consultation_id', $this->consultationId)
                ->orderBy('id')
                ->get()
            : collect();

        $rawVitals = $this->consultationId ? session("ceksehat_vitals_{$this->consultationId}", []) : [];
        $vitalLogs = is_array($rawVitals) ? $rawVitals : [];

        $summaryText = '';
        if ($this->consultationId && $messages->isNotEmpty()) {
            $lines = [
                'Ringkasan Triase CekSehat',
                'Pasien: ' . (Auth::user()->name ?? '-'),
                "Level: {$this->urgencyLevel} ({$this->urgencyLabel})",
                "Status: {$this->status}",
            ];
            if (! empty($vitalLogs)) {
                $lines[] = 'Log Pemantauan:';
                foreach ($vitalLogs as $v) {
                    $note = $v['note'] !== '' ? " — {$v['note']}" : '';
                    $lines[] = "- [{$v['time']}] Suhu: {$v['temp']} | Nyeri: {$v['pain']}{$note}";
                }
            }
            $lines[] = '---';
            foreach ($messages as $m) {
                $role = strtoupper($m->sender_role);
                $timePrefix = $this->prefIncludeTimestamps && ! empty($m->created_at) ? "[{$m->created_at}] " : '';
                $lines[] = "{$timePrefix}[{$role}] {$m->content}";
            }
            $summaryText = implode("\n", $lines);
        }

        $allConditions = HomeCareCatalog::conditions();
        $keyword = Str::lower(trim($this->catalogSearch));

        $conditions = array_values(array_filter($allConditions, function (array $item) use ($keyword): bool {
            $matchesLevel = $this->catalogUrgencyFilter === 'ALL' || $item['urgency'] === $this->catalogUrgencyFilter;
            if (! $matchesLevel) {
                return false;
            }
            if ($keyword === '') {
                return true;
            }
            $haystack = Str::lower($item['title'] . ' ' . $item['summary'] . ' ' . $item['red_flags']);
            return str_contains($haystack, $keyword);
        }));

        $activeCondition = collect($conditions)->firstWhere('slug', $this->selectedConditionSlug)
            ?? ($conditions[0] ?? collect($allConditions)->firstWhere('slug', $this->selectedConditionSlug) ?? $allConditions[0]);

        $conditionSummaryText = '';
        if (! empty($activeCondition)) {
            $supports = collect($activeCondition['home_supports'])
                ->map(fn ($s) => "- {$s['name']}: {$s['prep']} (Catatan: {$s['caution']})")
                ->implode("\n");
            $steps = collect($activeCondition['first_steps'])->map(fn ($s) => "- {$s}")->implode("\n");
            $conditionSummaryText = implode("\n", [
                "Panduan Mandiri CekSehat: {$activeCondition['title']} [{$activeCondition['urgency']}]",
                $activeCondition['summary'],
                'Langkah Awal:',
                $steps,
                'Dukungan Rumah:',
                $supports,
                "Red flags: {$activeCondition['red_flags']}",
            ]);
        }

        $allMeds = HomeCareCatalog::medications();
        $medKeyword = Str::lower(trim($this->medSearch));
        $medications = array_values(array_filter($allMeds, function (array $med) use ($medKeyword): bool {
            if ($medKeyword === '') {
                return true;
            }
            $haystack = Str::lower($med['name'] . ' ' . $med['group'] . ' ' . $med['uses']);
            return str_contains($haystack, $medKeyword);
        }));

        $activeMed = collect($medications)->firstWhere('slug', $this->selectedMedSlug)
            ?? ($medications[0] ?? $allMeds[0]);

        return view('livewire.health-consultation', [
            'guides' => $guides,
            'consultations' => $consultations,
            'messages' => $messages,
            'vitalLogs' => $vitalLogs,
            'isConsultant' => $isConsultant,
            'queueCounts' => $queueCounts,
            'userSessionCount' => $userSessionCount,
            'summaryText' => $summaryText,
            'conditions' => $conditions,
            'activeCondition' => $activeCondition,
            'conditionSummaryText' => $conditionSummaryText,
            'medications' => $medications,
            'activeMed' => $activeMed,
            'emergencyKit' => HomeCareCatalog::emergencyKit(),
        ]);
    }
}
