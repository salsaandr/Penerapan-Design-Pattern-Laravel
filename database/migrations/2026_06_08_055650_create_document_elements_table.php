<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_elements', function (Blueprint $table) {

            $table->id();

            $table->enum('type', [
                'text',
                'image',
                'table'
            ]);

            $table->longText('content');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_elements');
    }
};