<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Services\CartService;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Allow guests
    }

    public function rules(): array
    {
        $rules = [
            'coupon_code'          => 'nullable|string|exists:coupons,code',
            'notes'                => 'nullable|string',
            'shipping_cost'        => 'nullable|numeric|min:0',
            'address_id'           => 'nullable|string',
            'new_address_receiver' => 'nullable|string|max:100',
            'new_address_phone'    => 'nullable|string|max:20',
            'new_address_province' => 'nullable|string|max:100',
            'new_address_city'     => 'nullable|string|max:100',
            'new_address_district' => 'nullable|string|max:100',
            'new_address_village'  => 'nullable|string|max:100',
            'new_address_postal'   => 'nullable|string|max:20',
            'new_address_label'    => 'nullable|string|max:50',
            'new_address_full'     => 'nullable|string|max:1000',
            'new_address_lat'      => 'nullable|string|max:50',
            'new_address_lng'      => 'nullable|string|max:50',
            'courier_name'         => 'nullable|string|max:50',
            'courier_service'      => 'nullable|string|max:50',
            'fnb_service_type'     => 'nullable|string|max:50',
            'fnb_table_number'     => 'nullable|string|max:100',
            'table_number'         => 'nullable|string|max:100',
            'fnb_pickup_time'      => 'nullable|string|max:100',
            'ticket_holders'       => 'nullable|array',
            'ticket_holders.*'     => 'nullable|array',
            'ticket_holders.*.*'   => 'nullable|string|max:100',
            'ticket_id_types'      => 'nullable|array',
            'ticket_id_types.*'    => 'nullable|array',
            'ticket_id_types.*.*'  => 'nullable|string|max:50',
            'ticket_niks'          => 'nullable|array',
            'ticket_niks.*'        => 'nullable|array',
            'ticket_niks.*.*'      => 'nullable|string|min:3|max:50',
            'ticket_extra'         => 'nullable|array',
            'ticket_extra.*'       => 'nullable|array',
            'ticket_extra.*.*'     => 'nullable|array',
            'ticket_extra.*.*.*'   => 'nullable|string|max:500',
            'idempotency_key'      => 'nullable|string|max:100',
            'admission_token'      => 'nullable|string',
            'buy_now'              => 'nullable|integer',
            'claim_proof_screenshot' => 'nullable|string',
            'claim_proof_screenshots' => 'nullable|array',
            'claim_proof_screenshots.*' => 'nullable|string',
        ];

        if (!auth()->check()) {
            $rules['guest_email'] = 'required|email';
            $rules['guest_name']  = 'nullable|string|max:100';
            $rules['guest_phone'] = 'nullable|string|max:20';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'coupon_code.exists'   => 'Kode kupon tidak valid atau tidak ditemukan.',
            'guest_email.required' => 'Email wajib diisi.',
            'guest_email.email'    => 'Format email tidak valid.',
            'ticket_niks.*.*.min'  => 'Nomor identitas minimal 3 karakter.',
            'ticket_niks.*.*.max'  => 'Nomor identitas maksimal 50 karakter.',
        ];
    }
}
