@extends('v_layouts.app')

@section('content')

<div class="col-md-12">

    <div class="order-summary clearfix">

        {{-- Judul --}}
        <div class="section-title">
            <p>KERANJANG</p>
            <h3 class="title">Keranjang Belanja</h3>
        </div>

        {{-- Success Message --}}
        @if(session()->has('success'))

            <div class="alert alert-success alert-dismissible" role="alert">

                <button
                    type="button"
                    class="close"
                    data-dismiss="alert"
                    aria-label="Close"
                >
                    <span aria-hidden="true">&times;</span>
                </button>

                <strong>{{ session('success') }}</strong>

            </div>

        @endif

        {{-- Error Message --}}
        @if(session()->has('error'))

            <div class="alert alert-danger alert-dismissible" role="alert">

                <button
                    type="button"
                    class="close"
                    data-dismiss="alert"
                    aria-label="Close"
                >
                    <span aria-hidden="true">&times;</span>
                </button>

                <strong>{{ session('error') }}</strong>

            </div>

        @endif

        {{-- Jika keranjang ada isi --}}
        @if($order && $order->orderItems->count() > 0)

            <div class="table-responsive">

                <table class="shopping-cart-table table">

                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Detail</th>
                            <th class="text-center">Harga</th>
                            <th class="text-center">Quantity</th>
                            <th class="text-center">Total</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @php
                            $totalHarga = 0;
                            $totalBerat = 0;
                        @endphp

                        @foreach($order->orderItems as $item)

                            @php
                                $totalHarga += $item->harga * $item->quantity;
                                $totalBerat += $item->produk->berat * $item->quantity;
                            @endphp

                            <tr>

                                {{-- Foto Produk --}}
                                <td class="thumb">

                                    <img
                                        src="{{ asset('img/' . $item->produk->foto) }}"
                                        alt="{{ $item->produk->nama_produk }}"
                                        style="
                                            width: 80px;
                                            height: 80px;
                                            object-fit: cover;
                                            border-radius: 8px;
                                        "
                                    >

                                </td>

                                {{-- Detail Produk --}}
                                <td class="details">

                                    <a href="#">
                                        {{ $item->produk->nama_produk }}
                                    </a>

                                    <ul>
                                        <li>
                                            <span>
                                                Berat:
                                                {{ $item->produk->berat }} Gram
                                            </span>
                                        </li>

                                        <li>
                                            <span>
                                                Stok:
                                                {{ $item->produk->stok }}
                                            </span>
                                        </li>
                                    </ul>

                                </td>

                                {{-- Harga --}}
                                <td class="price text-center">

                                    <strong>
                                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                                    </strong>

                                </td>

                                {{-- Quantity --}}
                                <td class="qty text-center">

                                    <form
                                        action="{{ route('order.updateCart', $item->id) }}"
                                        method="POST"
                                        style="
                                            display: flex;
                                            gap: 8px;
                                            justify-content: center;
                                            align-items: center;
                                        "
                                    >

                                        @csrf

                                        <input
                                            type="number"
                                            name="quantity"
                                            value="{{ $item->quantity }}"
                                            min="1"
                                            class="form-control"
                                            style="width: 80px;"
                                        >

                                        <button
                                            type="submit"
                                            class="btn btn-warning btn-sm"
                                        >
                                            Update
                                        </button>

                                    </form>

                                </td>

                                {{-- Total --}}
                                <td class="total text-center">

                                    <strong class="primary-color">

                                        Rp
                                        {{ number_format($item->harga * $item->quantity, 0, ',', '.') }}

                                    </strong>

                                </td>

                                {{-- Hapus --}}
                                <td class="text-center">

                                    <form
                                        action="{{ route('order.remove', $item->produk->id) }}"
                                        method="POST"
                                    >

                                        @csrf

                                        <button class="main-btn icon-btn">

                                            <i class="fa fa-close"></i>

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            {{-- Tombol Pilih Pengiriman --}}
            <form
                action="{{ route('order.selectShipping') }}"
                method="POST"
            >

                @csrf

                <input
                    type="hidden"
                    name="total_price"
                    value="{{ $totalHarga }}"
                >

                <input
                    type="hidden"
                    name="total_weight"
                    value="{{ $totalBerat }}"
                >

                <div class="pull-right" style="margin-top: 20px;">

                    <button class="primary-btn">
                        Pilih Pengiriman
                    </button>

                </div>

            </form>

        @else

            <div class="text-center" style="padding: 40px;">

                <h4>Keranjang belanja kosong.</h4>

            </div>

        @endif

    </div>

</div>

@endsection