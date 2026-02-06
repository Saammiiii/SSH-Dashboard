<?php

namespace ecw\dashboard\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Database\Eloquent\Collection;

class Projektverzeichnis extends Model
{
    use HasFactory;

    /**
     * Der Tabellenname für dieses Model.
     *
     * @var string
     */
    protected $table = 'projektverzeichnis';

    /**
     * Die Attribute, die  zuweisbar sind.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'kundenserver',
        'ip_or_url',
        'ssh_username',
        'ssh_password',
    ];

    /**
     * Die Attribute, die protected  sind.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'ssh_password',
    ];

    /**
     * Projekte, die zu diesem Verzeichnis gehören
     *
     * @return HasMany
     */
    public function projekte(): HasMany
    {
        return $this->hasMany(Projekt::class, 'projektverzeichnis_id');
    }

    /**
     * Verschlüsselt das SSH-Passwort beim Setzen
     * ist eine Laravel Funktion und ruf automatisch dies Funtkion auf wenn ein mysql_password eigenschaft    abgerufen wird
     *
     * @param string $value
     * @return void
     */
    public function setSshPasswordAttribute($value)
    {
        if (!empty($value)) {
            $this->attributes['ssh_password'] = Crypt::encryptString($value);
        }
    }

    /**
     * Entschlüsselt das SSH-Passwort beim Abrufen
     * ist eine Laravel Funktion und ruf automatisch dies Funtkion auf wenn ein mysql_password eigenschaft    abgerufen wird
     * 
     *
     * @param string $value
     * @return string
     */
    public function getSshPasswordAttribute($value)
    {
        if (!empty($value)) {
            try {
                return Crypt::decryptString($value);
            } catch (\Exception $e) {
                return $value;
            }
        }
        return $value;
    }

    /**
     * Holt alle Projektverzeichnisse
     *
     * @return Collection
     */
    public static function getAllVerzeichnisse(): Collection
    {
        return self::all();
    }

    /**
     * Findet ein Projektverzeichnis anhand seiner ID
     *
     * @param int $id
     * @return self
     */
    public static function findVerzeichnisById(int $id): self
    {
        return self::findOrFail($id);
    }

    /**
     * Erstellt ein neues Projektverzeichnis
     *
     * @param array $data
     * @return self
     */
    public static function createVerzeichnis(array $data): self
    {
        return self::create($data);
    }

    /**
     * Aktualisiert ein Projektverzeichnis
     *
     * @param array $data
     * @return self
     */
    public function updateVerzeichnis(array $data): self
    {
        $this->update($data);
        return $this;
    }

    /**
     * Löscht ein Projektverzeichnis
     *
     * @return bool|null
     */
    public function deleteVerzeichnis(): ?bool
    {
        return $this->delete();
    }
}