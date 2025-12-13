<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class CsvController extends Controller
{
    public function index()
    {
        return view('csv-viewer');
    }

    public function telemetry()
    {
        try {
            $data = DB::select("
                SELECT id, recorded_at, voltage, temp, is_active, source_file 
                FROM telemetry_legacy 
                ORDER BY recorded_at DESC 
                LIMIT 1000
            ");
            return response()->json([
                'data' => array_map(function($row) {
                    return [
                        'id' => $row->id,
                        'recorded_at' => $row->recorded_at,
                        'voltage' => (float)$row->voltage,
                        'temp' => (float)$row->temp,
                        'is_active' => isset($row->is_active) ? ($row->is_active ? 'ИСТИНА' : 'ЛОЖЬ') : null,
                        'source_file' => $row->source_file,
                    ];
                }, $data),
            ]);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}

