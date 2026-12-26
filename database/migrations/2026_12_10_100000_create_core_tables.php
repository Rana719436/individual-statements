<?php
use Illuminate\Database\Migrations\Migration; 
use Illuminate\Database\Schema\Blueprint; 
use Illuminate\Support\Facades\Schema;
// هنا بعمل الجداول الأساسية اللي جزء الفواتير بيعتمد عليها
// نسخة مبسطة على قد الجزء بتاعي، فيها الأعمدة اللي صفحتي بتقراها بس 
return new class extends Migration
{
    public function up(): void 
    {
        Schema::create('doctors', function (Blueprint $table) 
        {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->timestamps();
        });
        Schema::create('patients', function (Blueprint $table) 
        {  
        $table->id(); 
        $table->string('name'); 
        $table->string('email')->nullable(); 
        $table->timestamps();
        });
Schema::create('services', function (Blueprint $table) 
    { 
    $table->id(); $table->string('name'); 
    $table->decimal('price', 10, 2); 
    $table->timestamps(); 
    });
    Schema::create('groups', function (Blueprint $table) 
    { 
    $table->id(); 
    $table->string('name'); 
    $table->timestamps(); 
    });
    Schema::create('sections', function (Blueprint $table) 
    { 
    $table->id(); 
    $table->string('name'); 
    $table->timestamps(); 
    });
    }   
    public function down(): void 
    { 
        Schema::dropIfExists('sections'); 
        Schema::dropIfExists('groups'); 
        Schema::dropIfExists('services'); 
        Schema::dropIfExists('patients'); 
        Schema::dropIfExists('doctors'); 
    }  
};
