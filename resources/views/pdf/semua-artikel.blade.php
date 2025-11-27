<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kumpulan Artikel E-Mading</title>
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
            font-size: 11pt; 
            line-height: 1.4; 
            color: #333; 
        }
        .cover { 
            text-align: center; 
            border: 3px solid #000; 
            padding: 30px; 
            margin-bottom: 30px; 
        }
        .cover-title { 
            font-size: 24pt; 
            font-weight: bold; 
            margin-bottom: 20px; 
        }
        .cover-subtitle {
            font-size: 16pt;
            margin-bottom: 15px;
        }
        .artikel { 
            margin-bottom: 40px; 
            border-bottom: 2px solid #ccc; 
            padding-bottom: 20px; 
            page-break-inside: avoid;
        }
        .artikel-title { 
            font-size: 16pt; 
            font-weight: bold; 
            text-transform: uppercase; 
            margin-bottom: 10px; 
        }
        .artikel-meta { 
            background: #f0f0f0; 
            padding: 8px; 
            border: 1px solid #ccc; 
            margin: 10px 0; 
            font-size: 10pt; 
        }
        .artikel-content { 
            text-align: justify; 
            margin-top: 15px; 
            line-height: 1.5;
        }
        .page-break { 
            page-break-before: always; 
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
    <div class="cover">
        <div class="cover-title">KUMPULAN ARTIKEL</div>
        <div class="cover-subtitle">E-MADING SMK BAKTINUSANTARA 666</div>
        <div style="margin-top: 20px; font-size: 14pt;">
            <strong>Total: {{ $total_artikel }} Artikel</strong>
        </div>
        <div style="margin-top: 10px; font-size: 12pt;">
            Dicetak: {{ $tanggal_cetak }}
        </div>
    </div>

    @foreach($artikels as $index => $artikel)
        @if($index > 0)
            <div class="page-break"></div>
        @endif
        
        <div class="artikel">
            <div class="artikel-title">{{ strtoupper($artikel->judul) }}</div>
            <div class="artikel-meta">
                <strong>PENULIS:</strong> {{ strtoupper($artikel->user->nama) }} | 
                <strong>KATEGORI:</strong> {{ strtoupper($artikel->kategori->nama_kategori) }} | 
                <strong>TANGGAL:</strong> {{ strtoupper($artikel->created_at->format('d M Y')) }} | 
                <strong>LIKES:</strong> {{ $artikel->likes ?? 0 }}
            </div>
            <div class="artikel-content">
                {!! nl2br(e($artikel->isi)) !!}
            </div>
        </div>
    @endforeach
</body>
</html>