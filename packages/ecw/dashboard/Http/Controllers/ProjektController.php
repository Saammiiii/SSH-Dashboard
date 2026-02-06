<?php

namespace ecw\dashboard\Http\Controllers;

use ecw\dashboard\Http\Requests\ProjektRequest;
use ecw\dashboard\Models\Projekt;
use ecw\dashboard\Services\ProjektService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ProjektController extends Controller
{
    /**
     * Der Projekt-Service für die Business-Logik
     * 
     * @var ProjektService
     */
    protected $projektService;

    /**
     * Konstruktor mit Dependency Injection
     *
     * @param ProjektService $projektService
     */
    public function __construct(ProjektService $projektService)
    {
        $this->projektService = $projektService;
    }

    /**
     * Zeigt das Formular zum Erstellen eines neuen Projekts
     *
     * @param Request $request
     * @return View
     */
    public function create(Request $request): View
    {
        $verzeichnisId = $request->input('verzeichnis_id');
        $data = $this->projektService->getCreateData($verzeichnisId);
        
        return view('projekte.create', [
            'verzeichnis' => $data['verzeichnis'],
            'mysqlLogins' => $data['mysqlLogins']
        ]);
    }

    /**
     * Speichert ein neues Projekt
     *
     * @param ProjektRequest $request
     * @return RedirectResponse
     */
    public function store(ProjektRequest $request): RedirectResponse
    {
        $this->projektService->createProjekt($request->validated());
        
        return redirect()->route('projekte.index')
            ->with('success', 'Projekt erfolgreich erstellt.');
    }

    /**
     * Zeigt das Formular zum Bearbeiten eines Projekts
     *
     * @param Projekt $projekt
     * @return View
     */
    public function edit(Projekt $projekt): View
    {
        $data = $this->projektService->getEditData($projekt);
        
        return view('projekte.edit', [
            'projekt' => $data['projekt'],
            'mysqlLogins' => $data['mysqlLogins']
        ]);
    }

    /**
     * Aktualisiert ein bestehendes Projekt
     *
     * @param ProjektRequest $request
     * @param Projekt $projekt
     * @return RedirectResponse
     */
    public function update(ProjektRequest $request, Projekt $projekt): RedirectResponse
    {
        $this->projektService->updateProjekt($projekt, $request->validated());
        
        return redirect()->route('projekte.index')
            ->with('success', 'Projekt erfolgreich aktualisiert.');
    }

    /**
     * Löscht ein Projekt
     *
     * @param Projekt $projekt
     * @return RedirectResponse
     */
    public function destroy(Projekt $projekt): RedirectResponse
    {
        $this->projektService->deleteProjekt($projekt);
        
        return redirect()->route('projekte.index')
            ->with('success', 'Projekt erfolgreich gelöscht.');
    }
}