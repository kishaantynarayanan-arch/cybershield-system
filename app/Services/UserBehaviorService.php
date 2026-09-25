<?php

namespace App\Services;

use App\Models\EmployeeFile;
use App\Models\SecurityAlert;
use App\Models\Notification;
use App\Models\User;
use App\Models\UserActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class UserBehaviorService
{
    public const LOGIN_SUCCESS = 'login_success';
    public const LOGIN_FAILED = 'login_failed';
    public const FILE_UPLOAD = 'file_upload';
    public const FILE_DOWNLOAD = 'file_download';
    public const FILE_DELETE = 'file_delete';
    public const PROTECTED_VIEW = 'protected_view';
    public const ACCESS_REQUEST = 'access_request';
    public const ACCESS_REQUEST_REJECTED = 'access_request_rejected';
    public const DIRECT_SHARE = 'direct_share';
    public const FAILED_KEY = 'failed_key';
    public const PERMISSION_DENIED = 'permission_denied';
    public const MALWARE_DETECTED_UPLOAD = 'malware_detected_upload';

    /**
     * Record one real CyberShield employee activity and immediately run
     * the behavioural AI model. AI failures never block the user's normal workflow.
     */
    public function record(
        User $user,
        string $eventType,
        ?EmployeeFile $file = null,
        int $bytes = 0,
        array $context = [],
        bool $analyze = true
    ): ?array {
        if ($user->role !== 'employee') {
            return null;
        }

        try {
            $request = request();

            UserActivityLog::create([
                'user_id' => $user->id,
                'event_type' => $eventType,
                'file_id' => $file?->id,
                'classification' => $file
                    ? strtolower(trim((string) $file->classification))
                    : ($context['classification'] ?? null),
                'ip_address' => $context['ip_address']
                    ?? $request->header('X-Test-IP')
                    ?? $request->ip(),
                'device' => $context['device']
                    ?? $request->userAgent()
                    ?? 'Unknown Device',
                'bytes' => max(0, $bytes),
                'is_new_ip' => (bool) ($context['is_new_ip'] ?? false),
                'is_new_device' => (bool) ($context['is_new_device'] ?? false),
                'metadata' => $context['metadata'] ?? null,
            ]);
        } catch (\Throwable $e) {
            Log::error('CyberShield activity logging failed', [
                'user_id' => $user->id,
                'event_type' => $eventType,
                'error' => $e->getMessage(),
            ]);

            return null;
        }

        if (!$analyze) {
            return null;
        }

        return $this->analyze($user, $file);
    }

    /**
     * Record a successful employee login and detect whether the IP/device is new.
     * A new IP/device is only an AI feature; it is NOT an automatic High-risk rule.
     */
    public function recordSuccessfulLogin(User $user, Request $request): ?array
    {
        if ($user->role !== 'employee') {
            return null;
        }

        $currentIp = $request->header('X-Test-IP') ?? $request->ip();
        $currentDevice = $request->userAgent() ?: 'Unknown Device';

        $previousLogin = UserActivityLog::where('user_id', $user->id)
            ->where('event_type', self::LOGIN_SUCCESS)
            ->latest('id')
            ->first();

        $previousIp = $previousLogin?->ip_address ?: $user->last_login_ip;
        $previousDevice = $previousLogin?->device;

        $isNewIp = !empty($previousIp) && $previousIp !== $currentIp;
        $isNewDevice = !empty($previousDevice) && $previousDevice !== $currentDevice;

        // Preserve existing user columns for the rest of the application.
        // IP/device changes are features for the model, not fixed risk rules.
        $user->last_login_ip = $currentIp;
        $user->unusual_ip = $isNewIp;
        $user->save();

        return $this->record(
            $user,
            self::LOGIN_SUCCESS,
            null,
            0,
            [
                'ip_address' => $currentIp,
                'device' => $currentDevice,
                'is_new_ip' => $isNewIp,
                'is_new_device' => $isNewDevice,
                'metadata' => [
                    'previous_ip' => $previousIp,
                    'previous_device' => $previousDevice,
                ],
            ]
        );
    }

    /**
     * Record a failed employee login.
     */
    public function recordFailedLogin(User $user, Request $request): ?array
    {
        return $this->record(
            $user,
            self::LOGIN_FAILED,
            null,
            0,
            [
                'ip_address' => $request->header('X-Test-IP') ?? $request->ip(),
                'device' => $request->userAgent() ?: 'Unknown Device',
            ]
        );
    }

    /**
     * Build the 22 real behaviour features expected by the current Python model.
     */
    public function buildFeatures(User $user): array
    {
        $since24h = now()->subHours(24);
        $since10m = now()->subMinutes(10);

        $base24 = UserActivityLog::where('user_id', $user->id)
            ->where('created_at', '>=', $since24h);

        $count24 = static function (string $eventType) use ($base24): int {
            return (clone $base24)
                ->where('event_type', $eventType)
                ->count();
        };

        $latestLogin = UserActivityLog::where('user_id', $user->id)
            ->where('event_type', self::LOGIN_SUCCESS)
            ->latest('created_at')
            ->first();

        $loginHour = $latestLogin && $latestLogin->created_at
            ? (int) $latestLogin->created_at->format('G')
            : (int) now()->format('G');

        // Match Python training rule exactly: before 07:00 or after 20:00.
        $afterHours = ($loginHour < 7 || $loginHour > 20) ? 1 : 0;

        $protectedEvents = [
            self::PROTECTED_VIEW,
            self::FILE_DOWNLOAD,
        ];

        return [
            'failed_login_24h' => $count24(self::LOGIN_FAILED),
            'successful_login_24h' => $count24(self::LOGIN_SUCCESS),
            'login_hour' => $loginHour,

            'new_ip' => (clone $base24)
                ->where('event_type', self::LOGIN_SUCCESS)
                ->where('is_new_ip', true)
                ->exists() ? 1 : 0,

            'new_device' => (clone $base24)
                ->where('event_type', self::LOGIN_SUCCESS)
                ->where('is_new_device', true)
                ->exists() ? 1 : 0,

            'upload_count_24h' => $count24(self::FILE_UPLOAD),
            'download_count_24h' => $count24(self::FILE_DOWNLOAD),
            'delete_count_24h' => $count24(self::FILE_DELETE),
            'protected_view_count_24h' => $count24(self::PROTECTED_VIEW),

            'internal_access_count_24h' => (clone $base24)
                ->whereIn('event_type', $protectedEvents)
                ->where('classification', 'internal')
                ->count(),

            'confidential_access_count_24h' => (clone $base24)
                ->whereIn('event_type', $protectedEvents)
                ->where('classification', 'confidential')
                ->count(),

            'access_request_count_24h' => $count24(self::ACCESS_REQUEST),
            'rejected_access_count_24h' => $count24(self::ACCESS_REQUEST_REJECTED),
            'direct_share_count_24h' => $count24(self::DIRECT_SHARE),
            'failed_key_attempts_24h' => $count24(self::FAILED_KEY),
            'permission_denied_count_24h' => $count24(self::PERMISSION_DENIED),
            'malware_detected_uploads_24h' => $count24(self::MALWARE_DETECTED_UPLOAD),

            'total_upload_mb_24h' => round(
                ((float) (clone $base24)
                    ->where('event_type', self::FILE_UPLOAD)
                    ->sum('bytes')) / 1024 / 1024,
                4
            ),

            'total_download_mb_24h' => round(
                ((float) (clone $base24)
                    ->where('event_type', self::FILE_DOWNLOAD)
                    ->sum('bytes')) / 1024 / 1024,
                4
            ),

            'rapid_download_count_10m' => UserActivityLog::where('user_id', $user->id)
                ->where('event_type', self::FILE_DOWNLOAD)
                ->where('created_at', '>=', $since10m)
                ->count(),

            'rapid_delete_count_10m' => UserActivityLog::where('user_id', $user->id)
                ->where('event_type', self::FILE_DELETE)
                ->where('created_at', '>=', $since10m)
                ->count(),

            'after_hours' => $afterHours,
        ];
    }

    /**
     * Send real activity features to the trained behavioural AI model.
     */
    public function analyze(User $user, ?EmployeeFile $file = null): ?array
    {
        if ($user->role !== 'employee') {
            return null;
        }

        $features = $this->buildFeatures($user);

        try {
            $baseUrl = rtrim(
                env('CYBERSHIELD_AI_URL', 'http://127.0.0.1:8001'),
                '/'
            );

            $response = Http::withHeaders([
                'X-API-KEY' => env('CYBERSHIELD_API_KEY'),
                'Content-Type' => 'application/json',
            ])
                ->timeout(10)
                ->post($baseUrl . '/predict', $features);

            $result = $response->json();

            if (!$response->successful() || !is_array($result)) {
                throw new \RuntimeException(
                    is_array($result)
                        ? ($result['error'] ?? 'Behaviour AI request failed.')
                        : 'Behaviour AI request failed.'
                );
            }

            Log::info('CyberShield Behaviour AI Result', [
                'user_id' => $user->id,
                'features' => $features,
                'result' => $result,
            ]);

            if (($result['prediction'] ?? null) === 'Suspicious') {
                $this->createOrUpdateSuspiciousAlert($user, $file, $result);
            }

            return $result;
        } catch (\Throwable $e) {
            // AI monitoring is fail-open so normal application actions still work.
            Log::error('CyberShield Behaviour AI request failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'features' => $features,
            ]);

            return null;
        }
    }

    /**
     * Create/update a security alert when the Python model predicts Suspicious.
     */
    private function createOrUpdateSuspiciousAlert(
        User $user,
        ?EmployeeFile $file,
        array $result
    ): void {
        $riskLevel = in_array(
            $result['risk_level'] ?? null,
            ['Low', 'Medium', 'High'],
            true
        )
            ? $result['risk_level']
            : 'Medium';

        $riskScore = max(
            0,
            min(100, (float) ($result['risk_score'] ?? 0))
        );

        $signals = $this->friendlySignals(
            $result['top_behavior_signals'] ?? []
        );

        $description =
            'AI model detected suspicious employee behaviour. ' .
            'Risk Level: ' . $riskLevel . '. ' .
            'Risk Score: ' . number_format($riskScore, 2) . '/100. ' .
            ($signals !== '' ? 'Unusual signals: ' . $signals . '. ' : '') .
            'Model: ' . ($result['model_version'] ?? 'behavior_model') . '.';

        // Avoid flooding the alert list when several actions happen seconds apart.
        $alert = SecurityAlert::where('employee_id', $user->id)
            ->where('alert_type', 'AI Behaviour Anomaly')
            ->where('status', 'New')
            ->where('created_at', '>=', now()->subMinutes(10))
            ->latest('id')
            ->first();

        $loginEvents = UserActivityLog::where('user_id', $user->id)
            ->where('event_type', self::LOGIN_SUCCESS)
            ->latest('id')
            ->take(2)
            ->get();

        $currentIp = request()->header('X-Test-IP') ?? request()->ip();

        $previousIp = $loginEvents->count() > 1
            ? $loginEvents->get(1)?->ip_address
            : null;

        $values = [
            'file_id' => $file?->id,
            'previous_ip' => $previousIp,
            'ip_address' => $currentIp,
            'device' => request()->userAgent() ?: 'Unknown Device',
            'description' => $description,
            'sensitivity_level' => $riskLevel,
            'sensitivity_score' => round($riskScore, 2),
        ];

        if ($alert) {
            $alert->fill($values);
            $alert->save();
            return;
        }

        $newAlert = SecurityAlert::create(array_merge($values, [
            'employee_id' => $user->id,
            // Keep the existing alert type for compatibility with current UI/report code.
            'alert_type' => 'AI Behaviour Anomaly',
            'status' => 'New',
        ]));

        // Notify every administrator only when a NEW anomaly alert is created.
        // notifications.file_id stores the SecurityAlert ID for security alerts.
        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'file_id' => $newAlert->id,
                'title' => 'AI Behaviour Alert',
                'message' =>
                    $user->name .
                    ' was flagged by the behaviour AI as Suspicious. Risk: ' .
                    $riskLevel .
                    ' (' .
                    number_format($riskScore, 2) .
                    '%).',
                'type' => 'danger',
            ]);
        }
    }

    /**
     * Convert model feature names into administrator-friendly descriptions.
     */
    private function friendlySignals(array $signals): string
    {
        $labels = [
            'failed_login_24h' => 'failed logins',
            'successful_login_24h' => 'successful logins',
            'login_hour' => 'login hour',
            'new_ip' => 'new IP address',
            'new_device' => 'new device/browser',
            'upload_count_24h' => 'upload count',
            'download_count_24h' => 'download count',
            'delete_count_24h' => 'delete count',
            'protected_view_count_24h' => 'protected-file views',
            'internal_access_count_24h' => 'Internal-file accesses',
            'confidential_access_count_24h' => 'Confidential-file accesses',
            'access_request_count_24h' => 'access requests',
            'rejected_access_count_24h' => 'rejected access requests',
            'direct_share_count_24h' => 'direct shares',
            'failed_key_attempts_24h' => 'failed one-time-key attempts',
            'permission_denied_count_24h' => 'permission-denied attempts',
            'malware_detected_uploads_24h' => 'malware upload detections',
            'total_upload_mb_24h' => 'uploaded data volume',
            'total_download_mb_24h' => 'downloaded data volume',
            'rapid_download_count_10m' => 'rapid downloads',
            'rapid_delete_count_10m' => 'rapid deletes',
            'after_hours' => 'after-hours activity',
        ];

        $parts = [];

        foreach (array_slice($signals, 0, 5) as $signal) {
            if (!is_array($signal)) {
                continue;
            }

            $feature = (string) ($signal['feature'] ?? '');

            if ($feature === '') {
                continue;
            }

            $label = $labels[$feature] ?? str_replace('_', ' ', $feature);
            $value = $signal['value'] ?? null;

            $parts[] = $value === null
                ? $label
                : $label . ' (' . $value . ')';
        }

        return implode(', ', $parts);
    }
}
