<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->unsignedInteger('quantity')->default(1);
            $table->index(['status', 'event_id']);
        });

        // Older bookings never stored how many tickets they held. The amount and
        // the price of the event give the number back for paid events.
        $rows = DB::table('bookings')
            ->join('events', 'events.id', '=', 'bookings.event_id')
            ->where('events.price', '>', 0)
            ->get(['bookings.id', 'bookings.amount', 'events.price']);

        foreach ($rows as $row) {
            DB::table('bookings')->where('id', $row->id)->update([
                'quantity' => max(1, (int) round($row->amount / $row->price)),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropIndex(['status', 'event_id']);
            $table->dropColumn('quantity');
        });
    }
};
