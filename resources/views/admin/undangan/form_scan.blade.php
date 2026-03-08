@extends('layouts.admin')

@section('content')
    <div class="container" style="max-width:900px">

        {{-- CARD PERUSAHAAN --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">

                <h4 class="fw-semibold mb-3">
                    <i class="bi bi-qr-code-scan"></i>
                    Scan Kehadiran
                </h4>

                <div class="row">

                    <div class="col-md-8">
                        {{-- <div class="text-muted small">Perusahaan</div> --}}
                        <div class="fw-semibold fs-5">
                            {{ $perusahaan->nama_perusahaan }}
                        </div>
                    </div>

                    <div class="col-md-4 text-md-end">
                        <div class="text-muted small">Token</div>
                        <span class="badge bg-dark px-3 py-2">
                            {{ $perusahaan->token }}
                        </span>
                    </div>

                </div>

            </div>
        </div>

        @if (session('success'))
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    alert("{{ session('success') }}");
                });
            </script>
        @endif

        {{-- CARD PERWAKILAN --}}
        <div class="card shadow-sm border-0">

            <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">

                <div class="fw-semibold">
                    Daftar Perwakilan
                </div>

                <div class="d-flex gap-2">

                    <button class="btn btn-sm btn-success" onclick="checkInAll()">
                        <i class="bi bi-check2-all"></i>
                        Check In Semua
                    </button>

                    <button class="btn btn-sm btn-outline-danger" onclick="unCheckAll()">
                        <i class="bi bi-x-circle"></i>
                        Uncheck Semua
                    </button>

                </div>

            </div>



            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th width="60">No</th>
                                <th>Nama</th>
                                <th>Bagian</th>
                                <th width="10">Status</th>
                                <th width="180">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($perwakilans as $index => $p)
                                <tr>

                                    <td>{{ $index + 1 }}</td>

                                    <td class="fw-semibold">
                                        {{ $p->nama }}
                                    </td>

                                    <td>
                                        {{ $p->bagian }}
                                    </td>

                                    <td>

                                        @if ($p->hadir)
                                            <span class="badge bg-success">
                                                Hadir
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                Belum Hadir
                                            </span>
                                        @endif

                                    </td>

                                    <td>

                                        @if (!$p->hadir)
                                            <form action="{{ route('admin.checkIn.form', $perusahaan->token) }}"
                                                method="POST" class="checkin-form d-inline">

                                                @csrf

                                                <input type="hidden" name="perwakilan_id" value="{{ $p->id }}">

                                                <button class="btn btn-sm btn-info">

                                                    <i class="bi bi-check-circle"></i>

                                                    Check In Sekarang

                                                </button>

                                            </form>
                                        @else
                                            <span class="text-success fw-semibold">

                                                <i class="bi bi-check-circle-fill"></i>
                                                Sudah Check-in

                                            </span>
                                        @endif

                                    </td>

                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>


    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    {{-- JAVASCRIPT --}}
    <script>
        function checkInAll() {

            let forms = document.querySelectorAll('.checkin-form');

            if (forms.length === 0) {
                alert('Semua perwakilan sudah check-in');
                return;
            }

            if (!confirm('Check-in semua perwakilan?')) return;

            forms.forEach((form, index) => {

                setTimeout(() => {
                    form.submit();
                }, index * 200);

            });

        }



        function unCheckAll() {

            if (!confirm('Reset semua kehadiran?')) return;

            fetch(window.location.href + '/reset', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(() => {
                    location.reload();
                });

        }
    </script>
@endsection
