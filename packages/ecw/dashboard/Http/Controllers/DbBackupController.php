<?php

namespace ecw\dashboard\Http\Controllers;

use ecw\dashboard\Http\Requests\BackupRequest;
use ecw\dashboard\Http\Requests\RestoreBackupRequest;
use ecw\dashboard\Services\DbBackupService;
use ecw\dashboard\Services\ProjektService;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class DbBackupController extends Controller
{
    /**
     * Der Datenbank-Backup-Service für die Business-Logik
     * 
     * @var DbBackupService
     */
    protected $dbBackupService;

    /**
     * Der Projekt-Service für die Business-Logik
     * 
     * @var ProjektService
     */
    protected $projektService;

    /**
     * Konstruktor mit Dependency Injection
     *
     * @param DbBackupService $dbBackupService
     * @param ProjektService $projektService
     */
    public function __construct(DbBackupService $dbBackupService, ProjektService $projektService)
    {
        $this->dbBackupService = $dbBackupService;
        $this->projektService = $projektService;
    }

    /**
     * Zeigt die Übersichtsseite mit allen Projekten für Backups
     *
     * @return View
     */
    public function index(): View
    {
        $verzeichnisse = $this->dbBackupService->getProjekteWithBackups();
        
        return view('db-backups.index', compact('verzeichnisse'));
    }

    /**
     * Erstellt ein Backup für ein bestimmtes Projekt
     *
     * @param BackupRequest $request
     * @return RedirectResponse
     */
    public function createBackup(BackupRequest $request): RedirectResponse
    {
        $projektId = $request->validated('projekt_id');
        $projekt = $this->projektService->getProjektById($projektId);

        $result = $this->dbBackupService->createBackup($projekt);
        
        if ($result['success']) {
            return redirect()->route('db-backups.index')
                ->with('success', $result['message']);
        } else {
            return redirect()->route('db-backups.index')
                ->with('error', $result['message']);
        }
    }

    /**
     * Stellt ein Backup für ein bestimmtes Projekt wieder her
     *
     * @param RestoreBackupRequest $request
     * @return RedirectResponse
     */
    public function restoreBackup(RestoreBackupRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $projektId = $validated['projekt_id'];
        $backupFile = $validated['backup_file'];
        
        $projekt = $this->projektService->getProjektById($projektId);
        
        $result = $this->dbBackupService->restoreBackup($projekt, $backupFile);
        
        if ($result['success']) {
            return redirect()->route('db-backups.index')
                ->with('success', $result['message']);
        } else {
            return redirect()->route('db-backups.index')
                ->with('error', $result['message']);
        }
    }

    /**
     * Löscht ein Backup für ein bestimmtes Projekt
     *
     * @param RestoreBackupRequest $request
     * @return RedirectResponse
     */
    public function deleteBackup(RestoreBackupRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $projektId = $validated['projekt_id'];
        $backupFile = $validated['backup_file'];
        
        $projekt = $this->projektService->getProjektById($projektId);
        
        $result = $this->dbBackupService->deleteBackup($projekt, $backupFile);
        
        if ($result['success']) {
            return redirect()->route('db-backups.index')
                ->with('success', $result['message']);
        } else {
            return redirect()->route('db-backups.index')
                ->with('error', $result['message']);
        }
    }
}