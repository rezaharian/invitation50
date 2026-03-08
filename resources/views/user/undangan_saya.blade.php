@extends('layouts.user')

@section('content')
    <div class="container py-4">

        {{-- Tombol --}}
        <div class="d-flex justify-content-between mb-4 no-print">
            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
                ← Kembali
            </a>

            <button onclick="window.print()" class="btn btn-dark">
                🖨 Cetak Undangan
            </button>
        </div>


        {{-- AREA CETAK --}}
        <div class="print-area">

            <div class="invitation-card">

                {{-- Header --}}
                <div class="text-center invitation-header">
                    <h2 class="fw-bold mb-1">UNDANGAN RESMI</h2>
                    <p class="text-muted mb-0">Acara Perusahaan</p>
                </div>

                <hr class="divider">

                {{-- Isi --}}
                <div class="invitation-body">

                    <p>Dengan hormat,</p>

                    <p class="text-justify">
                        Kami mengundang
                        <strong>{{ $perusahaan->nama_perusahaan }}</strong>
                        dengan kode perusahaan
                        <strong>{{ $perusahaan->kode_perusahaan }}</strong>
                        untuk menghadiri acara resmi yang diselenggarakan oleh perusahaan kami.
                    </p>

                    <p>
                        Kehadiran Bapak/Ibu sangat kami harapkan guna mempererat hubungan kerja sama
                        serta memperkuat komunikasi antar perusahaan.
                    </p>

                    {{-- Status --}}
                    <div class="status-box mt-4">
                        <span class="label">Status Kehadiran</span>

                        @if ($perusahaan->hadir == 1)
                            <span class="badge bg-success">Hadir</span>
                        @else
                            <span class="badge bg-secondary">Belum Konfirmasi</span>
                        @endif
                    </div>

                </div>

                <hr class="divider">

                {{-- QR --}}
                <div class="text-center qr-section">

                    <p class="fw-semibold mb-2">
                        QR Code Registrasi
                    </p>

                    <div id="qrcode"></div>

                    <p class="small text-muted mt-2">
                        Tunjukkan QR Code ini saat registrasi kedatangan.
                    </p>

                </div>

                <hr class="divider">

                {{-- Penutup --}}
                <div class="invitation-footer">

                    <p>
                        Demikian undangan ini kami sampaikan.
                        Atas perhatian dan kehadiran Bapak/Ibu kami ucapkan terima kasih.
                    </p>

                    <div class="text-end mt-5">
                        <p class="mb-5">Hormat kami,</p>
                        <strong>Panitia Penyelenggara</strong>
                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- QR CODE --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <script>
        const qrUrl = "{{ url('/admin/scan/' . $perusahaan->token) }}";

        new QRCode(document.getElementById("qrcode"), {
            text: qrUrl,
            width: 160,
            height: 160,
            correctLevel: QRCode.CorrectLevel.H
        });
    </script>


    <style>
        /* =====================
    DESIGN
    ===================== */

        .invitation-card {
            background: #fff;
            max-width: 720px;
            margin: auto;
            padding: 45px;
            border-radius: 10px;
            border: 1px solid #eaeaea;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.05);
            line-height: 1.7;
        }

        .invitation-header h2 {
            letter-spacing: 1px;
        }

        .divider {
            margin: 30px 0;
        }

        .text-justify {
            text-align: justify;
        }

        .status-box {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .status-box .label {
            font-weight: 500;
        }

        .qr-section #qrcode {
            display: flex;
            justify-content: center;
        }


        /* =====================
    PRINT MODE
    ===================== */

        @media print {

            body * {
                visibility: hidden;
            }

            .print-area,
            .print-area * {
                visibility: visible;
            }

            .print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }

            .no-print {
                display: none !important;
            }

            .invitation-card {
                border: none;
                box-shadow: none;
                margin: 0;
                padding: 20px;
            }

        }


        /* =====================
    RESPONSIVE
    ===================== */

        @media (max-width:768px) {

            .invitation-card {
                padding: 30px 25px;
            }

        }
    </style>
@endsection
