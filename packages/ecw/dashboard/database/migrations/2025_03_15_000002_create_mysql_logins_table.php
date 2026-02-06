<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMysqlLoginsTable extends Migration
{
    public function up()
    {
        Schema::create('mysql_logins', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('mysql_username');
            $table->text('mysql_password');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('mysql_logins');
    }
}