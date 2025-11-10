<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->unique()->after('name');
            $table->string('avatar_path')->nullable()->after('password');
            $table->string('location')->nullable()->after('avatar_path');
            $table->string('website')->nullable()->after('location');
            $table->string('twitter')->nullable()->after('website');
            $table->string('github')->nullable()->after('twitter');
            $table->text('bio')->nullable()->after('github');

        });

        Schema::table('articles',function (Blueprint $table){
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete()->after('id');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username','avatar_path','location','website','twitter','github','bio']);
        });
    }
};
