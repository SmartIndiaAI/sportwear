<?php

namespace App\Services;

class EkartService
{
    public function getTrackingDetails($trackingId)
    {
        // Mock Ekart Logistics API response
        return [
            'tracking_id' => $trackingId,
            'status' => 'In Transit',
            'location' => 'Bengaluru Distribution Center',
            'estimated_delivery' => now()->addDays(3)->toDateString(),
            'history' => [
                ['status' => 'Picked up', 'at' => now()->subDays(1)->toDateTimeString()],
                ['status' => 'Arrived at hub', 'at' => now()->toDateTimeString()],
            ]
        ];
    }
}
