<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('vacancies', function (Blueprint $table) {
            $table->string('position')->after('title');
            $table->integer('candidates_needed')->default(1)->after('employment_type');
            $table->date('active_until')->nullable()->after('candidates_needed');
            $table->integer('min_experience')->default(0)->after('active_until'); // in years
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vacancies', function (Blueprint $table) {
            $table->dropColumn(['position', 'candidates_needed', 'active_until', 'min_experience']);
        });
    }
};
