<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Add a temporary column for the datetime values
        Schema::table('articles', function (Blueprint $table) {
            $table->timestamp('published_at_temp')->nullable();
        });

        // Copy data from string to timestamp, handling potential format issues
        $articles = DB::table('articles')->select('id', 'published_at')->get();
        foreach ($articles as $article) {
            $date = $article->published_at;
            // Try to parse the date string to a proper datetime format
            $parsed_date = null;

            if (!empty($date)) {
                // Handle different possible formats
                if (strtotime($date)) {
                    $parsed_date = date('Y-m-d H:i:s', strtotime($date));
                } else {
                    // If parsing fails, use current timestamp
                    $parsed_date = now();
                }
            }

            DB::table('articles')
                ->where('id', $article->id)
                ->update(['published_at_temp' => $parsed_date]);
        }

        // Drop the old column and rename the new one
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('published_at');
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->renameColumn('published_at_temp', 'published_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Add back the old string column
        Schema::table('articles', function (Blueprint $table) {
            $table->string('published_at_old')->nullable();
        });

        // Copy data back
        $articles = DB::table('articles')->select('id', 'published_at')->get();
        foreach ($articles as $article) {
            $date = $article->published_at;
            $string_date = $date ? date('Y-m-d H:i:s', strtotime($date)) : null;

            DB::table('articles')
                ->where('id', $article->id)
                ->update(['published_at_old' => $string_date]);
        }

        // Drop the datetime column and rename string column back
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('published_at');
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->renameColumn('published_at_old', 'published_at');
        });
    }
};