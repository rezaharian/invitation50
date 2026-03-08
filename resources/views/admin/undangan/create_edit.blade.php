@extends('layouts.admin')

@section('content')

    <div class="container-fluid" style="max-width:900px">

        <h4 class="fw-semibold mb-4">
            {{ $perusahaan ? 'Edit Perusahaan' : 'Tambah Perusahaan' }}
        </h4>


        <form action="{{ $perusahaan ? route('admin.undangan.update', $perusahaan->id) : route('admin.undangan.store') }}"
            method="POST">
            @csrf
            @if ($perusahaan)
                @method('PUT')
            @endif


            <div class="card border-0 shadow-sm mb-4">

                <div class="card-body">

                    <div class="row g-3">

                        <div class="col-md-4">
                            @if ($perusahaan && $perusahaan->token)
                                <div class="card-body text-center">



                                    <div id="qrcode" class="d-flex justify-content-center mb-3"></div>


                                    <div class="mt-2">

                                        <span class="badge bg-dark px-3 py-2">
                                            {{ $perusahaan->token }}
                                        </span>

                                    </div>


                                </div>
                            @endif
                        </div>
                        <div class="col-md-8">

                            <label class="form-label text-muted small">
                                Kode Perusahaan
                            </label>

                            <input type="text" class="form-control" name="kode_perusahaan"
                                value="{{ $perusahaan->kode_perusahaan ?? '' }}" placeholder="Contoh: A01" required>



                            <label class="form-label text-muted small">
                                Nama Perusahaan
                            </label>

                            <input type="text" class="form-control" name="nama_perusahaan"
                                value="{{ $perusahaan->nama_perusahaan ?? '' }}" placeholder="Nama perusahaan" required>

                        </div>

                    </div>

                </div>

            </div>



            {{-- PERWAKILAN --}}

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white d-flex justify-content-between align-items-center">

                    <div class="fw-semibold">
                        Perwakilan
                    </div>

                    <button type="button" class="btn btn-sm btn-primary" id="add-row">

                        <i class="bi bi-plus-lg"></i>
                        Tambah

                    </button>

                </div>



                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table align-middle mb-0" id="perwakilan-table">

                            <thead class="table-light">

                                <tr>

                                    <th>Nama</th>

                                    <th>Bagian / Jabatan</th>

                                    <th width="80"></th>

                                </tr>

                            </thead>

                            <tbody>

                                @if ($perusahaan)
                                    @foreach ($perusahaan->perwakilans as $index => $p)
                                        <tr>

                                            <td>

                                                <input type="text" name="perwakilan[{{ $index }}][nama]"
                                                    class="form-control" value="{{ $p->nama }}" placeholder="Nama"
                                                    required>

                                            </td>

                                            <td>

                                                <input type="text" name="perwakilan[{{ $index }}][bagian]"
                                                    class="form-control" value="{{ $p->bagian }}"
                                                    placeholder="Bagian / Jabatan">

                                            </td>

                                            <td class="text-center">

                                                <button type="button" class="btn btn-outline-danger btn-sm remove-row">

                                                    <i class="bi bi-trash"></i>

                                                </button>

                                            </td>

                                        </tr>
                                    @endforeach
                                @endif

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>



            <div class="mt-4 d-flex gap-2">

                <button type="submit" class="btn btn-success px-4">

                    <i class="bi bi-check-circle"></i>
                    Simpan

                </button>

                <a href="{{ route('admin.undangan.index') }}" class="btn btn-outline-secondary">

                    Batal

                </a>

            </div>


        </form>

    </div>



    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/qrcodejs/qrcode.min.js"></script>

    <script>
        @if ($perusahaan && $perusahaan->token)

            let url = "{{ url('/admin/scan/' . $perusahaan->token) }}";

            new QRCode(document.getElementById("qrcode"), {
                text: url,
                width: 100,
                height: 100,
                colorDark: "#000",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.H
            });
        @endif
    </script>

    <script>
        let index = {{ $perusahaan ? $perusahaan->perwakilans->count() : 0 }};



        function addRow() {

            $('#perwakilan-table tbody').append(`

<tr>

<td>
<input
type="text"
name="perwakilan[${index}][nama]"
class="form-control"
placeholder="Nama"
required>
</td>

<td>
<input
type="text"
name="perwakilan[${index}][bagian]"
class="form-control"
placeholder="Bagian / Jabatan">
</td>

<td class="text-center">
<button
type="button"
class="btn btn-outline-danger btn-sm remove-row">
<i class="bi bi-trash"></i>
</button>
</td>

</tr>

`);

            index++;

        }



        $('#add-row').click(function() {

            addRow();

        });



        $(document).on('click', '.remove-row', function() {

            $(this).closest('tr').remove();

        });
    </script>

@endsection
