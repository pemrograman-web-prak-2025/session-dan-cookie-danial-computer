<?php
// database/migrations/xxxx_xx_xx_create_wishlists_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            $table->string('item_name');
            $table->decimal('estimated_cost', 15, 2);
            $table->boolean('achieved')->default(false);
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('wishlists');
    }
};
