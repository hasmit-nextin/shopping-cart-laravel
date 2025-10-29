<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
   public function up()
{
    Schema::create('subcategories', function (Blueprint $table) {
        $table->increments('subcategory_id');
        $table->unsignedInteger('category_id');
        $table->string('subcategory_name', 255);
        $table->timestamps();

        $table->foreign('category_id')
              ->references('category_id')
              ->on('categories')
              ->onDelete('cascade');
    });
}

    public function down(): void
    {
        Schema::dropIfExists('subcategories');
    }
};
