<?php

namespace App\Livewire;

use App\Data\HomeCareCatalog;
use App\Models\User;
use App\Services\AiAgentService;
use App\Services\TriageService;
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

    public string $authMode = 'login'; // 'login' | 'register'
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $authError = '';
    public string $authNotice = '';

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

    // Log Pemantauan Gejala Berkala (per konsultasi)
    public string $vitalTemp = '';
    public string $vitalPain = '';
    public string $vitalNote = '';
    public string $vitalStatus = '';

    public function mount(): void
    {
        if (Auth::check()) {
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
            'temp_raw' => $this->vitalTemp !== '' ? (float) $this->vitalTemp : null,
            'pain' => $this->vitalPain !== '' ? "{$this->vitalPain}/10" : '-',
            'pain_raw' => $this->vitalPain !== '' ? (int) $this->vitalPain : null,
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
        $this->authMode = in_array($mode, ['login', 'register'], true) ? $mode : 'login';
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
            'email' => ['required', 'email', 'max:150'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $normalizedEmail = strtolower(trim($credentials['email']));
        $key = 'login:' . sha1($normalizedEmail . '|' . request()->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            $this->authError = "Terlalu banyak percobaan masuk. Coba lagi dalam {$seconds} detik.";
            return;
        }

        if (! Auth::attempt(['email' => $normalizedEmail, 'password' => $credentials['password']])) {
            RateLimiter::hit($key, 60);
            $this->authError = 'Email atau password tidak sesuai.';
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

        $normalizedEmail = strtolower(trim($this->email));
        $key = 'register:' . sha1($normalizedEmail . '|' . request()->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            $this->authError = "Terlalu banyak percobaan daftar. Coba lagi dalam {$seconds} detik.";
            return;
        }

        RateLimiter::hit($key, 60);

        $data = $this->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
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
        RateLimiter::clear($key);

        Auth::login($user);
        request()->session()->regenerate();
        $this->resetWorkspaceState();
        $this->hydrateUserAccountState();
    }

    public function logout(): void
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        $this->resetWorkspaceState();
        $this->authError = '';
        $this->authNotice = '';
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

        $guides = DB::table('health_guides')->get();
        $guidesContext = $guides->map(
            fn ($g) => "- {$g->title}: Pencegahan ({$g->prevention_steps}) | Red flags ({$g->red_flags})"
        )->implode("\n");

        $rawVitals = $this->consultationId ? session("ceksehat_vitals_{$this->consultationId}", []) : [];
        $vitalLogs = is_array($rawVitals) ? $rawVitals : [];

        $historyMessages = $this->consultationId
            ? DB::table('messages')->where('consultation_id', $this->consultationId)->orderBy('id')->get()->all()
            : [];

        $urgency = $triage->evaluate($cleanSymptom);
        $aiReply = $aiAgent->generateGuidance($cleanSymptom, $urgency, $guidesContext, $vitalLogs, $historyMessages);

        $userId = Auth::id();
        $initialStatus = $urgency['should_escalate'] ? 'ESCALATED' : 'AI_ASSISTED';

        $rank = ['LOW' => 1, 'MEDIUM' => 2, 'HIGH' => 3];

        if ($this->consultationId) {
            $existing = DB::table('consultations')
                ->where('id', $this->consultationId)
                ->where('user_id', $userId)
                ->first();

            if (! $existing) {
                $this->newSession();
                return;
            }

            $existingRank = $rank[$existing->urgency_level] ?? 1;
            $incomingRank = $rank[$urgency['level']] ?? 1;
            $nextUrgency = $incomingRank >= $existingRank ? $urgency['level'] : $existing->urgency_level;

            $nextStatus = ($existing->status === 'ESCALATED' || $urgency['should_escalate'] || $nextUrgency === 'HIGH')
                ? 'ESCALATED'
                : $existing->status;

            DB::table('consultations')
                ->where('id', $existing->id)
                ->update([
                    'urgency_level' => $nextUrgency,
                    'status' => $nextStatus,
                    'updated_at' => now(),
                ]);

            $targetId = $existing->id;
            $this->status = $nextStatus;
            $this->urgencyLevel = $nextUrgency;
            $this->urgencyLabel = match ($nextUrgency) {
                'HIGH' => 'Segera ke Fasilitas Kesehatan / IGD',
                'MEDIUM' => 'Pantau Ketat & Pertimbangkan Konsultasi',
                default => $urgency['label'],
            };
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
            $this->urgencyLevel = $urgency['level'];
            $this->urgencyLabel = $urgency['label'];
        }

        DB::table('messages')->insert([
            [
                'consultation_id' => $targetId,
                'sender_role' => 'user',
                'content' => $cleanSymptom,
                'urgency_tag' => $this->urgencyLevel,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'consultation_id' => $targetId,
                'sender_role' => 'ai',
                'content' => $aiReply,
                'urgency_tag' => $this->urgencyLevel,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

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

    private function computeVitalTrend(array $vitalLogs): array
    {
        if (empty($vitalLogs)) {
            return ['label' => 'Belum ada log', 'tone' => 'slate', 'latest' => null];
        }

        $latest = end($vitalLogs);
        $prev = count($vitalLogs) >= 2 ? $vitalLogs[count($vitalLogs) - 2] : null;

        $latestTemp = $latest['temp_raw'] ?? null;
        $prevTemp = $prev['temp_raw'] ?? null;
        $latestPain = $latest['pain_raw'] ?? null;
        $prevPain = $prev['pain_raw'] ?? null;

        if (($latestTemp !== null && $latestTemp >= 39.0) || ($latestPain !== null && $latestPain >= 7)) {
            return ['label' => 'Perlu Waspada', 'tone' => 'red', 'latest' => $latest];
        }

        if ($prev !== null) {
            $tempDelta = ($latestTemp !== null && $prevTemp !== null) ? ($latestTemp - $prevTemp) : 0.0;
            $painDelta = ($latestPain !== null && $prevPain !== null) ? ($latestPain - $prevPain) : 0;

            if ($tempDelta >= 0.5 || $painDelta >= 2) {
                return ['label' => 'Cenderung Naik', 'tone' => 'amber', 'latest' => $latest];
            }

            if ($tempDelta <= -0.5 || $painDelta <= -2) {
                return ['label' => 'Membaik', 'tone' => 'emerald', 'latest' => $latest];
            }
        }

        return ['label' => 'Stabil', 'tone' => 'blue', 'latest' => $latest];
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
        $vitalTrend = $this->computeVitalTrend($vitalLogs);

        $firstUserMessage = (string) ($messages->firstWhere('sender_role', 'user')->content ?? '-');
        $activeConsultation = $this->consultationId
            ? $consultations->firstWhere('id', $this->consultationId)
            : null;
        $sessionStartedAt = $activeConsultation->created_at ?? null;

        $handoverCard = [
            'chief_complaint' => mb_strimwidth($firstUserMessage, 0, 90, '...'),
            'started_at' => $sessionStartedAt ? (string) $sessionStartedAt : 'Baru dimulai',
            'latest_temp' => $vitalTrend['latest']['temp'] ?? '-',
            'latest_pain' => $vitalTrend['latest']['pain'] ?? '-',
            'trend_label' => $vitalTrend['label'],
            'status' => $this->status,
            'urgency' => $this->urgencyLevel,
        ];

        $summaryText = '';
        if ($this->consultationId && $messages->isNotEmpty()) {
            $lines = [
                'KARTU SIAP BAWA FASKES — CEKSEHAT',
                'Pasien: ' . (Auth::user()->name ?? '-'),
                "Keluhan Utama: {$handoverCard['chief_complaint']}",
                "Urgensi & Status: {$this->urgencyLevel} ({$this->urgencyLabel}) | {$this->status}",
                "Vital Terakhir: Suhu {$handoverCard['latest_temp']} | Nyeri {$handoverCard['latest_pain']} | Tren: {$handoverCard['trend_label']}",
            ];
            if (! empty($vitalLogs)) {
                $lines[] = 'Log Pemantauan:';
                foreach ($vitalLogs as $v) {
                    $note = ($v['note'] ?? '') !== '' ? " — {$v['note']}" : '';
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
            'vitalTrend' => $vitalTrend,
            'handoverCard' => $handoverCard,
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
