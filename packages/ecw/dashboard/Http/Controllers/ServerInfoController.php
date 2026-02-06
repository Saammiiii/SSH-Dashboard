<?php

namespace ecw\dashboard\Http\Controllers;

use ecw\dashboard\Http\Requests\ServerInfoRequest;
use ecw\dashboard\Services\ProjektService;
use ecw\dashboard\Services\ServerInfoService;
use Illuminate\Http\RedirectResponse;

class ServerInfoController extends Controller
{
    /**
     * Der Server-Info-Service für die Business-Logik
     * 
     * @var ServerInfoService
     */
    protected $serverInfoService;

    /**
     * Der Projekt-Service für die Business-Logik
     * 
     * @var ProjektService
     */
    protected $projektService;

    /**
     * Konstruktor mit Dependency Injection
     *
     * @param ServerInfoService $serverInfoService
     * @param ProjektService $projektService
     */
    public function __construct(ServerInfoService $serverInfoService, ProjektService $projektService)
    {
        $this->serverInfoService = $serverInfoService;
        $this->projektService = $projektService;
    }
    
    /**
     * Holt Serverinformationen für alle Projekte via SSH
     * 
     * @return RedirectResponse
     */
    public function getAllServerInfo(): RedirectResponse
    {
        $result = $this->serverInfoService->getAllServerInfo();
        
        if ($result['success']) {
            return redirect()->route('projekte.index')
                ->with('success', $result['message']);
        } else {
            return redirect()->route('projekte.index')
                ->with('error', $result['message']);
        }
    }

    /**
     * Holt Serverinformationen für ein Projekt via SSH
     *
     * @param ServerInfoRequest $request
     * @return RedirectResponse
     */
    public function getServerInfo(ServerInfoRequest $request): RedirectResponse
    {
        $projektId = $request->validated('projekt_id');
        $projekt = $this->projektService->getProjektById($projektId);
        
        $result = $this->serverInfoService->getServerInfoForProjekt($projekt);
        
        if ($result['success']) {
            return redirect()->route('projekte.index')
                ->with('success', 'Server-Informationen für '.$projekt->bezeichnung.' wurden aktualisiert.');
        } else {
            return redirect()->route('projekte.index')
                ->with('error', $result['message']);
        }
    }
}