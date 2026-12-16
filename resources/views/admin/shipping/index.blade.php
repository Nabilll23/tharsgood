
<div class="container">
    <h1>Pengiriman Pesanan</h1>
    <p>Kelola informasi pengiriman pesanan pelanggan.</p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div style="overflow-x:auto;">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No. Pesanan</th>
                    <th>Nama Pelanggan</th>
                    <th>No. Telepon</th>
                    <th>Alamat</th>
                    <th>Kota</th>
                    <th>Kurir</th>
                    <th>Ongkir</th>
                    <th>Status Pesanan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->phone }}</td>
                        <td>{{ $order->address }}</td>
                        <td>{{ $order->city ?? '-' }}</td>
                        <td>{{ $order->shipping_courier ?? '-' }}</td>
                        <td>
                            Rp {{ number_format($order->shipping_cost ?? 0, 0, ',', '.') }}
                        </td>
                        <td>{{ ucfirst($order->order_status) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center;">
                            Belum ada data pengiriman.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

