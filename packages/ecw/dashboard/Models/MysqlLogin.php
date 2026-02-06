<?php

namespace ecw\dashboard\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Database\Eloquent\Collection;

class MysqlLogin extends Model
{
    use HasFactory;

    /**
     * Der Tabellenname für dieses Model.
     *
     * @var string
     */
    protected $table = 'mysql_logins';

    /**
     * Die Attribute, zuweisbar sind.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'mysql_username',
        'mysql_password',
    ];

    /**
     * Die Attribute, die protected sein sollen.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'mysql_password',
    ];

    /**
     * Projekte,die den Mysql eintrag nutzen
     *
     * @return HasMany
     */
    public function projekte(): HasMany
    {
        return $this->hasMany(Projekt::class, 'mysql_login_id');
    }

    /**
     * Anzahl der Projekte, die diesen Login verwenden um zu Prüfen ob er Geläscht werden darf
     *
     * @return int
     */
    public function getAssociatedProjekteCount(): int
    {
        return $this->projekte()->count();
    }

    /**
     * Verschlüsselt das Passwort beim Setzen
     * ist eine Laravel Funktion und ruf automatisch dies Funtkion auf wenn ein mysql_password eigenschaft gesetzt wird
     *
     * @param string $value
     * @return void
     */
    public function setMysqlPasswordAttribute($value)
    {
        if (!empty($value)) {
            $this->attributes['mysql_password'] = Crypt::encryptString($value);
        }
    }

    /**
     * Entschlüsselt das Passwort beim Abrufen
     * ist eine Laravel Funktion und ruf automatisch dies Funtkion auf wenn ein mysql_password eigenschaft    abgerufen wird
     *
     * @param string $value
     * @return string
     */
    public function getMysqlPasswordAttribute($value)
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
     * Holt alle MySQL-Logins als Collection
     *
     * @return Collection
     */
    public static function getAllLogins(): Collection
    {
        return self::all();
    }

    /**
     * Erstellt einen neuen MySQL-Login
     *
     * @param array $data
     * @return self
     */
    public static function createLogin(array $data): self
    {
        return self::create($data);
    }

    /**
     * Aktualisiert einen MySQL-Login
     *
     * @param array $data
     * @return self
     */
    public function updateLogin(array $data): self
    {
        $this->update($data);
        return $this;
    }

    /**
     * Löscht einen MySQL-Login
     *
     * @return bool|null
     */
    public function deleteLogin(): ?bool
    {
        return $this->delete();
    }
}