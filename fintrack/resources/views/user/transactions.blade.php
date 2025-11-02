@extends('layouts.app')

@section('content')
<div class="page-container">
    <h2>Transaksi</h2>

    <!-- Form input transaksi -->
    <form action="{{ route('transaction.add') }}" method="POST">
        @csrf
        <input type="date" name="date" required>
        <select name="type">
            <option value="income">Income</option>
            <option value="expense">Expense</option>
        </select>
        <input type="number" name="amount" placeholder="Jumlah" required>
        <input type="text" name="description" placeholder="Keterangan" required>
        <input type="text" name="category" placeholder="Kategori">
        <button type="submit">Tambah</button>
    </form>

    <!-- Tabel transaksi -->
    <table>
        <tr>
            <th>Tanggal</th>
            <th>Type</th>
            <th>Jumlah</th>
            <th>Keterangan</th>
            <th>Kategori</th>
            <th>Aksi</th>
        </tr>
        @foreach($transactions as $t)
        <tr>
            <td>{{ $t->date }}</td>
            <td>{{ $t->type }}</td>
            <td>{{ number_format($t->amount) }}</td>
            <td>{{ $t->description }}</td>
            <td>{{ $t->category }}</td>
            <td>
                <form action="{{ route('transaction.delete', $t->id) }}" method="POST">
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
