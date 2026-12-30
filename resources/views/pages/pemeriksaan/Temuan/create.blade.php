@extends('layouts.backend')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/quill@2/dist/quill.snow.css" rel="stylesheet">

    <style>
        #editor_temuan {
            width: 100%;
            height: auto;
            min-height: 150px;
            background: white;
        }

        #editor_temuan .ql-editor {
            min-height: 150px;
            box-sizing: border-box;
            line-height: 1.6;
            font-size: 14px;
            overflow-y: auto;
        }

        #editor_temuan .ql-container {
            height: auto;
        }

        #editor_temuan .ql-editor p {
            margin-bottom: 8px;
        }

        /* Memberikan jarak dengan form berikutnya */
        #editor_temuan+input {
            margin-bottom: 15px;
        }
    </style>
    <div class="container-fluid py-4">


        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h4 class="fw-bold mb-1">
                    Tambah Temuan Pemeriksaan
                </h4>

                <p class="text-muted mb-0">
                    Input temuan untuk LHP Nomor {{ $lhp->nomor_lhp }}
                </p>
            </div>


            <a href="{{ route('lhp.show', $lhp->id) }}" class="btn btn-secondary">

                <i class="bi bi-arrow-left"></i>
                Kembali

            </a>

        </div>





        <form action="{{ route('temuan.store', $lhp->id) }}" method="POST">

            @csrf



            <div class="card border-0 shadow-sm">


                <div class="card-header bg-danger text-white">

                    <h5 class="mb-0">
                        Form Temuan
                    </h5>

                </div>



                <div class="card-body">


                    <div class="row">

                        {{-- Nomor Temuan --}}

                        <input type="text" class="form-control" value="Otomatis" hidden>


                        {{-- Nama Pelaku --}}

                        <div class="col-md-6 mb-3">


                            <label class="form-label">
                                Nama Pelaku
                            </label>


                            <input type="text" name="nama_pelaku" class="form-control" value="{{ old('nama_pelaku') }}"
                                placeholder="Nama pelaku (opsional)">


                        </div>

                        {{-- Uraian Temuan --}}

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Uraian Penyebab</label>

                            <div id="editor_temuan" style="min-height: 150px;">
                                {!! old('uraian_temuan') !!}
                            </div>

                            <input type="hidden" name="uraian_temuan" id="uraian_temuan"
                                value="{{ old('uraian_temuan') }}">
                        </div>

                        {{-- Administrasi --}}

                        <div class="col-md-6 mb-3">


                            <label class="form-label">
                                Temuan Administrasi
                            </label>


                            <textarea name="administrasi" class="form-control" rows="4" placeholder="Masukkan temuan administrasi">{{ old('administrasi') }}</textarea>


                        </div>

                        {{-- Nilai Kerugian --}}

                        <div class="col-md-6 mb-3">


                            <label class="form-label">Nilai Kerugian</label>
                            <input type="text" name="nilai_kerugian" id="nilai_kerugian" class="form-control"
                                value="{{ old('nilai_kerugian') }}"
                                placeholder="Contoh: 50.000.000,00 / Kosongkan jika tidak ada kerugian">



                        </div>

                        {{-- Jenis Detail Finansial --}}
                        <div class="col-md-12 mb-3">

                            <label class="form-label">
                                Detail Temuan Finansial
                            </label>

                            <select name="jenis_finansial" id="jenis_finansial" class="form-select">

                                <option value="">Tidak Ada</option>

                                <option value="pns">PNS</option>

                                <option value="perangkat_desa">Perangkat Desa</option>

                                <option value="penyedia">Penyedia</option>

                                <option value="pihak_lain">Pihak Lain</option>

                            </select>

                        </div>


                        {{-- Detail Finansial --}}
                        <div class="col-md-12" id="detail_finansial" style="display:none">


                            <div class="card border">

                                <div class="card-header bg-light">

                                    <strong>
                                        Detail Nilai Temuan
                                    </strong>

                                    <button type="button" class="btn btn-success btn-sm float-end" id="tambah_detail">

                                        <i class="bi bi-plus"></i>
                                        Tambah

                                    </button>

                                </div>


                                <div class="card-body">


                                    <div id="list_detail">


                                    </div>


                                </div>


                            </div>


                        </div>



                    </div>


                </div>




                <div class="card-footer text-end">


                    <button type="submit" class="btn btn-primary">


                        <i class="bi bi-save"></i>

                        Simpan Temuan


                    </button>


                </div>



            </div>


        </form>



    </div>

    <script src="https://cdn.jsdelivr.net/npm/quill@2/dist/quill.js"></script>

    <script>
        const quillTemuan = new Quill('#editor_temuan', {
            theme: 'snow',
            placeholder: 'Masukkan uraian penyebab...',
            modules: {
                toolbar: [
                    ['bold', 'italic', 'underline'],
                    [{
                        list: 'ordered'
                    }, {
                        list: 'bullet'
                    }],
                    [{
                        indent: '-1'
                    }, {
                        indent: '+1'
                    }],
                    ['clean']
                ]
            }
        });

        // Ambil nilai lama jika validasi sebelumnya gagal
        const nilaiLama = document.getElementById('uraian_temuan').value;

        if (nilaiLama) {
            quillTemuan.root.innerHTML = nilaiLama;
        }

        // Sinkronisasi setiap kali editor berubah
        quillTemuan.on('text-change', function() {
            document.getElementById('uraian_temuan').value =
                quillTemuan.root.innerHTML;
        });

        // Pastikan nilai tersimpan sebelum form dikirim
        const formTemuan = document.getElementById('formTemuan');

        formTemuan.addEventListener('submit', function() {
            document.getElementById('uraian_temuan').value =
                quillTemuan.root.innerHTML;
        });
    </script>
    <script>
        const pegawais = @json($pegawais);
        const perangkatDesas = @json($perangkatDesas);
        const pihakKetigas = @json($pihakKetigas);
        const pihakLains = @json($pihakLains);



        /*
        |--------------------------------------------------------------------------
        | FORMAT ANGKA INDONESIA
        |--------------------------------------------------------------------------
        */

        function formatAngka(input) {

            let value = input.value;

            // Izinkan angka dan koma
            value = value.replace(/[^\d,]/g, '');

            // Ambil posisi koma pertama
            const posisiKoma = value.indexOf(',');

            let angka;
            let desimal = '';

            if (posisiKoma !== -1) {
                angka = value.substring(0, posisiKoma);
                desimal = value.substring(posisiKoma + 1)
                    .replace(/,/g, '')
                    .slice(0, 2);
            } else {
                angka = value;
            }

            // Format ribuan
            angka = angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

            // Gabungkan kembali
            input.value = posisiKoma !== -1 ?
                angka + ',' + desimal :
                angka;
        }


        /*
        |--------------------------------------------------------------------------
        | NILAI KERUGIAN
        |--------------------------------------------------------------------------
        */

        const inputKerugian = document.getElementById('nilai_kerugian');

        if (inputKerugian) {

            inputKerugian.addEventListener('input', function() {
                formatAngka(this);
            });

        }


        /*
        |--------------------------------------------------------------------------
        | PILIH JENIS DETAIL FINANSIAL
        |--------------------------------------------------------------------------
        */

        const jenisFinansial = document.getElementById('jenis_finansial');
        const detailBox = document.getElementById('detail_finansial');
        const listDetail = document.getElementById('list_detail');
        const tombolTambah = document.getElementById('tambah_detail');


        jenisFinansial.addEventListener('change', function() {

            if (this.value) {

                detailBox.style.display = 'block';

                listDetail.innerHTML = '';

                tambahBaris();

            } else {

                detailBox.style.display = 'none';

                listDetail.innerHTML = '';

            }

        });


        /*
        |--------------------------------------------------------------------------
        | TAMBAH DETAIL FINANSIAL
        |--------------------------------------------------------------------------
        */

        tombolTambah.addEventListener('click', function() {

            tambahBaris();

        });


        function tambahBaris() {

            let jenis = jenisFinansial.value;

            let html = '';

            // PNS
            if (jenis === 'pns') {

                let optionPegawai = '<option value="">Pilih Pegawai</option>';

                pegawais.forEach(function(item) {

                    optionPegawai += `
                <option value="${item.id}">
                    ${item.nama} - ${item.skpd ? item.skpd.nama_skpd : '-'}
                </option>
            `;

                });

                html = `
            <div class="row mb-3 detail-row">

                <div class="col-md-7">
                    <label>Pegawai</label>

                    <select
                        name="detail_finansial[pegawai_id][]"
                        class="form-select"
                        required>

                        ${optionPegawai}

                    </select>
                </div>

                <div class="col-md-4">
                    <label>Nilai Temuan</label>

                    <input
                        type="text"
                        name="detail_finansial[nilai][]"
                        class="form-control"
                        inputmode="decimal"
                        placeholder="Contoh: 2.000.000,22">
                </div>

                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-danger hapus-detail">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>

            </div>
        `;

            }

            // PERANGKAT DESA
            else if (jenis === 'perangkat_desa') {

                let option = '<option value="">Pilih Perangkat Desa</option>';

                perangkatDesas.forEach(function(item) {

                    option += `
                <option value="${item.id}">
                    ${item.nama} - ${item.jabatan}
                </option>
            `;

                });

                html = `
            <div class="row mb-3 detail-row">

                <div class="col-md-7">
                    <label>Perangkat Desa</label>

                    <select
                        name="detail_finansial[perangkat_desa_id][]"
                        class="form-select"
                        required>

                        ${option}

                    </select>
                </div>

                <div class="col-md-4">
                    <label>Nilai Temuan</label>

                    <input
                        type="text"
                        name="detail_finansial[nilai][]"
                        class="form-control"
                        inputmode="decimal"
                        placeholder="Contoh: 2.000.000,22">
                </div>

                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-danger hapus-detail">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>

            </div>
        `;

            }

            // PIHAK LAIN
            else if (jenis === 'pihak_lain') {

                let option = '<option value="">Pilih Pihak Lain</option>';

                pihakLains.forEach(function(item) {

                    option += `
                <option value="${item.id}">
                    ${item.nama}
                </option>
            `;

                });

                html = `
            <div class="row mb-3 detail-row">

                <div class="col-md-7">
                    <label>Pihak Lain</label>

                    <select
                        name="detail_finansial[pihak_lain_id][]"
                        class="form-select"
                        required>

                        ${option}

                    </select>
                </div>

                <div class="col-md-4">
                    <label>Nilai Temuan</label>

                    <input
                        type="text"
                        name="detail_finansial[nilai][]"
                        class="form-control"
                        inputmode="decimal"
                        placeholder="Contoh: 2.000.000,22">
                </div>

                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-danger hapus-detail">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>

            </div>
        `;

            }

            // PENYEDIA
            else if (jenis === 'penyedia') {

                let optionPihak = '<option value="">Pilih Penyedia</option>';

                pihakKetigas.forEach(function(item) {

                    optionPihak += `
                <option value="${item.id}">
                    ${item.nama_perusahaan}
                </option>
            `;

                });

                html = `
            <div class="row mb-3 detail-row">

                <div class="col-md-7">
                    <label>Nama Penyedia</label>

                    <select
                        name="detail_finansial[pihak_ketiga_id][]"
                        class="form-select"
                        required>

                        ${optionPihak}

                    </select>
                </div>

                <div class="col-md-4">
                    <label>Nilai Temuan</label>

                    <input
                        type="text"
                        name="detail_finansial[nilai][]"
                        class="form-control"
                        inputmode="decimal"
                        placeholder="Contoh: 2.000.000,22">
                </div>

                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-danger hapus-detail">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>

            </div>
        `;

            }

            listDetail.insertAdjacentHTML('beforeend', html);

        }


        /*
        |--------------------------------------------------------------------------
        | FORMAT NILAI DETAIL FINANSIAL
        |--------------------------------------------------------------------------
        */

        document.addEventListener('input', function(e) {

            if (e.target.matches('input[name="detail_finansial[nilai][]"]')) {

                formatAngka(e.target);

            }

        });


        /*
        |--------------------------------------------------------------------------
        | HAPUS BARIS DETAIL
        |--------------------------------------------------------------------------
        */

        document.addEventListener('click', function(e) {

            const tombolHapus = e.target.closest('.hapus-detail');

            if (tombolHapus) {

                tombolHapus.closest('.detail-row').remove();

            }

        });
    </script>
@endsection
