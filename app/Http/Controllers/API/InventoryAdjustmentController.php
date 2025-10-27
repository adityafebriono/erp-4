<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class InventoryAdjustmentController extends Controller
{
    
    // public function store(Request $request)
    // {
    //     $data = $request->validate([
    //         'inventory_id'          => ['required','integer','exists:inventories,id'],
    //         'uuid'                  => ['required','uuid'],
    //         'product_id'            => ['required','integer','exists:master_item_products,id'],
    //         'stock_onhand'          => ['required','numeric','min:0'],
    //         'in'                    => ['required','numeric','min:0'],
    //         'out'                   => ['required','numeric','min:0'],
    //         'actual_qty'            => ['required','numeric','min:0'],
    //         'location'              => ['nullable','string','max:100'],
    //         'image'                 => ['nullable','string'],
    //         'note'                  => ['nullable','string'],
    //         'created_by'            => ['required','integer'],
    //         'created_at'            => ['nullable','date'],   
    //         'updated_at'            => ['nullable','date'],
    //         'revision'              => ['nullable','numeric'],
    //         'difference'            => ['nullable','numeric'],
    //         'status_difference'     => ['nullable','string','max:255'],  
    //         'status_scanning'       => ['nullable','string','max:255'], 
    //         'stock_opname_event_id' => ['required','integer'],
    //         'doc_no'                => ['required','string','max:100'],
    //     ]);

    //     $res = $this->persistOne($data);
    //     return response()->json(['ok' => true] + $res, 200);
    // }

    // public function storeBulk(Request $request)
    // {
    //     $validated = $request->validate([
    //         'data'                                 => ['required','array','min:1','max:1000'],
    //         'data.*.inventory_id'                  => ['required','integer','exists:inventories,id'],
    //         'data.*.uuid'                          => ['required','uuid'],
    //         'data.*.product_id'                    => ['required','integer','exists:master_item_products,id'],
    //         'data.*.stock_onhand'                  => ['required','numeric','min:0'],
    //         'data.*.in'                            => ['required','numeric','min:0'],
    //         'data.*.out'                           => ['required','numeric','min:0'],
    //         'data.*.actual_qty'                    => ['required','numeric','min:0'],
    //         'data.*.location'                      => ['nullable','string','max:100'],
    //         'data.*.image'                         => ['nullable','string'],
    //         'data.*.note'                          => ['nullable','string'],
    //         'data.*.created_by'                    => ['required','integer'],
    //         'data.*.created_at'                    => ['nullable','date'],
    //         'data.*.updated_at'                    => ['nullable','date'],
    //         'data.*.revision'                      => ['nullable','numeric'],
    //         'data.*.difference'                    => ['nullable','numeric'],
    //         'data.*.status_difference'             => ['nullable','string','max:255'],
    //         'data.*.status_scanning'               => ['nullable','string','max:255'],
    //         'data.*.stock_opname_event_id'         => ['required','integer'],
    //         'data.*.doc_no'                        => ['required','string','max:100'],
    //     ]);

    //     $ok = 0; $fail = 0; $errs = []; $samples = [];

    //     foreach ($validated['data'] as $i => $row) {
    //         try {
    //             $r = $this->persistOne($row);
    //             $ok++;
    //             if (count($samples) < 10) $samples[] = $r;
    //         } catch (\Throwable $e) {
    //             $fail++;
    //             if (count($errs) < 10) {
    //                 $errs[] = [
    //                     'index'        => $i,
    //                     'inventory_id' => $row['inventory_id'] ?? null,
    //                     'doc_no'       => $row['doc_no'] ?? null,
    //                     'error'        => $e->getMessage(),
    //                 ];
    //             }
    //         }
    //     }

    //     return response()->json([
    //         'ok'                  => true,
    //         'inserted_or_updated' => $ok,
    //         'failed'              => $fail,
    //         'sample_results'      => $samples,
    //         'errors_sample'       => $errs,
    //     ], 200);

    // }

    // protected function persistOne(array $d): array
    // {
    //     return DB::transaction(function () use ($d) {
    //         // Normalisasi teks
    //         $docNo    = mb_substr(trim((string)($d['doc_no'] ?? '')), 0, 100);
    //         $uuid     = mb_substr(trim((string)($d['uuid'] ?? '')), 0, 100);
    //         $location = isset($d['location']) ? mb_substr((string)$d['location'], 0, 100) : null;

    //         // Lock inventory supaya konsisten baca stok saat perhitungan
    //         $inv = DB::table('inventories')->lockForUpdate()
    //             ->where('id', $d['inventory_id'])->first();
    //         if (!$inv) abort(422, 'Inventory not found');

    //         // Cast angka
    //         $stockOnhand = (float) $d['stock_onhand'];
    //         $qtyIn       = (float) $d['in'];
    //         $qtyOut      = (float) $d['out'];
    //         $actualQty   = (float) $d['actual_qty'];

    //         // Expected qty (teoritis) dan difference
    //         $expected    = $stockOnhand + $qtyIn - $qtyOut;
    //         $difference  = array_key_exists('difference', $d) && $d['difference'] !== null
    //             ? (float)$d['difference']
    //             : ($actualQty - $expected);

    //         $statusDiff  = array_key_exists('status_difference', $d) && $d['status_difference'] !== null
    //             ? (int)$d['status_difference']
    //             : ($difference == 0 ? 0 : ($difference > 0 ? 1 : -1)); 

    //         $now = now()->format('Y-m-d H:i:s');

    //         $createdAt = isset($d['created_at']) && $d['created_at']
    //             ? Carbon::parse($d['created_at'])->format('Y-m-d H:i:s')
    //             : $now;

    //         $updatedAt = isset($d['updated_at']) && $d['updated_at']
    //             ? Carbon::parse($d['updated_at'])->format('Y-m-d H:i:s')
    //             : $now;

    //         // Kunci unik per dokumen SO — sesuaikan kebutuhanmu
    //         $keys = [
    //             'inventory_id'          => (int)$d['inventory_id'],
    //             'stock_opname_event_id' => (int)$d['stock_opname_event_id'],
    //             'doc_no'                => $docNo,
    //             'uuid'                  => $uuid,
    //         ];

    //         // Data baris yang disimpan
    //         $row = [
    //             'uuid'               => $uuid,
    //             'product_id'         => (int)$d['product_id'],
    //             'stock_onhand'       => $stockOnhand,
    //             'in'                 => $qtyIn,
    //             'out'                => $qtyOut,
    //             'actual_qty'         => $actualQty,
    //             'location'           => $location,
    //             'image'              => $d['image'] ?? null,
    //             'note'               => $d['note'] ?? null,
    //             'created_by'         => $d['created_by'] ?? null,
    //             'revision'           => isset($d['revision']) ? (float)$d['revision'] : null,
    //             'difference'         => $difference,
    //             'status_difference'  => $statusDiff,
    //             'status_scanning'    => isset($d['status_scanning']) ? (int)$d['status_scanning'] : null,
    //             'updated_at'         => $updatedAt,
    //         ];

    //         // Upsert ke tabel SO detail (ganti ke nama tabelmu jika berbeda)
    //         $exists = DB::table('inventory_stock_opnames')->where($keys)->exists();

    //         if ($exists) {
    //             DB::table('inventory_stock_opnames')->where($keys)->update($row);
    //         } else {
    //             DB::table('inventory_stock_opnames')->insert($keys + $row + [
    //                 'created_at' => $createdAt,
    //             ]);
    //         }

    //         return [
    //             'inventory_id'          => (int)$d['inventory_id'],
    //             'uuid'                  => $uuid,
    //             'product_id'            => (int)$d['product_id'],
    //             'stock_onhand'          => $stockOnhand,
    //             'in'                    => $qtyIn,
    //             'out'                   => $qtyOut,
    //             'actual_qty'            => $actualQty,
    //             'location'              => $location,
    //             'image'                => $d['image'] ?? null,
    //             'note'                 => $d['note'] ?? null,
    //             'created_by'           => $d['created_by'] ?? null,
    //             'created_at'           => $createdAt,
    //             'updated_at'           => $updatedAt,
    //             'revision'             => $d['revision'] ?? null,
    //             'difference'           => $difference,
    //             'status_difference'    => $statusDiff,
    //             'status_scanning'      => $d['status_scanning'] ?? null,
    //             'stock_opname_event_id'=> (int)$d['stock_opname_event_id'],
    //             'doc_no'               => $docNo,
    //             'expected_qty'         => $expected
    //         ];

    //     });
    // }

public function store(Request $request)
{
    $data = $request->validate([
        // DILARANG KIRIM
        'status_difference'     => ['prohibited'],
        'status_scanning'       => ['prohibited'],

        'inventory_id'          => ['required','integer','exists:inventories,id'],
        'uuid'                  => ['required','uuid'],
        'product_id'            => ['required','integer','exists:master_item_products,id'],
        'stock_onhand'          => ['required','numeric','min:0'],
        'in'                    => ['required','numeric','min:0'],
        'out'                   => ['required','numeric','min:0'],
        'actual_qty'            => ['required','numeric','min:0'],
        'location'              => ['nullable','string','max:100'],
        'image'                 => ['nullable','string'],
        'note'                  => ['nullable','string'],
        'created_by'            => ['required','integer'],
        'created_at'            => ['nullable','date'],
        'updated_at'            => ['nullable','date'],
        'revision'              => ['nullable','numeric'],
        // difference boleh ada, tapi TIDAK dipakai (akan dihitung ulang)
        'difference'            => ['nullable','numeric'],
        'stock_opname_event_id' => ['required','integer'],
        'doc_no'                => ['required','string','max:100'],
    ]);

    $res = $this->persistOne($data);
    return response()->json(['ok' => true] + $res, 200);
}

public function storeBulk(Request $request)
{
    $validated = $request->validate([
        'data'                                 => ['required','array','min:1','max:1000'],
        'data.*.status_difference'             => ['prohibited'],
        'data.*.status_scanning'               => ['prohibited'],

        'data.*.inventory_id'                  => ['required','integer','exists:inventories,id'],
        'data.*.uuid'                          => ['required','uuid'],
        'data.*.product_id'                    => ['required','integer','exists:master_item_products,id'],
        'data.*.stock_onhand'                  => ['required','numeric','min:0'],
        'data.*.in'                            => ['required','numeric','min:0'],
        'data.*.out'                           => ['required','numeric','min:0'],
        'data.*.actual_qty'                    => ['required','numeric','min:0'],
        'data.*.location'                      => ['nullable','string','max:100'],
        'data.*.image'                         => ['nullable','string'],
        'data.*.note'                          => ['nullable','string'],
        'data.*.created_by'                    => ['required','integer'],
        'data.*.created_at'                    => ['nullable','date'],
        'data.*.updated_at'                    => ['nullable','date'],
        'data.*.revision'                      => ['nullable','numeric'],
        'data.*.difference'                    => ['nullable','numeric'],
        'data.*.stock_opname_event_id'         => ['required','integer'],
        'data.*.doc_no'                        => ['required','string','max:100'],
    ]);

    $ok = 0; $fail = 0; $errs = []; $samples = [];

    foreach ($validated['data'] as $i => $row) {
        try {
            $r = $this->persistOne($row);
            $ok++;
            if (count($samples) < 10) $samples[] = $r;
        } catch (\Throwable $e) {
            $fail++;
            if (count($errs) < 10) {
                $errs[] = [
                    'index'        => $i,
                    'inventory_id' => $row['inventory_id'] ?? null,
                    'doc_no'       => $row['doc_no'] ?? null,
                    'error'        => $e->getMessage(),
                ];
            }
        }
    }

    return response()->json([
        'ok'                  => true,
        'inserted_or_updated' => $ok,
        'failed'              => $fail,
        'sample_results'      => $samples,
        'errors_sample'       => $errs,
    ], 200);
}

protected function persistOne(array $d): array
{
    return DB::transaction(function () use ($d) {
        $docNo    = mb_substr(trim((string)($d['doc_no'] ?? '')), 0, 100);
        $uuid     = mb_substr(trim((string)($d['uuid'] ?? '')), 0, 100);
        $location = isset($d['location']) ? mb_substr((string)$d['location'], 0, 100) : null;

        $inv = DB::table('inventories')->lockForUpdate()
            ->where('id', $d['inventory_id'])->first();
        if (!$inv) abort(422, 'Inventory not found');

        $stockOnhand = (int) round((float)$d['stock_onhand']);
        $qtyIn       = (int) round((float)$d['in']);
        $qtyOut      = (int) round((float)$d['out']);
        $actualQty   = (int) round((float)$d['actual_qty']);

        $expected   = $stockOnhand + $qtyIn - $qtyOut;
        $difference = $actualQty - $expected;

        $now = now()->format('Y-m-d H:i:s');
        $createdAt = !empty($d['created_at']) ? Carbon::parse($d['created_at'])->format('Y-m-d H:i:s') : $now;
        $updatedAt = !empty($d['updated_at']) ? Carbon::parse($d['updated_at'])->format('Y-m-d H:i:s') : $now;

        $keys = [
            'inventory_id'          => (int)$d['inventory_id'],
            'stock_opname_event_id' => (int)$d['stock_opname_event_id'],
            'doc_no'                => $docNo,
            'uuid'                  => $uuid,
        ];

        $row = [
            'uuid'          => $uuid,
            'product_id'    => (int)$d['product_id'],
            'stock_onhand'  => $stockOnhand,
            'in'            => $qtyIn,   // JANGAN tulis '"in"' di key
            'out'           => $qtyOut,  // JANGAN tulis '"out"' di key
            'actual_qty'    => $actualQty,
            'location'      => $location,
            'image'         => $d['image'] ?? null,
            'note'          => $d['note'] ?? null,
            'created_by'    => $d['created_by'] ?? null,
            'revision'      => isset($d['revision']) ? (int) round((float)$d['revision']) : null,
            'difference'    => (int)$difference,
            'updated_at'    => $updatedAt,
            // TIDAK ada status_difference / status_scanning di sini
        ];

        $exists = DB::table('inventory_stock_opnames')->where($keys)->exists();
        if ($exists) {
            DB::table('inventory_stock_opnames')->where($keys)->update($row);
        } else {
            DB::table('inventory_stock_opnames')->insert($keys + $row + [
                'created_at' => $createdAt,
            ]);
        }

        return [
            'inventory_id'          => (int)$d['inventory_id'],
            'uuid'                  => $uuid,
            'product_id'            => (int)$d['product_id'],
            'stock_onhand'          => $stockOnhand,
            'in'                    => $qtyIn,
            'out'                   => $qtyOut,
            'actual_qty'            => $actualQty,
            'expected_qty'          => $expected,
            'difference'            => (int)$difference,
            'location'              => $location,
            'image'                 => $d['image'] ?? null,
            'note'                  => $d['note'] ?? null,
            'created_by'            => $d['created_by'] ?? null,
            'created_at'            => $createdAt,
            'updated_at'            => $updatedAt,
            'revision'              => isset($d['revision']) ? (int) round((float)$d['revision']) : null,
            'stock_opname_event_id' => (int)$d['stock_opname_event_id'],
            'doc_no'                => $docNo,
        ];
    });
}


}
