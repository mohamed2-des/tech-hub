<?php

namespace App\Core\Services;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Csv;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileExportServices
{
    public function exportAndGetUrl(array $data, string $fileName, string $format = 'xlsx', string $disk = 'public'): array
    {
        $format = strtolower($format);
        $fileName = $this->generateFileName($fileName, $format);
        $storagePath = "exports/{$fileName}";

        if ($format === 'csv') {
            $this->exportToCsv($data, $storagePath, $disk);
        } elseif (in_array($format, ['xlsx', 'xls'])) {
            $this->exportToExcel($data, $storagePath, $disk);

        } else {
            throw new \Exception("Unsupported export format: {$format}");
        }

        return [
            'url' => asset('storage/' . $storagePath),
            'path' => $storagePath,
            'expires_at' => now()->addDays(7)->toDateTimeString()
        ];
    }


    protected function exportToExcel(array $data, string $path, string $disk): void
    {
        Storage::disk($disk)->makeDirectory(dirname($path));

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        if (!empty($data)) {
            if (isset($data[0]) && is_array($data[0])) {
                $headers = array_keys($data[0]); // Get headers from the first row's keys
                $sheet->fromArray([$headers], null, 'A0');

                $rows = array_map('array_values', $data);
                $sheet->fromArray($rows, null, 'A1');
            }
        }

        $fullPath = Storage::disk($disk)->path($path);
        $writer = new Xlsx($spreadsheet);
        $writer->save($fullPath);
    }



    // protected function exportToExcel(array $data, string $path, string $disk): void
    // {
    //     $spreadsheet = new Spreadsheet();
    //     $sheet = $spreadsheet->getActiveSheet();

    //     if (!empty($data)) {
    //         // إذا كانت البيانات عبارة عن مصفوفة متعددة الصفوف
    //         if (isset($data[0]) && is_array($data[0])) {
    //             // استخدام مفاتيح المصفوفة الأولى كعناوين
    //             $headers = array_values($data[0]);
    //             $sheet->fromArray([$headers], null, 'A0');

    //             // كتابة البيانات (القيم فقط بدون المفاتيح)
    //             $rows = array_map('array_values', $data);
    //             $sheet->fromArray($rows, null, 'A1');
    //         }
    //     }

    //     $fullPath = Storage::disk($disk)->path($path);
    //     $writer = new Xlsx($spreadsheet);
    //     $writer->save($fullPath);
    // }

    protected function exportToCsv(array $data, string $path, string $disk): void
    {
        $tempPath = Storage::disk('local')->path('temp_' . Str::random(16) . '.csv');

        $file = fopen($tempPath, 'w');
        fputcsv($file, array_keys($data));

        $rowData = $this->prepareRowData($data);
        foreach ($rowData as $row) {
            fputcsv($file, $row);
        }
        fclose($file);

        Storage::disk($disk)->put($path, file_get_contents($tempPath));
        unlink($tempPath);
    }

    protected function prepareRowData(array $data): array
    {
        $rowData = [];
        $rowCount = count(reset($data)) ?: 0;

        for ($i = 0; $i < $rowCount; $i++) {
            $row = [];
            foreach ($data as $column => $values) {
                $row[] = $values[$i] ?? null;
            }
            $rowData[] = $row;
        }

        return $rowData;
    }

    protected function generateFileName(string $baseName, string $extension): string
    {
        return Str::slug($baseName) . '_' . now()->format('Ymd_His') . '.' . $extension;
    }

    public function downloadFile(string $path, string $disk = 'public'): StreamedResponse
    {
        if (!Storage::disk($disk)->exists($path)) {
            abort(404, 'File not found');
        }

        return Storage::disk($disk)->download($path);
    }

    public function cleanupOldExports(int $days = 7, string $disk = 'public'): void
    {
        $files = Storage::disk($disk)->files('exports');

        foreach ($files as $file) {
            if (now()->diffInDays(Storage::disk($disk)->lastModified($file)) > $days) {
                Storage::disk($disk)->delete($file);
            }
        }
    }
}
