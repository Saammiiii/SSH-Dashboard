@extends('layouts.app')

@section('title', 'Projekt Information')

@section('content')
    <h2 class="mb-4">Projekt Information</h2>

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
                            @if($verzeichnis->projekte->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="text-center align-middle">Bezeichnung</th>
                                                <th class="text-center align-middle">PHP Version</th>
                                                <th class="text-center align-middle">Git Branche</th>
                                                <th class="text-center align-middle">URL</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($verzeichnis->projekte as $projekt)
                                                <tr>
                                                    <td class="text-center align-middle">{{ $projekt->bezeichnung }}</td>
                                                    <td class="text-center align-middle">{{ $projekt->phpversion }}</td>
                                                    <td class="text-center align-middle">{{ $projekt->git_branche ?? '-' }}</td>
                                                    <td class="text-center align-middle">
                                                        <a href="{{ $projekt->url }}" target="_blank">{{ $projekt->url }}</a>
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
        </div>
    @endif
@endsection