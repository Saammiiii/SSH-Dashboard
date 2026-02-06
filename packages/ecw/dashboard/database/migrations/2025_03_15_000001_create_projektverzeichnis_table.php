<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjektverzeichnisTable extends Migration
{
    public function up()
    {
        Schema::create('projektverzeichnis', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('kundenserver');
            $table->string('ip_or_url');
            $table->string('ssh_username');
            $table->text('ssh_password')->nullable(); 
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('projektverzeichnis');
    }
}