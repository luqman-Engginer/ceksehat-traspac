<?php

namespace App\Livewire;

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

    public string $consultantReply = '';
    public string $queueFilter = 'ALL'; // 'ALL' | 'ESCALATED' | 'RESOLVED'

    public function switchAuthMode(string $mode): void
    {
        $this->authMode = in_array($mode, ['login', 'register'], true) ? $mode : 'login';
        $this->authError = '';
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

        if (! Auth::attempt(['email' => $email, 'password' => 'password123'])) {
            $this->authError = 'Akun demo gagal masuk. Pastikan seeder sudah dijalankan.';
            return;
        }

        request()->session()->regenerate();
        $this->reset(['name', 'email', 'password', 'password_confirmation', 'consultationId', 'queueFilter']);
        $this->urgencyLevel = 'LOW';
        $this->urgencyLabel = 'Keluhan Awal — Pencegahan & Perawatan Mandiri';
        $this->status = 'AI_ASSISTED';
    }

    public function login(): void
    {
        $this->authError = '';

        $credentials = $this->validate([
            'email' => ['required', 'email', 'max:150'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $normalizedEmail = Str::lower(trim($credentials['email']));
        $key = 'login:' . $normalizedEmail . '|' . request()->ip();

        if (RateLimiter::tooManyHits($key, 5)) {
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
        $this->reset(['name', 'email', 'password', 'password_confirmation', 'consultationId', 'queueFilter']);
    }

    public function register(): void
    {
        $this->authError = '';

        $normalizedEmail = Str::lower(trim($this->email));
        $key = 'register:' . $normalizedEmail . '|' . request()->ip();

        if (RateLimiter::tooManyHits($key, 5)) {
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
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if (Schema::hasColumn('users', 'role')) {
            $payload['role'] = 'patient';
        }

        $userId = DB::table('users')->insertGetId($payload);

        RateLimiter::clear($key);
        Auth::loginUsingId($userId);
        request()->session()->regenerate();
        $this->reset(['name', 'email', 'password', 'password_confirmation', 'consultationId', 'queueFilter']);
        $this->urgencyLevel = 'LOW';
        $this->urgencyLabel = 'Keluhan Awal — Pencegahan & Perawatan Mandiri';
        $this->status = 'AI_ASSISTED';
    }

    public function logout(): void
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        $this->reset(['consultationId', 'symptom', 'consultantReply', 'authError', 'queueFilter']);
        $this->urgencyLevel = 'LOW';
        $this->status = 'AI_ASSISTED';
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

        $aiReply = $aiAgent->generateGuidance($cleanSymptom, $urgency, $guidesContext);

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

        if (Auth::check()) {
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

        $summaryText = '';
        if ($this->consultationId && $messages->isNotEmpty()) {
            $lines = [
                "Ringkasan Triase CekSehat",
                "Level: {$this->urgencyLevel} ({$this->urgencyLabel})",
                "Status: {$this->status}",
                "---",
            ];
            foreach ($messages as $m) {
                $role = strtoupper($m->sender_role);
                $lines[] = "[{$role}] {$m->content}";
            }
            $summaryText = implode("\n", $lines);
        }

        return view('livewire.health-consultation', [
            'guides' => $guides,
            'consultations' => $consultations,
            'messages' => $messages,
            'isConsultant' => $isConsultant,
            'queueCounts' => $queueCounts,
            'summaryText' => $summaryText,
        ]);
    }
}
