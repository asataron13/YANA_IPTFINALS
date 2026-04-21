<?php

namespace App\Http\Requests\Resident;

use App\Models\Reservation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create-reservation') ?? false;
    }

    public function rules(): array
    {
        return [
            'facility_id' => ['required', 'exists:facilities,id'],
            'purpose' => ['required', 'string', 'max:1000'],
            'reservation_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'attachments.*' => ['nullable', 'file', 'max:4096', 'mimes:jpg,jpeg,png,pdf,doc,docx'],
            'attachment_labels.*' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($this->start_time >= $this->end_time) {
                $validator->errors()->add('end_time', 'End time must be later than start time.');
            }

            if (! $this->facility_id || ! $this->reservation_date || ! $this->start_time || ! $this->end_time) {
                return;
            }

            $hasOverlap = Reservation::query()
                ->where('facility_id', $this->facility_id)
                ->whereDate('reservation_date', $this->reservation_date)
                ->whereIn('status', ['pending', 'approved'])
                ->where('start_time', '<', $this->end_time)
                ->where('end_time', '>', $this->start_time)
                ->exists();

            if ($hasOverlap) {
                $validator->errors()->add('facility_id', 'The selected schedule overlaps with an existing pending or approved reservation.');
            }
        });
    }
}
