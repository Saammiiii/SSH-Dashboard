<?php

namespace ecw\dashboard\Services;
use ecw\dashboard\Models\MysqlLogin;
use ecw\dashboard\Models\Projekt;
use Illuminate\Database\Eloquent\Collection;

class MysqlLoginService
{
    /**
     * Holt alle MySQL-Logins
     *
     * @return Collection
     */
    public function getAllMysqlLogins(): Collection
    {
        return MysqlLogin::getAllLogins();
    }

    /**
     * Erstellt einen neuen MySQL-Login
     *
     * @param array $data
     * @return MysqlLogin
     */
    public function createMysqlLogin(array $data): MysqlLogin
    {
        return MysqlLogin::createLogin($data);
    }

    /**
     * Aktualisiert einen MySQL-Login
     *
     * @param MysqlLogin $mysqlLogin
     * @param array $data
     * @return MysqlLogin
     */
    public function updateMysqlLogin(MysqlLogin $mysqlLogin, array $data): MysqlLogin
    {
        return $mysqlLogin->updateLogin($data);
    }

    /**
     * Prüft, ob ein MySQL-Login gelöscht werden kann
     *
     * @param MysqlLogin $mysqlLogin
     * @return array
     */
    public function canDeleteMysqlLogin(MysqlLogin $mysqlLogin): array
    {
        $projekteCount = $mysqlLogin->getAssociatedProjekteCount();

        return [
            'can_delete' => $projekteCount === 0,
            'projekte_count' => $projekteCount
        ];
    }

    /**
     * Versucht einen MySQL-Login zu löschen und prüft vorher, ob dies möglich ist
     *
     * @param MysqlLogin $mysqlLogin
     * @return array
     */
    public function deleteMysqlLogin(MysqlLogin $mysqlLogin): array
    {
        $deleteCheck = $this->canDeleteMysqlLogin($mysqlLogin);
        
        if (!$deleteCheck['can_delete']) {
            return [
                'success' => false,
                'message' => 'Dieser MySQL-Login kann nicht gelöscht werden, da er von ' . 
                    $deleteCheck['projekte_count'] . ' Projekt(en) verwendet wird.'
            ];
        }
        $deleted = $mysqlLogin->deleteLogin();
        return [
            'success' => (bool) $deleted,
            'message' => 'MySQL-Login erfolgreich gelöscht.'
        ];
    }

    /**
     * Findet einen MySQL-Login anhand seiner ID
     *
     * @param int $id
     * @return MysqlLogin
     */
    public function getMysqlLoginById(int $id): MysqlLogin
    {
        return MysqlLogin::findOrFail($id);
    }
}