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
        Schema::create('songs', function (Blueprint $table) {
            $table->id(); // UNSIGNED BIGINT, auto increment
            $table->string('title', 255)->unique(); // VARCHAR(255), UNIQUE
            $table->string('artist', 255); // VARCHAR(255)
            $table->string('album', 255); // VARCHAR(255)
            $table->unsignedBigInteger('category_id'); // UNSIGNED BIGINT (foreign key)
            $table->boolean('is_active')->default(true); // BOOLEAN
            $table->string('image')->nullable(); // path ảnh, có thể NULL
            $table->timestamps(); // created_at, updated_at

            // Foreign key constraint
            $table->foreign('category_id') // Ràng buộc khóa ngoại tới id ở bảng categories
                  ->references('id') // Chỉ định rằng category_id sẽ tham chiếu tới cột id của bảng categories
                  ->on('categories') // Chỉ định là tham chiếu với categories
                  ->onDelete('cascade'); // nếu xóa category thì xóa luôn bài hát
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('songs');
    }
};