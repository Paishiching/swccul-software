<?php

namespace App\Services;

use App\Models\SmsLog;
use Illuminate\Support\Facades\Http;

class SmsService
{
    public function send(string $phone, string $message, $notifiable = null): bool
    {
        $enabled = config('services.sms.enabled', false);

        $log = SmsLog::create([
            'phone'           => $phone,
            'message'         => $message,
            'status'          => $enabled ? 'pending' : 'skipped_disabled',
            'notifiable_type' => $notifiable ? get_class($notifiable) : null,
            'notifiable_id'   => $notifiable?->id,
        ]);

        // SMS_ENABLED=false thakle log kore rakhbe, kono gateway call korbe na
        if (! $enabled) {
            return false;
        }

        try {
            $gateway  = config('services.sms.gateway');
            $response = match ($gateway) {
            'bulksmsbd'   => $this->sendViaBulkSmsBd($phone, $message),
                'sslwireless' => $this->sendViaSslWireless($phone, $message),
                'alphasms'    => $this->sendViaAlphaSms($phone, $message),
                default       => null,
            };

            $log->update([
                'status'           => $response && $response->successful() ? 'sent' : 'failed',
                'gateway_response' => $response ? $response->body() : 'Gateway not configured',
            ]);

            return (bool) ($response && $response->successful());
        } catch (\Throwable $e) {
            $log->update(['status' => 'failed', 'gateway_response' => $e->getMessage()]);
            return false;
        }
    }

    // ── BulkSMSBD ── API account paile eikhane exact params boshaben (docs theke)
    private function sendViaBulkSmsBd(string $phone, string $message)
    {
        return Http::asForm()->post('http://bulksmsbd.net/api/smsapi', [
            'api_key'  => config('services.sms.api_key'),
            'senderid' => config('services.sms.sender_id'),
            'number'   => $phone,
            'message'  => $message,
        ]);
    }

    // ── SSL Wireless ── TODO: API account paile endpoint + params update korben
    private function sendViaSslWireless(string $phone, string $message)
    {
        return Http::asForm()->post('https://smsplus.sslwireless.com/api/v3/send-sms', [
            'api_token' => config('services.sms.api_key'),
            'sid'       => config('services.sms.sender_id'),
            'msisdn'    => $phone,
            'sms'       => $message,
        ]);
    }

    // ── Alpha SMS ── TODO: API account paile endpoint + params update korben
    private function sendViaAlphaSms(string $phone, string $message)
    {
        return Http::asForm()->post('https://api.sms.net.bd/sendsms', [
            'api_key'    => config('services.sms.api_key'),
            'senderid'   => config('services.sms.sender_id'),
            'contacts'   => $phone,
            'msg'        => $message,
        ]);
    }
}
