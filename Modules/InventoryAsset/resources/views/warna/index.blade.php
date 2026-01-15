@extends('laiouts.app')

@section('content')
    <h2>Data Warna</h2>

    <from metod="GET" action="{{ route('warna')}}">
        <input
            type="text"
            name="cari"
            value="{{ $warna }}"
            placeholder="Cari nama / deskripsi..."
            >
            <button type="submit">cari<</button>
            @if($warna)
                <a href="{{ route('warna') }}">riset</a>
            @endif
    </form>

    <br>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kall as $v)
                <tr>
                    <td>{{ $loop->interation + ($kall->currentpage() -1) * $kall->perpage() }}</td>
                    <td>{{ $v->nama }}</td>
                    <td>{{ $v->deskripsi }}</td>
                    <td>{{ $v->createda_at?->format('d m Y')}}</td>
                </tr>
            @empty
                <tr>
                    <td> colspan="4" align="center">Data tidak ditemukan</td>
                <tr>
            @endforelse
        </tbody>
    </table>

    <br>

    {{ $kall->withQueryString()->links() }}
@endsection
