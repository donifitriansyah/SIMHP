@extends('layouts.backend')

@section('content')
    <div class="container-fluid py-4">


        <div class="d-flex justify-content-between align-items-center mb-4">


            <div>

                <h4 class="fw-bold mb-1">
                    Tambah Rekomendasi
                </h4>


                <p class="text-muted mb-0">
                    Tambah rekomendasi untuk Temuan Nomor {{ $temuan->nomor_temuan }}
                </p>

            </div>



            <a href="{{ route('lhp.show', $temuan->lhp_id) }}" class="btn btn-secondary">

                <i class="bi bi-arrow-left"></i>
                Kembali

            </a>


        </div>






        <form action="{{ route('rekomendasi.store', $temuan->id) }}" method="POST">

            @csrf




            <div class="card border-0 shadow-sm">



                <div class="card-header bg-primary text-white">

                    <h5 class="mb-0">
                        Form Rekomendasi
                    </h5>

                </div>




                <div class="card-body">


                    <div class="row">



                        {{-- Uraian Rekomendasi --}}

                        <div class="col-md-12 mb-3">

                            <label class="form-label">
                                Uraian Rekomendasi
                            </label>

                            <div id="editor_rekomendasi" style="height: 200px;">
                                {!! old('uraian_rekomendasi') !!}
                            </div>

                            <input type="hidden" name="uraian_rekomendasi" id="uraian_rekomendasi"
                                value="{{ old('uraian_rekomendasi') }}">

                            @error('uraian_rekomendasi')
                                <div class="text-danger small">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <link href="https://cdn.jsdelivr.net/npm/quill@2/dist/quill.snow.css" rel="stylesheet">

                        <script src="https://cdn.jsdelivr.net/npm/quill@2/dist/quill.js"></script>

                        <script>
                            const quill = new Quill('#editor_rekomendasi', {
                                theme: 'snow',
                                placeholder: 'Masukkan uraian rekomendasi...',
                                modules: {
                                    toolbar: [
                                        ['bold', 'italic', 'underline'],
                                        
                                    ]
                                }
                            });

                            // Isi editor dari old input
                            const oldValue = document.getElementById('uraian_rekomendasi').value;

                            if (oldValue) {
                                quill.clipboard.dangerouslyPasteHTML(oldValue);
                            }

                            // Simpan isi editor ke hidden input saat form dikirim
                            const form = document.getElementById('uraian_rekomendasi').closest('form');

                            form.addEventListener('submit', function() {
                                document.getElementById('uraian_rekomendasi').value =
                                    quill.root.innerHTML;
                            });
                        </script>


                        {{-- Nilai Finansial --}}

                        <div class="col-md-6 mb-3">


                            <label class="form-label">
                                Nilai Finansial
                            </label>


                            <input type="text" name="nilai_finansial" id="nilai_finansial" class="form-control"
                                value="{{ old('nilai_finansial') }}" placeholder="Contoh: 50.000.000">




                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Kewajiban Setor Pajak
                            </label>

                            <input type="text" name="nilai_pajak" id="nilai_pajak" class="form-control"
                                value="{{ old('nilai_pajak') }}">

                        </div>



                    </div>



                </div>





                <div class="card-footer text-end">


                    <button type="submit" class="btn btn-primary">


                        <i class="bi bi-save"></i>

                        Simpan Rekomendasi


                    </button>


                </div>



            </div>



        </form>



    </div>





    <script>
        function formatRupiah(input) {

            input.addEventListener('input', function() {

                let value = this.value;

                value = value.replace(/[^\d,]/g, '');

                const parts = value.split(',');

                parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');

                this.value = parts.join(',');

            });

        }


        const nilaiFinansial = document.getElementById('nilai_finansial');
        const nilaiPajak = document.getElementById('nilai_pajak');


        if (nilaiFinansial) {
            formatRupiah(nilaiFinansial);
        }


        if (nilaiPajak) {
            formatRupiah(nilaiPajak);
        }
    </script>
@endsection
