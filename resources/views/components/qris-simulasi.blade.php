@props([
    'totalExpression' => 'totalBayar',
    'showExpression' => "metodePembayaran === 'qris'",
    'confirmationVariable' => 'konfirmasiQris',
    'inputName' => 'konfirmasi_qris',
])

{{-- Library pembuat QR Code asli --}}
@once
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
@endonce

<div x-data="{
    qrStatus: '',

    renderQr(total) {
        const target = this.$refs.qrCode;

        if (!target) {
            return;
        }

        target.innerHTML = '';

        const nominal = Number(total || 0);

        if (!Number.isFinite(nominal) || nominal <= 0) {
            this.qrStatus = 'Nominal pembayaran belum tersedia.';
            return;
        }

        if (typeof window.QRCode === 'undefined') {
            this.qrStatus = 'Library QR Code belum berhasil dimuat. Periksa koneksi internet.';
            return;
        }

        // Isi QR adalah informasi simulasi, bukan data pembayaran QRIS.
        const isiQr = [
            'RESPAWN-SIMULASI',
            'NOMINAL=' + Math.round(nominal),
            'STATUS=DEMO',
            'BUKAN-QRIS-AKTUAL'
        ].join('|');

        new window.QRCode(target, {
            text: isiQr,
            width: 220,
            height: 220,
            colorDark: '#111827',
            colorLight: '#ffffff',
            correctLevel: window.QRCode.CorrectLevel.H
        });

        this.qrStatus = '';
    }
}" x-show="{{ $showExpression }}" x-cloak x-effect="renderQr({{ $totalExpression }})"
    class="mt-5 overflow-hidden rounded-xl border border-blue-200">
    {{-- HEADER --}}
    <div class="border-b border-blue-100 bg-blue-50 p-4">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-600 text-white">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" class="h-6 w-6">
                    <rect x="3" y="3" width="7" height="7" rx="1" />
                    <rect x="14" y="3" width="7" height="7" rx="1" />
                    <rect x="3" y="14" width="7" height="7" rx="1" />
                    <path d="M14 14h3v3h-3zM20 14v2M14 20h2M20 19v2M17 20h1" />
                </svg>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-blue-900">
                    Pembayaran QRIS
                </h4>

                <p class="text-xs text-blue-700">
                    Mode simulasi pembayaran RESPawn
                </p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 p-5 md:grid-cols-2">

        {{-- QR CODE ASLI --}}
        <div class="flex flex-col items-center justify-center">

            <div
                class="flex min-h-[260px] w-full items-center justify-center rounded-xl border border-gray-200 bg-white p-4 shadow-sm">

                <div x-ref="qrCode" class="flex min-h-[220px] min-w-[220px] items-center justify-center"></div>

            </div>

            <p class="mt-3 text-base font-bold tracking-widest text-gray-800">
                QRIS
            </p>

            <p class="mt-1 text-xs font-medium text-blue-700">
                RESPawn Rental PS
            </p>

            <p class="mt-2 rounded-md bg-amber-50 px-3 py-2 text-center text-xs text-amber-700">
                QR Code ini hanya berisi informasi simulasi dan bukan kode pembayaran.
            </p>

            <p x-show="qrStatus !== ''" x-text="qrStatus" class="mt-3 text-center text-xs text-red-600"></p>

        </div>

        {{-- INFORMASI PEMBAYARAN --}}
        <div class="flex flex-col justify-center">

            <div class="rounded-lg bg-gray-50 p-4">

                <p class="text-xs text-gray-500">
                    Total yang harus dibayar
                </p>

                <p class="mt-2 text-2xl font-bold text-gray-900"
                    x-text="{{ $totalExpression }} === null
                        ? 'Belum tersedia'
                        : new Intl.NumberFormat('id-ID', {
                            style: 'currency',
                            currency: 'IDR',
                            maximumFractionDigits: 0
                        }).format(Number({{ $totalExpression }} || 0))">
                    Rp0
                </p>

                <div class="mt-4 border-t border-gray-200 pt-3">
                    <p class="text-xs text-gray-500">
                        ID Pembayaran
                    </p>

                    <p class="mt-1 text-sm font-semibold text-gray-800">
                        RESPAWN-QR-SIMULASI
                    </p>
                </div>

                <div class="mt-3 border-t border-gray-200 pt-3">
                    <p class="text-xs leading-relaxed text-gray-500">
                        QR dapat dipindai untuk membaca informasi simulasi.
                        Tidak dapat digunakan untuk transfer atau pembayaran sungguhan.
                    </p>
                </div>

            </div>

            {{-- MENUNGGU --}}
            <div x-show="!{{ $confirmationVariable }}" class="mt-4 rounded-lg border border-amber-200 bg-amber-50 p-3">
                <div class="flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-amber-500"></span>

                    <p class="text-sm font-medium text-amber-800">
                        Menunggu pembayaran simulasi
                    </p>
                </div>
            </div>

            {{-- BERHASIL --}}
            <div x-show="{{ $confirmationVariable }}"
                class="mt-4 rounded-lg border border-emerald-200 bg-emerald-50 p-3">
                <div class="flex items-center gap-2">
                    <span class="text-lg font-bold text-emerald-600">
                        ✓
                    </span>

                    <p class="text-sm font-semibold text-emerald-800">
                        Pembayaran simulasi berhasil!
                    </p>
                </div>

                <p class="mt-1 text-xs text-emerald-700">
                    Pembayaran telah dikonfirmasi dalam simulasi.
                </p>
            </div>

            {{-- SIMULASIKAN PEMBAYARAN --}}
            <button type="button" @click="{{ $confirmationVariable }} = true"
                :disabled="{{ $totalExpression }} === null || {{ $totalExpression }} <= 0"
                x-show="!{{ $confirmationVariable }}"
                class="mt-4 w-full rounded-lg bg-blue-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-300">
                Simulasikan Pembayaran Berhasil
            </button>

            {{-- BATALKAN --}}
            <button type="button" @click="{{ $confirmationVariable }} = false" x-show="{{ $confirmationVariable }}"
                class="mt-3 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-xs font-medium text-gray-600 transition hover:bg-gray-50">
                Batalkan Konfirmasi Simulasi
            </button>

        </div>
    </div>

    {{-- INPUT UNTUK CONTROLLER --}}
    <input type="hidden" name="{{ $inputName }}" value="1"
        :disabled="!({{ $showExpression }}) || !{{ $confirmationVariable }}">

</div>
