<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            if (! Schema::hasColumn('doctors', 'motto')) {
                $table->string('motto', 255)->nullable()->after('biography');
            }
            if (! Schema::hasColumn('doctors', 'schedule_note')) {
                $table->text('schedule_note')->nullable()->after('motto');
            }
        });
    }

    public function down(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropColumn(['motto', 'schedule_note']);
        });
    }
};
