<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Bootstrap tenant table for FillMyTank's multi-tenancy: a "company" is a
     * fuel station network or an independent station owner. Acts as the
     * Spatie Permission "team" (see config/permission.php team_foreign_key).
     *
     * NOTE: this is a bootstrap placeholder living outside the DDD layering
     * described in docs/CODE_STYLE.md; it is expected to move into the
     * Station Management / Identity & Access bounded contexts later.
     */
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
