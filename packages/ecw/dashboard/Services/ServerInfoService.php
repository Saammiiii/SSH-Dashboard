<?php

namespace ecw\dashboard\Services;

use ecw\dashboard\Models\Projekt;
use ecw\dashboard\Services\SshService;
use Exception;
use Illuminate\Support\Facades\Log;

class ServerInfoService
{
    /**
     * Verbindung VIA SHH und Übergibt ein Arry mit Ausgelesen iNfos vom server wieder aus
     *
     * @param string $server
     * @param string $username
     * @param string $password
     * @param string $gitRepoPath
     * @return array Gibt eine success , message und die php version und die git_branche zurück
     */
    public function getServerInfo(string $server,string $username,string $password,string $gitRepoPath): array {
        $result = [
            'phpversion'  => null,
            'git_branche' => null,
            'success'     => false,
            'message'     => '',
        ];
        $ssh = null;
        $sshService = new SshService(); 
        try {
            $ssh = $sshService->connect($server, $username, $password);
            $phpVersionOutput = $sshService->executeCommand(
                $ssh,
                'php -v | head -n 1 | cut -d " " -f 2'
            );
            $result['phpversion'] = trim($phpVersionOutput);
            $gitBranchOutput = $sshService->executeCommand(
                $ssh,
                "cd {$gitRepoPath} && git branch --show-current"
            );
            $result['git_branche'] = trim($gitBranchOutput);
            $result['success'] = true;
            $result['message'] = 'Serverinformationen erfolgreich ausgelesen';
        } catch (Exception $e) {
            $result['message'] = 'Fehler beim Auslesen der Serverinformationen: ' . $e->getMessage();
            Log::error($result['message']);
        } finally {
            if ($ssh) {
                $sshService->disconnect($ssh);
            }
        }
        return $result;
    }

    /**
     * Holt und aktualisiert Serverinformationen für ein einzelnes Projekt.
     *
     * @param Projekt $projekt
     * @return array phpversion & git_branche
     */
    public function getServerInfoForProjekt(Projekt $projekt): array
    {
        $verzeichnis = $projekt->projektverzeichnis;
        
        $serverInfo = $this->getServerInfo(
            $verzeichnis->ip_or_url,
            $verzeichnis->ssh_username,
            $verzeichnis->ssh_password,
            $projekt->git_repository_path
        );
        if ($serverInfo['success']) {
            if (empty($projekt->phpversion) && !empty($serverInfo['phpversion'])) {
                $projekt->phpversion = $serverInfo['phpversion'];
            }
            if (!empty($serverInfo['git_branche'])) {
                $projekt->git_branche = $serverInfo['git_branche'];
            }
            $projekt->save();
        }
        return $serverInfo;
    }

    /**
     * Holt und aktualisiert Serverinformationen für alle Projekte.
     *
     * @return array 
     */
    public function getAllServerInfo(): array
    {
        try {
            $projekte = Projekt::with('projektverzeichnis')->get();
            $results = [];
            $overallSuccess = true;

            foreach ($projekte as $projekt) {
                $serverInfo = $this->getServerInfoForProjekt($projekt);

                //Ab Hier nur FehlerLogging
                if ($serverInfo['success']) {
                    $results[$projekt->id] = [
                        'id'          => $projekt->id,
                        'phpversion'  => $projekt->phpversion,
                        'git_branche' => $projekt->git_branche,
                        'success'     => true,
                    ];
                } else {
                    $overallSuccess = false;
                    $results[$projekt->id] = [
                        'id'      => $projekt->id,
                        'success' => false,
                        'message' => $serverInfo['message'],
                    ];
                }
            }

            return [
                'success' => $overallSuccess,
                'message' => $overallSuccess
                    ? 'Alle Server-Informationen wurden aktualisiert'
                    : 'Einige Server-Informationen konnten nicht aktualisiert werden',
                'results' => $results,
            ];
        } catch (Exception $e) {
            $errorMessage = 'Fehler beim Abrufen aller Serverinformationen: ' . $e->getMessage();
            Log::error($errorMessage);

            return [
                'success' => false,
                'message' => $errorMessage,
                'results' => [],
            ];
        }
    }
}