@extends('layouts.user')

@section('content')
    <div class="container py-3" style="max-width:900px">

        <div class="row">
            <div class="col-md-10">
                <div class="d-flex justify-content-end mb-3">
                    <a href="{{ route('user.undangan.undnagan_saya', $perusahaan->token) }}">
                        <button type="button" class="btn btn-primary" id="undnagan-saya-btn">
                            Undangan Saya
                        </button>
                    </a>
                </div>
            </div>
            <div class="col-md-2">

                <div class="d-flex justify-content-end mb-3">
                    <button type="button" class="btn btn-warning" id="edit-btn">
                        Edit
                    </button>
                </div>
            </div>
        </div>

        <form action="{{ route('user.undangan.update') }}" method="POST" id="undangan-form">
            @csrf
            @method('PUT')

            {{-- CARD PERUSAHAAN --}}
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">

                    <div class="row g-3">
                        <div class="col-12 col-md-5">
                            <div class="text-muted small">Perusahaan</div>
                            <div class="fw-semibold fs-5">
                                {{ $perusahaan->nama_perusahaan }} - {{ $perusahaan->kode_perusahaan }}
                            </div>
                        </div>

                        <div class="col-12 col-md-5">
                            <div class="text-muted small">Token</div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-dark px-3 py-2" id="token-text">
                                    {{ $perusahaan->token }}
                                </span>

                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="copyToken(this)"
                                    title="Copy Token">
                                    <i class="bi bi-clipboard"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <label class="form-label fw-semibold mb-2">Pilih Status Kehadiran</label>
                    <div class="d-flex flex-column flex-md-row gap-3" id="hadir-options">
                        <div class="form-check">
                            <input class="form-check-input hadir-input" type="radio" name="hadir" value="1"
                                {{ $perusahaan->hadir == 1 ? 'checked' : '' }} disabled>
                            <label class="form-check-label">Hadir</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input hadir-input" type="radio" name="hadir" value="0"
                                {{ $perusahaan->hadir == 0 ? 'checked' : '' }} disabled>
                            <label class="form-check-label">Tidak Hadir</label>
                        </div>
                    </div>

                </div>
            </div>

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            {{-- CARD PERWAKILAN --}}
            <div class="card shadow-sm border-0" id="perwakilan-card" style="display:none;">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <div class="fw-semibold">Daftar Perwakilan</div>
                    <button type="button" class="btn btn-sm btn-primary" id="add-row" style="display:none;">+
                        Tambah</button>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" id="perwakilan-table">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama</th>
                                    <th>Bagian</th>
                                    <th width="80"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($perusahaan->perwakilans as $index => $p)
                                    <tr>
                                        <td>
                                            <input type="text" name="perwakilan[{{ $index }}][nama]"
                                                class="form-control perwakilan-input" value="{{ $p->nama }}"
                                                placeholder="Nama Perwakilan" required disabled>
                                        </td>
                                        <td>
                                            <input type="text" name="perwakilan[{{ $index }}][bagian]"
                                                class="form-control perwakilan-input" value="{{ $p->bagian }}"
                                                placeholder="Bagian / Jabatan" disabled>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-outline-danger btn-sm remove-row"
                                                style="display:none;">Hapus</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-4 d-grid d-md-flex justify-content-md-end">
                <button class="btn btn-primary px-4" id="save-btn" style="display:none;">Simpan Perubahan</button>
            </div>

        </form>

    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        let index = {{ $perusahaan->perwakilans->count() }};
        let maxPerwakilan = 5;

        function addRow() {
            let total = $('#perwakilan-table tbody tr').length;
            if (total >= maxPerwakilan) {
                alert('Maksimal 5 perwakilan');
                return;
            }

            $('#perwakilan-table tbody').append(`
<tr>
<td>
<input type="text" name="perwakilan[${index}][nama]" class="form-control perwakilan-input" placeholder="Nama Perwakilan" required>
</td>
<td>
<input type="text" name="perwakilan[${index}][bagian]" class="form-control perwakilan-input" placeholder="Bagian / Jabatan">
</td>
<td class="text-center">
<button type="button" class="btn btn-outline-danger btn-sm remove-row">Hapus</button>
</td>
</tr>
`);
            index++;
        }

        function updateStatus() {
            let hadir = $('input[name="hadir"]:checked').val();
            let total = $('#perwakilan-table tbody tr').length;

            if (hadir == 0) {
                $('#perwakilan-card').hide();
                $('#perwakilan-table tbody').html('');
                $('#add-row').prop('disabled', true);
            } else {
                $('#perwakilan-card').show();
                $('#add-row').prop('disabled', false);
                if (total == 0) addRow();
            }
        }

        $('#add-row').click(function() {
            addRow();
        });

        $(document).on('click', '.remove-row', function() {
            let total = $('#perwakilan-table tbody tr').length;
            let hadir = $('input[name="hadir"]:checked').val();

            if (hadir == 1 && total <= 1) {
                alert('Minimal 1 perwakilan');
                return;
            }
            $(this).closest('tr').remove();
        });

        // COPY TOKEN
        function copyToken(btn) {
            let token = document.getElementById("token-text").innerText;
            navigator.clipboard.writeText(token).then(function() {
                btn.innerHTML = '<i class="bi bi-check"></i>';
                setTimeout(function() {
                    btn.innerHTML = '<i class="bi bi-clipboard"></i>';
                }, 1500);
            });
        }

        // MODE EDIT
        $('#edit-btn').click(function() {
            let isEditing = $(this).data('editing') || false;

            if (!isEditing) {
                $(this).text('Mode Edit');
                $(this).data('editing', true);

                // Enable semua input dan tombol
                $('.hadir-input, .perwakilan-input').prop('disabled', false);
                $('#add-row, .remove-row, #save-btn').show();

                // Tampilkan card perwakilan jika hadir = 1
                let hadir = $('input[name="hadir"]:checked').val();
                if (hadir == 1) {
                    $('#perwakilan-card').show();
                }
            }
        });

        $(document).ready(function() {
            // Sembunyikan card perwakilan jika default hadir = 0
            let hadir = $('input[name="hadir"]:checked').val();
            if (hadir == 1 && $('#perwakilan-table tbody tr').length > 0) {
                $('#perwakilan-card').show();
            } else {
                $('#perwakilan-card').hide();
            }
        });
    </script>
@endsection
