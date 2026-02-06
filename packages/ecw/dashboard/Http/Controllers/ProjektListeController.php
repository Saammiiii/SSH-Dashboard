<?php

namespace ecw\dashboard\Http\Controllers;

use ecw\dashboard\Services\ProjektService;
use Illuminate\View\View;

class ProjektListeController extends Controller
{
    /**
     * Der Projekt-Service import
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
     * Zeigt die Übersichtsseite mit allen Projekten (bearbeitungsfähige Ansicht)
     *
     * @return View
     */
    public function liste(): View
    {
        // Holt Verzeichnisse mit allen zugehörigen Projekten in einem Aufruf
        $verzeichnisse = $this->projektService->getAllProjekteWithVerzeichnisse();
        
        return view('projekte.projekte', compact('verzeichnisse'));
    }

    /**
     * Zeigt eine reine Informationsseite mit allen Projekten (keine Bearbeitungsmöglichkeiten)
     *
     * @return View
     */
    public function info(): View
    {
        // Holt Verzeichnisse mit allen zugehörigen Projekten in einem Aufruf
        $verzeichnisse = $this->projektService->getAllProjekteWithVerzeichnisse();
        
        return view('information.information', compact('verzeichnisse'));
    }
}