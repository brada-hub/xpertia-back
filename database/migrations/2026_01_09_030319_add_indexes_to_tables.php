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
        Schema::table('projects', function (Blueprint $table) {
            $table->index('status');
            $table->index('client_id');
            $table->index('name');
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->index('company');
            $table->index('name');
            $table->index('email');
        });

        Schema::table('personnel', function (Blueprint $table) {
            $table->index('name');
            $table->index('email');
            $table->index('status');
        });

        Schema::table('contacts', function (Blueprint $table) {
            $table->index('status');
            $table->index('service');
            $table->index('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['client_id']);
            $table->dropIndex(['name']);
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->dropIndex(['company']);
            $table->dropIndex(['name']);
            $table->dropIndex(['email']);
        });

        Schema::table('personnel', function (Blueprint $table) {
            $table->dropIndex(['name']);
            $table->dropIndex(['email']);
            $table->dropIndex(['status']);
        });

        Schema::table('contacts', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['service']);
            $table->dropIndex(['email']);
        });
    }
};
