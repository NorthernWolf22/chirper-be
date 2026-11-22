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
        Schema::create('chirps', function (Blueprint $table) {
            //Creates an auto-incrementing primary key.
            $table->id();
            //foreignId creates the foreign key column referencing the user. 
            //contrained() References the id column on the users table.
            //cascadeOnDelete() Automatically deletes a user's Chirps if that user is deleted.
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            //Creates a string column with a maximum length of 255 characters.
            $table->string('message', 255);
            //Creates created_at and updated_at columns.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chirps');
    }
};
