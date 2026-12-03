
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Petugas | SIPEKA</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #123B70;
            --blue: #65AEF5;
            --baby-blue: #B9DCFF;
            --light-blue: #F0F7FF;
            --white: #FFFFFF;
            --text: #263B56;
            --muted: #7A8DA5;
            --border: #DCE9F7;
            --danger: #DC3545;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: linear-gradient(135deg, #F0F7FF, #FFFFFF 50%, #E6F3FF);
            min-height: 100vh;
            padding: 35px 20px;
            color: var(--text);
        }

        .register-wrapper {
            width: 100%;
            max-width: 1100px;
            margin: auto;
            background: white;
            display: grid;
            grid-template-columns: 0.75fr 1.25fr;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(18, 59, 112, .12);
            border: 1px solid rgba(185, 220, 255, .7);
        }

        .register-banner {
            background: linear-gradient(145deg, #123B70, #1765A9 65%, #65AEF5);
            color: white;
            padding: 50px 38px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .register-banner::before,
        .register-banner::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,.09);
        }

        .register-banner::before {
            width: 300px;
            height: 300px;
            right: -130px;
            top: -100px;
        }

        .register-banner::after {
            width: 220px;
            height: 220px;
            bottom: -90px;
            left: -70px;
        }

        .brand, .banner-content, .banner-footer {
            position: relative;
            z-index: 1;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 65px;
        }

        .logo-icon {
            width: 48px;
            height: 48px;
            background: white;
            color: var(--navy);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            font-weight: 800;
        }

        .brand-name {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .brand-tagline {
            font-size: 11px;
            color: #D7EAFF;
        }

        .banner-content h1 {
            font-size: 36px;
            line-height: 1.25;
            margin-bottom: 20px;
        }

        .banner-content h1 span {
            color: var(--baby-blue);
        }

        .banner-content p {
            font-size: 14px;
            line-height: 1.8;
            color: #DCEBFA;
        }

        .banner-footer {
            font-size: 11px;
            color: #D7EAFF;
            margin-top: 60px;
        }

        .register-form-panel {
            padding: 45px 50px;
        }

        .form-header {
            margin-bottom: 28px;
        }

        .badge {
            display: inline-block;
            background: #EAF4FF;
            color: var(--navy);
            padding: 9px 14px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .form-header h2 {
            font-size: 29px;
            color: var(--navy);
            margin-bottom: 8px;
        }

        .form-header p {
            font-size: 13px;
            color: var(--muted);
            line-height: 1.7;
        }

        .section-title {
            color: var(--navy);
            font-size: 16px;
            font-weight: 800;
            padding-bottom: 12px;
            margin: 28px 0 20px;
            border-bottom: 1px solid var(--border);
        }

        .section-title:first-of-type {
            margin-top: 0;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 16px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            min-height: 48px;
            border: 1.5px solid var(--border);
            background: #F8FBFF;
            border-radius: 11px;
            padding: 12px 14px;
            font-family: inherit;
            font-size: 13px;
            color: var(--text);
            outline: none;
            transition: .2s;
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .form-control:focus {
            border-color: var(--blue);
            background: white;
            box-shadow: 0 0 0 4px rgba(101,174,245,.12);
        }

        .form-control::placeholder {
            color: #A5B4C5;
        }

        .help-text {
            font-size: 11px;
            color: var(--muted);
            margin-top: 6px;
        }

        .error-message {
            color: var(--danger);
            font-size: 11px;
            margin-top: 6px;
        }

        .alert-error {
            background: #FFF0F0;
            border: 1px solid #FFD6D6;
            color: #B42332;
            padding: 14px 16px;
            border-radius: 12px;
            font-size: 12px;
            margin-bottom: 22px;
        }

        .register-info {
            background: #F0F7FF;
            border: 1px solid #DCEBFA;
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 23px;
            font-size: 12px;
            line-height: 1.7;
            color: #526F91;
        }

        .register-info strong {
            color: var(--navy);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control {
            padding-right: 65px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #5484B4;
            cursor: pointer;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
        }

        .btn-register {
            width: 100%;
            min-height: 54px;
            background: var(--navy);
            color: white;
            border: none;
            border-radius: 12px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: .25s;
            margin-top: 10px;
        }

        .btn-register:hover {
            background: #1B5B9B;
            box-shadow: 0 8px 20px rgba(18,59,112,.18);
            transform: translateY(-2px);
        }

        .login-link {
            text-align: center;
            font-size: 12px;
            color: var(--muted);
            margin-top: 22px;
        }

        .login-link a {
            color: #2878C5;
            font-weight: 700;
            text-decoration: none;
        }

        .form-bottom {
            margin-top: 30px;
            padding-top: 18px;
            border-top: 1px solid #EDF2F8;
            font-size: 10px;
            color: #9AAABD;
            text-align: center;
        }

        @media (max-width: 850px) {
            .register-wrapper {
                max-width: 600px;
                grid-template-columns: 1fr;
            }

            .register-banner {
                padding: 30px;
            }

            .brand-logo {
                margin-bottom: 30px;
            }

            .banner-content h1 {
                font-size: 28px;
            }

            .banner-footer {
                margin-top: 30px;
            }

            .register-form-panel {
                padding: 35px 30px;
            }
        }

        @media (max-width: 520px) {
            body {
                padding: 12px;
            }

            .register-form-panel {
                padding: 28px 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .form-header h2 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<div class="register-wrapper">

    <!-- BANNER KIRI -->
    <div class="register-banner">
        <div class="brand">
            <div class="brand-logo">
                <div class="logo-icon">S</div>
                <div>
                    <div class="brand-name">SIPEKA</div>
                    <div class="brand-tagline">
                        Sistem Informasi Pengelolaan Sampah
                    </div>
                </div>
            </div>
        </div>

        <div class="banner-content">
            <h1>
                Bersama Menjaga<br>
                Lingkungan <span>Lebih Baik.</span>
            </h1>

            <p>
                Bergabung menjadi petugas SIPEKA dan ikut berkontribusi
                dalam pengelolaan sampah yang lebih terorganisir,
                efisien, dan berkelanjutan.
            </p>
        </div>

        <div class="banner-footer">
            © {{ date('Y') }} SIPEKA. Sistem Pengelolaan Sampah.
        </div>
    </div>

    <!-- FORM REGISTER -->
    <div class="register-form-panel">

        <div class="form-header">
            <div class="badge">● REGISTRASI PETUGAS</div>
            <h2>Formulir Pendaftaran</h2>
            <p>
                Silakan lengkapi data diri dan informasi pekerjaan
                untuk membuat akun petugas SIPEKA.
            </p>
        </div>

        @if ($errors->any())
            <div class="alert-error">
                <strong>Pendaftaran gagal!</strong>
                <ul style="margin: 8px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="register-info">
            ℹ️ Data yang kamu masukkan akan digunakan untuk keperluan
            administrasi dan pengelolaan akun Petugas SIPEKA.
            NIK bersifat opsional.
        </div>

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <!-- DATA PRIBADI -->
            <div class="section-title">01. Data Pribadi</div>

            <div class="form-grid">

                <div class="form-group full">
                    <label for="name">Nama Lengkap *</label>
                    <input type="text" id="name" name="name"
                        class="form-control"
                        placeholder="Masukkan nama lengkap sesuai identitas"
                        value="{{ old('name') }}" required>
                    @error('name') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="nik">NIK</label>
                    <input type="text" id="nik" name="nik"
                        class="form-control" maxlength="16"
                        inputmode="numeric"
                        placeholder="16 digit NIK"
                        value="{{ old('nik') }}">
                    <div class="help-text">Opsional, isi jika diperlukan.</div>
                    @error('nik') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="phone">Nomor HP / WhatsApp *</label>
                    <input type="tel" id="phone" name="phone"
                        class="form-control"
                        placeholder="Contoh: 081234567890"
                        value="{{ old('phone') }}" required>
                    @error('phone') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="birth_place">Tempat Lahir *</label>
                    <input type="text" id="birth_place" name="birth_place"
                        class="form-control"
                        placeholder="Kota tempat lahir"
                        value="{{ old('birth_place') }}" required>
                    @error('birth_place') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="birth_date">Tanggal Lahir *</label>
                    <input type="date" id="birth_date" name="birth_date"
                        class="form-control"
                        value="{{ old('birth_date') }}"
                        max="{{ date('Y-m-d', strtotime('-1 day')) }}"
                        required>
                    @error('birth_date') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="age">Umur</label>
                    <input type="text" id="age" class="form-control"
                        placeholder="Otomatis dari tanggal lahir" readonly>
                </div>

                <div class="form-group">
                    <label for="gender">Jenis Kelamin *</label>
                    <select id="gender" name="gender" class="form-control" required>
                        <option value="">Pilih jenis kelamin</option>
                        <option value="Laki-laki" {{ old('gender') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('gender') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('gender') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group full">
                    <label for="address">Alamat Lengkap *</label>
                    <textarea id="address" name="address" class="form-control"
                        placeholder="Nama jalan, RT/RW, kelurahan/desa, kecamatan, kota/kabupaten"
                        required>{{ old('address') }}</textarea>
                    @error('address') <div class="error-message">{{ $message }}</div> @enderror
                </div>

            </div>

            <!-- PENDIDIKAN -->
            <div class="section-title">02. Riwayat Pendidikan</div>

            <div class="form-grid">

                <div class="form-group">
                    <label for="education">Pendidikan Terakhir *</label>
                    <select id="education" name="education" class="form-control" required>
                        <option value="">Pilih pendidikan</option>
                        @foreach (['SMP','SMA/SMK','D1','D2','D3','D4/S1','S2','S3'] as $level)
                            <option value="{{ $level }}" {{ old('education') == $level ? 'selected' : '' }}>
                                {{ $level }}
                            </option>
                        @endforeach
                    </select>
                    @error('education') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="graduation_year">Tahun Lulus *</label>
                    <input type="number" id="graduation_year" name="graduation_year"
                        class="form-control" min="1950" max="{{ date('Y') }}"
                        placeholder="Contoh: 2024"
                        value="{{ old('graduation_year') }}" required>
                    @error('graduation_year') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="school_name">Nama Sekolah / Kampus *</label>
                    <input type="text" id="school_name" name="school_name"
                        class="form-control"
                        placeholder="Nama institusi pendidikan"
                        value="{{ old('school_name') }}" required>
                    @error('school_name') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="major">Jurusan *</label>
                    <input type="text" id="major" name="major"
                        class="form-control"
                        placeholder="Contoh: Teknik Lingkungan"
                        value="{{ old('major') }}" required>
                    @error('major') <div class="error-message">{{ $message }}</div> @enderror
                </div>

            </div>

            <!-- PENGALAMAN DAN PEKERJAAN -->
            <div class="section-title">03. Pengalaman dan Posisi Pekerjaan</div>

            <div class="form-grid">

                <div class="form-group full">
                    <label for="position">Posisi yang Dilamar *</label>
                    <select id="position" name="position" class="form-control" required>
                        <option value="">Pilih posisi pekerjaan</option>
                        @php
                            $positions = [
                                'Petugas Sampah',
                          
                            ];
                        @endphp
                        @foreach ($positions as $position)
                            <option value="{{ $position }}" {{ old('position') == $position ? 'selected' : '' }}>
                                {{ $position }}
                            </option>
                        @endforeach
                    </select>
                    @error('position') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group full">
                    <label for="experience">Pengalaman Kerja</label>
                    <textarea id="experience" name="experience" class="form-control"
                        placeholder="Ceritakan pengalaman kerja atau organisasi yang pernah diikuti. Jika belum ada, tulis Belum memiliki pengalaman.">{{ old('experience') }}</textarea>
                    <div class="help-text">Boleh dikosongkan jika belum memiliki pengalaman.</div>
                    @error('experience') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group full">
                    <label for="skills">Keahlian dan Kemampuan *</label>
                    <textarea id="skills" name="skills" class="form-control"
                        placeholder="Contoh: kerja sama tim, komunikasi, pengoperasian komputer, pengelolaan sampah"
                        required>{{ old('skills') }}</textarea>
                    @error('skills') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group full">
                    <label for="motivation">Alasan Ingin Bergabung dengan SIPEKA *</label>
                    <textarea id="motivation" name="motivation" class="form-control"
                        placeholder="Ceritakan alasan dan motivasi kamu ingin bergabung menjadi petugas SIPEKA"
                        required>{{ old('motivation') }}</textarea>
                    @error('motivation') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group full">
                    <label for="available_date">Tanggal Siap Mulai Bekerja *</label>
                    <input type="date" id="available_date" name="available_date"
                        class="form-control"
                        min="{{ date('Y-m-d') }}"
                        value="{{ old('available_date') }}" required>
                    @error('available_date') <div class="error-message">{{ $message }}</div> @enderror
                </div>

            </div>

            <!-- AKUN -->
            <div class="section-title">04. Informasi Akun</div>

            <div class="form-grid">

                <div class="form-group full">
                    <label for="email">Email Aktif *</label>
                    <input type="email" id="email" name="email"
                        class="form-control"
                        placeholder="contoh@email.com"
                        value="{{ old('email') }}" required>
                    @error('email') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password *</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password"
                            class="form-control"
                            placeholder="Minimal 8 karakter" required>
                        <button type="button" class="toggle-password"
                            onclick="togglePassword('password', this)">Lihat</button>
                    </div>
                    @error('password') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password *</label>
                    <div class="password-wrapper">
                        <input type="password" id="password_confirmation"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Ulangi password" required>
                        <button type="button" class="toggle-password"
                            onclick="togglePassword('password_confirmation', this)">Lihat</button>
                    </div>
                </div>

            </div>

            <div class="register-info">
                Dengan mendaftar, kamu menyatakan bahwa informasi yang
                diberikan sudah benar dan dapat dipertanggungjawabkan.
            </div>

            <button type="submit" class="btn-register">
                Daftar Sebagai Petugas →
            </button>

        </form>

        <div class="login-link">
            Sudah memiliki akun?
            <a href="{{ route('login') }}">Masuk sekarang</a>
        </div>

        <div class="form-bottom">
            SIPEKA · Sistem Informasi Pengelolaan Sampah
        </div>

    </div>
</div>

<script>
    // Tampilkan atau sembunyikan password
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);

        if (input.type === 'password') {
            input.type = 'text';
            button.textContent = 'Sembunyi';
        } else {
            input.type = 'password';
            button.textContent = 'Lihat';
        }
    }

    // Hitung umur otomatis berdasarkan tanggal lahir
    const birthDateInput = document.getElementById('birth_date');
    const ageInput = document.getElementById('age');

    function calculateAge() {
        if (!birthDateInput.value) {
            ageInput.value = '';
            return;
        }

        const birth = new Date(birthDateInput.value + 'T00:00:00');
        const today = new Date();

        let age = today.getFullYear() - birth.getFullYear();

        const birthdayNotYet =
            today.getMonth() < birth.getMonth() ||
            (today.getMonth() === birth.getMonth() &&
             today.getDate() < birth.getDate());

        if (birthdayNotYet) {
            age--;
        }

        ageInput.value = age >= 0 ? age + ' tahun' : '';
    }

    birthDateInput.addEventListener('change', calculateAge);
    calculateAge();
</script>

</body>
</html>
