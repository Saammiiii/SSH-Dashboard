@extends('layouts.app')

@section('title', 'Neues Projektverzeichnis hinzufügen')

@section('content')
    <div class="container">
        <h2 class="mb-4">Neues Projektverzeichnis hinzufügen</h2>
        
        <div class="row">
            <div class="col-md-6">
                <form method="POST" action="{{ route('projektverzeichnis.store') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="kundenserver" class="form-label fw-bold">Kundenserver</label>
                        <input type="text" name="kundenserver" id="kundenserver" class="form-control @error('kundenserver') is-invalid @enderror" value="{{ old('kundenserver') }}" required>
                        @error('kundenserver')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="ip_or_url" class="form-label fw-bold">IP oder URL</label>
                        <input type="text" name="ip_or_url" id="ip_or_url" class="form-control @error('ip_or_url') is-invalid @enderror" value="{{ old('ip_or_url') }}" required>
                        @error('ip_or_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="ssh_username" class="form-label fw-bold">SSH Benutzername</label>
                        <input type="text" name="ssh_username" id="ssh_username" class="form-control @error('ssh_username') is-invalid @enderror" value="{{ old('ssh_username') }}" required>
                        @error('ssh_username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="ssh_password" class="form-label fw-bold">SSH Passwort</label>
                        <input type="password" name="ssh_password" id="ssh_password" class="form-control @error('ssh_password') is-invalid @enderror">
                        @error('ssh_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary me-2">Speichern</button>
                        <a href="{{ route('projekte.index') }}" class="btn btn-secondary">Abbrechen</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection