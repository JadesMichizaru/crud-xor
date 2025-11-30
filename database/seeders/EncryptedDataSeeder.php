<?php

namespace Database\Seeders;

use App\Models\EncryptedData;
use Illuminate\Database\Seeder;

class EncryptedDataSeeder extends Seeder
{
    public function run(): void
    {
        $sampleData = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'phone' => '+6281234567890',
                'address' => 'Jl. Sudirman No. 123'
            ],
            [
                'name' => 'Jane Smith', 
                'email' => 'jane@company.com',
                'phone' => '+6289876543210',
                'address' => 'Jl. Thamrin No. 456'
            ],
            [
                'name' => 'Alice Johnson',
                'email' => 'alice@tech.org',
                'phone' => '+628555666777',
                'address' => null
            ]
        ];

        foreach ($sampleData as $data) {
            EncryptedData::createEncrypted($data);
        }
    }
}