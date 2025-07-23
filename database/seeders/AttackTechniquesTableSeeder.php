<?php

namespace Database\Seeders;

use App\Models\AttackTechnique;
use App\Models\Digimon\Digimon;
use Illuminate\Database\Seeder;

class AttackTechniquesTableSeeder extends Seeder
{
    public function run(): void
    {
        $digimonTechniques = [
            'Botamon' => [
                [
                    'name' => 'Bubble Blow',
                    'power' => 5,
                    'accuracy' => 90,
                    'energy_cost' => 2,
                    'type' => 'neutral',
                    'required_level' => 1,
                ],
            ],
            'Koromon' => [
                [
                    'name' => 'Pepper Bubble',
                    'power' => 6,
                    'accuracy' => 90,
                    'energy_cost' => 3,
                    'type' => 'neutral',
                    'required_level' => 1,
                ],
            ],
            'Agumon' => [
                [
                    'name' => 'Baby Flame',
                    'power' => 10,
                    'accuracy' => 90,
                    'energy_cost' => 5,
                    'type' => 'fire',
                    'required_level' => 1,
                ],
                [
                    'name' => 'Mega Flame',
                    'power' => 25,
                    'accuracy' => 80,
                    'energy_cost' => 10,
                    'type' => 'fire',
                    'required_level' => 5,
                ],
            ],
            'Betamon' => [
                [
                    'name' => 'Electric Shock',
                    'power' => 15,
                    'accuracy' => 85,
                    'energy_cost' => 7,
                    'type' => 'electric',
                    'required_level' => 1,
                ],
            ],
            'Airdramon' => [
                [
                    'name' => 'Spiral Twister',
                    'power' => 30,
                    'accuracy' => 85,
                    'energy_cost' => 12,
                    'type' => 'wind',
                    'required_level' => 1,
                ],
            ],
            'Devimon' => [
                [
                    'name' => 'Touch of Evil',
                    'power' => 20,
                    'accuracy' => 90,
                    'energy_cost' => 8,
                    'type' => 'dark',
                    'required_level' => 1,
                ],
            ],
            'Greymon' => [
                [
                    'name' => 'Nova Blast',
                    'power' => 35,
                    'accuracy' => 80,
                    'energy_cost' => 15,
                    'type' => 'fire',
                    'required_level' => 1,
                ],
            ],
            'Meramon' => [
                [
                    'name' => 'Fireball',
                    'power' => 30,
                    'accuracy' => 80,
                    'energy_cost' => 12,
                    'type' => 'fire',
                    'required_level' => 1,
                ],
            ],
            'Numemon' => [
                [
                    'name' => 'Poop Fling',
                    'power' => 10,
                    'accuracy' => 75,
                    'energy_cost' => 5,
                    'type' => 'filth',
                    'required_level' => 1,
                ],
            ],
            'Seadramon' => [
                [
                    'name' => 'Ice Blast',
                    'power' => 32,
                    'accuracy' => 85,
                    'energy_cost' => 13,
                    'type' => 'water',
                    'required_level' => 1,
                ],
            ],
            'Tyranomon' => [
                [
                    'name' => 'Dino Kick',
                    'power' => 28,
                    'accuracy' => 85,
                    'energy_cost' => 11,
                    'type' => 'earth',
                    'required_level' => 1,
                ],
            ],
            'Mamemon' => [
                [
                    'name' => 'Smile Warhead',
                    'power' => 40,
                    'accuracy' => 80,
                    'energy_cost' => 18,
                    'type' => 'steel',
                    'required_level' => 1,
                ],
            ],
            'Metal Greymon' => [
                [
                    'name' => 'Giga Destroyer',
                    'power' => 45,
                    'accuracy' => 80,
                    'energy_cost' => 20,
                    'type' => 'fire',
                    'required_level' => 1,
                ],
            ],
            'Monzaemon' => [
                [
                    'name' => 'Heart Attack',
                    'power' => 30,
                    'accuracy' => 90,
                    'energy_cost' => 10,
                    'type' => 'love',
                    'required_level' => 1,
                ],
            ],
            'Bancho Mamemon' => [
                [
                    'name' => 'Justice Kick',
                    'power' => 50,
                    'accuracy' => 85,
                    'energy_cost' => 22,
                    'type' => 'martial',
                    'required_level' => 1,
                ],
            ],
            'Blitz Greymon' => [
                [
                    'name' => 'Plasma Stake',
                    'power' => 48,
                    'accuracy' => 85,
                    'energy_cost' => 21,
                    'type' => 'electric',
                    'required_level' => 1,
                ],
            ],
        ];

        foreach ($digimonTechniques as $digimonName => $techniques) {
            $digimon = Digimon::where('name', $digimonName)->first();
            if (!$digimon) {
                continue;
            }

            foreach ($techniques as $data) {
                $technique = AttackTechnique::firstOrCreate(
                    ['name' => $data['name']],
                    [
                        'power' => $data['power'],
                        'accuracy' => $data['accuracy'],
                        'energy_cost' => $data['energy_cost'],
                        'type' => $data['type'],
                    ]
                );

                $digimon->attackTechniques()->syncWithoutDetaching([
                    $technique->id => ['required_level' => $data['required_level']],
                ]);
            }
        }
    }
}
