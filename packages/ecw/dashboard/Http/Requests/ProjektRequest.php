<?php

namespace ecw\dashboard\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjektRequest extends FormRequest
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
        $rules = [
            'mysql_login_id' => 'nullable|exists:mysql_logins,id',
            'bezeichnung' => 'required|string|max:255',
            'phpversion' => 'nullable|string|max:255',
            'git_branche' => 'nullable|string|max:255',
            'git_repository_path' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'mysql_database' => 'nullable|string|max:255',
        ];
        if ($this->isMethod('post')) {
            $rules['projektverzeichnis_id'] = 'required|exists:projektverzeichnis,id';
        }
        return $rules;
    }
}