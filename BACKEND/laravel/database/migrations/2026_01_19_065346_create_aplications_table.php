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
        Schema::create('aplications', function (Blueprint $table) {
            $table->id();
            $table->foreignId("society_id")->constrained("societies")->cascadeOnDelete();
            $table->foreignId("car_id")->constrained("instalment_cars")->cascadeOnDelete();
            $table->integer("month");
            $table->string("nominal");
            $table->enum("apply_status", ["pending", "accepted", "rejected"])->default("pending");
            $table->text("notes");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aplications');
    }
};
