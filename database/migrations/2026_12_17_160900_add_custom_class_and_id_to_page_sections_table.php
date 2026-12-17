<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('page_sections', function (Blueprint $table) {
            $table->string('custom_class')->nullable()->after('is_active');
            $table->string('custom_id')->nullable()->after('custom_class');
        });
    }

    public function down(): void
    {
        Schema::table('page_sections', function (Blueprint $table) {
            $table->dropColumn(['custom_class', 'custom_id']);
        });
    }
};
