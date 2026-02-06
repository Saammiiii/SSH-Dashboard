@extends('layouts.app')

@section('title', 'Datenbank-Backups')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
            <h2>Datenbank-Backups</h2>
            <a href="{{ route('projekte.index') }}" class="btn btn-secondary">
                Zurück zur Projektübersicht
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if($verzeichnisse->count() > 0)
            <div class="accordion" id="accordionVerzeichnisse">
                @foreach($verzeichnisse as $verzeichnis)
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading{{ $verzeichnis->id }}">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $verzeichnis->id }}" aria-expanded="false" aria-controls="collapse{{ $verzeichnis->id }}">
                                {{ $verzeichnis->kundenserver }} 
                            </button>
                        </h2>
                        <div id="collapse{{ $verzeichnis->id }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $verzeichnis->id }}">
                            <div class="accordion-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="text-center align-middle">Projekt</th>
                                                <th class="text-center align-middle">Datenbank</th>
                                                <th class="text-center align-middle">MySQL-Login</th>
                                                <th class="text-center align-middle">Aktionen</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($verzeichnis->projekte as $projekt)
                                                <tr id="projekt-row-{{ $projekt->id }}">
                                                    <td class="text-center align-middle">{{ $projekt->bezeichnung }}</td>
                                                    <td class="text-center align-middle">{{ $projekt->mysql_database ?? 'Nicht konfiguriert' }}</td>
                                                    <td class="text-center align-middle">{{ $projekt->mysqlLogin ? $projekt->mysqlLogin->mysql_username : 'Nicht konfiguriert' }}</td>
                                                    <td class="text-center align-middle">
                                                        <div class="d-flex flex-column align-items-center">
                                                            @if($projekt->hasMysqlData())
                                                                <div class="d-flex justify-content-center align-items-center gap-2 w-100">
                                                                    <!-- Backup erstellen -->
                                                                    <form method="POST" action="{{ route('db-backups.create') }}" class="d-inline">
                                                                        @csrf
                                                                        <input type="hidden" name="projekt_id" value="{{ $projekt->id }}">
                                                                        <button type="submit" class="btn btn-primary btn-sm">
                                                                            Backup erstellen
                                                                        </button>
                                                                    </form>
                                                                </div>

                                                                @if(count($projekt->backups) > 0)
                                                                    <div class="d-flex flex-column gap-2 mt-2">
                                                                        <!-- Wiederherstellen -->
                                                                        <form method="POST" action="{{ route('db-backups.restore') }}" class="d-inline"
                                                                            onsubmit="return confirm('Sind Sie sicher, dass Sie dieses Backup wiederherstellen möchten?');">
                                                                            @csrf
                                                                            <input type="hidden" name="projekt_id" value="{{ $projekt->id }}">
                                                                            <div class="input-group input-group-sm">
                                                                                <select name="backup_file" class="form-select form-select-sm">
                                                                                    <option value="">-- Backup auswählen --</option>
                                                                                    @foreach($projekt->backups as $backup)
                                                                                        <option value="{{ $backup['filename'] }}">
                                                                                            {{ $backup['filename'] }}
                                                                                        </option>
                                                                                    @endforeach
                                                                                </select>
                                                                                <button type="submit" class="btn btn-secondary btn-sm">
                                                                                    Wiederherstellen
                                                                                </button>
                                                                            </div>
                                                                        </form>

                                                                        <!-- Löschen -->
                                                                        <form method="POST" action="{{ route('db-backups.delete') }}" class="d-inline"
                                                                            onsubmit="return confirm('Sind Sie sicher, dass Sie dieses Backup löschen möchten?');">
                                                                            @csrf
                                                                            <input type="hidden" name="projekt_id" value="{{ $projekt->id }}">
                                                                            <div class="input-group input-group-sm">
                                                                                <select name="backup_file" class="form-select form-select-sm">
                                                                                    <option value="">-- Backup auswählen --</option>
                                                                                    @foreach($projekt->backups as $backup)
                                                                                        <option value="{{ $backup['filename'] }}">
                                                                                            {{ $backup['filename'] }}
                                                                                        </option>
                                                                                    @endforeach
                                                                                </select>
                                                                                <button type="submit" class="btn btn-danger btn-sm">
                                                                                    Löschen
                                                                                </button>
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                @endif
                                                            @else
                                                                <span class="text-muted">Keine MySQL-Konfiguration</span>
                                                            @endif
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-info">
                Keine Projekte gefunden.
            </div>
        @endif
    </div>
@endsection