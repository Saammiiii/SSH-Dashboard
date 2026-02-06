@extends('layouts.app')

@section('title', 'MySQL Logins verwalten')

@section('content')
    <h2 class="mb-4">MySQL Logins verwalten</h2>
    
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
    
    <div class="d-flex gap-3 mb-4">
        <a href="{{ route('mysql-logins.create') }}" class="btn btn-primary">Neuen MySQL Login hinzufügen</a>
        <a href="{{ route('projekte.index') }}" class="btn btn-secondary">Zurück zur Projektübersicht</a>
    </div>
    
    @if($mysqlLogins->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Benutzername</th>
                        <th>Passwort</th>
                        <th>Aktionen</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mysqlLogins as $login)
                        <tr>
                            <td>{{ $login->id }}</td>
                            <td>{{ $login->mysql_username }}</td>
                            <td>{{ str_repeat('•', strlen($login->mysql_password)) }}</td>
                            <td>
                                <a href="{{ route('mysql-logins.edit', $login->id) }}" class="btn btn-sm btn-primary me-2">Bearbeiten</a>
                                <form method="POST" action="{{ route('mysql-logins.destroy', $login->id) }}" class="d-inline" onsubmit="return confirm('Sind Sie sicher, dass Sie diesen MySQL-Login löschen möchten?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Löschen</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-info">
            Keine MySQL Logins gefunden. <a href="{{ route('mysql-logins.create') }}" class="alert-link">Erstellen Sie einen neuen MySQL Login</a>.
        </div>
    @endif
@endsection