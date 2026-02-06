<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjektTable extends Migration
{
    public function up()
    {
        Schema::create('projekt', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('projektverzeichnis_id');
            $table->unsignedBigInteger('mysql_login_id')->nullable();
            $table->string('bezeichnung');
            $table->string('phpversion')->nullable();
            $table->string('git_branche')->nullable();
            $table->string('git_repository_path');
            $table->string('url');
            $table->string('mysql_database')->nullable();
            $table->timestamps();

            $table->foreign('projektverzeichnis_id')
                  ->references('id')->on('projektverzeichnis')
                  ->onDelete('cascade');

            $table->foreign('mysql_login_id')
                  ->references('id')->on('mysql_logins')
                  ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('projekt');
    }
}