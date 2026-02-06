<?php

namespace ecw\dashboard\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Collection;

class Projekt extends Model
{
    use HasFactory;

    /**
     * Der Tabellenname für dieses Model.
     *
     * @var string
     */
    protected $table = 'projekt';

    /**
     * Die Attribute, die  zuweisbar sind.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'projektverzeichnis_id',
        'mysql_login_id',
        'bezeichnung',
        'phpversion',
        'git_branche',
        'git_repository_path',
        'url',
        'mysql_database',
    ];

    /**
     * Holt das zugehörige Projektverzeichnis
     *
     * @return BelongsTo
     */
    public function projektverzeichnis(): BelongsTo
    {
        return $this->belongsTo(Projektverzeichnis::class);
    }

    /**
     * Holt den zugehörigen MySQL-Login
     *
     * @return BelongsTo
     */
    public function mysqlLogin(): BelongsTo
    {
        return $this->belongsTo(MysqlLogin::class, 'mysql_login_id');
    }

    /**
     * Liefert alle Projekte gruppiert nach Projektverzeichnis mit Beziehungen
     *
     * @return Collection
     */
    public static function getAllWithRelations(): Collection
    {
        return self::with(['projektverzeichnis', 'mysqlLogin'])->get()
            ->groupBy('projektverzeichnis_id');
    }
    
    /**
     * Prüft, ob das Projekt MySQL-Daten hat
     *
     * @return bool
     */
    public function hasMysqlData(): bool
    {
        return !empty($this->mysql_login_id) && !empty($this->mysql_database);
    }

    /**
     * Erstellt ein neues Projekt
     *
     * @param array $data
     * @return self
     */
    public static function createProjekt(array $data): self
    {
        return self::create($data);
    }

    /**
     * Aktualisiert ein Projekt
     *
     * @param array $data
     * @return self
     */
    public function updateProjekt(array $data): self
    {
        $this->update($data);
        return $this;
    }

    /**
     * Löscht ein Projekt
     *
     * @return bool|null
     */
    public function deleteProjekt(): ?bool
    {
        return $this->delete();
    }
}