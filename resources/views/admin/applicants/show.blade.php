
@extends('layouts.app')

@section('title', 'Detail Calon Petugas')
@section('page-title', 'Detail Pendaftaran Petugas')

@section('content')

<style>
.applicant-detail {
    display: grid;
    gap: 18px;
    color: #19152F;
    font-family: 'DM Sans', sans-serif;
}

.detail-header,
.detail-card {
    background: white;
    border: 1px solid #EAE6F2;
    border-radius: 17px;
    padding: 22px;
}

.detail-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.detail-header h2 {
    font: 700 19px 'Space Grotesk', sans-serif;
    margin: 0 0 6px;
}

.detail-header p {
    color: #9993AD;
    font-size: 11px;
    margin: 0;
}

.detail-back {
    color: #7657F6;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
}

.detail-section-title {
    font: 700 14px 'Space Grotesk', sans-serif;
    margin: 0 0 17px;
}

.detail-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 17px;
}

.detail-item {
    padding: 12px;
    background: #FAF9FD;
    border-radius: 11px;
    min-width: 0;
}

.detail-item.full {
    grid-column: 1 / -1;
}

.detail-item small {
    display: block;
    color: #9993AD;
    font-size: 9px;
    font-weight: 700;
    margin-bottom: 7px;
    text-transform: uppercase;
    letter-spacing: .4px;
}

.detail-item strong,
.detail-item p {
    display: block;
    color: #37304E;
    font-size: 11px;
    line-height: 1.7;
    margin: 0;
    overflow-wrap: anywhere;
    white-space: pre-line;
}

.detail-status {
    display: inline-block;
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
}

.detail-status.pending {
    background: #FFF2DE;
    color: #B77D20;
}

.detail-status.approved {
    background: #E0F8F1;
    color: #239D80;
}

.detail-status.rejected {
    background: #FFF0F0;
    color: #C54B5B;
}

.detail-actions {
    display: flex;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 20px;
}

.btn-approve,
.btn-reject,
.btn-delete {
    border: none;
    border-radius: 10px;
    padding: 11px 17px;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
}

.btn-approve {
    background: #239D80;
    color: white;
}

.btn-reject {
    background: #FFF0F0;
    color: #C54B5B;
}

.btn-delete {
    background: #C9364D;
    color: white;
}

.btn-approve:hover,
.btn-reject:hover,
.btn-delete:hover {
    opacity: .85;
}

.detail-note {
    background: #F4F0FF;
    color: #7657F6;
    padding: 13px;
    border-radius: 11px;
    font-size: 10px;
    line-height: 1.7;
    margin-top: 15px;
}

.delete-note {
    background: #FFF0F0;
    color: #C54B5B;
    padding: 13px;
    border-radius: 11px;
    font-size: 10px;
    line-height: 1.7;
    margin-top: 15px;
}

@media(max-width: 600px) {
    .detail-grid {
        grid-template-columns: 1fr;
    }

    .detail-item.full {
        grid-column: auto;
    }

    .detail-actions {
        flex-direction: column;
    }

    .detail-actions form,
    .detail-actions button {
        width: 100%;
    }
}
</style>

<div class="applicant-detail">

    {{-- HEADER --}}
    <div class="detail-header">
        <div>
            <h2>Profil Calon Petugas</h2>
            <p>Periksa informasi dan kelengkapan data pendaftaran.</p>
        </div>

        <a href="{{ route('admin.applicants.index') }}" class="detail-back">
            ← Kembali ke Daftar
        </a>
    </div>

    {{-- STATUS PENDAFTARAN --}}
    <div class="detail-card">
        <h3 class="detail-section-title">Status Pendaftaran</h3>

        <span class="detail-status {{ $applicant->application_status }}">
            @if($applicant->application_status === 'pending')
                Menunggu Verifikasi
            @elseif($applicant->application_status === 'approved')
                Disetujui
            @else
                Ditolak
            @endif
        </span>

        <div class="detail-note">
            Pastikan seluruh informasi calon Petugas telah diperiksa
            sebelum memberikan keputusan.
        </div>
    </div>

    {{-- DATA PRIBADI --}}
    <div class="detail-card">
        <h3 class="detail-section-title">Informasi Pribadi</h3>

        <div class="detail-grid">

            <div class="detail-item">
                <small>Nama Lengkap</small>
                <strong>{{ $applicant->name ?: '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>NIK</small>
                <strong>{{ $applicant->nik ?: '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Email</small>
                <strong>{{ $applicant->email ?: '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Nomor Telepon</small>
                <strong>{{ $applicant->phone ?: '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Tempat Lahir</small>
                <strong>{{ $applicant->birth_place ?: '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Tanggal Lahir</small>
                <strong>
                    {{ $applicant->birth_date ? \Carbon\Carbon::parse($applicant->birth_date)->format('d F Y') : '-' }}
                </strong>
            </div>

            <div class="detail-item">
                <small>Jenis Kelamin</small>
                <strong>{{ $applicant->gender ?: '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Usia</small>
                <strong>
                    {{ $applicant->birth_date ? \Carbon\Carbon::parse($applicant->birth_date)->age . ' tahun' : '-' }}
                </strong>
            </div>

            <div class="detail-item full">
                <small>Alamat Lengkap</small>
                <p>{{ $applicant->address ?: '-' }}</p>
            </div>

        </div>
    </div>

    {{-- PENDIDIKAN --}}
    <div class="detail-card">
        <h3 class="detail-section-title">Riwayat Pendidikan</h3>

        <div class="detail-grid">

            <div class="detail-item">
                <small>Pendidikan Terakhir</small>
                <strong>{{ $applicant->education ?: '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Nama Sekolah / Institusi</small>
                <strong>{{ $applicant->school_name ?: '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Jurusan</small>
                <strong>{{ $applicant->major ?: '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Tahun Lulus</small>
                <strong>{{ $applicant->graduation_year ?: '-' }}</strong>
            </div>

        </div>
    </div>

    {{-- PENGALAMAN DAN KEMAMPUAN --}}
    <div class="detail-card">
        <h3 class="detail-section-title">Pengalaman dan Kompetensi</h3>

        <div class="detail-grid">

            <div class="detail-item full">
                <small>Pengalaman Kerja / Organisasi</small>
                <p>{{ $applicant->experience ?: 'Tidak ada pengalaman yang dicantumkan.' }}</p>
            </div>

            <div class="detail-item full">
                <small>Keahlian dan Keterampilan</small>
                <p>{{ $applicant->skills ?: '-' }}</p>
            </div>

        </div>
    </div>

    {{-- POSISI DAN MOTIVASI --}}
    <div class="detail-card">
        <h3 class="detail-section-title">Informasi Lamaran</h3>

        <div class="detail-grid">

            <div class="detail-item">
                <small>Posisi yang Dilamar</small>
                <strong>{{ $applicant->position ?: '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Tanggal Kesiapan Bekerja</small>
                <strong>
                    {{ $applicant->available_date ? \Carbon\Carbon::parse($applicant->available_date)->format('d F Y') : '-' }}
                </strong>
            </div>

            <div class="detail-item full">
                <small>Motivasi Bergabung</small>
                <p>{{ $applicant->motivation ?: '-' }}</p>
            </div>

            <div class="detail-item">
                <small>Tanggal Pendaftaran</small>
                <strong>{{ $applicant->created_at->format('d F Y, H:i') }}</strong>
            </div>

        </div>

        {{-- AKSI VERIFIKASI --}}
        @if($applicant->application_status === 'pending')
            <div class="detail-actions">

                <form method="POST"
                      action="{{ route('admin.applicants.reject', $applicant->id) }}"
                      onsubmit="return confirm('Yakin ingin menolak pendaftaran ini?')">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn-reject">
                        Tolak Pendaftaran
                    </button>
                </form>

                <form method="POST"
                      action="{{ route('admin.applicants.approve', $applicant->id) }}"
                      onsubmit="return confirm('Yakin ingin menyetujui pendaftaran ini?')">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn-approve">
                        ✓ Setujui Pendaftaran
                    </button>
                </form>

            </div>
        @endif

        {{-- AKSI HAPUS AKUN --}}
        <div class="delete-note">
            <strong>Pengelolaan Akun Petugas</strong><br>
            Gunakan fitur ini apabila Petugas sudah tidak bekerja atau
            tidak lagi memiliki akses ke sistem SIPEKA.
            Riwayat aktivitasnya tetap dipertahankan.
        </div>

        <div class="detail-actions">

            <form method="POST"
                  action="{{ route('admin.applicants.destroy', $applicant->id) }}"
                  onsubmit="return confirm('PERINGATAN! Yakin ingin menghapus akun {{ addslashes($applicant->name) }}? Akun ini tidak dapat login lagi setelah dihapus.')">

                @csrf
                @method('DELETE')

                <button type="submit" class="btn-delete">
                    🗑 Hapus Akun Petugas
                </button>

            </form>

        </div>

    </div>

</div>

@endsection
