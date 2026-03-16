@extends('layout.app')

@push('styles_top')
    <style>

    </style>
@endpush

@section('content')
<section class="container vh-100">
    <div class="row d-flex-center mb-3 vh-100">
        <form action="{{route('update-barang', $data->id_barang)}}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <h1>Edit Barang</h1>
            <div class="card p-4">
                <div class="row gap-2">
                    <div class="form-group col-lg-4 col-md-3 col-12">
                        <label for="id_barang" class="form-label">ID Barang</label>
                        <input type="text" class="form-control" name="id_barang" id="id_barang"
                            aria-describedby="helpId" placeholder="Masukkan ID Barang" autofocus required
                            value="{{old('id_barang', $data->id_barang)}}" />
                    </div>
                    <div class="form-group col-lg-4 col-md-3 col-12">
                        <label for="nama_barang" class="form-label">Nama Barang</label>
                        <input type="text" class="form-control" name="nama_barang" id="nama_barang"
                            aria-describedby="helpId" placeholder="Masukkan Nama Barang" autofocus required
                            value="{{old('nama_barang', $data->nama_barang)}}" />
                    </div>
                    <div class="form-group col-lg-4 col-md-3 col-12">
                        <label for="harga" class="form-label">Harga Barang</label>
                        <input type="number" class="form-control" name="harga" id="harga" aria-describedby="helpId"
                            placeholder="Masukkan Harga Barang" min="0" required
                            value="{{old('harga', $data->harga)}}" />
                    </div>
                    <div class="form-group col-lg-4 col-md-3 col-12">
                        <label for="stok" class="form-label">Stok Barang</label>
                        <input type="number" class="form-control" name="stok" id="stok" aria-describedby="helpId"
                            placeholder="Masukkan Stok Barang" required value="{{old('stok', $data->stok)}}" />
                    </div>
                    <div class="col-12 my-3">
                        <div class="mb-3">
                            <label for="gambar" class="form-label">Pilih gambar barang</label>
                            <input type="file" class="form-control" name="gambar" id="gambar" placeholder="Gambar"
                                aria-describedby="fileHelpId" required value="{{old('gambar', $data->gambar)}}" />
                        </div>
                    </div>
                    <div class="col-12 d-flex justify-content-end align-items-center">
                        <button type="submit" class="btn btn-primary w-25">Update</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection

@push('scripts_bottom')
    <script>

    </script>
@endpush