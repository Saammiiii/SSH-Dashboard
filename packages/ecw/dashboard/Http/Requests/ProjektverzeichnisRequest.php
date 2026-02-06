<?php

namespace ecw\dashboard\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjektverzeichnisRequest extends FormRequest
{
    /**
     * SStellen Sie fest, ob der Benutzer berechtigt ist, diese Anfrage zu stellen.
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
            'kundenserver' => 'required|string|max:255',
            'ip_or_url' => 'required|string|max:255',
            'ssh_username' => 'required|string|max:255',
            'ssh_password' => 'nullable|string|max:255',
        ];
    }
}