@extends('layouts.admin')

@section('content')
    <h1 class="h3 mb-4">Dashboard Admin</h1>

    <table class="table table-striped table-bordered datatable">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Perusahaan</th>
                <th>Token</th>
                <th>Jumlah Perwakilan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($perusahaans as $index => $perusahaan)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $perusahaan->nama_perusahaan }}</td>
                    <td>{{ $perusahaan->token }}</td>
                    <td>
                        <span class="badge bg-info">
                            {{ $perusahaan->perwakilans->count() }} orang
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.perusahaan.edit', $perusahaan->id) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="{{ route('admin.perwakilan.index') }}?perusahaan_id={{ $perusahaan->id }}"
                            class="btn btn-sm btn-primary">
                            <i class="bi bi-people"></i> Lihat Perwakilan
                        </a>
                        <a href="{{ route('scan.form', ['token' => $perusahaan->token]) }}" class="btn btn-sm btn-success">
                            <i class="bi bi-qr-code-scan"></i> Scan QR
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
