<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $artikel->judul }}</title>
    <script>
        window.onload = function() {
            window.print();
        }
    </script>
    <style>
        @page { 
            margin: 2cm; 
            size: A4;
        }
        @media print {
            body { -webkit-print-color-adjust: exact; }
            .no-print { display: none; }
        }
        body { 
            font-family: 'DejaVu Sans', sans-serif; 
            font-size: 12pt; 
            line-height: 1.5; 
            color: #333; 
        }
        .header { 
            text-align: center; 
            border-bottom: 2px solid #000; 
            padding-bottom: 15px; 
            margin-bottom: 20px; 
        }
        .title { 
            font-size: 18pt; 
            font-weight: bold; 
            text-transform: uppercase; 
            margin-bottom: 10px; 
        }
        .school { 
            font-size: 14pt; 
            font-weight: bold; 
        }
        .meta { 
            background: #f0f0f0; 
            padding: 10px; 
            border: 1px solid #ccc; 
            margin: 15px 0; 
        }
        .meta-row { 
            margin: 5px 0; 
        }
        .content { 
            text-align: justify; 
            margin-top: 20px; 
            line-height: 1.6;
        }
        .footer { 
            margin-top: 30px; 
            text-align: center; 
            font-size: 10pt; 
            color: #666; 
            border-top: 1px solid #ccc; 
            padding-top: 10px; 
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center; margin: 20px; padding: 10px; background: #e3f2fd; border: 1px solid #2196f3; border-radius: 5px;">
        <p><strong>Halaman ini akan otomatis terprint.</strong></p>
        <p>Jika tidak terprint otomatis, tekan <strong>Ctrl+P</strong> untuk print manual.</p>
        <button onclick="window.print()" style="padding: 10px 20px; background: #2196f3; color: white; border: none; border-radius: 3px; cursor: pointer;">Print Sekarang</button>
        <button onclick="window.close()" style="padding: 10px 20px; background: #f44336; color: white; border: none; border-radius: 3px; cursor: pointer; margin-left: 10px;">Tutup</button>
    </div>
    <div class="header">
        <div class="title">{{ strtoupper($artikel->judul) }}</div>
        <div class="school">SMK BAKTINUSANTARA 666</div>
        <div>E-MADING DIGITAL</div>
    </div>
    
    <div class="meta">
        <div class="meta-row"><strong>PENULIS:</strong> {{ strtoupper($artikel->user->nama) }}</div>
        <div class="meta-row"><strong>KATEGORI:</strong> {{ strtoupper($artikel->kategori->nama_kategori) }}</div>
        <div class="meta-row"><strong>TANGGAL PUBLISH:</strong> {{ strtoupper($artikel->created_at->format('d M Y')) }}</div>
        <div class="meta-row"><strong>JUMLAH LIKES:</strong> {{ $artikel->likes ?? 0 }}</div>
    </div>
    
    <div class="content">
        {!! nl2br(e($artikel->isi)) !!}
    </div>
    
    <div class="footer">
        <p><strong>Dokumen ini dicetak dari E-Mading SMK BAKTINUSANTARA 666</strong></p>
        <p>Dicetak pada: {{ $tanggal_cetak }}</p>
    </div>
</body>
</html>