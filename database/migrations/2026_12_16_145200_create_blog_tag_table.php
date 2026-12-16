<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_tag', function (Blueprint $table) {
            $table->foreignUuid('blog_id')->constrained('blogs')->cascadeOnDelete();
            $table->foreignUuid('tag_id')->constrained('blog_tags')->cascadeOnDelete();
            $table->primary(['blog_id', 'tag_id']);
            $table->index('tag_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_tag');
    }
};
