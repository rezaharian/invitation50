@extends('layouts.admin')

@section('content')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-semibold mb-0">Daftar Perusahaan & Perwakilan</h4>
            <a href="{{ route('admin.undangan.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Undangan
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0 table-hover datatable">
                        <thead class="table-light">
                            <tr>
                                <th width="60">No</th>
                                <th>Nama Perusahaan</th>
                                <th width="180">Perwakilan</th>
                                <th width="220">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($perusahaans as $index => $p)
                                <tr>
                                    <td class="text-muted">{{ $index + 1 }}</td>
                                    <td class="fw-semibold">{{ $p->nama_perusahaan }}</td>
                                    <td>
                                        <span class="badge bg-primary-subtle text-primary px-3 py-2">
                                            {{ $p->perwakilans->count() }} orang
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('admin.undangan.edit', $p->id) }}"
                                                class="btn btn-sm btn-outline-warning">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <form action="{{ route('admin.undangan.destroy', $p->id) }}" method="POST"
                                                onsubmit="return confirm('Hapus perusahaan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                            <a href="{{ route('admin.scan.form', $p->token) }}"
                                                class="btn btn-sm btn-outline-warning">
                                                <i class="bi bi-qr-code"></i> Scan
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- DataTables CSS & JS -->

    <script>
        $(document).ready(function() {
            $('.datatable').DataTable({
                "pageLength": 10,
                "order": [
                    [0, "asc"]
                ], // default sort by No
                "columnDefs": [{
                        "orderable": false,
                        "targets": 3
                    } // disable sorting on Aksi
                ]
            });
        });
    </script>
@endsection
