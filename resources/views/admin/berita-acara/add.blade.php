@extends('layouts.app')

@section('title', 'Tambah Berita Acara')

@section('content')
<div class="container-fluid px-4 py-0 mt-0">

    <div class="card shadow-sm border-0">
        <div class="card-body py-3">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fw-bold mb-0">Tambah Berita Acara</h3>
            </div>

            {{-- Breadcrumb --}}
            <div class="row mb-3">
                <div class="col-12">
                    <div class="bg-white border rounded-2 px-3 py-2 w-100 d-flex align-items-center">

                        <a href="{{ route('admin.dashboard') }}"
                            class="text-decoration-none text-primary">
                            Beranda
                        </a>

                        <span class="mx-2 text-muted">/</span>

                        <a href="{{ route('admin.berita-acara.index') }}"
                            class="text-decoration-none text-primary">
                            Berita Acara
                        </a>

                        <span class="mx-2 text-muted">/</span>

                        <span class="text-muted">
                            Tambah Berita Acara
                        </span>

                    </div>
                </div>
            </div>

            {{-- ERROR --}}
            @if ($errors->any())
            <div class="alert alert-danger mb-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- CARD FORM --}}
            <div class="card">

                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-plus-circle text-primary me-2"></i>
                        Form Tambah Berita Acara
                    </h4>
                </div>

                <div class="card-body">

                    <form action="{{ route('berita-acara.store') }}"
                        method="POST"
                        enctype="multipart/form-data"
                        id="beritaAcaraForm">

                        @csrf

                        <div id="tujuan-container"></div>

                        {{-- HIDDEN --}}
                        <input type="hidden" name="pembuat" value="{{ auth()->user()->id }}">
                        <input type="hidden" name="status" value="pending">
                        <input type="hidden" name="catatan" value="">
                        <input type="hidden" name="feedback" value="">
                        <input type="hidden" name="tgl_disahkan" value="">
                        <input type="hidden" name="seri_surat" value="">

                        {{-- ROW 1 --}}
                        <div class="row">

                            {{-- KODE BAGIAN --}}
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-building text-primary me-1"></i>
                                        Kode Bagian Kerja
                                        <span class="text-danger">*</span>
                                    </label>
                                    <select name="kode_bagian" class="form-control" required>
                                        <option value="">-- Pilih Bagian Kerja --</option>
                                        @foreach ($bagianKerja as $bk)
                                        <option value="{{ $bk->kode_bagian }}">
                                            {{ $bk->kode_bagian }} - {{ $bk->nama_bagian }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- TANGGAL --}}
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-calendar text-primary me-1"></i>
                                        Tanggal Berita Acara
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="date"
                                        name="tgl_dibuat"
                                        class="form-control"
                                        value="{{ now()->format('Y-m-d') }}"
                                        readonly>
                                </div>
                            </div>

                        </div>

                        {{-- ROW WAKTU --}}
                        <div class="row">

                            {{-- WAKTU MULAI --}}
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-clock text-primary me-1"></i>
                                        Waktu Mulai
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="time" name="waktu_mulai" class="form-control" required>
                                </div>
                            </div>

                            {{-- WAKTU SELESAI --}}
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-clock text-primary me-1"></i>
                                        Waktu Selesai
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="time" name="waktu_selesai" class="form-control" required>
                                </div>
                            </div>

                        </div>

                        {{-- ROW 2 --}}
                        <div class="row">

                            {{-- JUDUL --}}
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-tag text-primary me-1"></i>
                                        Judul / Perihal
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                        name="judul"
                                        class="form-control"
                                        placeholder="Masukkan judul berita acara"
                                        required>
                                </div>
                            </div>

                            {{-- PENANDATANGAN --}}
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-signature text-primary me-1"></i>
                                        Nama Penandatangan
                                        <span class="text-danger">*</span>
                                    </label>
                                    <select name="nama_bertandatangan" class="form-control" required>
                                        <option value="">-- Pilih Penandatangan --</option>
                                        @foreach ($penandatangan as $manager)
                                        <option value="{{ $manager->firstname }} {{ $manager->lastname }}">
                                            {{ $manager->firstname }} {{ $manager->lastname }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                        </div>

                        {{-- TUJUAN --}}
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-users text-primary me-1"></i>
                                        Peserta / Penerima
                                        <span class="text-danger">*</span>
                                    </label>
                                    <small class="text-danger form-text" style="font-size: x-small;">
                                        Pilih peserta atau penerima berita acara.
                                    </small>
                                    <div class="border rounded p-2" style="max-height: 300px; overflow-y: auto;">
                                        <div style="font-size: small;" id="org-tree"></div>
                                    </div>
                                    <div style="display:none;" id="selected-section" class="mt-2">
                                        <label style="font-size: small;" class="form-label">
                                            Tujuan Terpilih:
                                        </label>
                                        <div class="border rounded p-2" style="max-height: 300px; overflow-y: auto;">
                                            <ul id="selected-recipients" style="font-size: small; padding-left: 15px; margin: 0;"></ul>
                                        </div>
                                    </div>
                                    <div style="display:none; font-size: small" id="errorTujuan" class="form-control text-danger">
                                        Minimal pilih satu tujuan!
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ISI --}}
                        <div class="form-group mb-3">
                            <label class="form-label">
                                <i class="fas fa-edit text-primary me-1"></i>
                                Isi Berita Acara
                                <span class="text-danger">*</span>
                            </label>
                            <textarea
                                name="isi_berita_acara"
                                id="isi_berita_acara"
                                rows="12"
                                class="form-control"
                                placeholder="Tulis isi berita acara...">{{ old('isi_berita_acara') }}</textarea>
                        </div>

                        {{-- LAMPIRAN --}}
                        <div class="form-group mb-4">
                            <label class="form-label">
                                <i class="fas fa-paperclip text-primary me-1"></i>
                                Lampiran
                            </label>
                            <input type="file"
                                name="lampiran[]"
                                class="form-control"
                                multiple
                                accept=".pdf,.jpg,.jpeg,.png">
                            <small class="text-muted">
                                Format: PDF, JPG, JPEG, PNG. Maksimal 2MB.
                            </small>
                        </div>

                        {{-- BUTTON --}}
                        <div class="form-group">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.berita-acara.index') }}"
                                    class="btn btn-outline-secondary rounded-3">
                                    Batal
                                </a>
                                <button type="submit" class="btn btn-primary rounded-3">
                                    Simpan
                                </button>
                            </div>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')

<script>
    /*
    |--------------------------------------------------------------------------
    | JSTREE TUJUAN
    |--------------------------------------------------------------------------
    */
    $(function() {

        $('#org-tree').jstree({
                'core': {
                    'data': @json(json_decode($jsTreeData))
                },
                'plugins': ["checkbox", "search"],
                'checkbox': {
                    'three_state': false,
                    'cascade': 'none'
                }
            })

            .on('ready.jstree', function(e, data) {
                $('#org-tree li').each(function() {
                    var node = data.instance.get_node(this.id);
                    if (node && node.parent === "#") {
                        $(this).find('.jstree-checkbox').css('display', 'none');
                    }
                });
            })

            .on('changed.jstree', function(e, data) {
                let selectedNodes = data.instance.get_selected(true);
                let list = $('#selected-recipients');
                let section = $('#selected-section');

                list.empty();

                if (selectedNodes.length) {
                    selectedNodes.forEach(node => {
                        list.append(`<li>${node.text}</li>`);
                    });
                    section.show();
                } else {
                    section.hide();
                }
            });

    });

    /*
    |--------------------------------------------------------------------------
    | VALIDASI SUBMIT
    |--------------------------------------------------------------------------
    */
    $('#beritaAcaraForm').on('submit', function(e) {

        // ✅ FIX: Sync konten TinyMCE ke textarea sebelum submit
        tinymce.triggerSave();

        $('#tujuan-container').empty();

        // Validasi tujuan
        const selectedNodes = $('#org-tree').jstree('get_selected', true);

        if (selectedNodes.length === 0) {
            e.preventDefault();
            $('#errorTujuan').show();
            $('html, body').animate({
                scrollTop: $('#errorTujuan').offset().top - 100
            }, 400);
            return false;
        }

        // Validasi isi TinyMCE tidak kosong
        const isiContent = tinymce.get('isi_berita_acara').getContent({
            format: 'text'
        }).trim();

        if (isiContent === '') {
            e.preventDefault();
            tinymce.get('isi_berita_acara').focus();
            alert('Isi Berita Acara tidak boleh kosong!');
            return false;
        }

        selectedNodes.forEach(node => {
            $('#tujuan-container').append(
                `<input type="hidden" name="tujuan[]" value="${node.id}">`
            );
            $('#tujuan-container').append(
                `<input type="hidden" name="tujuanString[]" value="${node.text}">`
            );
        });

    });

    /*
    |--------------------------------------------------------------------------
    | TINYMCE
    |--------------------------------------------------------------------------
    */
    tinymce.init({
        selector: '#isi_berita_acara',
        height: 500,
        menubar: true,
        plugins: [
            'advlist',
            'autolink',
            'lists',
            'link',
            'image',
            'table',
            'code',
            'wordcount'
        ],
        toolbar: 'undo redo | fontfamily fontsize | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist | table | code',
        branding: false,
        promotion: false,

        // ✅ FIX: Hapus atribut required dari textarea asli
        // agar validasi browser tidak memblokir submit
        setup: function(editor) {
            editor.on('init', function() {
                $('#isi_berita_acara').removeAttr('required');
            });
        }
    });
</script>

@endpush