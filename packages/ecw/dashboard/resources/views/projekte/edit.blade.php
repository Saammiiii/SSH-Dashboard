@extends('layouts.app')

@section('title', 'Projekt bearbeiten')

@section('content')
    <div class="container">
        <h2 class="mb-4">Projekt bearbeiten: {{ $projekt->bezeichnung }}</h2>
        
        <form method="POST" action="{{ route('projekte.update', $projekt) }}">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="bezeichnung" class="form-label fw-bold">Bezeichnung</label>
                <input type="text" name="bezeichnung" id="bezeichnung" class="form-control @error('bezeichnung') is-invalid @enderror" value="{{ old('bezeichnung', $projekt->bezeichnung) }}" required>
                @error('bezeichnung')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="phpversion" class="form-label fw-bold">PHP Version</label>
                <input type="text" name="phpversion" id="phpversion" class="form-control @error('phpversion') is-invalid @enderror" value="{{ old('phpversion', $projekt->phpversion) }}">
                @error('phpversion')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="git_branche" class="form-label fw-bold">Git Branche</label>
                <input type="text" name="git_branche" id="git_branche" class="form-control @error('git_branche') is-invalid @enderror" value="{{ old('git_branche', $projekt->git_branche) }}">
                @error('git_branche')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="git_repository_path" class="form-label fw-bold">Git Repository Pfad</label>
                <input type="text" name="git_repository_path" id="git_repository_path" class="form-control @error('git_repository_path') is-invalid @enderror" value="{{ old('git_repository_path', $projekt->git_repository_path) }}" required>
                @error('git_repository_path')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="url" class="form-label fw-bold">URL</label>
                <input type="text" name="url" id="url" class="form-control @error('url') is-invalid @enderror" value="{{ old('url', $projekt->url) }}" required>
                @error('url')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="mysql_login_id" class="form-label fw-bold">MySQL Login</label>
                <select name="mysql_login_id" id="mysql_login_id" class="form-select @error('mysql_login_id') is-invalid @enderror">
                    <option value="">-- Kein MySQL Login --</option>
                    @foreach($mysqlLogins as $login)
                    <option value="{{ $login->id }}">
                            {{ $login->mysql_username }} ({{ $login->id }})
                        </option>
                    @endforeach
                </select>
                @error('mysql_login_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="mysql_database" class="form-label fw-bold">MySQL Datenbank</label>
                <input type="text" name="mysql_database" id="mysql_database" class="form-control @error('mysql_database') is-invalid @enderror" value="{{ old('mysql_database', $projekt->mysql_database) }}">
                @error('mysql_database')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mt-4">
                <button type="submit" class="btn btn-primary me-2">Aktualisieren</button>
                <a href="{{ route('projekte.index') }}" class="btn btn-secondary">Abbrechen</a>
            </div>
        </form>
    </div>
@endsection