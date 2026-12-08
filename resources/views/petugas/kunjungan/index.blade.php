@extends('layouts.app')

@section('title', 'Presensi Kunjungan')
@section('page_title', 'Catat Kunjungan & Absensi Siswa')

@push('styles')
<style>
    .visit-page { --visit-blue: #1d4ed8; --visit-ink: #0f172a; --visit-line: #e2e8f0; }
    .visit-intro { margin-bottom: 1.25rem; }
    .visit-intro h2 { color: var(--visit-ink); font-size: 1.2rem; font-weight: 700; margin-bottom: .25rem; }
    .visit-intro p { color: #64748b; margin: 0; font-size: .9rem; }
    .visit-card { border: 1px solid var(--visit-line); border-radius: 14px; background: #fff; box-shadow: 0 1px 2px rgba(0,0,0,.04); height: 100%; }
    .visit-form-card { padding: clamp(1.1rem, 2vw, 1.75rem); border-top: 3px solid var(--visit-blue); }
    .visit-card-heading { display: flex; gap: .85rem; align-items: flex-start; padding-bottom: 1.15rem; margin-bottom: 1.25rem; border-bottom: 1px solid var(--visit-line); }
    .visit-card-icon { width: 44px; height: 44px; flex: 0 0 44px; display: grid; place-items: center; border-radius: 12px; color: var(--visit-blue); background: #eff6ff; font-size: 1.25rem; }
    .visit-card-heading h2 { color: var(--visit-ink); font-size: 1.08rem; font-weight: 700; margin: 0 0 .2rem; }
    .visit-card-heading p { color: #64748b; font-size: .82rem; margin: 0; }
    .visit-label { color: #334155; font-size: .84rem; font-weight: 650; margin-bottom: .45rem; }
    .visit-label .required { color: #dc2626; }
    .visit-control { min-height: 46px; border-color: var(--visit-line); border-radius: 9px; }
    .student-search-wrap { position: relative; }
    .student-search-wrap .search-icon { position: absolute; z-index: 3; left: 14px; top: 50%; transform: translateY(-50%); color: #64748b; }
    .student-search-wrap input { padding-left: 2.6rem; padding-right: 2.4rem; }
    .student-clear-btn { position: absolute; z-index: 3; right: 10px; top: 50%; transform: translateY(-50%); border: 0; background: #f1f5f9; color: #64748b; width: 24px; height: 24px; border-radius: 50%; display: none; align-items: center; justify-content: center; font-size: .85rem; cursor: pointer; }
    .student-clear-btn:hover { background: #e2e8f0; color: #0f172a; }
    .student-dropdown { position: absolute; top: calc(100% + 6px); left: 0; right: 0; z-index: 50; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 12px; box-shadow: 0 12px 28px rgba(30, 64, 175, 0.12); max-height: 260px; overflow-y: auto; padding: .35rem; display: none; }
    .student-dropdown.show { display: block; }
    .student-option { width: 100%; border: 0; background: transparent; text-align: left; padding: .55rem .7rem; border-radius: 8px; display: flex; align-items: center; justify-content: space-between; gap: .65rem; cursor: pointer; transition: background-color .15s ease; }
    .student-option:hover, .student-option.active { background: #eff6ff; }
    .student-option-left { display: flex; align-items: center; gap: .65rem; min-width: 0; }
    .student-option-avatar { width: 32px; height: 32px; flex: 0 0 32px; border-radius: 8px; background: #dbeafe; color: #1d4ed8; font-weight: 700; font-size: .82rem; display: grid; place-items: center; }
    .student-option-name { font-size: .86rem; font-weight: 600; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .student-option:hover .student-option-name, .student-option.active .student-option-name { color: #1d4ed8; }
    .student-option-nis { font-size: .75rem; color: #64748b; font-variant-numeric: tabular-nums; }
    .student-option-kelas { font-size: .72rem; font-weight: 600; color: #1e40af; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 6px; padding: .15rem .45rem; white-space: nowrap; }
    .student-dropdown-empty { padding: .9rem .75rem; text-align: center; font-size: .82rem; color: #64748b; }
    .student-hint { color: #64748b; font-size: .75rem; margin-top: .4rem; }
    .visit-submit { min-height: 54px; border-radius: 10px; background: var(--visit-blue); border-color: var(--visit-blue); color: white; font-weight: 700; font-size: .98rem; box-shadow: 0 2px 5px rgba(29,78,216,.18); }
    .visit-submit:hover, .visit-submit:focus { background: #1e40af; border-color: #1e40af; color: #fff; }
    .visit-submit:disabled { opacity: .75; }
    .visit-list-card { overflow: hidden; }
    .visit-list-header { display: flex; justify-content: space-between; align-items: center; gap: 1rem; padding: 1.15rem 1.25rem; border-bottom: 1px solid var(--visit-line); }
    .visit-count { display: inline-flex; align-items: center; gap: .7rem; }
    .visit-count-number { display: grid; place-items: center; width: 50px; height: 50px; border-radius: 12px; background: #eff6ff; color: var(--visit-blue); font-size: 1.35rem; font-weight: 750; font-variant-numeric: tabular-nums; }
    .visit-count-label { color: #64748b; font-size: .76rem; }
    .visit-count-title { color: var(--visit-ink); font-size: .92rem; font-weight: 700; }
    .visit-list-tools { display: flex; align-items: center; flex-wrap: wrap; gap: .45rem; }
    .visit-list-tools .form-control { min-height: 36px; border-radius: 8px; }
    .visit-table { min-width: 590px; }
    .visit-table thead th { white-space: nowrap; }
    .visit-table tbody tr:last-child td { border-bottom: 0; }
    .visit-empty { padding: 3.5rem 1rem; text-align: center; }
    .visit-empty-icon { width: 54px; height: 54px; display: grid; place-items: center; margin: 0 auto .9rem; border-radius: 16px; background: #f1f5f9; color: #64748b; font-size: 1.4rem; }
    .visit-empty h3 { color: var(--visit-ink); font-size: .98rem; font-weight: 700; }
    .visit-empty p { color: #64748b; font-size: .84rem; margin: 0; }
    .visit-person { color: var(--visit-ink); font-size: .88rem; font-weight: 650; }
    .visit-meta { color: #64748b; font-size: .76rem; margin-top: .15rem; }
    .visit-time { color: #1d4ed8; background: #eff6ff; border: 1px solid #dbeafe; border-radius: 7px; padding: .3rem .5rem; font-size: .76rem; font-weight: 650; white-space: nowrap; font-variant-numeric: tabular-nums; }
    @media (min-width: 992px) { .visit-form-card { position: sticky; top: 100px; } }
    @media (max-width: 767.98px) { .visit-list-header { align-items: flex-start; flex-direction: column; } .visit-list-tools { width: 100%; } .visit-list-tools input[type=date] { flex: 1; } }
</style>
@endpush

@section('content')
<div class="visit-page">
    <header class="visit-intro">
        <h2>Presensi cepat, layanan tetap lancar</h2>
        <p>Catat siswa yang datang, lalu lanjutkan ke siswa berikutnya.</p>
    </header>

    <div class="row g-4 align-items-start">
        <section class="col-lg-5" aria-labelledby="visit-form-heading">
            <div class="visit-card visit-form-card">
                <div class="visit-card-heading">
                    <div class="visit-card-icon"><i class="bi bi-person-check-fill" aria-hidden="true"></i></div>
                    <div>
                        <h2 id="visit-form-heading">Simpan absensi kunjungan</h2>
                        <p>Pilih siswa terlebih dahulu, lalu lengkapi detail kunjungan.</p>
                    </div>
                </div>

                <form id="visitForm" action="{{ route('petugas.kunjungan.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="studentSearch" class="form-label visit-label">Pilih siswa <span class="required">*</span></label>
                        <div class="student-search-wrap" id="studentSearchWrap">
                            <i class="bi bi-search search-icon" aria-hidden="true"></i>
                            <input type="text" id="studentSearch" class="form-control visit-control" placeholder="Ketik nama atau NIS siswa…" autocomplete="off" required aria-describedby="studentHint" aria-expanded="false" aria-autocomplete="list">
                            <button type="button" id="studentClearBtn" class="student-clear-btn" title="Hapus pilihan" aria-label="Hapus pilihan siswa"><i class="bi bi-x"></i></button>
                            <div id="studentDropdown" class="student-dropdown" role="listbox"></div>
                        </div>
                        <input type="hidden" id="studentId" name="id_siswa" value="{{ old('id_siswa') }}">
                        <div class="student-hint" id="studentHint">Ketik nama atau NIS, lalu klik siswa dari daftar putih-biru yang muncul.</div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label for="visitDate" class="form-label visit-label">Tanggal <span class="required">*</span></label>
                            <input id="visitDate" type="date" name="tanggal_kunjungan" class="form-control visit-control" value="{{ old('tanggal_kunjungan', date('Y-m-d')) }}" required>
                        </div>
                        <div class="col-sm-6">
                            <label for="visitTime" class="form-label visit-label">Jam masuk <span class="required">*</span></label>
                            <input id="visitTime" type="time" name="jam_masuk" class="form-control visit-control tabular-nums" value="{{ old('jam_masuk', date('H:i')) }}" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="selectKeperluan" class="form-label visit-label">Keperluan kunjungan</label>
                        <select name="keperluan" class="form-select visit-control" id="selectKeperluan" onchange="checkCustomKeperluan(this)">
                            @foreach(['Membaca Buku di Perpustakaan', 'Mengerjakan Tugas Sekolah', 'Meminjam Buku', 'Mengembalikan Buku', 'Kegiatan Literasi Kelas'] as $aktivitas)
                                <option value="{{ $aktivitas }}" {{ old('keperluan') === $aktivitas ? 'selected' : '' }}>{{ $aktivitas }}</option>
                            @endforeach
                            <option value="Lainnya" {{ old('keperluan') && !in_array(old('keperluan'), ['Membaca Buku di Perpustakaan', 'Mengerjakan Tugas Sekolah', 'Meminjam Buku', 'Mengembalikan Buku', 'Kegiatan Literasi Kelas']) ? 'selected' : '' }}>Lainnya (isi manual)</option>
                        </select>
                        <input type="text" name="keperluan_custom" id="inputCustomKeperluan" class="form-control visit-control mt-2" value="{{ old('keperluan') && !in_array(old('keperluan'), ['Membaca Buku di Perpustakaan', 'Mengerjakan Tugas Sekolah', 'Meminjam Buku', 'Mengembalikan Buku', 'Kegiatan Literasi Kelas']) ? old('keperluan') : '' }}" placeholder="Tuliskan keperluan siswa…" style="display: none;">
                    </div>

                    <button id="visitSubmit" type="submit" class="btn visit-submit w-100">
                        <i class="bi bi-check2-circle me-2" aria-hidden="true"></i>Simpan Absensi Kunjungan
                    </button>
                    <p class="small text-muted text-center mt-2 mb-0"><i class="bi bi-lightning-charge me-1 text-primary"></i>Setelah tersimpan, form siap untuk siswa berikutnya.</p>
                </form>
            </div>
        </section>

        <section class="col-lg-7" aria-labelledby="visit-list-heading">
            <div class="visit-card visit-list-card">
                <div class="visit-list-header">
                    <div class="visit-count">
                        <div class="visit-count-number">{{ $totalHariIni }}</div>
                        <div>
                            <div class="visit-count-title">Kunjungan hari ini</div>
                            <div class="visit-count-label">Total siswa tercatat</div>
                        </div>
                    </div>
                    <form action="{{ route('petugas.kunjungan.index') }}" method="GET" class="visit-list-tools">
                        <label for="filterTanggal" class="visually-hidden">Filter tanggal kunjungan</label>
                        <input id="filterTanggal" type="date" name="tanggal" class="form-control form-control-sm" value="{{ $tanggal !== 'all' ? ($tanggal ?? date('Y-m-d')) : '' }}" onchange="this.form.submit()">
                        @if($tanggal != date('Y-m-d'))
                            <a href="{{ route('petugas.kunjungan.index') }}" class="btn btn-sm btn-light border text-nowrap">Hari ini</a>
                        @endif
                        @if($tanggal !== 'all')
                            <a href="{{ route('petugas.kunjungan.index', ['tanggal' => 'all']) }}" class="btn btn-sm btn-outline-primary text-nowrap">Semua tanggal</a>
                        @endif
                    </form>
                </div>

                <div class="px-3 px-md-4 pt-3 pb-2">
                    <h2 id="visit-list-heading" class="h6 fw-bold mb-0">Kunjungan terbaru</h2>
                    <div class="small text-muted">{{ $tanggal === 'all' ? 'Semua tanggal' : \Carbon\Carbon::parse($tanggal)->locale('id')->isoFormat('D MMMM Y') }}</div>
                </div>

                @if($kunjunganList->count())
                    <div class="table-responsive">
                        <table class="table visit-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 52px;">No.</th>
                                    <th>Nama siswa</th>
                                    <th>Waktu</th>
                                    <th>Keperluan</th>
                                    <th class="text-center" style="width: 68px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($kunjunganList as $index => $k)
                                    <tr>
                                        <td class="text-muted small">{{ $kunjunganList->firstItem() + $index }}</td>
                                        <td>
                                            <div class="visit-person">{{ $k->siswa->nama_siswa ?? '-' }}</div>
                                            <div class="visit-meta tabular-nums">{{ $k->siswa->nis ?? '-' }} <span aria-hidden="true">·</span> {{ $k->siswa->kelas->nama_kelas ?? '-' }}</div>
                                        </td>
                                        <td>
                                            <span class="visit-time"><i class="bi bi-clock me-1"></i>{{ substr($k->jam_masuk, 0, 5) }}</span>
                                            <div class="visit-meta tabular-nums">{{ \Carbon\Carbon::parse($k->tanggal_kunjungan)->format('d/m/Y') }}</div>
                                        </td>
                                        <td class="small">{{ $k->keperluan ?? 'Kunjungan Perpustakaan' }}</td>
                                        <td class="text-center">
                                            <form action="{{ route('petugas.kunjungan.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Hapus catatan kunjungan ini?');" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus catatan" aria-label="Hapus catatan kunjungan {{ $k->siswa->nama_siswa ?? '' }}"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($kunjunganList->hasPages())
                        <div class="p-3 border-top">{{ $kunjunganList->links('pagination::bootstrap-5') }}</div>
                    @endif
                @else
                    <div class="visit-empty">
                        <div class="visit-empty-icon"><i class="bi bi-clipboard2-check" aria-hidden="true"></i></div>
                        <h3>Belum ada kunjungan tercatat</h3>
                        <p>Catatan untuk tanggal ini akan muncul di sini setelah absensi disimpan.</p>
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>

@push('scripts')
<script>
    function checkCustomKeperluan(select) {
        const inputCustom = document.getElementById('inputCustomKeperluan');
        if (select.value === 'Lainnya') {
            inputCustom.style.display = 'block';
            inputCustom.required = true;
            inputCustom.name = 'keperluan';
            select.name = 'keperluan_preset';
            inputCustom.focus();
        } else {
            inputCustom.style.display = 'none';
            inputCustom.required = false;
            select.name = 'keperluan';
            inputCustom.name = 'keperluan_custom';
        }
    }

    @php
        $studentsData = $siswaList->map(function ($s) {
            $kelas = $s->kelas->nama_kelas ?? '-';
            return [
                'id' => (string) $s->id,
                'nis' => $s->nis,
                'nama' => $s->nama_siswa,
                'kelas' => $kelas,
                'label' => $s->nis . ' — ' . $s->nama_siswa . ' (' . $kelas . ')',
            ];
        })->values();
    @endphp
    document.addEventListener('DOMContentLoaded', () => {
        const students = @json($studentsData);

        const wrap = document.getElementById('studentSearchWrap');
        const search = document.getElementById('studentSearch');
        const hiddenId = document.getElementById('studentId');
        const dropdown = document.getElementById('studentDropdown');
        const clearBtn = document.getElementById('studentClearBtn');
        const form = document.getElementById('visitForm');
        const submit = document.getElementById('visitSubmit');
        const customSelect = document.getElementById('selectKeperluan');

        let filtered = [];
        let activeIndex = -1;

        const updateClearBtn = () => {
            clearBtn.style.display = search.value.trim() ? 'flex' : 'none';
        };

        const closeDropdown = () => {
            dropdown.classList.remove('show');
            search.setAttribute('aria-expanded', 'false');
            activeIndex = -1;
        };

        const selectStudent = (student) => {
            hiddenId.value = student.id;
            search.value = student.label;
            search.setCustomValidity('');
            updateClearBtn();
            closeDropdown();
        };

        const renderDropdown = (query) => {
            const q = query.trim().toLowerCase();
            filtered = q === ''
                ? students.slice(0, 8)
                : students.filter((s) =>
                    s.nama.toLowerCase().includes(q) ||
                    s.nis.toLowerCase().includes(q) ||
                    s.kelas.toLowerCase().includes(q)
                ).slice(0, 10);

            dropdown.innerHTML = '';
            activeIndex = filtered.length > 0 ? 0 : -1;

            if (filtered.length === 0) {
                const empty = document.createElement('div');
                empty.className = 'student-dropdown-empty';
                empty.innerHTML = '<i class="bi bi-search me-1"></i> Siswa tidak ditemukan.';
                dropdown.appendChild(empty);
            } else {
                filtered.forEach((student, idx) => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'student-option' + (idx === activeIndex ? ' active' : '');
                    btn.setAttribute('role', 'option');

                    const left = document.createElement('div');
                    left.className = 'student-option-left';

                    const avatar = document.createElement('div');
                    avatar.className = 'student-option-avatar';
                    avatar.textContent = student.nama.charAt(0).toUpperCase();

                    const textWrap = document.createElement('div');
                    textWrap.style.minWidth = '0';

                    const nameEl = document.createElement('div');
                    nameEl.className = 'student-option-name';
                    nameEl.textContent = student.nama;

                    const nisEl = document.createElement('div');
                    nisEl.className = 'student-option-nis';
                    nisEl.textContent = 'NIS: ' + student.nis;

                    textWrap.appendChild(nameEl);
                    textWrap.appendChild(nisEl);
                    left.appendChild(avatar);
                    left.appendChild(textWrap);

                    const kelasEl = document.createElement('span');
                    kelasEl.className = 'student-option-kelas';
                    kelasEl.textContent = student.kelas;

                    btn.appendChild(left);
                    btn.appendChild(kelasEl);

                    btn.addEventListener('mousedown', (e) => {
                        e.preventDefault();
                        selectStudent(student);
                    });
                    btn.addEventListener('mouseenter', () => {
                        activeIndex = idx;
                        highlightActive();
                    });

                    dropdown.appendChild(btn);
                });
            }

            dropdown.classList.add('show');
            search.setAttribute('aria-expanded', 'true');
        };

        const highlightActive = () => {
            const items = dropdown.querySelectorAll('.student-option');
            items.forEach((item, idx) => {
                item.classList.toggle('active', idx === activeIndex);
                if (idx === activeIndex) {
                    item.scrollIntoView({ block: 'nearest' });
                }
            });
        };

        const oldStudent = students.find((s) => s.id === hiddenId.value);
        if (oldStudent) {
            search.value = oldStudent.label;
        }
        updateClearBtn();

        search.addEventListener('focus', () => {
            renderDropdown(hiddenId.value ? '' : search.value);
        });

        search.addEventListener('input', () => {
            const exact = students.find((s) => s.label === search.value);
            hiddenId.value = exact ? exact.id : '';
            search.setCustomValidity('');
            updateClearBtn();
            renderDropdown(search.value);
        });

        search.addEventListener('keydown', (e) => {
            if (!dropdown.classList.contains('show')) {
                if (e.key === 'ArrowDown') {
                    renderDropdown(search.value);
                }
                return;
            }

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                if (filtered.length > 0) {
                    activeIndex = (activeIndex + 1) % filtered.length;
                    highlightActive();
                }
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (filtered.length > 0) {
                    activeIndex = (activeIndex - 1 + filtered.length) % filtered.length;
                    highlightActive();
                }
            } else if (e.key === 'Enter') {
                if (activeIndex >= 0 && filtered[activeIndex]) {
                    e.preventDefault();
                    selectStudent(filtered[activeIndex]);
                }
            } else if (e.key === 'Escape') {
                closeDropdown();
            }
        });

        clearBtn.addEventListener('click', () => {
            search.value = '';
            hiddenId.value = '';
            search.setCustomValidity('');
            updateClearBtn();
            search.focus();
            renderDropdown('');
        });

        document.addEventListener('click', (e) => {
            if (!wrap.contains(e.target)) {
                closeDropdown();
            }
        });

        if (customSelect.value === 'Lainnya') checkCustomKeperluan(customSelect);

        form.addEventListener('submit', (event) => {
            if (!hiddenId.value) {
                const exact = students.find((s) => s.label === search.value);
                if (exact) {
                    hiddenId.value = exact.id;
                } else {
                    event.preventDefault();
                    search.setCustomValidity('Pilih siswa dari daftar yang tersedia.');
                    search.reportValidity();
                    search.focus();
                    renderDropdown(search.value);
                    return;
                }
            }
            if (form.dataset.submitting === 'true') {
                event.preventDefault();
                return;
            }
            form.dataset.submitting = 'true';
            submit.disabled = true;
            submit.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Menyimpan…';
        });

        if (window.matchMedia('(min-width: 992px)').matches && !search.value) search.focus({ preventScroll: true });
    });
</script>
@endpush
@endsection
