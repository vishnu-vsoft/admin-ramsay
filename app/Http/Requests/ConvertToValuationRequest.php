<?php

namespace Vanguard\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConvertToValuationRequest extends FormRequest
{


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'valuation_request_id' => 'required|integer',
            'client_first_name' => 'required|min:3|max:250',
            'client_last_name' => 'required|max:250',
            'client_phone' => 'required|min:6|max:250',
            'client_email' => 'required|email|max:250',
            'category_id' => 'required|exists:re_categories,id',
        ];

        return $rules;
    }
}
