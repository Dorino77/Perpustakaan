<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Label Buku</title>
    <style>
        @page {
            size: A4;
            margin: 10mm;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .label-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            grid-gap: 5mm;
            padding: 5mm;
        }

        .label {
            border: 1px solid #000;
            padding: 4mm;
            height: 40mm;
            width: 60mm;
            box-sizing: border-box;
            page-break-inside: avoid;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-align: center;
        }

        .label-header {
            font-weight: bold;
            font-size: 9pt;
            line-height: 1.3;
            border-bottom: 1px solid #000;
            padding-bottom: 2mm;
        }

        .classification {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 2mm;
            font-weight: bold;
        }

        .class-number {
            font-size: 12pt;
        }

        .class-author {
            font-size: 11pt;
        }

        .class-title {
            font-size: 9pt;
            font-weight: normal;
        }

        .class-copy {
            font-size: 10pt;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }

        .print-controls {
            position: fixed;
            top: 10px;
            right: 10px;
            z-index: 1000;
            background: white;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
    </style>
</head>

<body>
    <div class="print-controls no-print">
        <button onclick="window.print()">Cetak Label</button>
        <button onclick="window.close()">Tutup</button>
    </div>

    <div class="label-container">
        <?php if (isset($books) && !empty($books)): ?>
            <?php foreach ($books as $book): ?>
                <div class="label">
                    <div class="label-header">
                        Perpustakaan Kanisius<br>

                    </div>

                    <div class="classification">
                        <div class="class-number">658.778</div>
                        <div class="class-author">
                            <?= strtoupper(substr($book['pengarang'], 0, 3)); ?>
                        </div>
                        <div class="class-title">
                            <?= strtoupper(substr($book['judulBuku'], 0, 1)); ?>
                        </div>
                        <div class="class-copy">
                            C.<?= $book['idBuku']; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="grid-column: 1 / -1; text-align: center; color: #999;">
                Tidak ada data buku untuk dicetak
            </div>
        <?php endif; ?>
    </div>

    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        };
    </script>
</body>

</html>