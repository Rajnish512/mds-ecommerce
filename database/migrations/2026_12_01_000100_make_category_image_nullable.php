<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('image')->nullable()->default(null)->change();
            $table->text('description')->nullable()->after('slug');
            $table->integer('sort_order')->default(0)->after('status');
        });

        // Only enforce unique slugs if existing rows already allow it.
        $duplicates = DB::table('categories')->select('slug')->groupBy('slug')->havingRaw('count(*) > 1')->exists();
        if (! $duplicates) {
            Schema::table('categories', function (Blueprint $table) {
                $table->unique('slug');
            });
        }
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['description', 'sort_order']);
        });
    }
};
