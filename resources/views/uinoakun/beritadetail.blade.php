<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $berita->judul }}</title>

    <style>
        body{
            font-family: system-ui;
            background:#f5f5f5;
            margin:0;
            color:#222;
        }

        .container{
            max-width:900px;
            margin:40px auto;
            background:white;
            padding:40px;
            border-radius:16px;
            box-shadow:0 4px 20px rgba(0,0,0,0.08);
        }

        .cover{
            width:100%;
            height:420px;
            object-fit:cover;
            border-radius:12px;
            margin-bottom:24px;
        }

        h1{
            font-size:36px;
            margin-bottom:12px;
            color:#28543C;
        }

        .tanggal{
            color:#777;
            margin-bottom:28px;
            font-size:14px;
        }

        .isi{
            line-height:1.8;
            font-size:17px;
            white-space:pre-line;
        }

        .btn-back{
            display:inline-block;
            margin-top:40px;
            padding:12px 20px;
            background:#337047;
            color:white;
            text-decoration:none;
            border-radius:8px;
        }
    </style>
</head>
<body>

<div class="container">

    @if($berita->gambar)
        <img 
            src="{{ asset('storage/'.$berita->gambar) }}" 
            class="cover"
        >
    @endif

    <h1>{{ $berita->judul }}</h1>

   <div class="tanggal">
    {{ \Carbon\Carbon::parse($berita->tanggal_publikasi)->format('d M Y') }}
    @if($berita->sumber)
        &nbsp;·&nbsp; Sumber: <a href="{{ $berita->sumber }}" target="_blank" style="color:#337047;">{{ $berita->sumber }}</a>
    @endif
</div>

    <div class="isi">
        {{ $berita->isi }}
    </div>

    <a href="{{ route('beranda') }}" class="btn-back">
        Kembali
    </a>

</div>

</body>
</html>