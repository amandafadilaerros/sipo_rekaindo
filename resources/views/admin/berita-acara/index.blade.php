@extends('layouts.app')

@section('title', 'Berita Acara')

@section('content')
<div class="container-fluid px-4 py-0 mt-0">

    <div class="card shadow-sm border-0">
        <div class="card-body py-3">

            <h3 class="fw-bold mb-3">Berita Acara</h3>

            {{-- Breadcrumb --}}
            <div class="row mb-3">
                <div class="col-12">
                    <div class="bg-white border rounded-2 px-3 py-2 w-100 d-flex align-items-center">
                        <a href="{{ route('admin.dashboard') }}"
                            class="text-decoration-none text-primary">
                            Beranda
                        </a>

                        <span class="text-muted ms-1">
                            / Berita Acara
                        </span>
                    </div>
                </div>
            </div>

            {{-- FILTER --}}
            <form class="row g-2 align-items-center"
                method="GET"
                action="{{ route('admin.berita-acara.index') }}">

                {{-- Per Page --}}
                <div class="col-auto">
                    <select name="per_page"
                        class="form-select rounded-3"
                        style="max-width:100px;"
                        onchange="this.form.submit()">

                        <option value="10"
                            {{ request('per_page') == 10 ? 'selected' : '' }}>
                            10
                        </option>

                        <option value="25"
                            {{ request('per_page') == 25 ? 'selected' : '' }}>
                            25
                        </option>

                        <option value="50"
                            {{ request('per_page') == 50 ? 'selected' : '' }}>
                            50
                        </option>

                        <option value="100"
                            {{ request('per_page') == 100 ? 'selected' : '' }}>
                            100
                        </option>

                    </select>
                </div>

                {{-- Status --}}
                <div class="col-12 col-md-auto">

                    <select class="form-select rounded-3"
                        name="status">

                        <option value="">
                            Status
                        </option>

                        <option value="pending"
                            {{ request('status') == 'pending' ? 'selected' : '' }}>
                            Diproses
                        </option>

                        <option value="correction"
                            {{ request('status') == 'correction' ? 'selected' : '' }}>
                            Dikoreksi
                        </option>

                        <option value="approve"
                            {{ request('status') == 'approve' ? 'selected' : '' }}>
                            Diterima
                        </option>

                        <option value="reject"
                            {{ request('status') == 'reject' ? 'selected' : '' }}>
                            Ditolak
                        </option>

                    </select>

                </div>

                {{-- Search --}}
                <div class="col-12 col-md">

                    <div class="input-group">

                        <span class="input-group-text rounded-start-3">
                            <i class="fas fa-search"></i>
                        </span>

                        <input type="text"
                            class="form-control rounded-end-3"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari berita acara">

                    </div>

                </div>

                {{-- BUTTON --}}
                <div class="col-12 col-md-auto">

                    <button type="submit"
                        class="btn btn-primary rounded-3">

                        <i class="fas fa-filter me-1"></i>
                        Filter

                    </button>

                    <a href="{{ route('admin.berita-acara.add') }}"
                        class="btn rounded-3 text-white"
                        style="background-color:#1E4178; border-color:#1E4178;">

                        <i class="fas fa-plus me-1"></i>
                        Tambah Berita Acara

                    </a>

                </div>

            </form>

            {{-- TABLE --}}
            <div class="table-responsive mt-3">

                <table class="table table-bordered custom-table-bagian">

                    <thead>

                        <tr>

                            <th class="text-center" style="width:5%;">
                                No
                            </th>

                            <th class="text-center" style="width:20%;">
                                Perihal
                            </th>

                            <th class="text-center" style="width:12%;">
                                Tanggal Masuk
                            </th>

                            <th class="text-center" style="width:20%;">
                                Dokumen
                            </th>

                            <th class="text-center" style="width:12%;">
                                Tanggal Disahkan
                            </th>

                            <th class="text-center" style="width:10%;">
                                Kode Bagian
                            </th>

                            <th class="text-center" style="width:13%;">
                                Tujuan
                            </th>

                            <th class="text-center" style="width:8%;">
                                Status
                            </th>

                            <th class="text-center" style="width:10%;">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($beritaAcaras as $index => $berita)

                        <tr>

                            {{-- NO --}}
                            <td class="text-center">

                                {{ ($beritaAcaras->firstItem() ?? 0) + $index }}

                            </td>

                            {{-- JUDUL --}}
                            <td
                                class="
                                        {{ $berita->final_status == 'reject' ? 'text-danger' : '' }}
                                        {{ $berita->final_status == 'approve' ? 'text-success' : '' }}
                                        {{ $berita->final_status == 'correction' ? 'text-warning' : '' }}
                                    "

                                style="
                                        {{ $berita->final_status == 'pending'
                                            ? 'color:#0dcaf0;'
                                            : '' }}
                                    ">

                                {{ Str::limit($berita->judul, 40, '...') }}

                            </td>

                            {{-- TANGGAL DIBUAT --}}
                            <td class="text-center">

                                {{ \Carbon\Carbon::parse($berita->tgl_dibuat)->format('d-m-Y') }}

                            </td>

                            {{-- NOMOR --}}
                            <td>

                                {{ $berita->nomor_berita_acara ?? '-' }}

                            </td>

                            {{-- DISAHKAN --}}
                            <td class="text-center">

                                {{ $berita->tgl_disahkan
                                        ? \Carbon\Carbon::parse($berita->tgl_disahkan)->format('d-m-Y')
                                        : '-'
                                    }}

                            </td>

                            {{-- KODE BAGIAN --}}
                            <td class="text-center">

                                {{ $berita->kode_bagian ?? '-' }}

                            </td>

                            {{-- TUJUAN --}}
                            <td>

                                {{ Str::limit($berita->tujuan_string, 40, '...') }}

                            </td>

                            {{-- STATUS --}}
                            <td class="text-center">

                                @if ($berita->final_status == 'reject')

                                <span class="badge bg-danger">
                                    Ditolak
                                </span>

                                @elseif ($berita->final_status == 'pending')

                                <span class="badge bg-info">
                                    Diproses
                                </span>

                                @elseif ($berita->final_status == 'correction')

                                <span class="badge bg-warning">
                                    Dikoreksi
                                </span>

                                @elseif ($berita->final_status == 'approve')

                                <span class="badge bg-success">
                                    Diterima
                                </span>

                                @else

                                <span class="badge bg-secondary">
                                    -
                                </span>

                                @endif

                            </td>

                            {{-- AKSI --}}
                            <td class="text-center">

                                <div class="d-flex justify-content-center gap-2">

                                    {{-- DETAIL --}}
                                    <button
                                        title="Detail"
                                        class="btn btn-sm rounded-circle text-white border-0 bg-info"
                                        style="
                                                width:30px;
                                                height:30px;
                                                display:flex;
                                                align-items:center;
                                                justify-content:center;
                                            "

                                        onclick="
                                                window.location.href='{{ route('view.berita-acaraAdmin', ['id' => $berita->id_berita_acara]) }}'
                                            ">

                                        <i class="fas fa-eye"></i>

                                    </button>

                                    {{-- EDIT --}}
                                    @if (
                                    $berita->final_status == 'pending'
                                    || $berita->final_status == 'correction'
                                    )

                                    @if (Auth::id() == $berita->pembuat)

                                    <button
                                        type="button"
                                        class="btn btn-sm rounded-circle text-white border-0 bg-secondary"

                                        style="
                                                        width:30px;
                                                        height:30px;
                                                        display:flex;
                                                        align-items:center;
                                                        justify-content:center;
                                                    "

                                        onclick="
                                                        window.location.href='{{ route('berita-acara.edit', ['id' => $berita->id_berita_acara]) }}'
                                                    ">

                                        <i class="fa-solid fa-pencil"></i>

                                    </button>

                                    @endif

                                    @endif

                                </div>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="9" class="text-center">

                                Belum ada berita acara.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="d-flex justify-content-end mt-3">

                {{ $beritaAcaras
                    ->onEachSide(1)
                    ->appends(request()->query())
                    ->links('pagination::bootstrap-5')
                }}

            </div>

        </div>
    </div>
</div>
@endsection