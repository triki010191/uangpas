<?php

namespace App\Observers;
use App\Client;
use App\Sale;

class SaleObserver {
    public static function boot ()
    {
        parent::boot();

        self::deleting(function (SaleObserver $event) {

            foreach ($event->client as $client)
            {
                $client->delete();
            }
        });
    }
}
?>