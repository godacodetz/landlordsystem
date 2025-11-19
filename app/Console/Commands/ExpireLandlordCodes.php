<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Carbon\Carbon;

class ExpireLandlordCodes extends Command
{
    protected $signature = 'codes:expire';
    protected $description = 'Deactivate expired landlord codes and their tenants';

    public function handle()
    {
        $expiredLandlords = User::where('role', 'landlord')
            ->whereNotNull('code_id')
            ->where('code_expires_at', '<=', Carbon::now())
            ->get();

        foreach ($expiredLandlords as $landlord) {
            $landlord->update([
                'code_id' => null,
                'status' => 'inactive',
            ]);

            // Update tenants under this landlord
            User::where('role', 'tenant')
                ->where('code_id', $landlord->code_id)
                ->update([
                    'code_id' => null,
                    'status' => 'inactive',
                ]);
        }

        $this->info("Expired landlord codes have been deactivated successfully.");
    }
}

