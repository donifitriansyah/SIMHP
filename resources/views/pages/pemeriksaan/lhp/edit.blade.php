@extends('layouts.backend')

@section('content')
    <div class="container-fluid py-4">


        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h4 class="fw-bold mb-1">
                    Edit Data LHP
                </h4>

                <p class="text-muted mb-0">
                    Perbarui data laporan hasil pemeriksaan
                </p>
            </div>


            <a href="{{ $lhp->instansi_pemeriksa == 'Itkab' ? route('pemeriksaan.internal') : route('pemeriksaan.eksternal') }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </div>




        <form enctype="multipart/form-data" action="{{ route('lhp.update', $lhp->id) }}" method="POST">

            @csrf
            @method('PUT')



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
                                Nomor LHP
                            </label>


                            <input type="text" name="nomor_lhp" class="form-control"
                                value="{{ old('nomor_lhp', $lhp->nomor_lhp) }}" required>

                        </div>




                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Tanggal LHP
                            </label>


                            <input type="date" name="tanggal_lhp" class="form-control"
                                value="{{ old('tanggal_lhp', $lhp->tanggal_lhp) }}" required>

                        </div>




                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Nomor Surat Tugas (SPT)
                            </label>


                            <input type="text" name="nomor_spt" class="form-control"
                                value="{{ old('nomor_spt', $lhp->nomor_spt) }}" required>

                        </div>




                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Tanggal SPT
                            </label>


                            <input type="date" name="tanggal_spt" class="form-control"
                                value="{{ old('tanggal_spt', $lhp->tanggal_spt) }}" required>

                        </div>




                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Tahun PKPT
                            </label>


                            <input type="number" name="tahun_pkpt" class="form-control"
                                value="{{ old('tahun_pkpt', $lhp->tahun_pkpt) }}" required>

                        </div>




                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Jumlah Dana Diawasi
                            </label>


                            <input type="text" name="jumlah_dana_diawasi" id="jumlah_dana_diawasi" class="form-control"
                                value="{{ number_format($lhp->jumlah_dana_diawasi, 2, ',', '.') }}">



                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Jenis Laporan
                            </label>

                            <select name="jenis_laporan" class="form-select" required>
                                <option value="LHP" @selected($lhp->jenis_laporan == 'LHP')>LHP</option>
                                <option value="LHA" @selected($lhp->jenis_laporan == 'LHA')>LHA</option>
                                <option value="LHE" @selected($lhp->jenis_laporan == 'LHE')>LHE</option>
                                <option value="LHR" @selected($lhp->jenis_laporan == 'LHR')>LHR</option>
                                <option value="LHM" @selected($lhp->jenis_laporan == 'LHM')>LHM</option>
                                <option value="LHT" @selected($lhp->jenis_laporan == 'LHT')>LHT</option>
                                <option value="LHK" @selected($lhp->jenis_laporan == 'LHK')>LHK</option>
                            </select>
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
                                                {{ old('instansi_pemeriksa', $lhp->instansi_pemeriksa) == $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endif
                                    @endforeach

                                </select>

                            </div>
                        @endif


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
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Irban
                            </label>


                            <select name="irban_id" class="form-select" required>


                                <option value="">
                                    Pilih Irban
                                </option>


                                @foreach ($irbans as $irban)
                                    <option value="{{ $irban->id }}"
                                        {{ $lhp->irban_id == $irban->id ? 'selected' : '' }}>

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
                                    Auditee
                                </label>


                                <select name="auditee_id" id="auditee" class="form-select">

                                    <option value="">
                                        -- Pilih Auditee --
                                    </option>

                                    @foreach ($auditees as $auditee)
                                        <option value="{{ $auditee->id }}"
                                            {{ $lhp->auditee_id == $auditee->id ? 'selected' : '' }}>
                                            {{ $auditee->nama_dinas }}
                                        </option>
                                    @endforeach

                                </select>


                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Nama Pejabat
                                </label>


                                <select name="pejabat_auditee_id[]" id="pejabat" class="form-select" multiple>
                                </select>


                                <small class="text-muted">
                                    Tekan CTRL untuk memilih lebih dari satu pejabat
                                </small>

                            </div>

                            <script>
                                document.addEventListener('DOMContentLoaded', function() {

                                    let auditee = document.getElementById('auditee');
                                    let pejabat = document.getElementById('pejabat');


                                    let auditeeId = auditee.value;


                                    let pejabatTerpilih = @json($lhp->pejabatAuditees->pluck('pejabat_auditee_id'));


                                    if (auditeeId) {

                                        fetch('/get-pejabat/' + auditeeId)

                                            .then(response => response.json())

                                            .then(data => {


                                                pejabat.innerHTML = '';

                                                data.forEach(item => {


                                                    let option = document.createElement('option');


                                                    option.value = item.id;


                                                    option.text =
                                                        item.nama +
                                                        ' - ' +
                                                        item.jenis_jabatan.toUpperCase();



                                                    if (pejabatTerpilih.includes(item.id)) {

                                                        option.selected = true;

                                                    }


                                                    pejabat.appendChild(option);


                                                });


                                            });

                                    }


                                });
                            </script>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Pihak Ketiga
                                </label>


                                <select name="pihak_ketiga_id[]" class="form-select" multiple>

                                    @foreach ($pihakKetigas as $pihak)
                                        <option value="{{ $pihak->id }}" @selected($lhp->pihakKetigas->contains($pihak->id))>
                                            {{ $pihak->nama_perusahaan }}
                                        </option>
                                    @endforeach

                                </select>


                                <small class="text-muted">
                                    Tekan CTRL untuk memilih lebih dari satu pihak ketiga
                                </small>

                            </div>
                        @endif



                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Objek Pemeriksaan
                            </label>


                            <div id="objek-container">

                                @foreach ($lhp->objekPemeriksaans as $objek)
                                    <div class="input-group mb-2">

                                        <input type="text" name="objek_pemeriksaan[]" class="form-control"
                                            value="{{ $objek->nama_objek }}">


                                        <input type="hidden" name="objek_id[]" value="{{ $objek->id }}">


                                        <button type="button" class="btn btn-danger btn-remove-objek">

                                            X

                                        </button>

                                    </div>
                                @endforeach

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
            class="btn btn-danger btn-remove-objek">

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


                            // HAPUS INPUT OBJEK

                            document.addEventListener('click', function(e) {


                                if (e.target.classList.contains('btn-remove-objek')) {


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





                    </div>


                </div>


            </div>

            {{-- Jenis Pemeriksaan --}}

            <div class="card border-0 shadow-sm mb-4">


                <div class="card-header">

                    <h5 class="mb-0">
                        Jenis Pemeriksaan
                    </h5>

                </div>



                <div class="card-body">


                    <select name="jenis_pemeriksaan" class="form-select" required>


                        <option value="PKPT" {{ $lhp->jenis_pemeriksaan == 'PKPT' ? 'selected' : '' }}>
                            PKPT
                        </option>


                        <option value="PDTT" {{ $lhp->jenis_pemeriksaan == 'PDTT' ? 'selected' : '' }}>
                            PDTT
                        </option>


                        <option value="KASUS" {{ $lhp->jenis_pemeriksaan == 'KASUS' ? 'selected' : '' }}>
                            Kasus
                        </option>

                        <option value="KINERJA" {{ $lhp->jenis_pemeriksaan == 'KINERJA' ? 'selected' : '' }}>
                            Kinerja
                        </option>
                        <option value="KETAATAN" {{ $lhp->jenis_pemeriksaan == 'KETAATAN' ? 'selected' : '' }}>
                            Ketaatan
                        </option>
                        <option value="MONEV" {{ $lhp->jenis_pemeriksaan == 'MONEV' ? 'selected' : '' }}>
                            Monev
                        </option>


                    </select>


                </div>


            </div>






            <div class="text-end">


                <button type="submit" class="btn btn-warning">


                    <i class="bi bi-save"></i>

                    Update LHP


                </button>


            </div>




        </form>


        {{-- DOKUMEN LHP --}}
        <div class="card shadow-sm border-0 mb-4 mt-4">

            <div class="card-header bg-info text-white">
                <h5 class="mb-0">
                    <i class="bi bi-file-earmark-text"></i>
                    Dokumen LHP
                </h5>
            </div>

            <div class="card-body">

                @if ($lhp->dokumen->count() > 0)
                    <form action="{{ route('lhp.dokumen.destroy', $lhp->id) }}" method="POST" id="formHapusDokumen">

                        @csrf
                        @method('DELETE')

                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <div>
                                <strong>Dokumen tersimpan</strong>
                                <br>
                                <small class="text-muted">
                                    Pilih dokumen yang ingin dihapus.
                                </small>
                            </div>

                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return konfirmasiHapusDokumen()">

                                <i class="bi bi-trash"></i>
                                Hapus Pilihan

                            </button>

                        </div>

                        <div class="list-group">

                            @foreach ($lhp->dokumen as $dokumen)
                                <label class="list-group-item d-flex align-items-center gap-3">

                                    <input type="checkbox" class="form-check-input checkbox-dokumen" name="dokumen_ids[]"
                                        value="{{ $dokumen->id }}">

                                    <i class="bi bi-file-earmark-pdf fs-3 text-danger"></i>

                                    <div class="flex-grow-1">

                                        <strong>
                                            {{ $dokumen->nama_file }}
                                        </strong>

                                        <br>

                                        <small class="text-muted">
                                            {{ strtoupper($dokumen->tipe_file) }}
                                        </small>

                                    </div>

                                    <a href="{{ route('lhp.dokumen.lihat', [
                                        'lhp' => $lhp->id,
                                        'dokumen' => $dokumen->id,
                                    ]) }}"
                                        target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary btn-sm">

                                        <i class="bi bi-eye"></i>
                                        Lihat

                                    </a>

                                </label>
                            @endforeach

                        </div>

                    </form>
                @else
                    <div class="alert alert-secondary mb-0">
                        <i class="bi bi-info-circle"></i>
                        Belum ada dokumen LHP yang diunggah.
                    </div>
                @endif

            </div>

        </div>

        <script>
            function konfirmasiHapusDokumen() {

                const terpilih = document.querySelectorAll(
                    '.checkbox-dokumen:checked'
                ).length;

                if (terpilih === 0) {
                    alert('Silakan pilih dokumen yang ingin dihapus.');
                    return false;
                }

                return confirm(
                    'Apakah Anda yakin ingin menghapus ' +
                    terpilih +
                    ' dokumen yang dipilih?'
                );
            }
        </script>


    </div>



    <script>
        const input = document.getElementById('jumlah_dana_diawasi');

        input.addEventListener('input', function() {

            let value = this.value;

            value = value.replace(/[^\d,]/g, '');

            const parts = value.split(',');

            parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');

            this.value = parts.join(',');

        });
    </script>
    <script>
        const auditee = document.getElementById('auditee');
        const pejabat = document.getElementById('pejabat');

        const selectedPejabat =
            "{{ old('pejabat_auditee_id', $lhp->pejabat_auditee_id) }}";

        function loadPejabat(auditeeId) {
            pejabat.innerHTML =
                '<option value="">Loading...</option>';

            fetch('/auditee/' + auditeeId + '/pejabat')

                .then(res => res.json())

                .then(data => {

                    pejabat.innerHTML =
                        '<option value="">Pilih Pejabat</option>';

                    data.forEach(item => {

                        pejabat.innerHTML += `
                    <option value="${item.id}"
                        ${item.id == selectedPejabat ? 'selected' : ''}>
                        ${item.nama} (${item.jenis_jabatan})
                    </option>
                `;

                    });

                });

        }

        auditee.addEventListener('change', function() {

            if (this.value) {

                loadPejabat(this.value);

            } else {

                pejabat.innerHTML =
                    '<option value="">Pilih Pejabat</option>';

            }

        });


        // Saat halaman Edit pertama kali dibuka
        if (auditee.value) {

            loadPejabat(auditee.value);

        }
    </script>
@endsection
