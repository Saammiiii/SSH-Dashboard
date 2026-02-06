<?php

namespace ecw\dashboard\Http\Controllers;

use ecw\dashboard\Http\Requests\MysqlLoginRequest;
use ecw\dashboard\Services\MysqlLoginService;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class MysqlLoginController extends Controller
{
    protected $mysqlLoginService;

    /**
     * Konstruktor mit Dependency Injection
     *
     * @param MysqlLoginService $mysqlLoginService
     */
    public function __construct(MysqlLoginService $mysqlLoginService)
    {
        $this->mysqlLoginService = $mysqlLoginService;
    }

    /**
     * Zeigt eine Liste aller MySQL-Logins.
     *
     * @return View
     */
    public function index(): View
    {
        $mysqlLogins = $this->mysqlLoginService->getAllMysqlLogins();
        
        return view('mysql-logins.index', compact('mysqlLogins'));
    }

    /**
     * Zeigt das Formular zum Erstellen eines neuen MySQL-Logins.
     *
     * @return View
     */
    public function create(): View
    {
        return view('mysql-logins.create');
    }

    /**
     * Speichert einen neu erstellten MySQL-Login in der Datenbank.
     *
     * @param MysqlLoginRequest $request
     * @return RedirectResponse
     */
    public function store(MysqlLoginRequest $request): RedirectResponse
    {
        $this->mysqlLoginService->createMysqlLogin($request->validated());
        
        return redirect()->route('mysql-logins.index')
            ->with('success', 'MySQL-Login erfolgreich erstellt.');
    }

    /**
     * Zeigt das Formular zum Bearbeiten eines bestimmten MySQL-Logins.
     *
     * @param int $id
     * @return View
     */
    public function edit($id): View
    {
        $mysqlLogin = $this->mysqlLoginService->getMysqlLoginById($id);
        return view('mysql-logins.edit', compact('mysqlLogin'));
    }

    /**
     * Aktualisiert den angegebenen MySQL-Login in der Datenbank.
     *
     * @param MysqlLoginRequest $request
     * @param int $id
     * @return RedirectResponse
     */
    public function update(MysqlLoginRequest $request, $id): RedirectResponse
    {
        $mysqlLogin = $this->mysqlLoginService->getMysqlLoginById($id);
        $this->mysqlLoginService->updateMysqlLogin($mysqlLogin, $request->validated());
        
        return redirect()->route('mysql-logins.index')
            ->with('success', 'MySQL-Login erfolgreich aktualisiert.');
    }

    /**
     * Entfernt den angegebenen MySQL-Login aus der Datenbank.
     *
     * @param int $id
     * @return RedirectResponse
     */
    public function destroy($id): RedirectResponse
    {
        $mysqlLogin = $this->mysqlLoginService->getMysqlLoginById($id);
        $result = $this->mysqlLoginService->deleteMysqlLogin($mysqlLogin);
        
        if ($result['success']) {
            return redirect()->route('mysql-logins.index')
                ->with('success', $result['message']);
        } else {
            return redirect()->route('mysql-logins.index')
                ->with('error', $result['message']);
        }
    }
}