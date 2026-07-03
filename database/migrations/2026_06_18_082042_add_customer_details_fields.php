<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->string('street')->nullable();
            $table->string('street2')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('zip')->nullable();
            $table->string('tax_id')->nullable();
            $table->string('partner_level')->nullable();
            $table->string('website')->nullable();
            $table->string('language')->nullable();
            $table->string('tags')->nullable(); // comma-separated
            $table->boolean('is_company')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn([
                'street', 'street2', 'city', 'state', 'zip',
                'tax_id', 'partner_level', 'website', 'language',
                'tags', 'is_company',
            ]);
        });
    }
};
