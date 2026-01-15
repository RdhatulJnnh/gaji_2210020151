@extends('adminlte::page')

@section('title', 'Data Jabatan')

@section('content_header')
<h1 class="m-0 text-dark">Data Jabatan</h1>
@stop

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">

            {{-- CARD HEADER --}}
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">
                    <strong>Tambah Data Jabatan</strong>
                </h3>


            </div>

            {{-- CARD BODY --}}
            <div class="card-body">
                @include('partials._error')

                <form action="{{ route('jabatan.store') }}" method="POST">
                    @csrf

                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Nama Jabatan</label>
                        <div class="col-sm-4">
                            <input type="text"
                                name="nama_jabatan"
                                class="form-control"
                                placeholder="Masukkan Nama Jabatan"
                                value="{{ old('nama_jabatan') }}"
                                required>
                        </div>

                        <label class="col-sm-2 col-form-label">Gaji Pokok</label>
                        <div class="col-sm-4">
                            <input type="number"
                                name="gapok_jabatan"
                                class="form-control"
                                placeholder="Masukkan Gaji Pokok"
                                value="{{ old('gapok_jabatan') }}"
                                step="0.01"
                                required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Tunjangan Jabatan</label>
                        <div class="col-sm-4">
                            <input type="number"
                                name="tunjangan_jabatan"
                                class="form-control"
                                placeholder="Masukkan Tunjangan Jabatan"
                                value="{{ old('tunjangan_jabatan') }}"
                                step="0.01"
                                required>
                        </div>

                        <label class="col-sm-2 col-form-label">Uang Makan / Hari</label>
                        <div class="col-sm-4">
                            <input type="number"
                                name="uang_makan_perhari"
                                class="form-control"
                                placeholder="Masukkan Uang Makan"
                                value="{{ old('uang_makan_perhari') }}"
                                step="0.01"
                                required>
                        </div>
                    </div>

                    {{-- CARD FOOTER --}}
                    <div class="card-footer text-center">
                        <button type="submit" class="btn btn-info">
                            <i class="fas fa-save"></i> SIMPAN
                        </button>
                        <a href="{{ route('jabatan.index') }}" class="btn btn-danger">
                            <i class="fas fa-times"></i> BATAL
                        </a>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
@stop