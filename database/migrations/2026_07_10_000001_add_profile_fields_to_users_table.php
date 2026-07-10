<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'user_id')) {
                $table->string('user_id')->nullable()->unique()->after('name');
            }

            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('student')->after('user_id');
            }

            if (! Schema::hasColumn('users', 'contact_number')) {
                $table->string('contact_number')->nullable()->after('role');
            }
        });

        if (Schema::hasColumn('users', 'school_id') && Schema::hasColumn('users', 'user_id')) {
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
    }
};
