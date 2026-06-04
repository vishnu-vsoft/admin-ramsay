<?php
/**
 * Created by PhpStorm.
 * User: arjunkaimattathil
 * Date: 2020-10-28
 * Time: 23:51
 */

namespace Vanguard\Http\Requests\CRM;
use Vanguard\Http\Requests\Request;

class ContactSaveRequest extends Request
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'customRadio' => 'in:person,company'
        ];

        if ($this->get('client_refer_id')) {
            $rules += ['client_refer_id' => 'exists:crm_contacts,id'];
        }

        return $rules;
    }
}