<?php

namespace App\Core\Services;

use Closure;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Box\Spout\Reader\Common\Creator\ReaderEntityFactory;

class FileImportServices
{
    public function readInChunks($file, int $chunkSize, Closure $callback): void
    {
        $reader = ReaderEntityFactory::createXLSXReader();
        $reader->open($file);

        $data = [];
        $rowCount = 0;

        foreach ($reader->getSheetIterator() as $sheet) {
            foreach ($sheet->getRowIterator() as $row) {
                $data[] = $row->toArray();
                $rowCount++;

                if ($rowCount >= $chunkSize) {
                    $callback($data);
                    $data = [];
                    $rowCount = 0;
                }
            }
        }

        if ($rowCount > 0) {
            $callback($data);
        }

        $reader->close();
    }

    
    public function importToArray($file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $fileName = 'temp_' . Str::random(10) . '.' . $extension;
        $path = $file->storeAs('temp', $fileName);

        try {
            $fullPath = storage_path('app/' . $path);
            
            if ($extension === 'csv') {
                return $this->processCsv($fullPath);
            } elseif (in_array($extension, ['xlsx', 'xls'])) {
                return $this->processExcel($fullPath);
            } else {
                throw new \Exception(__("Unsupported file type: {$extension}"));
            }
        } finally {
            Storage::delete($path);
        }
    }

    protected function processCsv(string $filePath): array
    {
        $file = fopen($filePath, 'r');
        $headers = fgetcsv($file);
        $data = [];

        foreach ($headers as $header) {
            $data[$header] = [];
        }

        while (($row = fgetcsv($file)) !== false) {
            foreach ($headers as $index => $header) {
                // تحويل القيم الفارغة إلى null
                $value = isset($row[$index]) && $row[$index] !== '' ? $row[$index] : null;
                $data[$header][] = $value;
            }
        }

        fclose($file);
        return $data;
    }

    protected function processExcel(string $filePath): array
    {
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath);
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();

        if (count($rows) < 1) {
            return [];
        }

        $headers = array_shift($rows);
        $data = [];

        foreach ($headers as $header) {
            $data[$header] = [];
        }

        foreach ($rows as $row) {
            foreach ($headers as $index => $header) {
                $value = isset($row[$index]) && $row[$index] !== '' ? $row[$index] : null;
                $data[$header][] = $value;
            }
        }

        return $data;
    }

    protected function convertEmptyToNull(array $data): array
    {
        return array_map(function ($item) {
            return $item === '' ? null : $item;
        }, $data);
    }
}