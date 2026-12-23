<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Week 14 - SEO URL Structure: Menambahkan kolom slug pada tabel programs.
     */
    public function up(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
        });

        // Backfill slug unik untuk data program yang sudah ada
        $existing = DB::table('programs')->select('id', 'name')->get();
        $usedSlugs = [];
        foreach ($existing as $row) {
            $base = Str::slug($row->name) ?: 'program-' . $row->id;
            $slug = $base;
            $counter = 2;
            while (in_array($slug, $usedSlugs, true)) {
                $slug = $base . '-' . $counter;
                $counter++;
            }
            $usedSlugs[] = $slug;
            DB::table('programs')->where('id', $row->id)->update(['slug' => $slug]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
