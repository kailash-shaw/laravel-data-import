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

        return new Customer([
            'customer_first_name' => $row['customer_first_name'],
            'customer_last_name' => $row['customer_last_name'],
            'customer_address' => $row['customer_address'],
            'city' => $row['city'],
            'customer_state' => $row['customer_state'],
            'zip_code' => $row['zip_code'],
            'store_number' => $row['store_number'],
            'vehicle_year' => $row['vehicle_year'],
            'vehicle_make' => $row['vehicle_make'],
            'vehicle_model' => $row['vehicle_model'],
            'promo_codes' => $row['promo_codes'],
            'promo_descriptions' => $row['promo_descriptions'],
            'last_invoice_date' => $row['last_invoice_date'] != '' ? date('Y-m-d', strtotime($row['last_invoice_date'])) : date('Y-m-d'),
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
