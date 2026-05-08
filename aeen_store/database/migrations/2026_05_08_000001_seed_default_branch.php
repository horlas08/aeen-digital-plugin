<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Seeds a default branch for the first company if none exists.
 * This ensures the product form's branch selector always has at least one option,
 * and the sync command can assign a branch to synced products.
 */
return new class extends Migration
{
    public function up(): void
    {
        $company = DB::table('companies')->first();

        if (!$company) {
            return; // No company yet — admin will create one manually
        }

        $branchExists = DB::table('branches')
            ->where('company_id', $company->id)
            ->exists();

        if (!$branchExists) {
            DB::table('branches')->insert([
                'company_id'    => $company->id,
                'name'          => 'Online Store',
                'phone'         => $company->phone ?? '',
                'branch_number' => 'BR-001',
                'address'       => $company->address ?? '',
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
        }
    }

    public function down(): void
    {
        // Non-destructive — do not remove on rollback
    }
};
