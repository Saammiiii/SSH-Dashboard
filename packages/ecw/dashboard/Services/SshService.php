<?php

namespace ecw\dashboard\Services;

use Exception;
use Illuminate\Support\Facades\Log;
use phpseclib3\Net\SSH2;

class SshService
{
    /**
     * Erstellt eine SSH-Verbindung 
     *
     * @param string 
     * @param string 
     * @param string 
     * @param int 
     * @return SSH2
     */
    public function connect(string $server, string $username, string $password, int $commandTimeout = 7200): SSH2
    {
        try {
            $connectionTimeout = 1;
            $ssh = new SSH2($server);
            $ssh->setTimeout($connectionTimeout);
            if (!$ssh->login($username, $password)) {
                throw new Exception("Authentifizierung fehlgeschlagen für Benutzer $username auf Server $server");
            }
            $ssh->setTimeout($commandTimeout);
            return $ssh;
        } catch (Exception $e) {
            Log::error('SSH-Verbindungsfehler: ' . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Führt einen Befehl auf dem SSH-Server aus
     *
     * @param SSH2 
     * @param string 
     * @return string
     */
    public function executeCommand(SSH2 $ssh, string $command): string
    {
        try {
            $output = trim($ssh->exec($command)); 
            if ($ssh->getExitStatus() !== 0) {
                Log::warning("Der Befehl '$command' wurde mit einem Fehlercode beendet: " . $ssh->getExitStatus());
            }
            return $output;
        } catch (Exception $e) {
            Log::error("Fehler beim Ausführen des Befehls '$command': " . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Schließt eine SSHVerbindung
     *
     * @param SSH2 
     * @return void
     */
    public function disconnect(SSH2 $ssh): void
    {
        try {
            if ($ssh->isConnected()) {
                $ssh->disconnect();
            }
        } catch (Exception $e) {
            Log::error('Fehler beim Schließen der SSH-Verbindung: ' . $e->getMessage());
        }
    }
}