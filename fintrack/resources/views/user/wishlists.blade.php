@extends('layouts.app')

@section('content')
<div class="page-container">
    <h2>Wishlist</h2>

    <!-- Form input wishlist -->
    <form action="{{ route('wishlist.add') }}" method="POST">
        @csrf
        <input type="text" name="item_name" placeholder="Nama Item" required>
        <input type="number" name="estimated_cost" placeholder="Estimasi Biaya" required>
        <button type="submit">Tambah</button>
    </form>

    <!-- Tabel wishlist -->
    <table>
        <tr>
            <th>Item</th>
            <th>Estimasi</th>
            <th>Tercapai</th>
            <th>Aksi</th>
        </tr>
        @foreach($wishlists as $w)
        <tr>
            <td>{{ $w->item_name }}</td>
            <td>{{ number_format($w->estimated_cost) }}</td>
            <td>
                <form action="{{ route('wishlist.update', $w->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="checkbox" name="achieved" value="1" onchange="this.form.submit()" {{ $w->achieved ? 'checked' : '' }}>
                </form>
            </td>
            <td>
                <form action="{{ route('wishlist.delete', $w->id) }}" method="POST">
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
