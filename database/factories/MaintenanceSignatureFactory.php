<?php

namespace Database\Factories;

use App\Models\MaintenanceSignature;
use App\Models\ServiceTicket;
use Illuminate\Database\Eloquent\Factories\Factory;

class MaintenanceSignatureFactory extends Factory
{
    protected $model = MaintenanceSignature::class;

    public function definition(): array
    {
        return [
            'signer_name' => 'Test Monteur',
            'signature_data' => 'FICTIEVE_HANDTEKENING',
            'ticket_id' => ServiceTicket::factory(),
        ];
    }
}
