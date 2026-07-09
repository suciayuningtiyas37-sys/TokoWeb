@extends('v_layouts.app') 
@section('content') 
<div class="col-md-12"> 
    <div class="order-summary clearfix"> 
        <div class="section-title"> 
            <p>KERANJANG</p> 
            <h3 class="title">Keranjang Belanja</h3> 
        </div> 

        {{-- alert --}}
        @if(session()->has('success')) 
        <div class="alert alert-success alert-dismissible" role="alert"> 
            <button type="button" class="close" data-dismiss="alert">×</button> 
            <strong>{{ session('success') }}</strong> 
        </div> 
        @endif 

        @if(session()->has('error')) 
        <div class="alert alert-danger alert-dismissible" role="alert"> 
            <button type="button" class="close" data-dismiss="alert">×</button> 
            <strong>{{ session('error') }}</strong> 
        </div> 
        @endif 

        @if($order && $order->orderItems->count() > 0) 

        @php 
            $totalHarga = 0; 
            $totalBerat = 0; 
        @endphp 

        @foreach($order->orderItems as $item) 
            @php 
                $totalHarga += $item->harga * $item->quantity; 
                $totalBerat += $item->produk->berat * $item->quantity; 
            @endphp 
        @endforeach 

        <table class="shopping-cart-table table"> 
            <thead> 
                <tr> 
                    <th>Produk</th> 
                    <th></th> 
                    <th class="text-center">Harga</th> 
                    <th class="text-center">Quantity</th> 
                    <th class="text-center">Total</th> 
                </tr> 
            </thead> 

            <tbody> 
                @foreach($order->orderItems as $item) 
                <tr> 
                    <td class="thumb"> 
                        <img src="{{ asset('img/' . $item->produk->foto) }}" alt=""> 
                    </td> 

                    <td class="details"> 
                        <a>{{ $item->produk->nama_produk }}</a> 
                        <ul> 
                            <li>Berat: {{ $item->produk->berat }} Gram</li> 
                            <li>Stok: {{ $item->produk->stok }}</li> 
                        </ul> 
                    </td> 

                    <td class="price text-center"> 
                        Rp. {{ number_format($item->harga, 0, ',', '.') }} 
                    </td> 

                    <td class="qty text-center"> 
                        {{ $item->quantity }} 
                    </td> 

                    <td class="total text-center"> 
                        <strong>Rp. {{ number_format($item->harga * $item->quantity, 0, ',', '.') }}</strong> 
                    </td> 
                </tr> 
                @endforeach 
            </tbody> 

            <tfoot> 
                <tr> 
                    <th colspan="3"></th> 
                    <th>SUBTOTAL</th> 
                    <th>Rp. {{ number_format($totalHarga, 0, ',', '.') }}</th> 
                </tr> 

                <tr> 
                    <th colspan="3"></th> 
                    <th>Ongkir</th> 
                    <td> 
                        Rp. {{ number_format($order->biaya_ongkir, 0, ',', '.') }} <br> 
                        {{ $order->kurir . '.' . $order->layanan_ongkir . ' *estimasi ' . $order->estimasi_ongkir . ' Hari' }} 

                        @if(session('origin')) 
                        <br>Kota asal: {{ $originName }} 
                        @endif 
                    </td> 
                </tr> 

                <tr> 
                    <th colspan="3"></th> 
                    <th>TOTAL BAYAR</th> 
                    <th>Rp. {{ number_format($totalHarga + $order->biaya_ongkir, 0, ',', '.') }}</th> 
                </tr> 

                {{-- 🔥 BUTTON DI BAWAH TOTAL --}}
                <tr> 
                    <th colspan="5" class="text-right"> 
                        <form action="{{ route('order.complete') }}" method="POST" style="display:inline;"> 
                            @csrf 

                            <input type="hidden" name="total_price" value="{{ $totalHarga }}"> 
                            <input type="hidden" name="total_weight" value="{{ $totalBerat }}"> 

                            <button type="submit" class="primary-btn"> 
                                Bayar Sekarang 
                            </button> 
                        </form> 
                    </th> 
                </tr> 
            </tfoot> 
        </table> 

        @else 
        <p>Keranjang belanja kosong.</p> 
        @endif 
    </div> 
</div> 
@endsection