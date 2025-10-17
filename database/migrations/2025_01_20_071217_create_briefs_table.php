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
        Schema::create('briefs', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->enum('client_type', ['new', 'curret'])->default('new');
            $table->string('client_name');
            $table->string('company_name');
            $table->string('phone');
            $table->string('email');
            $table->string('website_url');
            $table->text('company_work');
            $table->longText('company_brief');
            
            $table->string('project_name');
            $table->string('project_type');
            $table->longText('about_project');
            
            $table->enum('logo_type', ['iconic', 'typeface', 'letter', 'compoanion', 'characters', 'arabic calligraphy'])->default('iconic');
            $table->string('path_logo')->nullable();
            
            $table->string('path_logo1')->nullable();
            
            $table->string('path_logo2')->nullable();
            
            $table->text('colors_favorite');
            
            $table->enum('for_who', ['MEN', 'KIDS', 'YOUTH', 'WOMEN', 'ALL'])->default('ALL');
            $table->text('special_audience')->nullable();
            
            $table->enum('kind_logo', ['FUN', 'ADVENTURE', 'CONSISTENCY', 'POWER', 'QUALITY'])->default('FUN');
            $table->text('special_idea')->nullable();
            $table->date('final_deadline');
            
            $table->boolean('is_new')->default(true); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('briefs');
    }
};
