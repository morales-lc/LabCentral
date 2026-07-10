<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'user_id')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->string('user_id')->nullable()->unique()->after('name');
            });
        }

        if (Schema::hasColumn('users', 'school_id')) {
            DB::table('users')
                ->whereNull('user_id')
                ->orderBy('id')
                ->get(['id', 'school_id'])
                ->each(function ($user): void {
                    if (! empty($user->school_id)) {
                        DB::table('users')
                            ->where('id', $user->id)
                            ->update(['user_id' => $user->school_id]);
                    }
                });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'user_id')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->dropUnique(['user_id']);
                $table->dropColumn('user_id');
            });
        }
    }
};
