@extends('v_layouts.app')

@section('content')

<!-- CDN Select2 -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
    .select2-container {
        width: 100% !important;
    }

    .select2-container .select2-selection--single {
        height: 40px !important;
        border: 1px solid #DADADA !important;
        border-radius: 0px !important;
        padding: 6px 12px;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 26px !important;
        color: #555;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
    }

    .spinner {
        width: 40px;
        height: 40px;
        border: 4px solid #ddd;
        border-top: 4px solid #F8694A;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin: auto;
    }

    @keyframes spin {
        100% {
            transform: rotate(360deg);
        }
    }
</style>

<div class="col-md-12">

    <div class="order-summary clearfix">

        <div class="section-title">
            <p>PENGIRIMAN</p>
            <h3 class="title">Pilih Pengiriman</h3>
        </div>

        {{-- Kota Asal --}}
        <div class="form-group">
            <label>Kota Asal</label>

            <select class="input" id="originSelect"></select>

            <input type="hidden" id="kota_asal" name="kota_asal">
        </div>

        {{-- Kota Tujuan --}}
        <div class="form-group">
            <label>Kota Tujuan</label>

            <select class="input" id="destinationSelect"></select>

            <input type="hidden" id="kota_tujuan" name="kota_tujuan">
        </div>

        {{-- Total Berat --}}
        <input type="hidden" name="weight" id="weight" value="{{ $totalBerat }}">

        {{-- Kurir --}}
        <div class="form-group">
            <label>Kurir</label>

            <select name="kurir" id="kurir" class="input">
                <option value="">Pilih Kurir</option>
                <option value="jne">JNE</option>
                <option value="tiki">TIKI</option>
                <option value="pos">POS Indonesia</option>
            </select>
        </div>

        {{-- Alamat --}}
        <div class="form-group">
            <label>Alamat</label>

            <textarea class="input" name="alamat" id="alamat">{{ Auth::user()->alamat }}</textarea>
        </div>

        {{-- Kode Pos --}}
        <div class="form-group">
            <label>Kode Pos</label>

            <input
                type="text"
                class="input"
                name="kode_pos"
                id="kode_pos"
                value="{{ Auth::user()->pos }}"
            >
        </div>

        {{-- Tombol --}}
        <button type="button" class="primary-btn" id="checkShipping">
            Cek Ongkir
        </button>

        {{-- Loading --}}
        <div id="loading" style="display:none; text-align:center; margin-top:20px;">
            <div class="spinner"></div>
            <p>Mohon tunggu, sedang memuat ongkir...</p>
        </div>

        {{-- Hasil Ongkir --}}
        <div id="result" style="margin-top:20px;">

            <table class="shopping-cart-table table">

                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th>Biaya</th>
                        <th>Estimasi</th>
                        <th>Total Berat</th>
                        <th>Total Harga</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody id="shippingResults">

                </tbody>

            </table>

        </div>

    </div>

</div>

@push('scripts')

<!-- CDN Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>

    function initSelect2(id, placeholder) {

        $('#' + id).select2({

            width: '100%',
            placeholder: placeholder,
            minimumInputLength: 2,

            ajax: {

                url: '/ongkir/get-destination',
                dataType: 'json',
                delay: 500,

                data: function(params) {
                    return {
                        search: params.term
                    };
                },

                processResults: function(data) {

                    if (data.data) {

                        const results = data.data.slice(0, 10).map(item => ({
                            id: item.id,
                            text: item.label + ' (' + item.id + ')'
                        }));

                        return {
                            results: results
                        };

                    }

                    return {
                        results: []
                    };
                },

                error: function(xhr, status, error) {
                    console.error('Error loading data:', error);
                }

            }

        });

    }

    initSelect2('originSelect', 'Ketik kota asal...');
    initSelect2('destinationSelect', 'Ketik kota tujuan...');

    $('#originSelect').on('select2:select', function(e) {
        $('#kota_asal').val(e.params.data.text);
    });

    $('#destinationSelect').on('select2:select', function(e) {
        $('#kota_tujuan').val(e.params.data.text);
    });

    $(document).ready(function() {

        $('#checkShipping').click(function() {

            const origin = $('#originSelect').val();
            const destination = $('#destinationSelect').val();
            const weight = $('#weight').val();
            const courier = $('#kurir').val();
            const alamat = $('#alamat').val();
            const kode_pos = $('#kode_pos').val();
            const kota_asal = $('#kota_asal').val();
            const kota_tujuan = $('#kota_tujuan').val();

            if (!origin || !destination || !courier || !alamat || !kode_pos) {

                alert('Mohon lengkapi semua field.');
                return;

            }

            $('#loading').show();

            $.ajax({

                url: '/ongkir/calculate',
                method: 'POST',

                data: {
                    origin: origin,
                    destination: destination,
                    weight: weight,
                    courier: courier,
                    price: 'lowest'
                },

                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },

                success: function(response) {

                    $('#loading').hide();

                    let shippingResults = $('#shippingResults');

                    shippingResults.empty();

                    if (response.data) {

                        response.data.forEach(service => {

                            let row = `
                                <tr>

                                    <td>
                                        ${service.service} - ${service.description}
                                    </td>

                                    <td>
                                        Rp ${service.cost.toLocaleString()}
                                    </td>

                                    <td class="text-center">
                                        ${service.etd}
                                    </td>

                                    <td>
                                        ${weight} Gram
                                    </td>

                                    <td>
                                        Rp {{ number_format($totalHarga, 0, ',', '.') }}
                                    </td>

                                    <td>

                                        <form action="{{ route('order.update-ongkir') }}" method="POST">

                                            @csrf

                                            <input type="hidden" name="kurir" value="${courier}">
                                            <input type="hidden" name="alamat" value="${alamat}">
                                            <input type="hidden" name="pos" value="${kode_pos}">
                                            <input type="hidden" name="layanan_ongkir" value="${service.service} - ${service.description}">
                                            <input type="hidden" name="total_berat" value="${weight}">
                                            <input type="hidden" name="kota_asal" value="${kota_asal}">
                                            <input type="hidden" name="kota_tujuan" value="${kota_tujuan}">
                                            <input type="hidden" name="biaya_ongkir" value="${service.cost}">
                                            <input type="hidden" name="estimasi_ongkir" value="${service.etd}">

                                            <button type="submit" class="primary-btn">
                                                Pilih Pengiriman
                                            </button>

                                        </form>

                                    </td>

                                </tr>
                            `;

                            shippingResults.append(row);

                        });

                    } else {

                        shippingResults.html(`
                            <tr>
                                <td colspan="6" class="text-center">
                                    Tidak ada data ongkir ditemukan.
                                </td>
                            </tr>
                        `);

                    }

                },

                error: function(xhr, status, error) {

                    $('#loading').hide();

                    console.error('Error ongkir:', error);

                    $('#shippingResults').html(`
                        <tr>
                            <td colspan="6" class="text-center">
                                Terjadi kesalahan saat mengambil ongkir.
                            </td>
                        </tr>
                    `);

                }

            });

        });

    });

</script>

@endpush

@endsection