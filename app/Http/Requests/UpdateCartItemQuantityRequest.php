<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCartItemQuantityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'detalle_id' => ['required', 'integer', 'exists:detalle_carrito,id'],
            'cantidad' => ['required', 'integer', 'min:1'],
        ];
    }
}
