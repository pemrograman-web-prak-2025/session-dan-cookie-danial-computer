<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - FinTrack</title>
    <link rel="stylesheet" href="{{ asset('css/fintrack.css') }}">
</head>
<body>

@include('layouts.app') {{-- Navbar & Footer dari layouts/app.blade.php --}}

<div class="page-container">

    <h1>Halo, Admin {{ auth()->user()->username }}</h1>

    {{-- User Management --}}
    <div class="box">
        <h2>Manajemen User</h2>
        <table>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                    <tr>
                        <td>{{ $u->username }}</td>
                        <td>{{ $u->email }}</td>
                        <td>{{ $u->role }}</td>
                        <td>{{ $u->is_blocked ? 'Terblokir' : 'Aktif' }}</td>
                        <td>
                            <form action="{{ route('admin.user.block') }}" method="POST" style="display:inline;">
                                @csrf
                                <input type="hidden" name="user_id" value="{{ $u->id }}">
                                <button type="submit">{{ $u->is_blocked ? 'Buka Blokir' : 'Blokir' }}</button>
                            </form>
                            <form action="{{ route('admin.user.delete') }}" method="POST" style="display:inline;">
                                @csrf
                                <input type="hidden" name="user_id" value="{{ $u->id }}">
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Feedback --}}
    <div class="box">
        <h2>Feedback User</h2>
        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Pesan</th>
                    <th>Tanggal</th>
                    <th>Balas</th>
                </tr>
            </thead>
            <tbody>
                @foreach($feedbacks as $f)
                    <tr>
                        <td>{{ $f->user->username }}</td>
                        <td>{{ $f->message }}</td>
                        <td>{{ $f->created_at->format('d/m/Y') }}</td>
                        <td>
                            <form action="{{ route('admin.feedback.reply') }}" method="POST">
                                @csrf
                                <input type="hidden" name="feedback_id" value="{{ $f->id }}">
                                <input type="text" name="reply" placeholder="Balas admin" required>
                                <button type="submit">Kirim</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

<script src="{{ asset('js/fintrack.js') }}"></script>
</body>
</html>
