<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlayersTable extends Migration
{
    public function up()
    {
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->unsignedTinyInteger('group_number')->comment('1-7');
            $table->unsignedSmallInteger('cost')->default(0);
            $table->integer('poy_score')->default(0);
            $table->dateTime('poy_updated_at')->nullable();

            $table->index('group_number');
        });
    }

    public function down()
    {
        Schema::dropIfExists('players');
    }
}
