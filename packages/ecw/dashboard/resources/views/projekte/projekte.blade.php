@extends('layouts.app')

@section('title', 'Projekt Konfiguration')

@section('content')
    <h2 class="mb-4">Projekt Konfiguration</h2>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" id="success-alert" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" id="error-alert" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="mb-4 ">
        <div class="btn-group gap-3" role="group">
            <form action="{{ route('projektverzeichnis.create') }}" method="GET" class="d-inline">
                <button type="submit" class="btn btn-primary">Neues Projektverzeichnis hinzufügen</button>
            </form>
            <form action="{{ route('server-info.get-all') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-info">Alle Server-Informationen aktualisieren</button>
            </form>
        </div>
    </div>

    @if($verzeichnisse->count() > 0)
        <div class="accordion" id="accordionProjekte">
            @foreach($verzeichnisse as $verzeichnis)
                <div class="accordion-item">
                    <h2 class="accordion-header" id="heading{{ $verzeichnis->id }}">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $verzeichnis->id }}" aria-expanded="false" aria-controls="collapse{{ $verzeichnis->id }}">
                            {{ $verzeichnis->kundenserver }} 
                        </button>
                    </h2>
                    <div id="collapse{{ $verzeichnis->id }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $verzeichnis->id }}">
                        <div class="accordion-body">
                            <div class="d-flex justify-content-between mb-3 ">
                                <div class="btn-group gap-3">
                                    <form action="{{ route('projektverzeichnis.edit', $verzeichnis->id) }}" method="GET" class="d-inline">
                                        <button type="submit" class="btn btn-sm btn-secondary">Verzeichnis bearbeiten</button>
                                    </form>
                                    <form method="POST" action="{{ route('projektverzeichnis.destroy', $verzeichnis->id) }}" class="d-inline" onsubmit="return confirm('Sind Sie sicher, dass Sie dieses Verzeichnis löschen möchten?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Verzeichnis löschen</button>
                                    </form>
                                </div>
                                <form action="{{ route('projekte.create') }}" method="GET" class="d-inline">
                                    <input type="hidden" name="verzeichnis_id" value="{{ $verzeichnis->id }}">
                                    <button type="submit" class="btn btn-sm btn-success">Neues Projekt hinzufügen</button>
                                </form>
                            </div>

                            @if($verzeichnis->projekte->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="text-center align-middle">Bezeichnung</th>
                                                <th class="text-center align-middle">PHP Version</th>
                                                <th class="text-center align-middle">Git Branche</th>
                                                <th class="text-center align-middle">Repository Pfad</th>
                                                <th class="text-center align-middle">URL</th>
                                                <th class="text-center align-middle">MySQL Datenbank</th>
                                                <th class="text-center align-middle">Aktionen</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($verzeichnis->projekte as $projekt)
                                                <tr id="projekt-row-{{ $projekt->id }}" class="{{ session('updated_projekt_id') == $projekt->id ? 'table-warning' : '' }}">
                                                    <td class="text-center align-middle">{{ $projekt->bezeichnung }}</td>
                                                    <td class="text-center align-middle">{{ $projekt->phpversion }}</td>
                                                    <td class="text-center align-middle">{{ $projekt->git_branche ?? '' }}</td>
                                                    <td class="text-center align-middle">{{ $projekt->git_repository_path }}</td>
                                                    <td class="text-center align-middle">
                                                        <form action="{{ $projekt->url }}" method="GET" target="_blank" class="d-inline">
                                                            <button type="submit" class="btn btn-link text-decoration-none p-0">{{ $projekt->url }}</button>
                                                        </form>
                                                    </td>
                                                    <td class="text-center align-middle">{{ $projekt->mysql_database }}</td>
                                                    <td class="text-center align-middle">
                                                        <div class="d-flex justify-content-center align-items-center">
                                                            <div class="btn-group btn-group-sm justify-content-center align-items-center gap-3">
                                                                <form action="{{ route('projekte.edit', $projekt->id) }}" method="GET" class="d-inline">
                                                                    <button type="submit" class="btn btn-primary">Bearbeiten</button>
                                                                </form>
                                                                <form method="POST" action="{{ route('projekte.destroy', $projekt->id) }}" class="d-inline" onsubmit="return confirm('Sind Sie sicher, dass Sie dieses Projekt löschen möchten?');">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-danger">Löschen</button>
                                                                </form>
                                                                <form method="POST" action="{{ route('server-info.get') }}" class="d-inline">
                                                                    @csrf
                                                                    <input type="hidden" name="projekt_id" value="{{ $projekt->id }}">
                                                                    <button type="submit" class="btn btn-info">
                                                                        Server-Info aktualisieren
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info">
                                    Keine Projekte für dieses Verzeichnis vorhanden. 
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">
            Keine Projektverzeichnisse gefunden. 
            <form action="{{ route('projektverzeichnis.create') }}" method="GET" class="d-inline">
                <button type="submit" class="btn btn-link p-0 alert-link">Erstellen Sie ein neues Projektverzeichnis</button>
            </form>
        </div>
    @endif
@endsection
