@extends('backend.v_layouts.app')

@section('content')

<div class="container-fluid">
    <div class="card">
        <div class="card-body">

```
        <h2 class="text-center">
            Detail Pesanan #{{ $order->id }}
        </h2>

        <p class="text-center">
            <strong>Tanggal :</strong>
            {{ date('d M Y H:i', strtotime($order->created_at)) }}
        </p>

        <hr>

        <div class="row">
            <div class="col-md-6">
                <h4>Pelanggan</h4>

                <p><strong>Nama :</strong> {{ $order->customer->user->nama }}</p>
                <p><strong>Email :</strong> {{ $order->customer->user->email }}</p>
                <p><strong>HP :</strong> {{ $order->customer->user->hp }}</p>
            </div>

            <div class="col-md-6 text-end">
                <h4>Ongkos Kirim</h4>

                <p><strong>Kurir :</strong> {{ $order->kurir }}</p>
                <p><strong>Layanan :</strong> {{ $order->layanan_ongkir }}</p>
                <p><strong>Estimasi :</strong> {{ $order->estimasi_ongkir }}</p>
                <p><strong>Berat :</strong> {{ $order->total_berat }} Gram</p>
            </div>
        </div>

        <hr>

        <h4>Daftar Produk</h4>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th width="120">Foto</th>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Total</th>
                </tr>
            </thead>

            <tbody>
                @php
                    $subtotal = 0;
                @endphp

                @foreach ($order->orderItems as $item)
                    @php
                        $total = $item->harga * $item->quantity;
                        $subtotal += $total;
                    @endphp

                    <tr>
                        <td class="text-center">
                            <img src="{{ asset('img/' . $item->produk->foto) }}"
                                 alt="{{ $item->produk->nama_produk }}"
                                 width="80"
                                 class="img-thumbnail">
                        </td>

                        <td>
                            <strong>{{ $item->produk->nama_produk }}</strong>

                            <ul class="mb-0 mt-2">
                                <li>Berat : {{ $item->produk->berat }} Gram</li>
                                <li>Stok : {{ $item->produk->stok }}</li>
                            </ul>
                        </td>

                        <td>
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ $item->quantity }}
                        </td>

                        <td>
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach

                <tr>
                    <td colspan="3"></td>
                    <td>
                        <strong>Subtotal</strong>
                    </td>
                    <td>
                        <strong>
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </strong>
                    </td>
                </tr>

                <tr>
                    <td colspan="3"></td>
                    <td>
                        <strong>Ongkos Kirim</strong>
                    </td>
                    <td>
                        <strong>
                            Rp {{ number_format($order->biaya_ongkir, 0, ',', '.') }}
                        </strong>
                    </td>
                </tr>

                <tr class="table-primary">
                    <td colspan="3"></td>
                    <td>
                        <strong>TOTAL BAYAR</strong>
                    </td>
                    <td>
                        <strong>
                            Rp {{ number_format($subtotal + $order->biaya_ongkir, 0, ',', '.') }}
                        </strong>
                    </td>
                </tr>
            </tbody>
        </table>

        <form action="{{ route('backend.order.update', $order->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">

                    <div class="mb-3">
                        <label class="form-label">
                            No. Resi
                        </label>

                        <input type="text"
                               name="noresi"
                               class="form-control"
                               value="{{ $order->noresi }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Status
                        </label>

                        <select name="status" class="form-control">
                            <option value="Paid"
                                {{ $order->status == 'Paid' ? 'selected' : '' }}>
                                Proses
                            </option>

                            <option value="Kirim"
                                {{ $order->status == 'Kirim' ? 'selected' : '' }}>
                                Kirim
                            </option>

                            <option value="Selesai"
                                {{ $order->status == 'Selesai' ? 'selected' : '' }}>
                                Selesai
                            </option>
                        </select>
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="mb-3">
                        <label class="form-label">
                            Alamat
                        </label>

                        <textarea name="alamat"
                                  rows="5"
                                  class="form-control">{{ $order->alamat }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Kode Pos
                        </label>

                        <input type="text"
                               name="pos"
                               class="form-control"
                               value="{{ $order->pos }}">
                    </div>

                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan
            </button>

            <a href="{{ route('backend.order.statusProses') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </form>

    </div>
</div>
```

</div>
@endsection
