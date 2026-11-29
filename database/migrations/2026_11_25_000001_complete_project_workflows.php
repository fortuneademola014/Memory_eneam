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
            $table->boolean('is_active')->default(true);
            $table->string('role')->default('etudiant')->change();
        });

        DB::table('users')->where('role', 'validateur')->update(['role' => 'bibliothecaire']);
        DB::table('users')->whereIn('role', ['encadreur', 'lecteur'])->update([
            'role' => 'etudiant',
            'is_active' => false,
        ]);

        Schema::table('memoirs', function (Blueprint $table) {
            $table->string('reference')->nullable()->unique();
            $table->string('author_name')->nullable();
            $table->string('supervisor_name')->nullable();
            $table->foreignId('depositor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('status_changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('status_changed_at')->nullable();
            $table->unsignedSmallInteger('pages')->default(0)->change();
            $table->string('status')->default('soumis')->change();
            $table->foreignId('author_id')->nullable()->change();
            $table->boolean('download_disabled')->default(false)->change();
        });

        foreach (DB::table('memoirs')->whereNotNull('supervisor_id')->select(['id', 'supervisor_id'])->orderBy('id')->cursor() as $memoir) {
            $name = DB::table('users')->where('id', $memoir->supervisor_id)->value('name');
            if ($name !== null) {
                DB::table('memoirs')->where('id', $memoir->id)->update(['supervisor_name' => $name]);
            }
        }

        DB::table('memoirs')->where('status', 'verification')->update(['status' => 'en_verification']);
        DB::table('memoirs')->where('status', 'publie')->update(['status' => 'valide']);
        DB::table('memoirs')->whereNull('depositor_id')->whereNotNull('author_id')->update([
            'depositor_id' => DB::raw('author_id'),
        ]);

        Schema::create('student_registry', function (Blueprint $table) {
            $table->id();
            $table->string('matricule', 32)->unique();
            $table->string('nom');
            $table->string('prenoms');
            $table->string('filiere')->nullable();
            $table->timestamps();
        });

        Schema::create('memoir_sequences', function (Blueprint $table) {
            $table->unsignedSmallInteger('year')->primary();
            $table->unsignedInteger('last_number')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('memoir_sequences');
        Schema::dropIfExists('student_registry');

        Schema::table('memoirs', function (Blueprint $table) {
            $table->dropForeign(['depositor_id']);
            $table->dropForeign(['status_changed_by']);
            $table->dropUnique(['reference']);
            $table->dropColumn(['reference', 'author_name', 'supervisor_name', 'depositor_id', 'status_changed_by', 'status_changed_at']);
            $table->string('status')->default('soumis')->change();
            $table->foreignId('author_id')->nullable(false)->change();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_active');
            $table->string('role')->default('etudiant')->change();
        });
    }
};
