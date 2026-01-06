@extends('layouts.app')

@section('content')
<<<<<<< HEAD

=======
>>>>>>> eac482878ffddedec82aab54512b0a2a4ff5ce2b
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

<<<<<<< HEAD
            <div class="card shadow-sm">

                {{-- Header Order --}}
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h1 class="h3 mb-1 fw-bold text-dark">
                                Order #{{ $order->order_number }}
                            </h1>
                            <p class="text-muted mb-0">
                                {{ $order->created_at->format('d M Y, H:i') }}
                            </p>
                        </div>

                        {{-- Status Badge --}}
                        <span class="badge rounded-pill fs-6 px-4 py-2
                            @switch($order->status)
                                @case('pending')
                                    bg-warning text-dark
                                    @break
                                @case('processing')
                                    bg-primary text-white
                                    @break
                                @case('shipped')
                                    bg-info text-white
                                    @break
                                @case('delivered')
                                    bg-success text-white
                                    @break
                                @case('cancelled')
                                    bg-danger text-white
                                    @break
                                @default
                                    bg-secondary text-white
                            @endswitch
                        ">
                            {{ ucfirst($order->status) }}
=======
            <div class="card shadow-sm border-0">

                {{-- HEADER ORDER --}}
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h4 class="fw-bold mb-1">
                                Order #{{ $order->order_number }}
                            </h4>
                            <small class="text-muted">
                                {{ $order->created_at->format('d M Y, H:i') }}
                            </small>
                        </div>

                        @php
                        $statusClass = match($order->status) {
                        'pending' => 'warning',
                        'processing' => 'primary',
                        'shipped' => 'info',
                        'delivered' => 'success',
                        'cancelled' => 'danger',
                        default => 'secondary',
                        };
                        @endphp

                        <span class="badge bg-{{ $statusClass }} px-3 py-2 text-uppercase">
                            {{ $order->status }}
>>>>>>> eac482878ffddedec82aab54512b0a2a4ff5ce2b
                        </span>
                    </div>
                </div>

<<<<<<< HEAD
                {{-- Detail Items --}}
                <div class="card-body">
                    <h3 class="h5 fw-semibold mb-4">Produk yang Dipesan</h3>
=======
                {{-- PRODUK --}}
                <div class="card-body">
                    <h5 class="fw-semibold mb-4">Produk yang Dipesan</h5>
>>>>>>> eac482878ffddedec82aab54512b0a2a4ff5ce2b

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
<<<<<<< HEAD
                                    <th class="border-0">Produk</th>
                                    <th class="border-0 text-center">Qty</th>
                                    <th class="border-0 text-end">Harga</th>
                                    <th class="border-0 text-end">Subtotal</th>
=======
                                    <th>Produk</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-end">Subtotal</th>
>>>>>>> eac482878ffddedec82aab54512b0a2a4ff5ce2b
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product_name }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">
<<<<<<< HEAD
                                        Rp {{ number_format($item->discount_price ?? $item->price, 0, ',', '.') }}
                                    </td>
                                    <td class="text-end">
=======
                                        Rp {{ number_format($item->price, 0, ',', '.') }}
                                    </td>
                                    <td class="text-end fw-semibold">
>>>>>>> eac482878ffddedec82aab54512b0a2a4ff5ce2b
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
<<<<<<< HEAD
                            <tfoot class="border-top border-3">
                                @if($order->shipping_cost > 0)
                                <tr>
                                    <td colspan="3" class="pt-3 text-end">Ongkos Kirim:</td>
                                    <td class="pt-3 text-end">
=======
                            <tfoot class="border-top">
                                @if($order->shipping_cost > 0)
                                <tr>
                                    <td colspan="3" class="text-end pt-3">
                                        Ongkos Kirim
                                    </td>
                                    <td class="text-end pt-3">
>>>>>>> eac482878ffddedec82aab54512b0a2a4ff5ce2b
                                        Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @endif
                                <tr>
<<<<<<< HEAD
                                    <td colspan="3" class="pt-3 text-end">
                                        <strong class="h5 mb-0">TOTAL BAYAR:</strong>
                                    </td>
                                    <td class="pt-3 text-end">
                                        <strong class="h4 mb-0 text-primary">
                                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                        </strong>
=======
                                    <td colspan="3" class="text-end fs-5 fw-bold">
                                        TOTAL BAYAR
                                    </td>
                                    <td class="text-end fs-5 fw-bold text-primary">
                                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
>>>>>>> eac482878ffddedec82aab54512b0a2a4ff5ce2b
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

<<<<<<< HEAD
                {{-- Alamat Pengiriman --}}
                <div class="card-body bg-light border-top">
                    <h3 class="h5 fw-semibold mb-3">Alamat Pengiriman</h3>
                    <address class="mb-0">
                        <strong>{{ $order->shipping_name }}</strong><br>
                        {{ $order->shipping_phone }}<br>
                        {{ $order->shipping_address }}
                    </address>
                </div>

                {{-- Tombol Bayar (hanya jika pending) --}}
                @if($order->status === 'pending' && $order->snap_token)
                <div class="card-body bg-primary bg-opacity-10 border-top text-center">
                    <p class="text-muted mb-4">
                        Selesaikan pembayaran Anda sebelum batas waktu berakhir.
                    </p>
                    <button id="pay-button" class="btn btn-primary btn-lg px-5 shadow-sm">
                        <i class="bi bi-credit-card me-2"></i> Bayar Sekarang
                    </button>
                </div>
                @endif

            </div>
        </div>
    </div>
</div>

{{-- Snap.js Integration --}}
@if($order->snap_token)
@push('scripts')
{{-- Load Snap JS dari Midtrans --}}
<script src="{{ config('midtrans.snap_url') }}" data-client-key="{{ config('midtrans.client_key') }}"></script>

<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function () {
        const payButton = document.getElementById('pay-button');

        if (payButton) {
            payButton.addEventListener('click', function () {
                // Disable button untuk mencegah double click
                payButton.disabled = true;
                payButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Memproses...';

                window.snap.pay('{{ $order->snap_token }}', {
                    onSuccess: function (result) {
                        console.log('Payment Success:', result);
                        window.location.href = '{{ route("orders.success", $order) }}';
                    },
                    onPending: function (result) {
                        console.log('Payment Pending:', result);
                        window.location.href = '{{ route("orders.pending", $order) }}';
                    },
                    onError: function (result) {
                        console.log('Payment Error:', result);
                        alert('Pembayaran gagal! Silakan coba lagi.');
                        payButton.disabled = false;
                        payButton.innerHTML = '<i class="bi bi-credit-card me-2"></i> Bayar Sekarang';
                    },
                    onClose: function () {
                        console.log('Payment popup closed');
                        payButton.disabled = false;
                        payButton.innerHTML = '<i class="bi bi-credit-card me-2"></i> Bayar Sekarang';
                    }
                });
            });
        }
    });
</script>
@endpush
@endif

@endsection
=======
                {{-- ALAMAT --}}
                <div class="card-body bg-light border-top">
                    <h5 class="fw-semibold mb-3">Alamat Pengiriman</h5>
                    <p class="mb-1 fw-semibold">{{ $order->shipping_name }}</p>
                    <p class="mb-1">{{ $order->shipping_phone }}</p>
                    <p class="mb-0">{{ $order->shipping_address }}</p>
                </div>

                {{-- BAYAR --}}
              @if($order->payment_status === 'unpaid' && $order->snap_token)
            <div class="card-footer bg-white text-center">
                <p class="text-muted mb-3">
                    Selesaikan pembayaran Anda sebelum batas waktu berakhir.
                </p>
                <button id="pay-button" class="btn btn-primary btn-lg px-5 shadow">
                    💳 Bayar Sekarang
                </button>
            </div>
            @endif
            </div>

        </div>
    </div>
</div>
@endsection

{{-- MIDTRANS --}}
@push('scripts')
@if(!empty($order->snap_token))
<script src="{{ config('midtrans.snap_url') }}" data-client-key="{{ config('midtrans.client_key') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    const payButton = document.getElementById('pay-button');
    if (!payButton) return;

    payButton.addEventListener('click', function () {
        payButton.disabled = true;
        payButton.innerText = 'Memproses...';

        snap.pay('{{ $order->snap_token }}', {
            onSuccess() {
                window.location.href = '{{ route("orders.success", $order) }}';
            },
            onPending() {
                window.location.href = '{{ route("orders.pending", $order) }}';
            },
            onError() {
                alert('Pembayaran gagal. Silakan coba lagi.');
                payButton.disabled = false;
                payButton.innerText = '💳 Bayar Sekarang';
            },
            onClose() {
                payButton.disabled = false;
                payButton.innerText = '💳 Bayar Sekarang';
            }
        });
    });
});
</script>
@endif
@endpush
>>>>>>> eac482878ffddedec82aab54512b0a2a4ff5ce2b
