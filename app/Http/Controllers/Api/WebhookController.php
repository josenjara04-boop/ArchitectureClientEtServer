<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WebhookController extends Controller
{
    use ApiResponse;

    public function payment(Request $request)
    {
        $secret    = config('webhook.secret');
        $signature = $request->header('X-Signature');
        $rawBody   = $request->getContent(); // corps brut, tsy ny JSON voadika

        if (! $secret || ! $signature) {
            return $this->error('Missing signature', 401);
        }

        $expected = hash_hmac('sha256', $rawBody, $secret);

        if (! hash_equals($expected, $signature)) {
            return $this->error('Invalid signature', 401);
        }

        $payload = json_decode($rawBody, true);

        $validator = Validator::make(is_array($payload) ? $payload : [], [
            'enrollment_id' => 'required|integer',
            'event'         => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation failed', 422, $validator->errors());
        }

        $enrollment = Enrollment::find($payload['enrollment_id']);

        if (! $enrollment) {
            return $this->error('Enrollment not found', 404);
        }

        if ($payload['event'] === 'payment.succeeded') {
            $enrollment->update([
                'payment_status' => 'paid',
                'status'         => 'active',
            ]);
        }

        return $this->success($enrollment->fresh(), 'Webhook processed');
    }
}
