@extends('layouts.admin')

@section('content')
    <div class="container py-5 d-flex justify-content-center">
        <div class="w-100" style="max-width:500px;">

            <!-- Header -->
            <div class="text-center mb-4">
                <h4 class="fw-bold mb-1">Scan QR Undangan</h4>
                <p class="text-muted small mb-0">
                    Arahkan kamera perangkat Anda ke QR Code undangan
                </p>
            </div>

            <!-- Card Scan -->
            <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                <div class="card-body p-0">
                    <div id="reader" style="width:100%; height:350px;"></div>
                </div>
            </div>

            <!-- Info tambahan -->
            <div class="text-center text-muted small mt-2">
                QR scanner mendukung URL yang valid
            </div>

            <!-- Tombol kembali -->
            <div class="text-center mt-4">
                <a href="{{ route('admin.undangan.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-4">
                    <i class="bi bi-arrow-left-circle me-1"></i> Kembali
                </a>
            </div>

        </div>
    </div>

    <!-- Html5 QR Code Library -->
    <script src="https://unpkg.com/html5-qrcode"></script>

    <script>
        function onScanSuccess(decodedText, decodedResult) {
            console.log("QR detected:", decodedText);
            // redirect ke URL hasil scan
            window.location.href = decodedText;
        }

        function onScanFailure(error) {
            // biarkan kosong untuk menghindari spam log
        }

        let html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", {
                fps: 10,
                qrbox: {
                    width: 250,
                    height: 250
                },
                supportedScanTypes: [Html5QrcodeScanType.SCAN_TYPE_CAMERA]
            },
            false
        );

        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
    </script>
@endsection
