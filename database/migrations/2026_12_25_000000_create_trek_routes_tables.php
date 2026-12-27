<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trek_routes', function (Blueprint $table) {
            $table->id();
            $table->string('route_name')->unique();
            $table->string('region');
            $table->enum('difficulty_level', ['easy', 'moderate', 'challenging']);
            $table->unsignedTinyInteger('duration_days');
            $table->unsignedSmallInteger('max_altitude')->comment('metres');
            $table->text('description');
            $table->timestamps();
        });

        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trek_route_id')->constrained()->cascadeOnDelete();
            $table->string('location_name');
            $table->enum('location_type', ['village', 'checkpoint', 'teahouse']);
            $table->decimal('latitude', 9, 6);
            $table->decimal('longitude', 9, 6);
            $table->unsignedSmallInteger('elevation')->comment('metres');
            $table->unsignedInteger('accommodation_cost')->nullable()->comment('NPR per night, empty if no lodging');
            $table->timestamps();

            $table->unique(['trek_route_id', 'location_name']);
        });

        Schema::create('trails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('start_location_id')->constrained('locations')->cascadeOnDelete();
            $table->foreignId('end_location_id')->constrained('locations')->cascadeOnDelete();
            $table->decimal('distance_km', 5, 2);
            $table->unsignedSmallInteger('walking_time')->comment('minutes');
            $table->smallInteger('elevation_change')->comment('metres, negative when going down');
            $table->timestamps();

            $table->unique(['start_location_id', 'end_location_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trails');
        Schema::dropIfExists('locations');
        Schema::dropIfExists('trek_routes');
    }
};
