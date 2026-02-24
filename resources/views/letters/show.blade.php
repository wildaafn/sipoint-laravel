<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Peringatan - {{ $letter->student->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                margin: 0;
                padding: 2cm;
            }
        }
    </style>
</head>

<body class="bg-gray-100 p-8">

    <div class="max-w-2xl mx-auto bg-white p-12 shadow-lg print:shadow-none print:w-full">
        <!-- Action Buttons -->
        <div class="no-print mb-8 flex justify-end gap-4">
            <a href="{{ route('letters.index') }}"
                class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Kembali</a>
            <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Cetak
                Surat</button>
        </div>

        <!-- Letter Header -->
        <div class="text-center border-b-2 border-black pb-4 mb-6">
            <h1 class="text-xl font-bold uppercase">SMK Islam 1 Blitar</h1>
            <p class="text-sm">Jl. Musi No. 6, Kauman, Kec. Kepanjenkidul, Kota Blitar, Jawa Timur, 66117</p>
            <p class="text-sm">Email: smkislam@gmail.com | Website: https://smkislam1blitar.sch.id/</p>
        </div>

        <!-- Letter Info -->
        <div class="flex justify-between mb-6">
            <div>
                <p>Nomor: {{ $letter->rom_number }}</p>
                <p>Lampiran: -</p>
                <p>Perihal:
                    <strong>{{ $letter->type == 'Panggilan' ? 'Panggilan Orang Tua' : 'SURAT PERINGATAN (' . $letter->type . ')' }}</strong>
                </p>
            </div>
            <div class="text-right">
                <p>Genteng, {{ $letter->date->translatedFormat('d F Y') }}</p>
            </div>
        </div>

        <!-- Receiver -->
        <div class="mb-6">
            <p>Kepada Yth,</p>
            <p>Orang Tua / Wali Murid dari:</p>
            <p class="font-bold uppercase mt-2">{{ $letter->student->name }}</p>
            <p>Kelas: {{ $letter->student->classroom->name }}</p>
            <p>di Tempat</p>
        </div>

        <!-- Body -->
        <div class="mb-6 text-justify leading-relaxed">
            <p class="mb-4">Dengan hormat,</p>
            <p class="mb-4">
                Berdasarkan data ketertiban sekolah, kami memberitahukan bahwa putra/putri Bapak/Ibu telah melakukan
                pelanggaran tata tertib sekolah dengan rincian sebagai berikut:
            </p>

            <table class="w-full border-collapse border border-gray-400 mb-4 text-sm">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border border-gray-400 px-2 py-1">Tanggal</th>
                        <th class="border border-gray-400 px-2 py-1">Jenis Pelanggaran</th>
                        <th class="border border-gray-400 px-2 py-1">Poin</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($letter->student->violationRecords->sortByDesc('incident_date')->take(5) as $record)
                        <tr>
                            <td class="border border-gray-400 px-2 py-1 text-center">
                                {{ \Carbon\Carbon::parse($record->incident_date)->format('d/m/Y') }}
                            </td>
                            <td class="border border-gray-400 px-2 py-1">{{ $record->category->name ?? '-' }}</td>
                            <td class="border border-gray-400 px-2 py-1 text-center">{{ $record->points }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="2" class="border border-gray-400 px-2 py-1 font-bold text-right">Total Poin Saat
                            Ini</td>
                        <td class="border border-gray-400 px-2 py-1 font-bold text-center">
                            {{ $letter->student->violationRecords->sum('points') }}
                        </td>
                    </tr>
                </tbody>
            </table>

            <p class="mb-4">
                Sehubungan dengan hal tersebut, sekolah memberikan <strong>{{ $letter->type }}</strong> sebagai bentuk
                pembinaan. Kami mohon kerjasamanya dari Bapak/Ibu untuk membina putra/putrinya di rumah agar kejadian
                serupa tidak terulang kembali.
            </p>

            @if($letter->notes)
                <p class="mb-4 bg-gray-50 p-2 border border-gray-200">
                    <strong>Catatan Sekolah:</strong><br>
                    {{ $letter->notes }}
                </p>
            @endif
        </div>

        <!-- Footer / Signature -->
        <div class="flex justify-between mt-12">
            <div class="text-center w-48">
                <p>Mengetahui,</p>
                <p>Kepala Sekolah</p>
                <br><br><br>
                <p class="font-bold underline">Drs. H. Gigih Widiyanto, M.Pd</p>
                <p>NIY. -</p>
            </div>
            <div class="text-center w-48">
                <p>Hormat Kami,</p>
                <p>Guru BK / Kesiswaan</p>
                <br><br><br>
                <p class="font-bold underline">{{ Auth::user()->name }}</p>
                <p>NIP. -</p>
            </div>
        </div>
    </div>

</body>

</html>