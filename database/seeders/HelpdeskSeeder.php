<?php

namespace Database\Seeders;

use App\Support\HelpdeskStorage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HelpdeskSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            if (DB::table('helpdesk_tickets')->exists() || DB::table('helpdesk_activity')->exists()) {
                return;
            }

            $state = HelpdeskStorage::legacyState();

            foreach ($state['tickets'] as $id => $ticket) {
                DB::table('helpdesk_tickets')->insert(['id' => $id] + $ticket);
            }

            foreach ($state['activity'] as $entry) {
                DB::table('helpdesk_activity')->insert($entry);
            }
        });
    }
}
