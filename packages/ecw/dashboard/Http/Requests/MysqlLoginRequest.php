<?php

namespace ecw\dashboard\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MysqlLoginRequest extends FormRequest
{
    /**
     * Stellen Sie fest, ob der Benutzer berechtigt ist, diese Anfrage zu stellen.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Ruft   Validierungsregeln ab
     *
     * @return array
     */
    public function rules()
    {
        return [
            'mysql_username' => 'required|string|max:255',
            'mysql_password' => 'required|string|max:255',
        ];
    }
}