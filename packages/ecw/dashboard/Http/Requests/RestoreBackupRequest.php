<?php

namespace ecw\dashboard\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RestoreBackupRequest extends FormRequest
{
    /**
     * Stellen Sie fest, ob der Benutzer berechtigt ist, diese Anfrage zu stellen.
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Ruft   Validierungsregeln ab
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'projekt_id' => 'required|integer|exists:projekt,id',
            'backup_file' => [
                'required', 
                'string',
                'regex:/^[a-zA-Z0-9_\-\.]+$/' // Sicherheitscheck für den Dateinamen
            ]
        ];
    }
}