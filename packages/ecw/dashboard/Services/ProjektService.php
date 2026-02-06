<?php

namespace ecw\dashboard\Services;

use ecw\dashboard\Models\Projekt;
use ecw\dashboard\Models\Projektverzeichnis;
use ecw\dashboard\Models\MysqlLogin;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ProjektService
{
    /**
     * Liefert alle Projektverzeichnisse mit ihren zugehörigen Projekten
     * 
     * @return Collection
     */
    public function getAllProjekteWithVerzeichnisse(): Collection
    {
        return Projektverzeichnis::with(['projekte.mysqlLogin'])->get();
    }

    /**
     * Liefert alle Projekte mit den zugehörigen MySQL-Login-Daten
     * 
     * @return Collection
     */
    public function getAllProjekteWithMysqlLogin(): Collection
    {
        return Projekt::with(['projektverzeichnis', 'mysqlLogin'])->get();
    }

    /**
     * Findet ein Projekt anhand seiner ID
     * 
     * @param int $id
     * @return Projekt
     * @throws ModelNotFoundException
     */
    public function getProjektById(int $id): Projekt
    {
        return Projekt::with(['projektverzeichnis', 'mysqlLogin'])->findOrFail($id);
    }

    /**
     * Liefert Daten für die Erstellung eines neuen Projekts
     *
     * @param int $verzeichnisId
     * @return array
     */
    public function getCreateData($verzeichnisId)
    {
        $verzeichnis = Projektverzeichnis::findVerzeichnisById($verzeichnisId);
        $mysqlLogins = MysqlLogin::getAllLogins();

        return [
            'verzeichnis' => $verzeichnis,
            'mysqlLogins' => $mysqlLogins
        ];
    }

    /**
     * Erstellt ein neues Projekt
     *
     * @param array $data
     * @return Projekt
     */
    public function createProjekt(array $data)
    {
        return Projekt::createProjekt($data);
    }

    /**
     * Liefert Daten für die Bearbeitung eines Projekts
     *
     * @param Projekt $projekt
     * @return array
     */
    public function getEditData(Projekt $projekt)
    {
        $mysqlLogins = MysqlLogin::getAllLogins();

        return [
            'projekt' => $projekt,
            'mysqlLogins' => $mysqlLogins
        ];
    }

    /**
     * Aktualisiert ein Projekt
     *
     * @param Projekt $projekt
     * @param array $data
     * @return Projekt
     */
    public function updateProjekt(Projekt $projekt, array $data)
    {
        return $projekt->updateProjekt($data);
    }

    /**
     * Löscht ein Projekt
     *
     * @param Projekt $projekt
     * @return bool|null
     */
    public function deleteProjekt(Projekt $projekt)
    {
        return $projekt->deleteProjekt();
    }
}