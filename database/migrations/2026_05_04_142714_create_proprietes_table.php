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
        Schema::create('proprietes', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->LongText('description');
            $table->integer('etage');
            $table->integer('chambre');
            $table->integer('piece');
            $table->integer('superfecie');
            $table->integer('prix');
            $table->string('ville');
            $table->string('code_postal');
            $table->string('adresse');
            $table->boolean('vendu')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proprietes');
    }
};
