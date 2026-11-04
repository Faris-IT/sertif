@extends('layouts.app')

@section('title', 'Ajukan Layanan')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="mb-4">
                    <a href="{{ route('services.show', $service) }}" class="text-decoration-none">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke detail layanan
                    </a>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <h1 class="h3 fw-bold mb-2">Form Pengajuan Layanan</h1>
                        <p class="text-muted mb-4">
                            Layanan yang diajukan:
                            <strong>{{ $service->name }}</strong>
                        </p>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Periksa kembali input Anda:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('subscriptions.store', $service) }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="customer_name" class="form-label">Nama lengkap</label>
                                <input
                                    type="text"
                                    name="customer_name"
                                    id="customer_name"
                                    class="form-control"
                                    value="{{ old('customer_name', auth()->user()->name) }}"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Nomor telepon</label>
                                <input
                                    type="text"
                                    name="phone"
                                    id="phone"
                                    class="form-control"
                                    value="{{ old('phone') }}"
                                    placeholder="Contoh: 08xxxxxxxxxx"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label for="installation_address" class="form-label">
                                    Alamat pemasangan
                                </label>
                                <textarea
                                    name="installation_address"
                                    id="installation_address"
                                    class="form-control"
                                    rows="4"
                                    required
                                >{{ old('installation_address') }}</textarea>
                            </div>

                            <div class="mb-4">
                                <label for="notes" class="form-label">
                                    Catatan tambahan <span class="text-muted">(opsional)</span>
                                </label>
                                <textarea
                                    name="notes"
                                    id="notes"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Tuliskan informasi tambahan jika ada"
                                >{{ old('notes') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-2"></i>Kirim Pengajuan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection