@extends('backend.v_layouts.app')

@section('content')
<div class="container-fluid">

    <div class="row page-titles align-items-center">
        <div class="col-md-6">
            <h3 class="mb-0">{{ $judul }}</h3>
        </div>

        <div class="col-md-6 text-end">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">Pesanan</li>
                <li class="breadcrumb-item active">{{ $subJudul }}</li>
            </ol>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <style>
                #zero_config th,
                #zero_config td {
                    vertical-align: middle !important;
                }

                .status-badge {
                    min-width: 120px;
                    font-size: 13px;
                    padding: 8px 12px;
                }

                .aksi-column {
                    white-space: nowrap;
                }

                .aksi-column .btn {
                    margin: 2px;
                }
            </style>

            <div class="table-responsive">
                <table id="zero_config" class="table table-bordered table-striped align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="10%" class="text-center">ID Order</th>
                            <th width="18%">Tanggal</th>
                            <th width="15%">Total</th>
                            <th width="15%" class="text-center">Status</th>
                            <th>Pelanggan</th>
                            <th width="18%" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($index as $row)
                            <tr>

                                <td class="text-center">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="text-center">
                                    <strong>#{{ $row->id }}</strong>
                                </td>

                                <td>
                                    {{ date('d M Y H:i', strtotime($row->created_at)) }}
                                </td>

                                <td>
                                    <strong>
                                        Rp {{ number_format($row->total_harga + $row->biaya_ongkir, 0, ',', '.') }}
                                    </strong>
                                </td>

                                <td class="text-center">
                                    @if($row->status == 'Paid')
                                        <span class="badge bg-primary status-badge">
                                            Proses
                                        </span>
                                    @elseif($row->status == 'Kirim')
                                        <span class="badge bg-warning text-dark status-badge">
                                            Kirim
                                        </span>
                                    @elseif($row->status == 'Selesai')
                                        <span class="badge bg-success status-badge">
                                            Selesai
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $row->customer->user->email }}
                                </td>

                                <td class="text-center aksi-column">

                                    <a href="{{ route('backend.order.detail', $row->id) }}"
                                       class="btn btn-primary btn-sm">
                                        <i class="fa fa-eye"></i> Detail
                                    </a>

                                    <a href="{{ route('backend.order.invoice', $row->id) }}"
                                       target="_blank"
                                       class="btn btn-secondary btn-sm">
                                        <i class="fa fa-print"></i> Cetak
                                    </a>

                                </td>

                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>
@endsection