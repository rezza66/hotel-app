<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->timestamp('email_verified_at')->nullable()->after('email');
            $table->string('password')->nullable()->after('email_verified_at');
            $table->string('avatar')->nullable()->after('password');
            $table->date('birth_date')->nullable()->after('avatar');
            $table->enum('gender', ['male', 'female'])->nullable()->after('birth_date');
            $table->rememberToken();
        });
    }

    public function down()
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn(['email_verified_at', 'password', 'avatar', 'birth_date', 'gender', 'remember_token']);
        });
    }
};