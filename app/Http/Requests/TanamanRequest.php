<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TanamanRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'greenhouse_id' => 'required|exists:greenhouses,id',
            'nama_tanaman' => 'required|string|max:255',
            'varietas' => 'required|string|max:255',
        ];
    }
}
