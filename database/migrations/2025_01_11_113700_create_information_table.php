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
        Schema::create('information', function (Blueprint $table) {
            $table->id();
            $table->longText('description_about');
            $table->longText('description_team');
            $table->longText('description_service');
            $table->longText('description_addresse_1');
            $table->longText('description_addresse_2');
            $table->string('email');
            $table->string('account_Fecbook_instgram');
            $table->string('website_url');
            $table->string('phone');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('information');
    }
};
