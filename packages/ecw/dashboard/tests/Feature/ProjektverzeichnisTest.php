<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Tests\TestCase;
use App\Models\User;
use ecw\dashboard\Services\ProjektverzeichnisService;
use ecw\dashboard\Services\MysqlLoginService;
use ecw\dashboard\Services\ProjektService;

class ProjektverzeichnisTest extends TestCase
{
    use RefreshDatabase;
    
    protected $user;
    protected $projektverzeichnisService;
    protected $mysqlLoginService;
    protected $projektService;
    
   /**
     * Vorbereitung vor dem eigentlichen testcode
     * 
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create([
            'name' => 'testuser',
            'email' => 'test@example.com',
            'password' => bcrypt('password')
        ]);
        $this->withViewErrors([]);
        $this->artisan('migrate');
        $this->projektverzeichnisService = app(ProjektverzeichnisService::class);
        $this->mysqlLoginService = app(MysqlLoginService::class);
        $this->projektService = app(ProjektService::class);
    }

    /**
     * Testet den kompletten Lebenszyklus eines Projekts und Projektverzeichnisses
     * Verwendet HTTP-Routen für Aktionen und Service-Klassen  
     * 
     * @return void
     */
    public function testProjektLebenszyklus_mitRouten(): void
    {

        $this->actingAs($this->user);
        
        // 1. Projektverzeichnis erstellen 
        $verzeichnisData = [
            'kundenserver' => 'Route Test Server',
            'ip_or_url' => '192.168.3.1',
            'ssh_username' => 'routeuser',
            'ssh_password' => 'routepass123',
        ];
        
        $response = $this->post(route('projektverzeichnis.store'), $verzeichnisData);
        $response->assertRedirect(route('projekte.index'));
        $response->assertSessionHas('success');
        
        // Überprüfen, ob das Verzeichnis in der Datenbank existiert
        $this->assertDatabaseHas('projektverzeichnis', [
            'kundenserver' => 'Route Test Server',
            'ip_or_url' => '192.168.3.1',
            'ssh_username' => 'routeuser',
        ]);
        
        // Das erstellte Verzeichnis über den Service abrufen
        $alleVerzeichnisse = $this->projektverzeichnisService->getAllVerzeichnisse();
        $verzeichnis = $alleVerzeichnisse->where('kundenserver', 'Route Test Server')->first();
        $this->assertNotNull($verzeichnis);
        
        // 2. MySQL-Login über Route erstellen
        $mysqlLoginData = [
            'mysql_username' => 'routedbuser',
            'mysql_password' => 'routedbpass',
        ];
        
        $response = $this->post(route('mysql-logins.store'), $mysqlLoginData);
        $response->assertRedirect(route('mysql-logins.index'));
        $response->assertSessionHas('success');
        
        // Überprüfen, ob der MySQL-Login in der Datenbank existiert
        $this->assertDatabaseHas('mysql_logins', [
            'mysql_username' => 'routedbuser',
        ]);

        $alleLogins = $this->mysqlLoginService->getAllMysqlLogins();
        $mysqlLogin = $alleLogins->where('mysql_username', 'routedbuser')->first();
        $this->assertNotNull($mysqlLogin);
        
        // 3. Projekt über Route erstellen
        $projektData = [
            'projektverzeichnis_id' => $verzeichnis->id,
            'mysql_login_id' => $mysqlLogin->id,
            'bezeichnung' => 'Test',
            'phpversion' => '8.2',
            'git_branche' => 'feature/test',
            'git_repository_path' => '/var/www/test',
            'url' => 'http://test.com',
            'mysql_database' => 'route_testdb',
        ];
        
        $response = $this->post(route('projekte.store'), $projektData);
        $response->assertRedirect(route('projekte.index'));
        $response->assertSessionHas('success');
        
        // Überprüfen, ob das Projekt in der Datenbank existiert
        $this->assertDatabaseHas('projekt', [
            'bezeichnung' => 'Route Test Projekt',
            'phpversion' => '8.2',
            'git_branche' => 'feature/test',
            'git_repository_path' => '/var/www/route-test',
        ]);
        
        // Das erstellte Projekt über den neuen Service abrufen
        $alleVerzeichnisse = $this->projektService->getAllProjekteWithVerzeichnisse();
        $verzeichnisObj = $alleVerzeichnisse->where('id', $verzeichnis->id)->first();
        $projekt = $verzeichnisObj->projekte->where('bezeichnung', 'Route Test Projekt')->first();
        $this->assertNotNull($projekt);
        
        // 4. Projekt über Route aktualisieren
        $updateProjektData = [
            'bezeichnung' => 'Updated Route Projekt',
            'phpversion' => '8.1',
            'git_branche' => 'hotfix/test',
            'git_repository_path' => '/var/www/updated-route',
            'url' => 'http://updated-route.example.com',
            'mysql_database' => 'updated_route_db',
        ];
        
        $response = $this->put(route('projekte.update', $projekt->id), $updateProjektData);
        $response->assertRedirect(route('projekte.index'));
        $response->assertSessionHas('success');
        
        // Überprüfen, ob das Projekt aktualisiert wurde
        $this->assertDatabaseHas('projekt', [
            'id' => $projekt->id,
            'bezeichnung' => 'Updated Route Projekt',
            'phpversion' => '8.1',
            'git_branche' => 'hotfix/test',
            'git_repository_path' => '/var/www/updated-route',
        ]);
        
        // Das aktualisierte Projekt über den Service abrufen und überprüfen
        $aktualisiertProjekt = $this->projektService->getProjektById($projekt->id);
        $this->assertEquals('Updated Route Projekt', $aktualisiertProjekt->bezeichnung);
        $this->assertEquals('8.1', $aktualisiertProjekt->phpversion);
        
        // 5. Projektverzeichnis über Route aktualisieren
        $updateVerzeichnisData = [
            'kundenserver' => 'Updated Route Server',
            'ip_or_url' => '192.168.3.2',
            'ssh_username' => 'updatedrouteuser',
            'ssh_password' => 'newroutepass',
        ];
        
        $response = $this->put(route('projektverzeichnis.update', $verzeichnis->id), $updateVerzeichnisData);
        $response->assertRedirect(route('projekte.index'));
        $response->assertSessionHas('success');
        
        // Überprüfen, ob das Verzeichnis aktualisiert wurde
        $this->assertDatabaseHas('projektverzeichnis', [
            'id' => $verzeichnis->id,
            'kundenserver' => 'Updated Route Server',
            'ip_or_url' => '192.168.3.2',
            'ssh_username' => 'updatedrouteuser',
        ]);
        
        // Das aktualisierte Verzeichnis über den Service abrufen und überprüfen
        $aktualisiertVerzeichnis = $this->projektverzeichnisService->findVerzeichnisById($verzeichnis->id);
        $this->assertEquals('Updated Route Server', $aktualisiertVerzeichnis->kundenserver);
        $this->assertEquals('192.168.3.2', $aktualisiertVerzeichnis->ip_or_url);
        
        // 6. Server-Info Routen testen
        $serverInfoData = [
            'projekt_id' => $projekt->id
        ];
        
        $response = $this->post(route('server-info.get'), $serverInfoData);
        $response->assertRedirect();
        
        $response = $this->post(route('server-info.get-all'));
        $response->assertRedirect();
        
        // 7. Projekt über Route löschen
        $response = $this->delete(route('projekte.destroy', $projekt->id));
        $response->assertRedirect(route('projekte.index'));
        $response->assertSessionHas('success');
        
        

        
        // 8. Projektverzeichnis über Route löschen
        $response = $this->delete(route('projektverzeichnis.destroy', $verzeichnis->id));
        $response->assertRedirect(route('projekte.index'));
        $response->assertSessionHas('success');
        
        // Überprüfen via Service, ob das Verzeichnis gelöscht wurde
        $alleVerzeichnisseNachLoeschung = $this->projektverzeichnisService->getAllVerzeichnisse();
        $this->assertFalse($alleVerzeichnisseNachLoeschung->contains('id', $verzeichnis->id));
        
        // Alternativ über die Datenbank prüfen
        $this->assertDatabaseMissing('projektverzeichnis', ['id' => $verzeichnis->id]);
    }
    
}

//./vendor/bin/sail artisan test tests/ecw/dashboard/Feature/ProjektverzeichnisTest.php
//./vendor/bin/sail phpunit packages/ecw/dashboard/tests/Feature/ProjektverzeichnisTest.php
//./vendor/bin/sail artisan vendor:publish --tag=tests