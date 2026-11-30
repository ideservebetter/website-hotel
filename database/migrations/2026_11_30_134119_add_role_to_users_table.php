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
        $table->enum('role', ['admin', 'staff', 'customer'])->default('customer')->after('email');
        $table->string('no_hp', 15)->nullable()->after('role');
        $table->text('alamat')->nullable()->after('no_hp');
        $table->boolean('is_active')->default(true)->after('alamat');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
