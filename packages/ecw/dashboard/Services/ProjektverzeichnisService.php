<?php

namespace ecw\dashboard\Services;

use ecw\dashboard\Models\Projektverzeichnis;
use Illuminate\Database\Eloquent\Collection;

class ProjektverzeichnisService
{
    /**
     * Holt  Projektverzeichnisse
     *
     * @return Collection
     */
    public function getAllVerzeichnisse(): Collection
    {
        return Projektverzeichnis::getAllVerzeichnisse();
    }

    /**
     * Findet ein Projektverzeichnis mit seiner ID
     *
     * @param int $id
     * @return Projektverzeichnis|null
     */
    public function findVerzeichnisById(int $id): ?Projektverzeichnis
    {
        return Projektverzeichnis::findVerzeichnisById($id);
    }

    /**
     * Erstelle ein neues Projektverzeichnis
     *
     * @param array $data
     * @return Projektverzeichnis
     */
    public function createProjektverzeichnis(array $data): Projektverzeichnis
    {
        return Projektverzeichnis::createVerzeichnis($data);
    }

    /**
     * Aktualisiert  Projektverzeichnise
     *
     * @param Projektverzeichnis $projektverzeichnis
     * @param array $data
     * @return Projektverzeichnis
     */
    public function updateProjektverzeichnis(Projektverzeichnis $projektverzeichnis, array $data): Projektverzeichnis
    {
        return $projektverzeichnis->updateVerzeichnis($data);
    }

    /**
     * Löscht  Projektverzeichnis
     *
     * @param Projektverzeichnis $projektverzeichnis
     * @return bool|null
     */
    public function deleteProjektverzeichnis(Projektverzeichnis $projektverzeichnis): ?bool
    {
        return $projektverzeichnis->deleteVerzeichnis();
    }
}