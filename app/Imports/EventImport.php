<?php

namespace App\Imports;

use App\Models\Event;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\RemembersChunkOffset;
use Maatwebsite\Excel\Concerns\RemembersRowNumber;


class EventImport implements ToModel, WithHeadingRow, WithBatchInserts, WithChunkReading
{
    use RemembersRowNumber, RemembersChunkOffset;
    private $FormData;

    public function  __construct($FormData)
    {
        $this->FormData = $FormData;
    }

    public function model(array  $row)
    {
        $currentRowNumber = $this->getRowNumber();
        $chunkOffset = $this->getChunkOffset();
        // dd($this->FormData, $row);
        return new Event([
            'first_name' => $row['first_name'] ?? $row['customer_first_name'] ?? null,
            'last_name' => $row['last_name'] ?? $row['customer_last_name'] ?? null,
            'address_line_1' => $row['address_line_1'] ?? $row['customer_address'] ?? null,
            'city' => $row['city'] ?? null,
            'state' => $row['state'] ?? $row['customer_state'] ?? null,
            'zip_code' => $row['zip_code'] ?? null,
            'carrier_route' => $row['carrier_route'] ?? null,
            'vehicle' => $row['vehicle'] ?? null,
            'vehicle_make' => $row['vehicle_make'] ?? null,
            'vehicle_model' => $row['vehicle_model'] ?? null,
            'vehicle_year' => $row['vehicle_year'] ?? null,
            'store' => $row['store'] ?? null,
            'store_number' => $row['store_number'] ?? null,
            'store_city' => $row['store_city'] ?? null,

            'source' => $row['source'] ?? null,
            'market' => $row['market'] ?? null,
            'region' => $row['region'] ?? null,
            'oc_coupon' => $row['oc_coupon'] ?? null,
            'coupon_image' => $row['coupon_image'] ?? null,
            'expiration_date' => $row['expiration_date'] ?? null,
            'event_name' => $this->FormData['event_name'],
            'event_type' => $this->FormData['event_type'],
            'event_month' => $this->FormData['event_month'],
            'event_year' => $this->FormData['event_year'],
            'status' => 1,

        ]);
    }

    // Specify header row index position to skip
    public function headingRow(): int
    {
        return 1;
    }

    public function batchSize(): int
    {
        return 2000;
    }

    public function chunkSize(): int
    {
        return 2000;
    }
}
