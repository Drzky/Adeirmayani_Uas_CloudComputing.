
@extends('layouts.app')

@section('title', 'Data Pemilahan')
@section('page-title', 'Data Pemilahan')

@section('content')
<style>
.sort-page{
    --ink:#574B76;
    --muted:#9991B0;
    --lilac:#B9A3FF;
    font-family:'DM Sans',sans-serif;
    color:var(--ink);
    display:grid;
    gap:22px;
    position:relative;
    isolation:isolate;
}

.sort-page:before{
    content:"";
    position:absolute;
    inset:-25px -20px;
    z-index:-2;
    pointer-events:none;
    background:
        radial-gradient(ellipse at 5% 5%,#C7E8FF80,transparent 35%),
        radial-gradient(ellipse at 95% 15%,#FFCBE580,transparent 32%),
        radial-gradient(ellipse at 50% 70%,#D9CEFF55,transparent 40%),
        radial-gradient(ellipse at 90% 95%,#FFE0CF55,transparent 35%);
    border-radius:35px;
}

/* ===== DREAMY GALAXY BANNER ===== */
.sort-head{
    position:relative;
    isolation:isolate;
    overflow:hidden;
    min-height:205px;
    padding:34px 36px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:20px;
    flex-wrap:wrap;
    border:1px solid #FFFFFF;
    border-radius:28px;
    background:
        radial-gradient(ellipse at 85% 15%,#FFFFFFD9,transparent 22%),
        radial-gradient(ellipse at 15% 110%,#FFC8E8,transparent 42%),
        radial-gradient(ellipse at 70% 110%,#A9DFFF,transparent 47%),
        radial-gradient(ellipse at 50% -30%,#D6C3FF,transparent 60%),
        linear-gradient(115deg,#E6E0FF,#F9E8FF 50%,#DFF5FF);
    box-shadow:0 15px 38px #B8A6E82B,inset 0 1px 0 #FFFFFF;
    animation:sortEnter .6s ease both;
}

.sort-head:before{
    content:"";
    position:absolute;
    width:210px;
    height:210px;
    right:12%;
    top:-25px;
    border-radius:50%;
    z-index:-1;
    border:1px solid #FFFFFFB0;
    background:
        radial-gradient(circle at 28% 23%,#FFFFFF 0%,#F4E5FF 15%,#C8DFFF 43%,#BDA9FF 70%,#E9BFE8 100%);
    box-shadow:
        0 0 0 12px #FFFFFF20,
        0 0 0 27px #FFFFFF16,
        0 0 0 44px #FFFFFF12,
        0 0 45px #BBA8FF60;
    animation:sortPlanet 9s ease-in-out infinite;
}

.sort-head:after{
    content:"✦     ✧       ✦     ✧";
    position:absolute;
    right:8%;
    top:16%;
    color:#FFFFFF;
    font-size:22px;
    letter-spacing:12px;
    text-shadow:0 0 12px #9F8AFF;
    animation:sortTwinkle 3s ease-in-out infinite;
    pointer-events:none;
}

.sort-head-content{
    position:relative;
    z-index:2;
    max-width:530px;
}

.sort-head-label{
    display:inline-flex;
    align-items:center;
    gap:7px;
    padding:7px 13px;
    margin-bottom:13px;
    border:1px solid #FFFFFF;
    border-radius:30px;
    background:#FFFFFF80;
    color:#8B76C2;
    font-size:10px;
    font-weight:700;
    letter-spacing:1px;
    box-shadow:0 4px 15px #B9A6FF18;
}

.sort-head h2{
    font:700 30px 'Space Grotesk',sans-serif;
    margin:0 0 10px;
    color:#65518F;
    letter-spacing:-1px;
    text-shadow:0 2px 0 #FFFFFF80;
}

.sort-head p{
    font-size:12px;
    color:#897EA8;
    margin:0;
    line-height:1.8;
    max-width:430px;
}

.sort-head p span{
    color:#AA8CE0;
}

.sort-head .sort-btn{
    position:relative;
    z-index:3;
}

/* Planet orbit decoration */
.sort-orbit{
    position:absolute;
    width:280px;
    height:125px;
    right:8%;
    top:37px;
    border:1px solid #FFFFFFB5;
    border-radius:50%;
    transform:rotate(-25deg);
    pointer-events:none;
    z-index:0;
}

.sort-orbit:before{
    content:"";
    position:absolute;
    width:13px;
    height:13px;
    top:15px;
    left:30px;
    border-radius:50%;
    background:linear-gradient(135deg,#FFFFFF,#FFBDE3);
    box-shadow:0 0 14px #FFBDE3;
}

.sort-orbit:after{
    content:"✦";
    position:absolute;
    right:12px;
    bottom:15px;
    font-size:24px;
    color:#FFFFFF;
    text-shadow:0 0 12px #A48AFF;
}

.sort-star{
    position:absolute;
    color:#FFFFFF;
    text-shadow:0 0 12px #B9A6FF;
    pointer-events:none;
    animation:sortTwinkle 3s ease-in-out infinite;
}

.sort-star.one{right:37%;top:23%;font-size:20px}
.sort-star.two{right:6%;bottom:18%;font-size:15px;animation-delay:1s}
.sort-star.three{left:45%;bottom:15%;font-size:12px;animation-delay:1.5s}
.sort-star.four{left:7%;top:14%;font-size:17px;animation-delay:.5s}

@keyframes sortPlanet{
    0%,100%{transform:translateY(0) rotate(-5deg)}
    50%{transform:translateY(-8px) rotate(5deg)}
}

@keyframes sortTwinkle{
    0%,100%{opacity:.45;transform:translateY(0) scale(.9)}
    50%{opacity:1;transform:translateY(-4px) scale(1.1)}
}

@keyframes sortEnter{
    from{opacity:0;transform:translateY(10px)}
    to{opacity:1;transform:translateY(0)}
}

/* BUTTON */
.sort-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:7px;
    padding:12px 19px;
    background:linear-gradient(120deg,#A7D9FF,#B9A6FF 55%,#F5BFE5);
    color:#fff;
    border:1px solid #FFFFFFB0;
    border-radius:13px;
    text-decoration:none;
    font-size:12px;
    font-weight:700;
    cursor:pointer;
    box-shadow:0 7px 18px #B9A6FF35;
    transition:transform .2s ease,box-shadow .2s ease;
    white-space:nowrap;
}

.sort-btn:hover{
    color:#fff;
    transform:translateY(-3px);
    box-shadow:0 10px 23px #B9A6FF55;
}

/* STATISTICS */
.sort-stats{
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:15px;
}

.sort-stat{
    position:relative;
    padding:22px 20px;
    border-radius:21px;
    overflow:hidden;
    border:1px solid #FFFFFF;
    background:linear-gradient(145deg,#FFFFFFF2,#F9F5FFDE);
    box-shadow:0 10px 27px #B7A9D81C;
    transition:transform .25s ease,box-shadow .25s ease;
    animation:sortEnter .55s ease both;
}

.sort-stat:nth-child(1){animation-delay:.05s;background:linear-gradient(145deg,#FFFFFF,#F0E9FF)}
.sort-stat:nth-child(2){animation-delay:.1s;background:linear-gradient(145deg,#FFFFFF,#E9F7FF)}
.sort-stat:nth-child(3){animation-delay:.15s;background:linear-gradient(145deg,#FFFFFF,#FFF0F8)}
.sort-stat:nth-child(4){animation-delay:.2s;background:linear-gradient(145deg,#FFFFFF,#E8FBF5)}

.sort-stat:hover{
    transform:translateY(-5px);
    box-shadow:0 15px 30px #B7A9D833;
}

.sort-stat:after{
    content:"✧";
    position:absolute;
    right:15px;
    top:12px;
    font-size:24px;
    color:#B9A6FF;
    opacity:.65;
}

.sort-stat:nth-child(2):after{color:#83CFFF}
.sort-stat:nth-child(3):after{color:#FFC3DE}
.sort-stat:nth-child(4):after{color:#A5E5D4}

.sort-stat small{
    display:block;
    font-size:11px;
    color:#9890B0;
    line-height:1.6;
}

.sort-stat strong{
    display:block;
    font:700 27px 'Space Grotesk',sans-serif;
    color:#6E5A99;
    margin-top:12px;
    word-break:break-word;
}

.sort-stat strong small{
    display:inline;
    font-size:12px;
    color:#9890B0;
}

/* PANEL */
.sort-panel{
    background:linear-gradient(145deg,#FFFFFFF5,#FAF8FFED);
    border:1px solid #FFFFFF;
    border-radius:25px;
    padding:25px;
    box-shadow:0 15px 38px #B5A8D522,inset 0 1px 0 #FFFFFF;
    animation:sortEnter .6s ease both;
}

.sort-panel h3{
    font:700 17px 'Space Grotesk',sans-serif;
    margin:0 0 8px;
    color:#66558D;
}

.sort-panel h3:before{
    content:"✦ ";
    color:#A993FF;
}

.sort-muted{
    font-size:12px;
    color:#9992B0;
    margin:0;
    line-height:1.7;
}

/* FILTER */
.sort-filter{
    display:grid;
    grid-template-columns:2fr 1fr 1fr auto;
    gap:10px;
    margin:22px 0;
    padding:15px;
    background:linear-gradient(120deg,#F1F8FF,#F8F2FF,#FFF4FA);
    border:1px solid #FFFFFF;
    border-radius:18px;
}

.sort-filter input,
.sort-filter select{
    height:42px;
    width:100%;
    min-width:0;
    border:1px solid #E8E4F5;
    border-radius:11px;
    padding:0 12px;
    font:12px 'DM Sans',sans-serif;
    color:#655A82;
    background:#FFFFFFD9;
    outline:none;
    transition:border-color .2s,box-shadow .2s;
}

.sort-filter input:focus,
.sort-filter select:focus{
    border-color:#B9A6FF;
    box-shadow:0 0 0 3px #C9B8FF25;
}

.sort-filter input::placeholder{color:#B0A9C2}

.sort-reset{
    height:42px;
    padding:0 14px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(120deg,#E9E4FF,#FCE7F5);
    color:#8373A6;
    border:1px solid #FFFFFF;
    border-radius:11px;
    text-decoration:none;
    font-size:11px;
    font-weight:700;
    transition:transform .2s;
}

.sort-reset:hover{
    color:#66558D;
    transform:translateY(-2px);
}

/* TABLE */
.sort-table-wrap{
    overflow-x:auto;
    border:1px solid #F0EBFA;
    border-radius:17px;
    background:#FFFFFFC9;
    scrollbar-width:thin;
    scrollbar-color:#D5C9F6 #F8F5FF;
}

.sort-table{
    width:100%;
    border-collapse:separate;
    border-spacing:0;
    min-width:780px;
}

.sort-table th{
    background:linear-gradient(120deg,#EAF5FF,#F1ECFF,#FFF0F8);
    color:#81749F;
    text-align:left;
    font-size:10px;
    font-weight:700;
    letter-spacing:.5px;
    padding:15px 13px;
    white-space:nowrap;
}

.sort-table td{
    padding:15px 13px;
    border-bottom:1px solid #F2EFF8;
    font-size:11px;
    color:#706782;
    vertical-align:middle;
}

.sort-table tbody tr{transition:background .2s}

.sort-table tbody tr:hover{
    background:linear-gradient(90deg,#F1F8FF80,#F8F1FF80,#FFF3F980);
}

.sort-table tbody tr:last-child td{border-bottom:0}

.sort-code{
    display:inline-block;
    color:#8A73D8;
    font-weight:700;
    font-size:12px;
    margin-bottom:5px;
}

.sort-badge{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:6px 10px;
    border-radius:30px;
    font-size:10px;
    font-weight:700;
    white-space:nowrap;
    border:1px solid #FFFFFF;
}

.sort-organik{background:#DDF8EE;color:#399D7E}
.sort-anorganik{background:#EAE5FF;color:#8565CF}
.sort-residu{background:#FFF0DC;color:#B58242}
.sort-menunggu{background:#FFF1DA;color:#B58242}
.sort-diproses{background:#E4F3FF;color:#4E8CC0}
.sort-selesai{background:#DDF8EE;color:#399D7E}

.sort-actions{
    display:flex;
    gap:6px;
    align-items:center;
}

.sort-actions a,
.sort-actions button{
    border:1px solid #FFFFFF;
    border-radius:9px;
    padding:8px 10px;
    text-decoration:none;
    font:600 10px 'DM Sans',sans-serif;
    cursor:pointer;
    transition:transform .2s,filter .2s;
    white-space:nowrap;
}

.sort-actions a:hover,
.sort-actions button:hover{
    transform:translateY(-2px);
    filter:brightness(.97);
}

.sort-actions form{margin:0}

.sort-detail{background:#EEE9FF;color:#8166C9}
.sort-edit{background:#E4F4FF;color:#4789B5}
.sort-delete{background:#FFE8EF;color:#C65C7A}

.sort-empty{
    text-align:center;
    padding:40px!important;
    color:#A49BB9!important;
}

.sort-empty:before{
    content:"✧ ";
    color:#B9A6FF;
}

.sort-pagination{
    margin-top:20px;
    display:flex;
    justify-content:center;
}

.sort-pagination nav{
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    gap:5px;
}

.sort-pagination nav span,
.sort-pagination nav a{
    border-radius:10px!important;
    border:1px solid #EDE7F8!important;
    background:#FFFFFFD9!important;
    color:#8978B0!important;
    font-size:11px!important;
    box-shadow:none!important;
}

.sort-pagination nav span[aria-current="page"]{
    background:linear-gradient(120deg,#B9DFFF,#D2C4FF)!important;
    color:#66558D!important;
    border-color:#FFFFFF!important;
}

/* RESPONSIVE */
@media(max-width:1000px){
    .sort-stats{grid-template-columns:repeat(2,minmax(0,1fr))}
    .sort-filter{grid-template-columns:1fr 1fr}
    .sort-filter input{grid-column:span 2}
}

@media(max-width:600px){
    .sort-page{gap:15px}
    .sort-head{
        padding:25px 20px;
        border-radius:21px;
        min-height:190px;
    }
    .sort-head h2{font-size:23px}
    .sort-head p{max-width:270px}
    .sort-head:before{
        width:130px;
        height:130px;
        right:-12px;
        top:5px;
    }
    .sort-orbit{
        width:170px;
        height:85px;
        right:-15px;
        top:35px;
    }
    .sort-head:after{right:4%;font-size:15px}
    .sort-star.one{right:35%}
    .sort-stats{gap:10px}
    .sort-stat{padding:17px 14px;border-radius:17px}
    .sort-stat strong{font-size:23px}
    .sort-stat small{font-size:10px}
    .sort-panel{padding:16px;border-radius:20px}
    .sort-filter{grid-template-columns:1fr;gap:9px;padding:12px}
    .sort-filter input{grid-column:auto}
    .sort-filter>div{width:100%}
    .sort-filter>div .sort-btn,
    .sort-filter>div .sort-reset{flex:1}
}

@media(prefers-reduced-motion:reduce){
    .sort-page *,
    .sort-page *:before,
    .sort-page *:after{
        animation:none!important;
        transition:none!important;
    }
}
</style>

<div class="sort-page">

    <div class="sort-head">

        <div class="sort-head-content">
            <div class="sort-head-label">SIPEKA - MANAGEMENT </div>

            <h2>Data Pemilahan Sampah</h2>

            <p>
                Kelola dan pantau seluruh aktivitas pemilahan sampah
                dengan mudah dalam satu ruang <span>✧</span>
            </p>
        </div>

        <div class="sort-orbit"></div>
        <span class="sort-star one">✦</span>
        <span class="sort-star two">✧</span>
        <span class="sort-star three">✦</span>
        <span class="sort-star four">✧</span>

        <a href="{{ route('admin.pemilahan.create') }}" class="sort-btn">
            + Tambah Pemilahan
        </a>

    </div>

    <section class="sort-stats">

        <div class="sort-stat">
            <small>Total Aktivitas Pemilahan</small>
            <strong>{{ number_format($totalSortings) }}</strong>
        </div>

        <div class="sort-stat">
            <small>Total Berat Dipilah</small>
            <strong>{{ number_format((float)$totalWeight,2,',','.') }} <small>kg</small></strong>
        </div>

        <div class="sort-stat">
            <small>Menunggu</small>
            <strong>{{ number_format($waitingSortings) }}</strong>
        </div>

        <div class="sort-stat">
            <small>Selesai</small>
            <strong>{{ number_format($completedSortings) }}</strong>
        </div>

    </section>

    <section class="sort-panel">

        <h3>Daftar Aktivitas Pemilahan</h3>
        <p class="sort-muted">Pantau seluruh data pemilahan sampah yang tercatat dari petugas.</p>

        <form method="GET" action="{{ route('admin.pemilahan.index') }}" class="sort-filter">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari kode atau petugas..."
            >

            <select name="type">
                <option value="">Semua Jenis</option>
                @foreach(['organik','anorganik','residu'] as $type)
                    <option value="{{ $type }}" @selected(request('type') == $type)>
                        {{ ucfirst($type) }}
                    </option>
                @endforeach
            </select>

            <select name="status">
                <option value="">Semua Status</option>
                @foreach(['menunggu','diproses','selesai'] as $status)
                    <option value="{{ $status }}" @selected(request('status') == $status)>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>

            <div style="display:flex;gap:7px">
                <button class="sort-btn" type="submit">Cari ✦</button>
                <a class="sort-reset" href="{{ route('admin.pemilahan.index') }}">Reset</a>
            </div>

        </form>

        <div class="sort-table-wrap">

            <table class="sort-table">

                <thead>
                    <tr>
                        <th>KODE / TANGGAL</th>
                        <th>DATA SAMPAH</th>
                        <th>JENIS</th>
                        <th>BERAT</th>
                        <th>PETUGAS</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($sortings as $sorting)

                    <tr>
                        <td>
                            <span class="sort-code">{{ $sorting->sorting_code }}</span>
                            <br>
                            {{ $sorting->sorting_date?->format('d M Y') }}
                        </td>

                        <td>{{ $sorting->wasteRecord?->waste_name ?? '-' }}</td>

                        <td>
                            <span class="sort-badge sort-{{ $sorting->waste_type }}">
                                {{ ucfirst($sorting->waste_type) }}
                            </span>
                        </td>

                        <td>
                            <strong>{{ number_format((float)$sorting->weight,2,',','.') }}</strong> kg
                        </td>

                        <td>{{ $sorting->officer?->name ?? 'Belum ditentukan' }}</td>

                        <td>
                            <span class="sort-badge sort-{{ $sorting->status }}">
                                {{ ucfirst($sorting->status) }}
                            </span>
                        </td>

                        <td>
                            <div class="sort-actions">

                                <a class="sort-detail" href="{{ route('admin.pemilahan.show',$sorting->id) }}">
                                    Detail
                                </a>

                                <a class="sort-edit" href="{{ route('admin.pemilahan.edit',$sorting->id) }}">
                                    Edit
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('admin.pemilahan.destroy',$sorting->id) }}"
                                    onsubmit="return confirm('Hapus data pemilahan ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button class="sort-delete" type="submit">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="sort-empty">
                            Belum ada data pemilahan.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        <div class="sort-pagination">
            {{ $sortings->withQueryString()->links() }}
        </div>

    </section>

</div>
@endsection
