@extends('layouts.backend')

@section('content')
    <div class="container-fluid py-4">


        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h4 class="fw-bold mb-1">
                    Tambah Data Laporan
                </h4>

                <p class="text-muted mb-0">
                    Input data Laporan
                </p>
            </div>


            <a href="{{ url()->previous() }}" class="btn btn-secondary">

                <i class="bi bi-arrow-left"></i>
                Kembali

            </a>

        </div>




        <form enctype="multipart/form-data" action="{{ route('lhp.store') }}" method="POST">

            @csrf



            {{-- Informasi LHP --}}
            <div class="card border-0 shadow-sm mb-4">


                <div class="card-header bg-primary text-white">

                    <h5 class="mb-0">
                        Informasi LHP
                    </h5>

                </div>



                <div class="card-body">


                    <div class="row">


                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Nomor Laporan
                            </label>

                            <input type="text" name="nomor_lhp"
                                class="form-control @error('nomor_lhp') is-invalid @enderror" value="{{ old('nomor_lhp') }}"
                                placeholder="Contoh: 700/LHP/2026" required>


                            @error('nomor_lhp')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>




                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Tanggal LHP
                            </label>

                            <input type="date" name="tanggal_lhp" class="form-control" value="{{ old('tanggal_lhp') }}"
                                required>

                        </div>




                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Nomor Surat Tugas
                            </label>

                            <input type="text" name="nomor_spt" class="form-control" value="{{ old('nomor_spt') }}"
                                required>

                        </div>




                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Tanggal SPT
                            </label>

                            <input type="date" name="tanggal_spt" class="form-control" value="{{ old('tanggal_spt') }}"
                                required>

                        </div>




                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Tahun PKPT
                            </label>

                            <input type="number" name="tahun_pkpt" class="form-control"
                                value="{{ old('tahun_pkpt', date('Y')) }}" required>

                        </div>
                        @if ($jenis == 'internal')
                            <input type="hidden" name="instansi_pemeriksa" value="Itkab">
                        @endif
                        @if ($jenis == 'eksternal')
                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Instansi Pemeriksa
                                </label>

                                <select name="instansi_pemeriksa" class="form-select" required>

                                    <option value="">
                                        -- Pilih Instansi Pemeriksa --
                                    </option>

                                    @foreach (\App\Models\Lhp::getInstansiPemeriksa() as $value => $label)
                                        @if ($value != 'Itkab')
                                            <option value="{{ $value }}"
                                                {{ old('instansi_pemeriksa') == $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endif
                                    @endforeach

                                </select>

                            </div>
                        @endif


                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Jumlah Dana Diawasi
                            </label>

                            <input type="text" name="jumlah_dana_diawasi" id="jumlah_dana_diawasi" class="form-control"
                                value="{{ old('jumlah_dana_diawasi') }}" placeholder="Masukkan nominal">

                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Jenis Laporan
                            </label>

                            <select name="jenis_laporan" class="form-select" required>

                                <option value="LHP">LHP</option>
                                <option value="LHA">LHA</option>
                                <option value="LHE">LHE</option>
                                <option value="LHR">LHR</option>
                                <option value="LHM">LHM</option>
                                <option value="LHT">LHT</option>
                                <option value="LHK">LHK</option>

                            </select>
                        </div>



                    </div>


                </div>


            </div>





            {{-- Entitas Pemeriksaan --}}
            <div class="card border-0 shadow-sm mb-4">


                <div class="card-header bg-info text-white">

                    <h5 class="mb-0">
                        Entitas Pemeriksaan
                    </h5>

                </div>



                <div class="card-body">


                    <div class="row">


                        <div class="col-md-6 mb-3" id="irban-group">

                            <label class="form-label">
                                Irban
                            </label>

                            <select name="irban_id" id="irban_id" class="form-select">

                                <option value="">Pilih Irban</option>

                                @foreach ($irbans as $irban)
                                    <option value="{{ $irban->id }}" @selected(old('irban_id') == $irban->id)>
                                        {{ $irban->nama_irban }}
                                    </option>
                                @endforeach

                            </select>

                        </div>

                        @if ($jenis == 'eksternal')
                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Nama Pejabat
                                </label>

                                <input type="text" name="nama_pejabat_eksternal" class="form-control"
                                    value="{{ old('nama_pejabat_eksternal') }}" placeholder="Masukkan nama pejabat">

                            </div>
                        @endif
                        @if ($jenis == 'internal')
                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Auditee / Entitas Diperiksa
                                </label>


                                <select name="auditee_id" id="auditee" class="form-select">

                                    <option value="">
                                        -- Pilih Auditee --
                                    </option>

                                    @foreach ($auditees as $auditee)
                                        <option value="{{ $auditee->id }}">

                                            {{ $auditee->nama_dinas }}

                                        </option>
                                    @endforeach

                                </select>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Pejabat yang Diperiksa
                                </label>

                                <select name="pejabat_auditee_id[]" id="pejabat" class="form-select" multiple>

                                    <option value="">
                                        Pilih Auditee terlebih dahulu
                                    </option>

                                </select>

                                <small class="text-muted">
                                    Tekan CTRL untuk memilih lebih dari satu pejabat
                                </small>

                            </div>
                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Pihak Ketiga
                                </label>


                                <select name="pihak_ketiga_id[]" class="form-select" multiple>


                                    @foreach ($pihakKetigas as $pihak)
                                        <option value="{{ $pihak->id }}">

                                            {{ $pihak->nama_perusahaan }}

                                        </option>
                                    @endforeach


                                </select>


                                <small class="text-muted">
                                    Bisa memilih lebih dari satu pihak ketiga
                                </small>

                            </div>
                        @endif



                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Objek Pemeriksaan
                            </label>


                            <div id="objek-container">


                                <div class="input-group mb-2">

                                    <input type="text" name="objek_pemeriksaan[]" class="form-control"
                                        placeholder="Masukkan objek pemeriksaan">


                                    <button type="button" class="btn btn-danger btn-remove">

                                        X

                                    </button>


                                </div>


                            </div>


                            <button type="button" class="btn btn-sm btn-primary" id="tambah-objek">

                                + Tambah Objek

                            </button>


                        </div>

                        <script>
                            document.getElementById('tambah-objek')
                                .addEventListener('click', function() {


                                    let html = `

    <div class="input-group mb-2">

        <input
            type="text"
            name="objek_pemeriksaan[]"
            class="form-control"
            placeholder="Masukkan objek pemeriksaan">


        <button
            type="button"
            class="btn btn-danger btn-remove">

            X

        </button>

    </div>

    `;


                                    document
                                        .getElementById('objek-container')
                                        .insertAdjacentHTML(
                                            'beforeend',
                                            html
                                        );


                                });



                            document.addEventListener(
                                'click',
                                function(e) {

                                    if (e.target.classList.contains('btn-remove')) {

                                        e.target
                                            .closest('.input-group')
                                            .remove();

                                    }

                                });
                        </script>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Dokumen LHP
                            </label>

                            <input type="file" name="dokumen[]" multiple class="form-control"
                                accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">

                            <small class="text-muted">
                                PDF, Word, Excel, JPG, PNG
                            </small>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Jenis Pemeriksaan
                            </label>

                            <select name="jenis_pemeriksaan" class="form-select" required>

                                <option value="">
                                    Pilih Jenis Pemeriksaan
                                </option>


                                <option value="PKPT">
                                    PKPT
                                </option>


                                <option value="PDTT">
                                    PDTT
                                </option>


                                <option value="KASUS">
                                    KASUS
                                </option>


                                <option value="KINERJA">
                                    KINERJA
                                </option>


                                <option value="KETAATAN">
                                    KETAATAN
                                </option>


                                <option value="SPI">
                                    SPI
                                </option>

                                <option value="MONEV">
                                    MONEV
                                </option>


                            </select>

                        </div>

                    </div>


                </div>


            </div>






            <div class="text-end">


                <button type="submit" class="btn btn-primary">

                    <i class="bi bi-save"></i>
                    Simpan LHP

                </button>


            </div>


        </form>


    </div>

    <script>
        const instansi = document.querySelector('select[name="instansi_pemeriksa"]');
        const irbanGroup = document.getElementById('irban-group');
        const irban = document.getElementById('irban_id');

        function toggleIrban() {

            if (!instansi) return;

            if (instansi.value === 'BPK RI' || instansi.value === 'BPKP') {

                irbanGroup.classList.add('d-none');
                irban.removeAttribute('required');
                irban.value = '';

            } else {

                irbanGroup.classList.remove('d-none');
                irban.setAttribute('required', 'required');

            }
        }

        if (instansi) {
            toggleIrban();
            instansi.addEventListener('change', toggleIrban);
        }
        const input = document.getElementById('jumlah_dana_diawasi');

        input.addEventListener('input', function() {

            let value = this.value;

            value = value.replace(/[^\d,]/g, '');

            const parts = value.split(',');

            parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');

            this.value = parts.join(',');

        });

        document.getElementById('auditee').addEventListener('change', function() {

            let auditee = this.value;

            let pejabat = document.getElementById('pejabat');

            pejabat.innerHTML =
                '<option>Memuat data...</option>';

            if (auditee == "") {
                pejabat.innerHTML =
                    '<option>Pilih Auditee terlebih dahulu</option>';

                return;
            }

            fetch('/auditee/' + auditee + '/pejabat')

                .then(response => response.json())

                .then(data => {

                    pejabat.innerHTML = '';

                    pejabat.innerHTML +=
                        '<option value="">-- Pilih Pejabat --</option>';

                    data.forEach(function(item) {

                        pejabat.innerHTML += `

                <option value="${item.id}">

                    ${item.nama}
                    (${item.jenis_jabatan})

                </option>

            `;

                    });

                });

        });
    </script>
@endsection
