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
        Schema::create('torpek', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->string("clan");
            $table->enum("gender", ["F", "N"]);
            $table->integer("weight")->unsigned();
            $table->integer("height")->unsigned();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('torpek');
    }
};
