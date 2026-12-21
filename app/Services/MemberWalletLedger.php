<?php

namespace App\Services;

use Illuminate\Database\Connection;

class MemberWalletLedger
{
    public static function append(Connection $db, array $entry): void
    {
        // Site databases use different names for the wallet update timestamp.
        $columns = $db->getSchemaBuilder()->getColumnListing('member_wallet');
        $now = now();
        foreach (['created_at', 'updated_at', 'update_at'] as $column) {
            if (in_array($column, $columns, true)) {
                $entry[$column] = $now;
            }
        }

        $db->table('member_wallet')->insert($entry);
    }
}
