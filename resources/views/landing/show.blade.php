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
            max-height: 50vh;
            object-fit: cover;
            height: 50vh;
        }
    </style>
@endpush

@section('content')
<section class="container">
    <div class="row mt-5 gap-lg-0 gap-4">
        <div class="row px-lg-0 mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <h1>Detail Barang</h1>
                <a href="{{route('list-barang')}}">Kembali</a>
            </div>
        </div>
        <div class="col-12">
            <div class="card p-2">
                <img class="card-img-top" src="{{asset('images/' . $data->gambar ?? 'holder.js/100x180/')}}"
                    alt="{{$data->nama_barang}}" />
                <div class="card-body">
                    <div class="row d-flex-center">
                        <h4 class="card-title">{{ $data->nama_barang ?? '-'}}</h4>
                        <p class="card-text">Rp. {{$data->harga ?? '-'}} | {{$data->stok ?? '-'}} Stok</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts_bottom')

@endpush