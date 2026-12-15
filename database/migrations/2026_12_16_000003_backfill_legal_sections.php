<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['privacy_policy', 'terms_and_conditions'] as $key) {
            $page = DB::table('site_pages')->where('key', $key)->first();
            if (! $page) {
                continue;
            }

            $copy = json_decode($page->copy ?? '{}', true, flags: JSON_THROW_ON_ERROR) ?? [];
            $copy['sections'] ??= array_map(fn (int $index) => [
                'heading' => $copy["section_{$index}_heading"] ?? config("site_copy.$key.section_{$index}_heading"),
                'body' => $copy["section_{$index}_body"] ?? config("site_copy.$key.section_{$index}_body"),
            ], [1, 2, 3]);

            DB::table('site_pages')->where('id', $page->id)->update(['copy' => json_encode($copy, JSON_THROW_ON_ERROR)]);
        }
    }

    public function down(): void
    {
        // Preserve policy edits when rolling back.
    }
};
