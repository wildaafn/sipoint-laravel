<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
            </svg>
            {{ __('Scan & Input Pelanggaran') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- mode Switcher -->
            <div class="flex justify-center mb-6">
                <div class="inline-flex p-1 bg-gray-100 rounded-lg">
                    <button type="button" id="tab_scan"
                        class="px-6 py-2 rounded-md transition-all duration-200 font-medium text-sm bg-white shadow-sm text-indigo-700">
                        <span class="flex items-center gap-2">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                            </svg>
                            Barcode Scan
                        </span>
                    </button>
                    <button type="button" id="tab_manual"
                        class="px-6 py-2 rounded-md transition-all duration-200 font-medium text-sm text-gray-500 hover:text-gray-700">
                        <span class="flex items-center gap-2">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            Cari Manual
                        </span>
                    </button>
                </div>
            </div>

            <!-- Scan Area -->
            <div id="section_scan" class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 mb-6">
                <div class="text-center mb-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Scan Kartu Pelajar (NIS)</h3>
                    <p class="text-gray-500 text-sm">Pastikan kursor aktif di kolom input sebelum scan.</p>
                </div>

                <div class="max-w-md mx-auto relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                        </svg>
                    </div>
                    <input type="text" id="nis_input"
                        class="pl-10 block w-full text-2xl font-bold text-center tracking-widest rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                        placeholder="Scan NIS..." autofocus autocomplete="off">
                    <div id="loading_spinner" class="hidden absolute inset-y-0 right-0 pr-3 flex items-center">
                        <svg class="animate-spin h-5 w-5 text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                            </circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                    </div>
                </div>
                <div id="error_message" class="text-center text-red-500 text-sm mt-2 hidden font-semibold"></div>
            </div>

            <!-- Manual Search Area -->
            <div id="section_manual" class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 mb-6 hidden">
                <div class="text-center mb-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Cari Nama atau Kelas</h3>
                    <p class="text-gray-500 text-sm">Cari siswa berdasarkan nama atau nama kelas.</p>
                </div>

                <div class="max-w-md mx-auto relative">
                    <input type="text" id="manual_search_input"
                        class="block w-full text-lg rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                        placeholder="Ketik Nama / Kelas (min 2 karakter)..." autocomplete="off">

                    <!-- Search Results Dropdown -->
                    <div id="search_results"
                        class="absolute z-10 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg hidden">
                        <ul class="py-1 text-sm text-gray-700 max-h-60 overflow-y-auto">
                            <!-- Results will be injected here -->
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Student Info & Violence Form (Hidden initially) -->
            <div id="form_section"
                class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 hidden transition-all duration-300 opacity-0 transform translate-y-4">
                <form id="violation_form" method="POST" action="{{ route('violation-records.store') }}">
                    @csrf
                    <input type="hidden" name="student_id" id="student_id">

                    <!-- Student Details Card -->
                    <div
                        class="bg-gradient-to-br from-indigo-500 to-indigo-700 rounded-2xl p-6 mb-8 shadow-md relative overflow-hidden">
                        <!-- Decorative Circle -->
                        <div class="absolute -top-10 -right-10 w-40 h-40 bg-white opacity-10 rounded-full"></div>

                        <div class="relative flex items-center space-x-6">
                            <div class="flex-shrink-0">
                                <div
                                    class="h-20 w-20 rounded-2xl bg-white/20 backdrop-blur-md border border-white/30 flex items-center justify-center shadow-inner">
                                    <span class="text-3xl font-black text-white" id="student_initials"></span>
                                </div>
                            </div>
                            <div class="flex-1">
                                <h4 class="text-2xl font-extrabold text-white mb-1" id="student_name"></h4>
                                <div class="flex flex-wrap gap-y-2 gap-x-4 items-center">
                                    <span
                                        class="px-3 py-1 bg-white/20 backdrop-blur-sm rounded-full text-xs font-bold text-white border border-white/20">
                                        Kelas: <span id="student_classroom"></span>
                                    </span>
                                    <span
                                        class="px-3 py-1 bg-white/20 backdrop-blur-sm rounded-full text-xs font-bold text-white border border-white/20">
                                        NIS: <span id="student_nis"></span>
                                    </span>
                                </div>
                                <div class="mt-4 flex items-center space-x-2">
                                    <div class="text-indigo-100 text-xs font-medium uppercase tracking-wider">Poin Saat
                                        Ini</div>
                                    <div class="h-px flex-1 bg-white/20"></div>
                                    <div class="text-xl font-black text-white" id="student_points">0</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Incident Date -->
                        <div class="space-y-1">
                            <x-input-label for="incident_date" :value="__('Tanggal Kejadian')"
                                class="text-xs font-bold uppercase tracking-wider text-gray-500" />
                            <x-text-input id="incident_date"
                                class="block w-full mt-1 border-gray-200 focus:ring-indigo-500" type="date"
                                name="incident_date" :value="date('Y-m-d')" required />
                        </div>

                        <!-- Violation Category -->
                        <div class="space-y-1">
                            <x-input-label for="violation_category_id" :value="__('Jenis Pelanggaran')"
                                class="text-xs font-bold uppercase tracking-wider text-gray-500" />
                            <select id="violation_category_id" name="violation_category_id"
                                class="mt-1 block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm"
                                required>
                                <option value="" selected disabled>Pilih Pelanggaran...</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" data-points="{{ $category->points }}"
                                        data-name="{{ $category->name }}">
                                        {{ $category->name }} ({{ $category->points }} Poin)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Description -->
                        <div class="md:col-span-2 space-y-1">
                            <x-input-label for="description" :value="__('Keterangan / Kronologi (Opsional)')"
                                class="text-xs font-bold uppercase tracking-wider text-gray-500" />
                            <textarea id="description" name="description" rows="3"
                                class="block w-full mt-1 border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm"
                                placeholder="Gambarkan situasi atau kejadian secara singkat..."></textarea>
                        </div>
                    </div>

                    <div class="mt-10 flex justify-between items-center border-t border-gray-100 pt-6">
                        <button type="button" id="cancel_btn"
                            class="text-sm font-bold text-gray-400 hover:text-red-500 transition-colors flex items-center gap-2">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Batal / Scan Ulang
                        </button>
                        <button type="submit" id="submit_btn"
                            class="inline-flex items-center px-8 py-3 bg-red-600 border border-transparent rounded-xl font-bold text-sm text-white uppercase tracking-widest hover:bg-red-700 active:bg-red-800 transition transform hover:scale-105 shadow-xl shadow-red-200 disabled:opacity-50 disabled:scale-100">
                            <span class="flex items-center gap-2">
                                <svg id="btn_spinner" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white hidden"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                                <span>Simpan & Cetak Struk</span>
                            </span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Success Overlay Section -->
            <div id="success_section"
                class="bg-white rounded-xl shadow-sm border border-emerald-100 p-12 text-center hidden transition-all duration-500 opacity-0 transform scale-95">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-emerald-100 rounded-full mb-6">
                    <svg class="w-10 h-10 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-black text-gray-800 mb-2">Pelanggaran Berhasil Dicatat!</h3>
                <p class="text-gray-500 mb-8 max-w-sm mx-auto">Data telah tersimpan permanen dan poin siswa telah
                    ditambahkan secara otomatis.</p>

                <div class="bg-gray-50 rounded-xl p-6 mb-8 max-w-md mx-auto border border-gray-100">
                    <div class="flex justify-between mb-2">
                        <span class="text-xs font-bold text-gray-400 uppercase">Siswa</span>
                        <span class="text-sm font-bold text-gray-700" id="success_student_name"></span>
                    </div>
                    <div class="flex justify-between mb-4">
                        <span class="text-xs font-bold text-gray-400 uppercase">Pelanggaran</span>
                        <span class="text-sm font-bold text-red-600" id="success_violation_name"></span>
                    </div>
                    <div class="flex items-center gap-2 mt-4 pt-4 border-t border-gray-200">
                        <button id="reprint_btn"
                            class="flex-1 py-3 px-4 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-bold text-xs uppercase tracking-widest transition flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            Cetak Ulang Struk
                        </button>
                    </div>
                </div>

                <button id="next_scan_btn"
                    class="inline-flex items-center px-10 py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-black rounded-2xl shadow-xl shadow-indigo-100 transition transform hover:-translate-y-1 active:scale-95">
                    INPUT PELANGGARAN LAIN
                </button>
            </div>
        </div>
    </div>

    <!-- Hidden Thermal Receipt Template -->
    <div id="receipt_container" class="hidden">
        <div class="receipt"
            style="width: 58mm; font-family: 'Courier New', monospace; font-size: 10px; line-height: 1.2; padding: 5px;">
            <div style="text-align: center; margin-bottom: 10px;">
                <h2 style="font-size: 12px; font-weight: bold; margin: 0;">SMK ISLAM 1 BLITAR</h2>
                <p style="margin: 2px 0;">Jl. Musi No. 6 Blitar</p>
                <p style="margin: 2px 0;">BUKTI PELANGGARAN</p>
            </div>
            <div style="border-bottom: 1px dashed black; margin-bottom: 5px;"></div>
            <table style="width: 100%; border: none; font-size: 9px;">
                <tr>
                    <td style="width: 40%;">Tgl:</td>
                    <td id="print_date" style="text-align: right;"></td>
                </tr>
                <tr>
                    <td>Jam:</td>
                    <td id="print_time" style="text-align: right;"></td>
                </tr>
            </table>
            <div style="border-bottom: 1px dashed black; margin: 5px 0;"></div>
            <p style="margin: 2px 0;"><strong>Nama:</strong> <span id="print_name"></span></p>
            <p style="margin: 2px 0;"><strong>Kelas:</strong> <span id="print_class"></span></p>
            <p style="margin: 2px 0;"><strong>NIS:</strong> <span id="print_nis"></span></p>
            <div style="border-bottom: 1px dashed black; margin: 5px 0;"></div>
            <p style="margin: 5px 0 2px 0; font-weight: bold;">Pelanggaran:</p>
            <p id="print_violation" style="margin: 2px 0;"></p>
            <p style="margin: 5px 0 2px 0;"><strong>Poin:</strong> <span id="print_points"></span></p>
            <p style="margin: 5px 0 2px 0;"><strong>Pencatat:</strong> {{ Auth::user()->name }}</p>
            <div style="border-bottom: 1px dashed black; margin: 5px 0;"></div>
            <p style="text-align: center; margin-top: 10px; font-size: 9px; font-weight: bold;">binosbiter smk islam 1
                blitar</p>
            <br>
            <p style="text-align: center;">.</p> <!-- Spacer for cut -->
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const nisInput = document.getElementById('nis_input');
            const formSection = document.getElementById('form_section');
            const loadingSpinner = document.getElementById('loading_spinner');
            const errorMessage = document.getElementById('error_message');
            const violationForm = document.getElementById('violation_form');
            const cancelBtn = document.getElementById('cancel_btn');
            const categorySelect = document.getElementById('violation_category_id');

            // Store student data
            let currentStudent = null;

            // Focus input on load
            nisInput.focus();

            // Prevent blur for continuous scanning (optional, maybe annoying if user wants to click elsewhere)
            // nisInput.addEventListener('blur', () => setTimeout(() => nisInput.focus(), 100));

            nisInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault(); // Prevent default form submit if in form
                    const nis = this.value.trim();
                    if (nis) {
                        searchStudent(nis);
                    }
                }
            });

            // Tabs Logic
            const tabScan = document.getElementById('tab_scan');
            const tabManual = document.getElementById('tab_manual');
            const sectionScan = document.getElementById('section_scan');
            const sectionManual = document.getElementById('section_manual');
            const manualSearchInput = document.getElementById('manual_search_input');
            const searchResults = document.getElementById('search_results');

            tabScan.addEventListener('click', () => {
                tabScan.classList.add('bg-white', 'shadow-sm', 'text-indigo-700');
                tabScan.classList.remove('text-gray-500');
                tabManual.classList.remove('bg-white', 'shadow-sm', 'text-indigo-700');
                tabManual.classList.add('text-gray-500');
                sectionScan.classList.remove('hidden');
                sectionManual.classList.add('hidden');
                resetScan();
            });

            tabManual.addEventListener('click', () => {
                tabManual.classList.add('bg-white', 'shadow-sm', 'text-indigo-700');
                tabManual.classList.remove('text-gray-500');
                tabScan.classList.remove('bg-white', 'shadow-sm', 'text-indigo-700');
                tabScan.classList.add('text-gray-500');
                sectionManual.classList.remove('hidden');
                sectionScan.classList.add('hidden');
                resetScan();
                setTimeout(() => manualSearchInput.focus(), 100);
            });

            // Manual Search Logic
            let searchTimeout = null;
            manualSearchInput.addEventListener('input', function () {
                const query = this.value.trim();
                clearTimeout(searchTimeout);

                if (query.length < 2) {
                    searchResults.classList.add('hidden');
                    return;
                }

                searchTimeout = setTimeout(() => {
                    fetch('{{ route('violation-records.search-students-manual') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ query: query })
                    })
                        .then(response => response.json())
                        .then(data => {
                            renderSearchResults(data);
                        });
                }, 300);
            });

            function renderSearchResults(students) {
                const list = searchResults.querySelector('ul');
                list.innerHTML = '';

                if (students.length === 0) {
                    list.innerHTML = '<li class="px-4 py-2 text-gray-500">Tidak ada siswa ditemukan</li>';
                } else {
                    students.forEach(student => {
                        const li = document.createElement('li');
                        li.className = 'px-4 py-3 hover:bg-gray-50 cursor-pointer border-b border-gray-50 last:border-0';
                        li.innerHTML = `
                            <div class="font-bold text-indigo-900">${student.name}</div>
                            <div class="text-xs text-gray-500">Kelas: ${student.classroom} | NIS: ${student.nis}</div>
                        `;
                        li.addEventListener('click', () => {
                            currentStudent = student;
                            displayStudent(student);
                            searchResults.classList.add('hidden');
                            manualSearchInput.value = '';
                        });
                        list.appendChild(li);
                    });
                }
                searchResults.classList.remove('hidden');
            }

            // Close search results when clicking outside
            document.addEventListener('click', function (e) {
                if (!manualSearchInput.contains(e.target) && !searchResults.contains(e.target)) {
                    searchResults.classList.add('hidden');
                }
            });

            cancelBtn.addEventListener('click', resetScan);

            function searchStudent(nis) {
                loadingSpinner.classList.remove('hidden');
                errorMessage.classList.add('hidden');
                nisInput.disabled = true;

                fetch('{{ route('violation-records.search-student') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        nis: nis
                    })
                })
                    .then(response => {
                        if (!response.ok) throw new Error('Siswa tidak ditemukan');
                        return response.json();
                    })
                    .then(data => {
                        currentStudent = data;
                        displayStudent(data);
                    })
                    .catch(error => {
                        showError(error.message);
                        nisInput.value = '';
                        nisInput.disabled = false;
                        nisInput.focus();
                    })
                    .finally(() => {
                        loadingSpinner.classList.add('hidden');
                    });
            }

            // Handle Submit & Print
            const submitBtn = document.getElementById('submit_btn');
            const btnSpinner = document.getElementById('btn_spinner');
            const successSection = document.getElementById('success_section');
            const nextScanBtn = document.getElementById('next_scan_btn');
            const reprintBtn = document.getElementById('reprint_btn');

            violationForm.addEventListener('submit', function (e) {
                e.preventDefault();

                // Simple validation
                if (!categorySelect.value) {
                    showError('Silakan pilih jenis pelanggaran');
                    return;
                }

                // Loading State
                submitBtn.disabled = true;
                btnSpinner.classList.remove('hidden');

                const formData = new FormData(this);
                const selectedOption = categorySelect.options[categorySelect.selectedIndex];
                const violationName = selectedOption.getAttribute('data-name');
                const violationPoints = selectedOption.getAttribute('data-points');
                const incidentDate = document.getElementById('incident_date').value;

                // Prepare Receipt Data
                document.getElementById('print_date').textContent = incidentDate;
                document.getElementById('print_time').textContent = new Date().toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit'
                });
                document.getElementById('print_name').textContent = currentStudent.name;
                document.getElementById('print_class').textContent = currentStudent.classroom;
                document.getElementById('print_nis').textContent = currentStudent.nis;
                document.getElementById('print_violation').textContent = violationName;
                document.getElementById('print_points').textContent = violationPoints;

                // Prepare Success View Data
                document.getElementById('success_student_name').textContent = currentStudent.name;
                document.getElementById('success_violation_name').textContent = violationName;

                // Submit via AJAX
                fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                    .then(async response => {
                        const data = await response.json();
                        if (!response.ok) {
                            throw new Error(data.message || 'Gagal menyimpan data.');
                        }
                        return data;
                    })
                    .then(() => {
                        // Hide Form with animation
                        formSection.classList.add('opacity-0', 'scale-95');
                        setTimeout(() => {
                            formSection.classList.add('hidden');

                            // Show Success Section with animation
                            successSection.classList.remove('hidden');
                            setTimeout(() => {
                                successSection.classList.remove('opacity-0', 'scale-95');
                                successSection.classList.add('opacity-100', 'scale-100');

                                // Auto-print
                                printReceipt();
                            }, 50);
                        }, 300);
                    })
                    .catch(error => {
                        showError(error.message);
                        submitBtn.disabled = false;
                        btnSpinner.classList.add('hidden');
                    });
            });

            nextScanBtn.addEventListener('click', () => {
                successSection.classList.add('opacity-0', 'scale-95');
                setTimeout(() => {
                    successSection.classList.add('hidden');
                    resetScan();
                }, 300);
            });

            reprintBtn.addEventListener('click', printReceipt);

            function printReceipt() {
                const receiptContent = document.getElementById('receipt_container').innerHTML;
                const printWindow = window.open('', '', 'height=600,width=400');
                if (!printWindow) {
                    alert('Popup terblokir! Silakan izinkan popup untuk mencetak struk.');
                    return;
                }
                printWindow.document.write('<html><head><title>Struk Pelanggaran</title>');
                printWindow.document.write('<style>@page { size: auto; margin: 0mm; } body { margin: 0; padding: 5px; font-family: monospace; }</style>');
                printWindow.document.write('</head><body>');
                printWindow.document.write(receiptContent);
                printWindow.document.write('</body></html>');
                printWindow.document.close();
                printWindow.focus();

                setTimeout(() => {
                    printWindow.print();
                    printWindow.close();
                }, 500);
            }

            function displayStudent(student) {
                // Populate display
                document.getElementById('student_name').textContent = student.name;
                document.getElementById('student_classroom').textContent = student.classroom;
                document.getElementById('student_nis').textContent = student.nis;
                document.getElementById('student_points').textContent = student.total_points;
                document.getElementById('student_initials').textContent = getInitials(student.name);

                // Populate Hidden form input
                document.getElementById('student_id').value = student.id;

                // Show form with animation
                formSection.classList.remove('hidden');
                errorMessage.classList.add('hidden');

                setTimeout(() => {
                    formSection.classList.remove('opacity-0', 'translate-y-4');
                    formSection.classList.add('opacity-100', 'translate-y-0');
                    categorySelect.focus();
                }, 50);
            }

            function resetScan() {
                // Normal UI Reset
                formSection.classList.add('hidden', 'opacity-0', 'translate-y-4');

                nisInput.value = '';
                nisInput.disabled = false;
                nisInput.focus();

                currentStudent = null;
                violationForm.reset();
                document.getElementById('incident_date').valueAsDate = new Date();

                submitBtn.disabled = false;
                btnSpinner.classList.add('hidden');
                errorMessage.classList.add('hidden');
            }

            function getInitials(name) {
                return name.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase();
            }

            function showError(msg) {
                errorMessage.textContent = msg;
                errorMessage.classList.remove('hidden');
            }
        });
    </script>
</x-app-layout>