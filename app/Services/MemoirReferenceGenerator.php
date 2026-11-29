<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class MemoirReferenceGenerator
{
    public function next(): string
    {
        $year = (int) now()->format('Y');
        $now = now();

        DB::table('memoir_sequences')->insertOrIgnore([
            'year' => $year,
            'last_number' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $sequence = DB::table('memoir_sequences')->where('year', $year)->lockForUpdate()->first();
        $number = $sequence->last_number + 1;

        DB::table('memoir_sequences')->where('year', $year)->update([
            'last_number' => $number,
            'updated_at' => $now,
        ]);

        return sprintf('MEM-%d-%05d', $year, $number);
    }
}
