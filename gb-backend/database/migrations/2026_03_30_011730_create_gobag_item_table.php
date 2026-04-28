<?php

use App\Models\Gobag;
use App\Models\Item;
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
        Schema::create('gobag_item', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Gobag::class)->constrained()->onDelete('cascade');
            $table->foreignIdFor(Item::class)->constrained()->onDelete('cascade');
            $table->integer('initial');
            $table->integer('current');
            $table->integer('quantity')->default(1);
            $table->boolean('is_checked')->default(false);
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gobag_item');
    }
};
