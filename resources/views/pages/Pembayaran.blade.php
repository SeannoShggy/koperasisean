<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pembayaran</title>
<link rel="stylesheet" href="{{ asset('css/katalog.css') }}">
<style>
    /* Bisa taruh CSS langsung disini kalau belum punya file css */
    body{
        margin:0;
        background:#f9f2e9;
        font-family: "Poppins", sans-serif;
    }
</style>
</head>
<body>

<div class="pay-page-wrapper">
    <div class="pay-card">

        <div class="pay-header">
            <div class="pay-header-icon"></div>
            <div class="pay-header-text">
                <h2>Konfirmasi Pembayaran</h2>
                
            </div>
        </div>

        <div class="pay-section">
            <h4>Data Pemesan</h4>
            <div class="pay-row"><span>Nama Pemesan</span><span>{{ $nama }}</span></div>
            <div class="pay-row"><span>Nomor HP</span><span>{{ $phone }}</span></div>
        </div>

        <div class="pay-section">
            <h4>Metode Pembayaran</h4>

            @if ($payment=='cash')
            <div class="pay-method-card active">
                <div class="pay-method-left">
                    <div class="pay-method-icon"></div>
                    <div><div class="pay-method-title">Cash</div><div class="pay-method-sub">Bayar saat barang diterima.</div></div>
                </div>
                <div class="pay-method-check">✔</div>
            </div>
            @endif

            @if ($payment=='qris')
            <div class="pay-method-card active">
                <div class="pay-method-left">
                    <div><div class="pay-method-title">QRIS</div><div class="pay-method-sub">Scan untuk bayar digital.</div></div>
                </div>
                <div class="pay-method-check">✔</div>
            </div>

            <div class="pay-section qris-section">
                <div class="qris-box">
                    <img src="{{ asset('images/qris-koperasi.png') }}" width="230">
                    <p>Silakan scan untuk melakukan pembayaran.</p>
                </div>
            </div>
            @endif

            @if ($payment=='transfer')
            <div class="pay-method-card active">
                <div class="pay-method-left">
                    <div class="pay-method-icon"></div>
                    <div><div class="pay-method-title">Virtual Account</div></div>
                </div>
                <div class="pay-method-check">✔</div>
            </div>

            <div class="pay-section">
                <h4>Bank</h4>
                <div class="bank-card active">
                    <div class="bank-left">
                       
                        <div class="bank-info">
                            <div class="bank-name">{{ strtoupper($bank) }}</div>
                        </div>
                    </div>
                    <div class="bank-check">✔</div>
                </div>

                <div class="va-box">
                    <div class="va-label">Nomor Virtual Account:</div>
                    <div class="va-number">{{ $vaNumber }}</div>
                    
                </div>
            </div>
            @endif
        </div>

        <div class="pay-section">
            <div class="pay-row"><span>Subtotal</span><span>Rp {{ number_format($subtotal,0,',','.') }}</span></div>
            <div class="pay-row"><span>Pajak (10%)</span><span>Rp {{ number_format($pajak,0,',','.') }}</span></div>
            <div class="pay-row total"><span>Total</span><span>Rp {{ number_format($total,0,',','.') }}</span></div>
        </div>

        <div class="pay-note">
            <strong>Catatan:</strong><br>
            Kirim bukti pembayaran ke WhatsApp admin.<br>
        </div>

       <form action="{{ route('pembayaran.store') }}" method="POST" style="margin:0;">
    @csrf
    <input type="hidden" name="nama" value="{{ $nama }}">
    <input type="hidden" name="phone" value="{{ $phone }}">
    <input type="hidden" name="payment" value="{{ $payment }}">
    <input type="hidden" name="bank" value="{{ $bank }}">
    <input type="hidden" name="total" value="{{ $total }}">
    <button type="submit" class="pay-submit-btn">Pesan Sekarang</button>
</form>


    </div>
</div>

</body>
</html>
