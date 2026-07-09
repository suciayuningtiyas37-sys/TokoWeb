<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $order->noresi }}</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
            color: #333;
            margin: 20px;
        }

        .invoice-box {
            max-width: 900px;
            margin: auto;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2,
        .header h3 {
            margin: 0;
        }

        hr {
            border: 1px solid #ddd;
            margin: 20px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            background: #f5f5f5;
            padding: 10px;
            border: 1px solid #ddd;
        }

        table td {
            padding: 10px;
            border: 1px solid #ddd;
            vertical-align: top;
        }

        .info-table td,
        .signature td {
            border: none;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .total {
            font-weight: bold;
            font-size: 16px;
        }

        .signature {
            margin-top: 40px;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                margin: 0;
            }
        }
    </style>
</head>

<body>

    <div class="invoice-box">

        <div class="header">
            <h2>INVOICE PEMBELIAN</h2>
            <h3>No. Resi : {{ $order->noresi }}</h3>

            <p>
                Tanggal :
                {{ date('d F Y H:i', strtotime($order->created_at)) }}
            </p>
        </div>

        <hr>

        <table class="info-table">
            <tr>
                <td width="50%">
                    <h4>Data Pelanggan</h4>

                    <strong>{{ $order->customer->user->nama }}</strong><br>
                    {{ $order->customer->user->email }}<br>
                    {{ $order->customer->user->hp }}<br><br>

                    {!! $order->alamat !!}<br>

                    Kode Pos : {{ $order->pos }}
                </td>

                <td width="50%" class="text-right">
                    <h4>Data Pengiriman</h4>

                    Kurir : {{ strtoupper($order->kurir) }}<br>
                    Layanan : {{ $order->layanan_ongkir }}<br>
                    Estimasi : {{ $order->estimasi_ongkir }}<br>
                    Berat : {{ number_format($order->total_berat) }} Gram<br>
                    Status : <strong>{{ $order->status }}</strong>
                </td>
            </tr>
        </table>

        <br>

        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Produk</th>
                    <th width="18%">Harga</th>
                    <th width="10%">Qty</th>
                    <th width="18%">Total</th>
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
                            {{ $loop->iteration }}
                        </td>

                        <td>
                            <strong>{{ $item->produk->nama_produk }}</strong>
                            <br>

                            <small>
                                Berat :
                                {{ $item->produk->berat }} Gram
                            </small>
                        </td>

                        <td class="text-right">
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </td>

                        <td class="text-center">
                            {{ $item->quantity }}
                        </td>

                        <td class="text-right">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>

            <tfoot>
                <tr>
                    <td colspan="4" class="text-right">
                        Subtotal
                    </td>
                    <td class="text-right">
                        Rp {{ number_format($subtotal, 0, ',', '.') }}
                    </td>
                </tr>

                <tr>
                    <td colspan="4" class="text-right">
                        Ongkos Kirim
                    </td>
                    <td class="text-right">
                        Rp {{ number_format($order->biaya_ongkir, 0, ',', '.') }}
                    </td>
                </tr>

                <tr>
                    <td colspan="4" class="text-right total">
                        TOTAL BAYAR
                    </td>
                    <td class="text-right total">
                        Rp {{ number_format($subtotal + $order->biaya_ongkir, 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>

        <table class="signature">
            <tr>
                <td width="60%"></td>

                <td class="text-center">
                    Jakarta,
                    {{ date('d F Y') }}

                    <br><br><br><br>

                    ______________________
                </td>
            </tr>
        </table>

        <div class="no-print text-center">
            <button onclick="window.print()">
                Cetak Invoice
            </button>
        </div>

    </div>

</body>

</html>