<?php

namespace App\Imports;

use App\Models\Customer;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\RemembersChunkOffset;
use Maatwebsite\Excel\Concerns\RemembersRowNumber;


class CustomerImport implements ToModel, WithHeadingRow, WithBatchInserts, WithChunkReading
{
    use RemembersRowNumber, RemembersChunkOffset;

    public function model(array  $row)
    {
        $currentRowNumber = $this->getRowNumber();
        $chunkOffset = $this->getChunkOffset();


        $last_invoice_date = $row['last_invoice_date'] ?? $row['invoice_date'] ?? date('Y-m-d');
        if ($last_invoice_date != '') {
            $last_invoice_date = date('Y-m-d', strtotime($last_invoice_date));
        }

        return new Customer([
            'customer_first_name' => $row['customer_first_name'] ?? null,
            'customer_last_name' => $row['customer_last_name'] ?? null,
            'customer_address' => $row['customer_address'] ?? null,
            'city' => $row['city'] ?? null,
            'customer_state' => $row['customer_state'] ?? null,
            'zip_code' => $row['zip_code'] ?? null,
            'store_number' => $row['store_number'] ?? null,
            'vehicle_year' => $row['vehicle_year'] ?? null,
            'vehicle_make' => $row['vehicle_make'] ?? null,
            'vehicle_model' => $row['vehicle_model'] ?? null,
            'promo_codes' => $row['promo_codes'] ?? null,
            'promo_descriptions' => $row['promo_descriptions'] ?? null,
            'last_invoice_date' =>  $last_invoice_date,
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
        return 3000;
    }

    public function chunkSize(): int
    {
        return 3000;
    }
}
