<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chart_of_accounts', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('store_id');
            $table->string('code', 32);
            $table->string('name', 120);
            $table->enum('type', ['asset', 'liability', 'equity', 'revenue', 'expense']);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['store_id', 'code'], 'coa_store_code_unique');
            $table->index(['store_id', 'type'], 'coa_store_type_idx');
        });

        Schema::create('journal_entries', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('store_id');
            $table->string('reference_no', 64);
            $table->string('description', 255);
            $table->timestamp('posted_at');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->unique(['store_id', 'reference_no'], 'je_store_ref_unique');
            $table->index(['store_id', 'posted_at'], 'je_store_posted_idx');
        });

        Schema::create('journal_lines', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('store_id');
            $table->foreignId('journal_entry_id')->constrained('journal_entries')->cascadeOnDelete();
            $table->foreignId('account_id')->constrained('chart_of_accounts')->restrictOnDelete();
            $table->unsignedBigInteger('debit_cents')->default(0);
            $table->unsignedBigInteger('credit_cents')->default(0);
            $table->string('memo', 255)->nullable();
            $table->timestamps();

            $table->index(['store_id', 'account_id'], 'jl_store_account_idx');
            $table->index(['store_id', 'journal_entry_id'], 'jl_store_entry_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_lines');
        Schema::dropIfExists('journal_entries');
        Schema::dropIfExists('chart_of_accounts');
    }
};
