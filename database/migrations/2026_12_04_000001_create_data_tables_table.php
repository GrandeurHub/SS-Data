<?php

use Database\Seeders\DataTableSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_tables', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('no')->nullable();      // the "No." column of the Excel sheet
            $table->text('title');                          // Data Table
            $table->string('tags', 500)->nullable();
            $table->string('earliest')->nullable();         // Earliest Data Available (free text: "January-June 1970", "1998" ...)
            $table->string('latest')->nullable();           // Latest Data Available
            $table->string('time_scale')->nullable();       // Minimum Time Scale
            $table->string('frequency')->nullable();        // Frequency of Data Gathering
            $table->string('dissemination')->nullable();    // Schedule of Data Dissemination
            $table->string('source')->nullable();
            $table->date('date_browsed')->nullable();       // last checked for updates
            $table->date('date_downloaded')->nullable();    // last updated
            $table->text('url')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('no');
        });

        // Fill the table from the uploaded Excel sheet, so "php artisan migrate" is all that is needed.
        (new DataTableSeeder)->run();
    }

    public function down(): void
    {
        Schema::dropIfExists('data_tables');
    }
};
