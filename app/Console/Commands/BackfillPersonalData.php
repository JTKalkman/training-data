<?php

namespace App\Console\Commands;

use App\Models\PhysicalData;
use Illuminate\Console\Command;

class BackfillPersonalData extends Command
{
    protected $signature = 'app:backfill-personal-data';
    
    protected $description = 'Backfill personal data for users from physical data.';

    public function handle()
    {
        $progressBar = $this->output->createProgressBar();
    
        PhysicalData::lazy(200)
            ->each(function (PhysicalData $physicalData) use ($progressBar) {
                $progressBar->advance();

                $dateOfBirth = $physicalData->date_of_birth;
                $sex = $physicalData->sex;

                if ($dateOfBirth === null && $sex === null) return;
                
                $user = $physicalData->user;
                $user->update([
                    'date_of_birth' => $dateOfBirth,
                    'sex' => $sex,
                ]);              
            });

        $progressBar->finish();
        $this->newLine();
        $this->info('Done.');
    }
}
