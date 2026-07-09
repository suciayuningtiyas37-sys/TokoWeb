@extends('v_layouts.app') 
@section('content') 

<style>
.product-thumb img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}
</style>
<!-- template --> 
<div id="store"> 
    <div class="row"> 
        @foreach ($produk as $row) 

        <div class="col-md-4 col-sm-6 col-xs-6"> 
            <div class="product product-single"> 

                <!-- THUMB -->
                <div class="product-thumb"> 
                    <div class="product-label"> 
                        <span>Kategori</span> 
                        <span class="sale">{{ $row->kategori->nama_kategori }}</span> 
                    </div> 

                    <a href="{{ route('produk.detail', $row->id) }}">
                        <button class="main-btn quick-view">
                            <i class="fa fa-search-plus"></i> Detail Produk
                        </button>
                    </a>

                    <img src="{{ asset('img/' . $row->foto) }}" alt="">
                </div> 

                <!-- BODY -->
                <div class="product-body"> 
                    <h3 class="product-price"> 
                        Rp. {{ number_format($row->harga, 0, ',', '.') }} 
                    </h3> 

                    <h2 class="product-name">
                        <a href="{{ route('produk.detail', $row->id) }}">
                            {{ $row->nama_produk }}
                        </a>
                    </h2> 

                    <div class="product-btns"> 
                        <a href="{{ route('produk.detail', $row->id) }}" title="Detail Produk"> 
                            <button class="main-btn icon-btn">
                                <i class="fa fa-search-plus"></i>
                            </button> 
                        </a>

                      <form action="{{ route('order.addToCart', $row->id) }}" method="post" style="display: inline-block;" title="Pesan Ke Aplikasi"> 
                       @csrf 
                    <button type="submit" class="primary-btn add-to-cart"><i 
                       class="fa fa-shopping-cart"></i> Pesan
                  </button> 
               </form>
                    </div> 
                </div> 

            </div> 
        </div> 

        @endforeach 
    </div> 
</div> 
<!-- end template--> 
@endsection