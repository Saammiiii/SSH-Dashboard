@extends('layouts.app')

@section('title', 'Neuen MySQL Login erstellen')

@section('content')
    <div class="container">
        <h2 class="mb-4">Neuen MySQL Login erstellen</h2>
        
        <div class="row">
            <div class="col-md-6">
                <form method="POST" action="{{ route('mysql-logins.store') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="mysql_username" class="form-label fw-bold">Benutzername</label>
                        <input type="text" name="mysql_username" id="mysql_username" class="form-control @error('mysql_username') is-invalid @enderror" value="{{ old('mysql_username') }}" required>
                        @error('mysql_username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="mysql_password" class="form-label fw-bold">Passwort</label>
                        <input type="password" name="mysql_password" id="mysql_password" class="form-control @error('mysql_password') is-invalid @enderror" value="{{ old('mysql_password') }}" required>
                        @error('mysql_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary me-2">Speichern</button>
                        <a href="{{ route('mysql-logins.index') }}" class="btn btn-secondary">Abbrechen</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection