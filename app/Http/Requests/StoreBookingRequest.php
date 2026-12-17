<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreBookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->is_user() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'court_id' => ['required', 'integer', 'exists:courts,id'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'duration_hours' => ['required', 'integer', 'min:1', 'max:15'],
        ];
    }

    /**
     * Enforce the minimum H-1 hour advance booking rule after base validation passes.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['booking_date', 'start_time'])) {
                    return;
                }

                $booking_date = (string) $this->input('booking_date');
                $start_time = substr((string) $this->input('start_time'), 0, 5);

                try {
                    $start_carbon = Carbon::createFromFormat('Y-m-d H:i', $booking_date.' '.$start_time);
                } catch (\Throwable) {
                    return;
                }

                if ($start_carbon && $start_carbon->minute !== 0) {
                    $validator->errors()->add(
                        'start_time',
                        'Jam mulai pemesanan harus berupa jam bulat (menit 00).'
                    );

                    return;
                }

                if ($start_carbon && $start_carbon->lt(now()->addHour())) {
                    $validator->errors()->add(
                        'start_time',
                        'Pemesanan minimal dilakukan 1 jam sebelum waktu mulai main (H-1 jam).'
                    );
                }
            },
        ];
    }
}
