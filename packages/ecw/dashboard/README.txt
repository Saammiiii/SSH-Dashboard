Schritt 1:
    Verschieben  den Ordner packages in das root Verzeichniss von Laravel

Schritt 2: 
    ./vendor/bin/sail composer config repositories.dashboard path packages/ecw/dashboard && ./vendor/bin/sail composer require ecw/dashboard:*

Schritt  3:
    ./vendor/bin/sail artisan migrate

Schritt 4:
    ./vendor/bin/sail artisan vendor:publish --tag=seeders

Schritt 5:
    ./vendor/bin/sail artisan db:seed --class="Database\Seeders\ecw\dashboard\DatabaseSeeder"

Schritt 6: Optional Löschen Sie die Files  ./packages/ecw/dashboard/database/seeders/DatabaseSeeder.php
                                    und    ./database/seeders/ecw/dashboard/DatabaseSeeder.php




