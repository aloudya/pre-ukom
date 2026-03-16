@extends('layout.app')

@push('styles_top')
    <style>
        .card-wrapper {
            /* width: 100%; */
            max-width: 100%;
        }

        .card {
            width: 100%;
            max-width: 100%;
            height: auto;
            border: 0;
        }

        .card img.card-img-top {
            width: 100%;
            max-height: 30vh;
            object-fit: cover;
            height: 30vh;
        }

        .card .card-text {
            font-size: 0.9em;
        }
    </style>
@endpush

@section('content')
<section class="container">
    <div class="row d-flex align-items-center justify-content-lg-start justify-content-center mt-4">
        <h1 class="text-center">Welcome!</h1>
    </div>

    <div class="row mt-5 gap-lg-0 gap-4">
        <div class="row px-lg-0 mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <h1>Daftar Menu</h1>
                <button class="btn btn-success rounded-2 w-25"><a href="{{route('tambah-barang')}}"
                        class="text-white">Tambah Barang
                        +</a></button>
            </div>
        </div>
        @if ($data->isEmpty())
            <p>Tidak ada barang yang tersedia</p>
        @else
            @foreach ($data as $datas)
                <div class="col-lg-4 col-md-6 col-12 mb-4">
                    <div class="card p-2">
                        <img class="card-img-top" src="{{asset('images/' . $datas->gambar ?? 'holder.js/100x180/')}}"
                            alt="{{$datas->nama_barang}}" />
                        <div class="card-body">
                            <div class="row d-flex-center">
                                <div class="col-lg-8 col-12">
                                    <h4 class="card-title">{{ $datas->nama_barang ?? '-'}}</h4>
                                    <p class="card-text">Rp. {{$datas->harga ?? '-'}} | {{$datas->stok ?? '-'}} Stok |
                                        ID: {{ $datas->id_barang ?? '-'}}</p>
                                </div>
                                <div class="col-lg-4 col-12 d-flex justify-content-end align-items-center">
                                    <div class="btn-group flex-column gap-2">
                                        <button class="btn btn-warning rounded-2"><a
                                                href="{{route('detail-barang', $datas->id_barang)}}"
                                                class="text-white">Detail</a></button>
                                        <button class="btn btn-primary rounded-2"><a
                                                href="{{route('edit-barang', $datas->id_barang)}}"
                                                class="text-white">Edit</a></button>
                                        <form action="{{route('hapus-barang', $datas->id_barang)}}" method="post">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger rounded-2" type="submit"
                                                onclick="return confirm('Anda yakin ingin menghapus barang ini?');">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
    <!-- <div class=" table-responsive">
                                        <table class="table table-light">
                                            <thead>

                                                <tr>
                                                    <th scope="col">No</th>
                                                    <th scope="col">Nama Barang</th>
                                                    <th scope="col">Harga</th>
                                                    <th scope="col">Stok</th>
                                                    <th scope="col">Gambar</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data as $datas)
                                                    <tr class="">
                                                        <td scope="row">{{ $datas->id_barang }}</td>
                                                        <td>{{ $datas->nama_barang }}</td>
                                                        <td>{{ $datas->harga }}</td>
                                                        <td>{{ $datas->stok }}</td>
                                                        <td>{{ $datas->gambar }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                            </div> -->
    </div>
</section>
@endsection

@push('scripts_bottom')

@endpush