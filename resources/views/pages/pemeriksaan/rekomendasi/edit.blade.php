
@extends('layouts.backend')

@section('content')
    <div class="container-fluid py-4">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">
                    Edit Rekomendasi
                </h4>

                <p class="text-muted mb-0">
                    Perbarui rekomendasi Temuan Nomor
                    {{ $rekomendasi->temuan->nomor_temuan }}
                </p>
            </div>

            <a href="{{ route('lhp.show', $rekomendasi->temuan->lhp_id) }}"
                class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>
        </div>

        {{-- Form Edit --}}
        <form action="{{ route('rekomendasi.update', $rekomendasi->id) }}"
            method="POST" id="formRekomendasi">

            @csrf
            @method('PUT')

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-warning">
                    <h5 class="mb-0">
                        Form Edit Rekomendasi
                    </h5>
                </div>

                <div class="card-body">
                    <div class="row">

                        {{-- Uraian Rekomendasi --}}
                        <div class="col-md-12 mb-3">

                            <label class="form-label">
                                Uraian Rekomendasi
                            </label>

                            <div id="editor_rekomendasi"
                                style="height: 200px; background-color: #fff;">
                            </div>

                            <input
                                type="hidden"
                                name="uraian_rekomendasi"
                                id="uraian_rekomendasi"
                                value="{{ old('uraian_rekomendasi', $rekomendasi->uraian_rekomendasi) }}"
                            >

                            @error('uraian_rekomendasi')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Nilai Finansial --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Nilai Finansial
                            </label>

                            <input
                                type="text"
                                name="nilai_finansial"
                                id="nilai_finansial"
                                class="form-control"
                                inputmode="decimal"
                                placeholder="Contoh: 50.000.000,00 / Kosongkan jika tidak ada"
                                value="{{ old('nilai_finansial', $rekomendasi->nilai_finansial !== null ? number_format($rekomendasi->nilai_finansial, 2, ',', '.') : '') }}"
                            >

                        </div>

                        {{-- Nilai Pajak --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Kewajiban Setor Pajak
                            </label>

                            <input
                                type="text"
                                name="nilai_pajak"
                                id="nilai_pajak"
                                class="form-control"
                                inputmode="decimal"
                                placeholder="Contoh: 50.000.000,00 / Kosongkan jika tidak ada"
                                value="{{ old('nilai_pajak', $rekomendasi->nilai_pajak !== null ? number_format($rekomendasi->nilai_pajak, 2, ',', '.') : '') }}"
                            >

                        </div>

                    </div>
                </div>

                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-save"></i>
                        Update Rekomendasi
                    </button>
                </div>

            </div>
        </form>
    </div>
    <link href="https://cdn.jsdelivr.net/npm/quill@2/dist/quill.snow.css"
        rel="stylesheet">
        <style>

        #editor_rekomendasi {
            background: #fff;
        }

        #editor_rekomendasi .ql-editor {
            min-height: 200px;
            font-size: 14px;
            line-height: 1.6;
        }

        #editor_rekomendasi .ql-editor p {
            margin-bottom: 8px;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/quill@2/dist/quill.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            /*
            |--------------------------------------------------------------------------
            | QUILL EDITOR
            |--------------------------------------------------------------------------
            */

            const hidden = document.getElementById('uraian_rekomendasi');
            const editorElement = document.getElementById('editor_rekomendasi');
            const form = document.getElementById('formRekomendasi');

            if (hidden && editorElement && form) {

                if (typeof Quill !== 'undefined') {

                    const quill = new Quill(editorElement, {
                        theme: 'snow',
                        placeholder: 'Masukkan uraian rekomendasi...',
                        modules: {
                            toolbar: [
                                ['bold', 'italic', 'underline'],
                                [
                                    { list: 'ordered' },
                                    { list: 'bullet' }
                                ],
                                [
                                    { align: [] }
                                ],
                                ['clean']
                            ]
                        }
                    });

                    // Muat HTML dari database tanpa mengubah struktur paragraf
                    const content = hidden.value;

                    if (content && content.trim() !== '') {
                        quill.root.innerHTML = content;
                    }

                    // Sinkronisasi sebelum form dikirim
                    form.addEventListener('submit', function() {
                        hidden.value = quill.root.innerHTML;
                    });

                } else {
                    console.error('Quill belum berhasil dimuat.');
                }
            }


            /*
            |--------------------------------------------------------------------------
            | FORMAT NILAI FINANSIAL DAN PAJAK
            |--------------------------------------------------------------------------
            */

            function formatRupiahInput(input) {

                if (!input) return;

                input.addEventListener('input', function() {

                    let value = this.value.replace(/[^\d,]/g, '');

                    const parts = value.split(',');

                    // Format ribuan
                    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');

                    // Maksimal dua angka desimal
                    if (parts.length > 1) {
                        parts[1] = parts[1].slice(0, 2);
                    }

                    this.value = parts.slice(0, 2).join(',');

                });

            }

            formatRupiahInput(document.getElementById('nilai_finansial'));
            formatRupiahInput(document.getElementById('nilai_pajak'));

        });
    </script>
@endsection


