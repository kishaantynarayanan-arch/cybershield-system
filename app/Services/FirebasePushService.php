<?php

namespace App\Services;

use App\Models\DeviceToken;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\AndroidConfig;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FirebaseNotification;
use Throwable;

class FirebasePushService
{
    protected $messaging;

    public function __construct()
    {
        $credentialsPath = storage_path(
            'app/firebase/firebase-service-account.json'
        );

        if (!file_exists($credentialsPath)) {
            throw new \RuntimeException(
                'Firebase service account file was not found.'
            );
        }

        $factory = (new Factory())
            ->withServiceAccount($credentialsPath);

        $this->messaging = $factory->createMessaging();
    }

    public function sendToUser(
        User $user,
        string $title,
        string $body,
        array $data = []
    ): array {
        $tokens = DeviceToken::where('user_id', $user->id)
            ->pluck('token')
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (empty($tokens)) {
            return [
                'success' => false,
                'message' => 'No registered device tokens found.',
                'success_count' => 0,
                'failure_count' => 0,
            ];
        }

        return $this->sendToTokens(
            tokens: $tokens,
            title: $title,
            body: $body,
            data: $data,
        );
    }

    public function sendToTokens(
        array $tokens,
        string $title,
        string $body,
        array $data = []
    ): array {
        $tokens = array_values(
            array_unique(
                array_filter($tokens)
            )
        );

        if (empty($tokens)) {
            return [
                'success' => false,
                'message' => 'No valid device tokens were provided.',
                'success_count' => 0,
                'failure_count' => 0,
            ];
        }

        $firebaseData = $this->normalizeData($data);

        $notification = FirebaseNotification::create(
            $title,
            $body
        );

        $androidConfig = AndroidConfig::fromArray([
            'priority' => 'high',
            'notification' => [
                'channel_id' => 'cybershield_high_importance',
                'sound' => 'default',
                'visibility' => 'public',
            ],
        ]);

        $message = CloudMessage::new()
            ->withNotification($notification)
            ->withData($firebaseData)
            ->withAndroidConfig($androidConfig);

        try {
            $report = $this->messaging->sendMulticast(
                $message,
                $tokens
            );

            $invalidTokens = $report->invalidTokens();
            $unknownTokens = $report->unknownTokens();

            $tokensToDelete = array_values(
                array_unique(
                    array_merge(
                        $invalidTokens,
                        $unknownTokens
                    )
                )
            );

            if (!empty($tokensToDelete)) {
                DeviceToken::whereIn(
                    'token',
                    $tokensToDelete
                )->delete();
            }

            if ($report->hasFailures()) {
                foreach ($report->failures()->getItems() as $failure) {
                    Log::warning(
                        'CyberShield FCM notification failed.',
                        [
                            'error' => $failure->error()->getMessage(),
                        ]
                    );
                }
            }

            return [
                'success' => $report->successes()->count() > 0,
                'message' => 'Firebase push notification processed.',
                'success_count' => $report->successes()->count(),
                'failure_count' => $report->failures()->count(),
                'invalid_tokens_removed' => count($tokensToDelete),
            ];
        } catch (Throwable $e) {
            Log::error(
                'CyberShield Firebase push notification error.',
                [
                    'message' => $e->getMessage(),
                ]
            );

            return [
                'success' => false,
                'message' => $e->getMessage(),
                'success_count' => 0,
                'failure_count' => count($tokens),
            ];
        }
    }

    protected function normalizeData(array $data): array
    {
        $normalized = [];

        foreach ($data as $key => $value) {
            if ($value === null) {
                $normalized[(string) $key] = '';
                continue;
            }

            if (is_bool($value)) {
                $normalized[(string) $key] = $value
                    ? 'true'
                    : 'false';
                continue;
            }

            if (is_array($value) || is_object($value)) {
                $normalized[(string) $key] = json_encode($value);
                continue;
            }

            $normalized[(string) $key] = (string) $value;
        }

        return $normalized;
    }
}