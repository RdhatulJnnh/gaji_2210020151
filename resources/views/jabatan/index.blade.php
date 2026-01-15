@extends('adminlte::page')

@section('title', 'Data Jabatan')

@section('content_header')
<h1 class="m-0 text-dark">Data Jabatan</h1>
@stop

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">

            {{-- HEADER --}}
            <div class="card-header">
                <h3 class="card-title">
                    <strong>Tabel Data Jabatan</strong>
                </h3>

                <div class="card-tools">
                    <a href="{{ route('jabatan.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Tambah Jabatan
                    </a>
                </div>
            </div>

            {{-- BODY --}}
            <div class="card-body">

                {{-- BUTTON AKSI (DIPINDAHKAN KE BAWAH) --}}
                <div class="mb-3 d-flex justify-content-end gap-2">
                    <a href="{{ route('print.jabatan') }}" class="btn btn-success btn-sm">
                        <i class="fas fa-print"></i> Print
                    </a>
                    <a href="{{ route('grafik.jabatan') }}" class="btn btn-danger btn-sm">
                        <i class="fas fa-chart-bar"></i> Grafik
                    </a>
                    <a href="{{ route('export.excel') }}" class="btn btn-info btn-sm">
                        <i class="fas fa-file-excel"></i> Export
                    </a>
                </div>

                {{-- TABLE --}}
                <div class="table-responsive">
                    <table id="jabatanTable" class="table table-bordered table-striped table-hover">
                        <thead class="text-center">
                            <tr>
                                <th>NO</th>
                                <th>NAMA JABATAN</th>
                                <th>GAJI POKOK</th>
                                <th>TUNJANGAN JABATAN</th>
                                <th>UANG MAKAN / HARI</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $no = 1; @endphp
                            @foreach ($jabatan as $jab)
                            <tr>
                                <td class="text-center">{{ $no++ }}</td>
                                <td>{{ $jab->nama_jabatan }}</td>
                                <td>Rp {{ number_format($jab->gapok_jabatan, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($jab->tunjangan_jabatan, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($jab->uang_makan_perhari, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <form action="{{ route('jabatan.destroy', $jab->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <a href="{{ route('jabatan.edit', $jab->id) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@stop

@push('js')
<script>
    $(document).ready(function () {
        $('#jabatanTable').DataTable({
            language: {
                url: "//cdn.datatables.net/plug-ins/1.10.19/i18n/Indonesian.json"
            },
            responsive: true,
            lengthChange: true,
            autoWidth: false,
            order: [[0, "asc"]],
            columnDefs: [
                { orderable: false, targets: 5 }
            ]
        });
    });
</script>
@endpush
