@extends('layouts.backend')

@section('content')

    <div class="container-fluid py-4">

        <form method="GET" id="formLaporan" action="{{ route('laporan.irban') }}" class="row g-3 mb-4">
            <div class="col-md-2">

                <label class="form-label">
                    Jenis Laporan
                </label>

                <select name="jenis_laporan" class="form-select">

                    <option value="">
                        Semua Jenis
                    </option>

                    <option value="LHP" {{ request('jenis_laporan') == 'LHP' ? 'selected' : '' }}>
                        LHP
                    </option>

                    <option value="LHA" {{ request('jenis_laporan') == 'LHA' ? 'selected' : '' }}>
                        LHA
                    </option>

                    <option value="LHE" {{ request('jenis_laporan') == 'LHE' ? 'selected' : '' }}>
                        LHE
                    </option>

                    <option value="LHR" {{ request('jenis_laporan') == 'LHR' ? 'selected' : '' }}>
                        LHR
                    </option>

                    <option value="LHM" {{ request('jenis_laporan') == 'LHM' ? 'selected' : '' }}>
                        LHM
                    </option>

                    <option value="LHT" {{ request('jenis_laporan') == 'LHT' ? 'selected' : '' }}>
                        LHT
                    </option>

                    <option value="LHK" {{ request('jenis_laporan') == 'LHK' ? 'selected' : '' }}>
                        LHK
                    </option>

                </select>

            </div>
            <div class="col-md-2">

                <label class="form-label">
                    Jenis Pemeriksaan
                </label>

                <select name="jenis" class="form-select" required>

                    <option value="">
                        -- Pilih Jenis --
                    </option>

                    <option value="internal" {{ request('jenis') == 'internal' ? 'selected' : '' }}>
                        Internal
                    </option>

                    <option value="eksternal" {{ request('jenis') == 'eksternal' ? 'selected' : '' }}>
                        Eksternal
                    </option>

                </select>

            </div>
            <div class="col-md-2">

                <label class="form-label">Wilayah Kerja (Irban)</label>

                <select name="irban_id" class="form-select">

                    <option value="">Semua Irban</option>

                    @foreach ($listIrban as $irban)
                        <option value="{{ $irban->id }}" {{ request('irban_id') == $irban->id ? 'selected' : '' }}>

                            {{ $irban->nama_irban }}

                        </option>
                    @endforeach

                </select>

            </div>

            <div class="col-md-2">

                <label class="form-label">Tanggal Awal</label>

                <input type="date" name="tanggal_awal" class="form-control" value="{{ request('tanggal_awal') }}">

            </div>

            <div class="col-md-2">

                <label class="form-label">Tanggal Akhir</label>

                <input type="date" name="tanggal_akhir" class="form-control" value="{{ request('tanggal_akhir') }}">

            </div>

            <div class="col-md-2 d-flex align-items-end">

                <button class="btn btn-primary w-100">

                    <i class="bi bi-search"></i>

                    Tampilkan

                </button>

            </div>

            <div class="col-md-2 d-flex align-items-end">

                <a href="{{ route('laporan.irban') }}" class="btn btn-secondary w-100">

                    Reset

                </a>

            </div>

            <div class="col-md-2 d-flex align-items-end">

                <button type="button" onclick="cetakLaporan()" class="btn btn-success w-100">

                    <i class="bi bi-printer"></i>

                    Cetak

                </button>

            </div>

        </form>


        @if ($laporan)

            <h5 class="fw-bold mt-4">

                {{ strtoupper($laporan['wilayah']) }}

            </h5>

            <table class="table table-bordered table-striped text-center align-middle">

                <thead>

                    <tr>

                        <th rowspan="2">No</th>

                        <th rowspan="2">Obrik</th>

                        <th rowspan="2">JML {{ request('jenis_laporan') ?: 'Laporan' }}</th>

                        <th colspan="2">LAPORAN HASIL PEMERIKSAAN</th>

                        <th colspan="3">PERKEMBANGAN TINDAK LANJUT</th>

                        <th colspan="3">KERUGIAN NEGARA / DAERAH</th>

                        <th colspan="3">KEWAJIBAN SETOR PAJAK</th>

                    </tr>

                    <tr>

                        <th>Temuan</th>

                        <th>Rekomendasi</th>

                        <th>S</th>

                        <th>D</th>

                        <th>B</th>

                        <th>Nilai</th>

                        <th>Disetor</th>

                        <th>Sisa</th>

                        <th>Nilai</th>

                        <th>Disetor</th>

                        <th>Sisa</th>

                    </tr>

                </thead>

                <tbody>

                    @if ($laporan['nihil'])
                        <tr>

                            <td colspan="14">

                                <b>NIHIL</b>

                            </td>

                        </tr>
                    @else
                        @php

                            $totalLhp = 0;
                            $totalTemuan = 0;
                            $totalRekomendasi = 0;

                            $totalS = 0;
                            $totalD = 0;
                            $totalB = 0;

                            $totalKerugian = 0;
                            $totalDisetor = 0;
                            $totalSisa = 0;

                            $totalPajak = 0;
                            $totalPajakDisetor = 0;
                            $totalPajakSisa = 0;

                        @endphp


                        @foreach ($laporan['lhp'] as $item)
                            @php

                                $totalLhp++;

                                $totalTemuan += $item['temuan'];
                                $totalRekomendasi += $item['rekomendasi'];

                                $totalS += $item['selesai'];
                                $totalD += $item['dalam_proses'];
                                $totalB += $item['belum'];

                                $totalKerugian += $item['kerugian'];
                                $totalDisetor += $item['disetor'];
                                $totalSisa += $item['sisa'];

                                $totalPajak += $item['pajak'];
                                $totalPajakDisetor += $item['pajak_disetor'];
                                $totalPajakSisa += $item['pajak_sisa'];

                            @endphp

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td class="text-start">

                                    {{ $item['obrik'] }}

                                </td>

                                <td>1</td>

                                <td>{{ $item['temuan'] }}</td>

                                <td>{{ $item['rekomendasi'] }}</td>

                                <td>{{ $item['selesai'] }}</td>

                                <td>{{ $item['dalam_proses'] }}</td>

                                <td>{{ $item['belum'] }}</td>

                                <td>Rp {{ number_format($item['kerugian'], 2, ',', '.') }}</td>

                                <td>Rp {{ number_format($item['disetor'], 2, ',', '.') }}</td>

                                <td>Rp {{ number_format($item['sisa'], 2, ',', '.') }}</td>

                                <td>Rp {{ number_format($item['pajak'], 2, ',', '.') }}</td>

                                <td>Rp {{ number_format($item['pajak_disetor'], 2, ',', '.') }}</td>

                                <td>Rp {{ number_format($item['pajak_sisa'], 2, ',', '.') }}</td>

                            </tr>
                        @endforeach

                        <tr class="fw-bold table-secondary">

                            <td colspan="2">

                                JUMLAH

                            </td>

                            <td>{{ $totalLhp }}</td>

                            <td>{{ $totalTemuan }}</td>

                            <td>{{ $totalRekomendasi }}</td>

                            <td>{{ $totalS }}</td>

                            <td>{{ $totalD }}</td>

                            <td>{{ $totalB }}</td>

                            <td>Rp {{ number_format($totalKerugian, 2, ',', '.') }}</td>

                            <td>Rp {{ number_format($totalDisetor, 2, ',', '.') }}</td>

                            <td>Rp {{ number_format($totalSisa, 2, ',', '.') }}</td>

                            <td>Rp {{ number_format($totalPajak, 2, ',', '.') }}</td>

                            <td>Rp {{ number_format($totalPajakDisetor, 2, ',', '.') }}</td>

                            <td>Rp {{ number_format($totalPajakSisa, 2, ',', '.') }}</td>

                        </tr>
                    @endif

                </tbody>

            </table>

        @endif

    </div>

    <style>
        table th {

            font-size: 12px;

            white-space: nowrap;

            vertical-align: middle !important;

        }

        table td {

            font-size: 12px;

        }
    </style>

    <script>
        function cetakLaporan() {

            let jenis = document.querySelector('[name="jenis"]').value;

            let jenisLaporan = document.querySelector('[name="jenis_laporan"]').value;

            let irban = document.querySelector('[name="irban_id"]').value;

            let awal = document.querySelector('[name="tanggal_awal"]').value;

            let akhir = document.querySelector('[name="tanggal_akhir"]').value;


            if (!awal) {
                alert('Silahkan pilih tanggal awal');
                return;
            }


            if (!akhir) {
                alert('Silahkan pilih tanggal akhir');
                return;
            }


            let url;


            if (irban !== "") {

                // Cetak satu Irban
                url = "{{ route('laporan.irban.cetak') }}";

            } else {

                // Cetak semua Irban
                url = "{{ route('laporan.semua-irban.cetak') }}";

            }


            let params = [];


            params.push("jenis=" + jenis);

            params.push("tanggal_awal=" + awal);

            params.push("tanggal_akhir=" + akhir);


            if (irban !== "") {

                params.push("irban_id=" + irban);

            }


            if (jenisLaporan !== "") {

                params.push(
                    "jenis_laporan=" + jenisLaporan
                );

            }


            url += "?" + params.join("&");


            window.open(url, "_blank");

        }
    </script>

@endsection
