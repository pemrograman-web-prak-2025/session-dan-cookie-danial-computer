@extends('layouts.app')

@section('content')
<div class="page-container">
    <h2>Feedback</h2>

    <!-- Form input feedback -->
    <form action="{{ route('feedback.add') }}" method="POST">
        @csrf
        <textarea name="message" placeholder="Tulis feedback..." required></textarea>
        <button type="submit">Kirim</button>
    </form>

    <!-- Tabel feedback -->
    <table>
        <tr>
            <th>Pesan</th>
            <th>Balasan</th>
            <th>Aksi</th>
        </tr>
        @foreach($feedbacks as $f)
        <tr>
            <td>{{ $f->message }}</td>
            <td>{{ $f->reply ?? '-' }}</td>
            <td>
                <form action="{{ route('feedback.delete', $f->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button>Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
