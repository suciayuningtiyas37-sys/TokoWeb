@extends('backend.v_layouts.app')

@section('content')
<!-- contentAwal -->

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <h5 class="card-title">
                    {{ $judul }}
                    <br><br>
                </h5>

                <div class="table-responsive">
                    <table id="zero_config" class="table table-striped table-bordered">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($index as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $row->user->nama }}</td>
                                <td>{{ $row->user->email }}</td>

                                <!-- AKSI -->
                                <td>
                                    <div class="d-flex align-items-center gap-1">

                                        <a href="#"
                                           class="btn btn-warning btn-sm"
                                           title="Detail Data">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>

                                        <a href="#"
                                           class="btn btn-cyan btn-sm"
                                           title="Ubah Data">
                                            <i class="far fa-edit"></i> Ubah
                                        </a>

                                        <form method="POST" action="#" class="d-inline">
                                            @method('delete')
                                            @csrf

                                            <button type="submit"
                                                class="btn btn-danger btn-sm show_confirm"
                                                data-konf-delete="{{ $row->nama }}"
                                                title="Hapus Data">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>
                                <!-- END AKSI -->

                            </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- contentAkhir -->
@endsection