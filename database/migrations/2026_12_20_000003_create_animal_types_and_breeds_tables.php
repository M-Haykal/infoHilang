<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('animal_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('animal_breeds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('animal_type_id')->constrained('animal_types')->cascadeOnDelete();
            $table->string('name');
            $table->timestamps();
            $table->unique(['animal_type_id', 'name']);
        });

        $typesPath = public_path('json/animals.json');
        $breedsPath = public_path('json/race_animal.json');
        $types = file_exists($typesPath) ? json_decode(file_get_contents($typesPath), true) : [];
        $breeds = file_exists($breedsPath) ? json_decode(file_get_contents($breedsPath), true) : [];

        foreach (array_unique(array_filter($types ?: [])) as $type) {
            $typeId = DB::table('animal_types')->insertGetId(['name' => $type, 'created_at' => now(), 'updated_at' => now()]);
            foreach (array_unique(array_filter($breeds[$type] ?? [])) as $breed) {
                DB::table('animal_breeds')->insert(['animal_type_id' => $typeId, 'name' => $breed, 'created_at' => now(), 'updated_at' => now()]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('animal_breeds');
        Schema::dropIfExists('animal_types');
    }
};
