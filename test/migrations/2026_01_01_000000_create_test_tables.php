<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('research')->nullable();
            $table->timestamps();
        });
        DB::table('companies')->insert([['name' => 'Example Heat Pumps'], ['name' => 'Example Boilers']]);
        foreach (['editor', 'reader'] as $name) {
            User::forceCreate(['name' => $name, 'email' => "$name@example.org", 'password' => bcrypt('Test-password-1')]);
        }
    }
};
