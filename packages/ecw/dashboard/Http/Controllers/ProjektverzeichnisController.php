<?php

namespace ecw\dashboard\Http\Controllers;
        
use ecw\dashboard\Http\Requests\ProjektverzeichnisRequest;
use ecw\dashboard\Models\Projektverzeichnis;
use ecw\dashboard\Services\ProjektverzeichnisService;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ProjektverzeichnisController extends Controller
{
    protected $projektverzeichnisService;

    /**
     * Konstruktor mit Dependency Injection
     *
     * @param ProjektverzeichnisService $projektverzeichnisService
     */
    public function __construct(ProjektverzeichnisService $projektverzeichnisService)
    {
        $this->projektverzeichnisService = $projektverzeichnisService;
    }

    /**
     * Zeigt das Formular zum Erstellen eines neuen Projektverzeichnisses
     *
     * @return View
     */
    public function create(): View
    {
        return view('projektverzeichnis.create');
    }

    /**
     * Speichert ein neues Projektverzeichnis
     *
     * @param ProjektverzeichnisRequest $request
     * @return RedirectResponse
     */
    public function store(ProjektverzeichnisRequest $request): RedirectResponse
    {
        $this->projektverzeichnisService->createProjektverzeichnis($request->validated());
        
        return redirect()->route('projekte.index')
            ->with('success', 'Projektverzeichnis erfolgreich erstellt.');
    }

    /**
     * Zeigt das Formular zum Bearbeiten eines Projektverzeichnisses
     *
     * @param Projektverzeichnis $projektverzeichnis
     * @return View
     */
    public function edit(Projektverzeichnis $projektverzeichnis): View
    {
        return view('projektverzeichnis.edit', compact('projektverzeichnis'));
    }

    /**
     * Aktualisiert ein bestehendes Projektverzeichnis
     *
     * @param ProjektverzeichnisRequest $request
     * @param Projektverzeichnis $projektverzeichnis
     * @return RedirectResponse
     */
    public function update(ProjektverzeichnisRequest $request, Projektverzeichnis $projektverzeichnis): RedirectResponse
    {
        $this->projektverzeichnisService->updateProjektverzeichnis($projektverzeichnis, $request->validated());
        
        return redirect()->route('projekte.index')
            ->with('success', 'Projektverzeichnis erfolgreich aktualisiert.');
    }

    /**
     * Löscht ein Projektverzeichnis
     *
     * @param Projektverzeichnis $projektverzeichnis
     * @return RedirectResponse
     */
    public function destroy(Projektverzeichnis $projektverzeichnis): RedirectResponse
    {
        $this->projektverzeichnisService->deleteProjektverzeichnis($projektverzeichnis);
        
        return redirect()->route('projekte.index')
            ->with('success', 'Projektverzeichnis und zugehörige Projekte erfolgreich gelöscht.');
    }
}