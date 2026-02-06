<?php

namespace ecw\dashboard\Services;

use ecw\dashboard\Models\Projekt;
use ecw\dashboard\Models\Projektverzeichnis;
use ecw\dashboard\Services\SshService;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

class DbBackupService
{
    /**
     * Holt aus der Datenbank Projektverzeichnisse und verknüpft sie mit Backup, um sie in der View anzuzeigen
     *
     * @return Collection Array mit Projektverzeichnisse und Backups
     */
    public function getProjekteWithBackups(): Collection
    {
        $verzeichnisse = Projektverzeichnis::with(['projekte.mysqlLogin'])->get();
        foreach ($verzeichnisse as $verzeichnis) {
            foreach ($verzeichnis->projekte as $projekt) {
                $projekt->backups = [];
                if ($projekt->hasMysqlData()) {
                    $result = $this->getAllBackupsList($projekt);
                    if ($result['success']) {
                        $projekt->backups = $result['backups'];
                    }
                }
            }
        }
        return $verzeichnisse;
    }

    /**
     * Erstellt ein MySql Dump und verschlüsselt es, stellt dafür eine ssh-Verbindung auf und schließt sie wieder.
     *
     * @param Projekt $projekt
     * @return array mit 2 Einträgen für den erfolgreichen zugriff und einer nachricht 
     */
    public function createBackup(Projekt $projekt): array
    {
        if (!$projekt->hasMysqlData()) {
            return [
                'success' => false,
                'message' => 'Das Projekt hat keine MySQL-Datenbank oder Login-Informationen.'
            ];
        }
        $ssh = null;
        $sshService = new SshService(); 
        try {
            $ssh = $sshService->connect(
                $projekt->projektverzeichnis->ip_or_url, 
                $projekt->projektverzeichnis->ssh_username, 
                $projekt->projektverzeichnis->ssh_password
            );
            $homeDir = trim($ssh->exec("echo \$HOME"));
            $backupDir = "{$homeDir}/dbbackups";
            $sshService->executeCommand($ssh, "mkdir -p {$backupDir}");
            $timestamp = date('Y-m-d_H-i-s');
            $filename = str_replace(' ', '_', $projekt->bezeichnung) . "_{$timestamp}.sql.enc";
            $tempFile = "{$backupDir}/temp_{$timestamp}.sql";
            $backupFile = "{$backupDir}/{$filename}";
            $encPassword = config('backup.enc_password');
            $dumpCmd = "mysqldump -u'{$projekt->mysqlLogin->mysql_username}' -p'{$projekt->mysqlLogin->mysql_password}' {$projekt->mysql_database} > {$tempFile}";
            $sshService->executeCommand($ssh, $dumpCmd);
            $encryptCmd = "openssl enc -aes-256-cbc -salt -in {$tempFile} -out {$backupFile} -k {$encPassword}";
            $sshService->executeCommand($ssh, $encryptCmd);
            $sshService->executeCommand($ssh, "rm {$tempFile}");
            return [
                'success' => true,
                'message' => 'Backup wurde erfolgreich erstellt und verschlüsselt.',
                'backup_file' => $filename
            ];
        } catch (Exception $e) {
            Log::error('Backup-Fehler: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Fehler beim Erstellen des Backups: ' . $e->getMessage()
            ];
        } finally {
            if ($ssh) {
                $sshService->disconnect($ssh);
            }
        }
    }

    /**
     * Führt ein befehl auf dem Zielserver aus um ein MYSQL Datenbank Dump wieder in eine MYSQl Tabelle zu spielen
     *
     * @param Projekt $projekt
     * @param string $backupFile
     * @return array mit 2 Einträgen für den erfolgreichen zugriff und einer nachricht 
     */
    public function restoreBackup(Projekt $projekt, string $backupFile): array
    {
        if (!$projekt->hasMysqlData()) {
            return [
                'success' => false,
                'message' => 'Das Projekt hat keine MySQL-Datenbank oder Login-Informationen.'
            ];
        }
        $ssh = null;
        $sshService = new SshService();
        try {
            $ssh = $sshService->connect(
                $projekt->projektverzeichnis->ip_or_url, 
                $projekt->projektverzeichnis->ssh_username, 
                $projekt->projektverzeichnis->ssh_password
            );
            $homeDir = trim($ssh->exec("echo \$HOME"));
            $backupDir = "{$homeDir}/dbbackups";
            $backupPath = "{$backupDir}/{$backupFile}";
            $tempFile = "{$backupDir}/temp_restore_" . time() . ".sql";
            $encPassword = config('backup.enc_password');
            $decryptCmd = "openssl enc -aes-256-cbc -d -in {$backupPath} -out {$tempFile} -k {$encPassword}";
            $sshService->executeCommand($ssh, $decryptCmd);
            $username = $projekt->mysqlLogin->mysql_username;
            $password = $projekt->mysqlLogin->mysql_password;
            $database = $projekt->mysql_database;     
            $restoreCmd = "mysql -u'{$username}' -p'{$password}' {$database} < {$tempFile}";
            $sshService->executeCommand($ssh, $restoreCmd); 
            $sshService->executeCommand($ssh, "rm {$tempFile}");
            return [
                'success' => true,
                'message' => 'Backup wurde erfolgreich entschlüsselt und wiederhergestellt.'
            ];
        } catch (Exception $e) {
            Log::error('Restore-Fehler: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Fehler beim Wiederherstellen des Backups: ' . $e->getMessage()
            ];
        } finally {
            if ($ssh) {
                $sshService->disconnect($ssh);
            }
        }
    }

    /**
     * Verbindet sich Via ssh zu einem server und löscht dort ein MYSQL Backup und schließt die Verbindung wieder
     *
     * @param Projekt $projekt
     * @param string $backupFile
     * @return array mit 2 Einträgen für den erfolgreichen zugriff und einer nachricht 
     */
    public function deleteBackup(Projekt $projekt, string $backupFile): array
    {
        $ssh = null;
        $sshService = new SshService();
        try {
            $ssh = $sshService->connect(
                $projekt->projektverzeichnis->ip_or_url, 
                $projekt->projektverzeichnis->ssh_username, 
                $projekt->projektverzeichnis->ssh_password
            );
            $homeDir = trim($ssh->exec("echo \$HOME"));
            $backupDir = "{$homeDir}/dbbackups";
            $backupPath = "{$backupDir}/{$backupFile}";
            $checkFile = $sshService->executeCommand($ssh, "test -f {$backupPath} && echo 'exists' || echo 'not found'");
            if (trim($checkFile) !== 'exists') {
                return [
                    'success' => false,
                    'message' => 'Die angegebene Backup-Datei wurde nicht gefunden.'
                ];
            }
            $sshService->executeCommand($ssh, "rm {$backupPath}");
            return [
                'success' => true,
                'message' => 'Backup wurde erfolgreich gelöscht.'
            ];
        } catch (Exception $e) {
            Log::error('Backup-Lösch-Fehler: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Fehler beim Löschen des Backups: ' . $e->getMessage()
            ];
        } finally {
            if ($ssh) {
                $sshService->disconnect($ssh);
            }
        }
    }

    /**
     * Holt eine Liste aller verfügbaren Backups für ein Projekt
     *
     * @param Projekt $projekt
     * @return array Mit einem eintrag ob es erfolgreich war und mit den Verbügbaren Files
     */
    public function getAllBackupsList(Projekt $projekt): array
    {
        $ssh = null;
        $sshService = new SshService(); 
        try {
            $ssh = $sshService->connect(
                $projekt->projektverzeichnis->ip_or_url, 
                $projekt->projektverzeichnis->ssh_username, 
                $projekt->projektverzeichnis->ssh_password
            );
            $homeDir = trim($ssh->exec("echo \$HOME"));
            $backupDir = "{$homeDir}/dbbackups";
            $sshService->executeCommand($ssh, "mkdir -p {$backupDir}");
            $output = $sshService->executeCommand($ssh, "ls -t {$backupDir}/*.sql.enc 2>/dev/null || echo ''");
            $backups = [];
            if (!empty($output)) {
                $files = explode("\n", $output);
                foreach ($files as $file) {
                    if (empty($file)) continue;
                    
                    $backups[] = [
                        'filename' => basename($file),
                        'date' => date('Y-m-d H:i:s')
                    ];
                }
            }
            return [
                'success' => true,
                'backups' => $backups
            ];
        } catch (Exception $e) {
            Log::error('Fehler beim Abrufen der Backup-Liste: ' . $e->getMessage());
            return [
                'success' => false,
                'backups' => []
            ];
        } finally {
            if ($ssh) {
                $sshService->disconnect($ssh);
            }
        }
    }
}