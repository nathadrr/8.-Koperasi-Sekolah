<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use ZipArchive;

class TransactionExportController extends Controller
{
    public function __invoke(Request $request, string $format): StreamedResponse
    {
        $filters = $request->only(['search', 'status', 'date']);

        $transactions = Transaction::with(['user', 'details.product'])
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('transaction_code', 'like', "%{$search}%")
                      ->orWhere('id', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($userQuery) use ($search) {
                          $userQuery->where('name', 'like', "%{$search}%")
                                    ->orWhere('email', 'like', "%{$search}%");
                      });
                });
            })
            ->when($filters['status'] ?? null, function ($query, $status) {
                if ($status === 'paid') {
                    $query->whereIn('payment_status', ['paid', 'completed', 'settlement']);
                } else {
                    $query->where('payment_status', $status);
                }
            })
            ->when($filters['date'] ?? null, fn ($query, $date) => $query->whereDate('created_at', $date))
            ->latest()
            ->get();

        $headers = [
            'No',
            'Kode Transaksi',
            'Tanggal',
            'Nama Pembeli',
            'Email Pembeli',
            'Daftar Barang',
            'Total Harga (Rp)',
            'Status Pembayaran',
        ];

        $rows = [];
        foreach ($transactions as $index => $trx) {
            $itemsList = $trx->details->map(function ($detail) {
                $productName = $detail->product->name ?? 'Produk';
                return "{$productName} ({$detail->quantity}x)";
            })->implode(', ');

            $rows[] = [
                $index + 1,
                $trx->transaction_code ?? ('#' . $trx->id),
                $trx->created_at ? $trx->created_at->format('d-m-Y H:i') : '-',
                $trx->user->name ?? 'User',
                $trx->user->email ?? '-',
                $itemsList ?: '-',
                (float) $trx->total_price,
                strtoupper($trx->payment_status ?? 'PENDING'),
            ];
        }

        $filename = 'laporan-transaksi-koperasi-' . now()->format('Ymd-His') . '.' . $format;

        if ($format === 'csv') {
            return response()->streamDownload(function () use ($headers, $rows) {
                $handle = fopen('php://output', 'w');
                // Tambahkan UTF-8 BOM agar karakter terbaca rapi saat dibuka di Microsoft Excel
                fwrite($handle, "\xEF\xBB\xBF");
                fputcsv($handle, $headers);

                foreach ($rows as $row) {
                    fputcsv($handle, $row);
                }

                fclose($handle);
            }, $filename, [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ]);
        }

        // Format XLSX murni menggunakan ZipArchive bawaan PHP (tanpa library tambahan)
        return response()->streamDownload(function () use ($headers, $rows) {
            $tempFile = tempnam(sys_get_temp_dir(), 'xlsx_');
            $zip = new ZipArchive();
            $zip->open($tempFile, ZipArchive::CREATE | ZipArchive::OVERWRITE);

            $zip->addFromString('[Content_Types].xml', $this->getContentTypesXml());
            $zip->addFromString('_rels/.rels', $this->getRelsXml());
            $zip->addFromString('xl/workbook.xml', $this->getWorkbookXml());
            $zip->addFromString('xl/_rels/workbook.xml.rels', $this->getWorkbookRelsXml());
            $zip->addFromString('xl/worksheets/sheet1.xml', $this->getSheetXml($headers, $rows));

            $zip->close();

            readfile($tempFile);
            @unlink($tempFile);
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function getContentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '</Types>';
    }

    private function getRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    private function getWorkbookXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Laporan Transaksi" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';
    }

    private function getWorkbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '</Relationships>';
    }

    private function getSheetXml(array $headers, array $rows): string
    {
        $cols = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
        $sheetData = '<row r="1">';

        foreach ($headers as $colIndex => $header) {
            $cellRef = $cols[$colIndex] . '1';
            $escaped = htmlspecialchars((string) $header, ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $sheetData .= "<c r=\"{$cellRef}\" t=\"inlineStr\"><is><t>{$escaped}</t></is></c>";
        }
        $sheetData .= '</row>';

        foreach ($rows as $rowIndex => $row) {
            $rowNumber = $rowIndex + 2;
            $sheetData .= "<row r=\"{$rowNumber}\">";

            foreach ($row as $colIndex => $value) {
                $cellRef = $cols[$colIndex] . $rowNumber;
                if (is_int($value) || is_float($value)) {
                    $sheetData .= "<c r=\"{$cellRef}\" t=\"n\"><v>{$value}</v></c>";
                } else {
                    $escaped = htmlspecialchars((string) $value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                    $sheetData .= "<c r=\"{$cellRef}\" t=\"inlineStr\"><is><t>{$escaped}</t></is></c>";
                }
            }

            $sheetData .= '</row>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . "<sheetData>{$sheetData}</sheetData>"
            . '</worksheet>';
    }
}