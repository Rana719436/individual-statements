<?php
use Illuminate\Database\Migrations\Migration; 
use Illuminate\Database\Schema\Blueprint; 
use Illuminate\Support\Facades\Schema;
// ﺟﺪول اﻟﻔﻮاﺗﻴر  
return new class extends Migration 
{
    public function up(): void 
    {
        Schema::create('invoices', function (Blueprint $table) 
        {
            $table->id('invoice_id'); 
            $table->string('invoice_status')->default('pending');
            $table->foreignId('group_id')->constrained('groups')->cascadeOnDelete();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $table->foreignId('section_id')->constrained('sections')->cascadeOnDelete();
            $table->decimal('price', 10, 2);     // ﺳﻌﺮ اﻟﺨﺪﻣﺔ وﻗﺖ اﻟﻔﺎﺗﻮرة //
            $table->decimal('discount', 10, 2)->default(0);     // اﻟﺨﺼﻢ //
            $table->decimal('total', 10, 2);     // اﻹﺟﻤﺎﻟﻲ = اﻟﺴﻌﺮ - اﻟﺨﺼﻢ //
            $table->text('notes')->nullable();
            $table->timestamps(); // updated_at و created_at //
        });
    }
    public function down(): void
{ Schema::dropIfExists('invoices');} 
};
