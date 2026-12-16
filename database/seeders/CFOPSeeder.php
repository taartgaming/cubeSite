<?php

namespace Database\Seeders;

use App\Models\Method;
use App\Models\Moveset;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CFOPSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $methodDescriptions = [
            'CFOP - Cross',
            'CFOP - F2L',
            'CFOP - OLL',
            'CFOP - PLL',
            '2-Look OLL',
            '2-Look PLL',
        ];

        foreach ($methodDescriptions as $description) {
            Method::firstOrCreate(['description' => $description]);
        }

        $ollAlgorithms = [
            'OLL 01' => "R U2 R2 F R F' U2 R' F R F'",
            'OLL 02' => "F R U R' U' F' f R U R' U' f'",
            'OLL 03' => "f R U R' U' f' U' F R U R' U' F'",
            'OLL 04' => "f R U R' U' f' U F R U R' U' F'",
            'OLL 05' => "r' U2 R U R' U r",
            'OLL 06' => "r U2 R' U' R U' r'",
            'OLL 07' => "r U R' U R U2 r'",
            'OLL 08' => "r' U' R U' R' U2 r",
            'OLL 09' => "R U R' U' R' F R2 U R' U' F'",
            'OLL 10' => "R U R' U R' F R F' R U2 R'",
            'OLL 11' => "r' R2 U R' U R U2 R' U M'",
            'OLL 12' => "M' R' U' R U' R' U2 R U' R r'",
            'OLL 13' => "r U' r' U' r U r' F' U F",
            'OLL 14' => "R' F R U R' F' R F U' F'",
            'OLL 15' => "r' U' r R' U' R U r' U r",
            'OLL 16' => "R U M U R' U' M' R' F R F'",
            'OLL 17' => "F R' F' R2 r' U R U' R' U' M'",
            'OLL 18' => "r U R' U R U2 r2 U' R U' R' U2 r",
            'OLL 19' => "r' R U R U R' U' r R2 F R F'",
            'OLL 20' => "r U R' U' M2 U R U' R' U' M'",
            'OLL 21' => "R U2 R' U' R U R' U' R U' R'",
            'OLL 22' => "R U2 R2 U' R2 U' R2 U2 R",
            'OLL 23' => "R2 D R' U2 R D' R' U2 R'",
            'OLL 24' => "r U R' U' r' F R F'",
            'OLL 25' => "F' r U R' U' r' F R",
            'OLL 26' => "R U2 R' U' R U' R'",
            'OLL 27' => "R U R' U R U2 R'",
            'OLL 28' => "r U R' U' M U R U' R'",
            'OLL 29' => "R U R' U' R U' R' F' U' F R U R'",
            'OLL 30' => "F R' F R2 U' R' U' R U R' F2",
            'OLL 31' => "R' U' F U R U' R' F' R",
            'OLL 32' => "R U B' U' R' U R B R'",
            'OLL 33' => "R U R' U' R' F R F'",
            'OLL 34' => "R U R2 U' R' F R U R U' F'",
            'OLL 35' => "R U2 R2 F R F' R U2 R'",
            'OLL 36' => "R' U' R U' R' U R U l U' R' U",
            'OLL 37' => "F R U' R' U' R U R' F'",
            'OLL 38' => "R U R' U R U' R' U' R' F R F'",
            'OLL 39' => "L F' L' U' L U F U' L'",
            'OLL 40' => "R' F R U R' U' F' U R",
            'OLL 41' => "R U R' U R U2 R' F R U R' U' F'",
            'OLL 42' => "R' U' R U' R' U2 R F R U R' U' F'",
            'OLL 43' => "R' U' F' U F R",
            'OLL 44' => "F U R U' R' F'",
            'OLL 45' => "F R U R' U' F'",
            'OLL 46' => "R' U' R' F R F' U R",
            'OLL 47' => "R' U' R' F R F' R' F R F' U R",
            'OLL 48' => "F R U R' U' R U R' U' F'",
            'OLL 49' => "r U' r2 U r2 U r2 U' r",
            'OLL 50' => "r' U r2 U' r2 U' r2 U r'",
            'OLL 51' => "f R U R' U' R U R' U' f'",
            'OLL 52' => "R U R' U R U' B U' B' R'",
            'OLL 53' => "r' U2 R U R' U' R U R' U r",
            'OLL 54' => "r U2 R' U' R U R' U' R U' r'",
            'OLL 55' => "R U2 R2 U' R U' R' U2 R U R U R",
            'OLL 56' => "r' U' r U' R' U R U' R' U R r' U r",
            'OLL 57' => "M' U M U2 M' U M",
        ];

        $pllAlgorithms = [
            'Aa Perm' => "x L2 D2 L' U' L D2 L' U L'",
            'Ab Perm' => "x' L2 D2 L U L' D2 L U' L",
            'E Perm' => "x' R U' R' D R U R' D' R U R' D R U' R' D'",
            'F Perm' => "R' U' F' R U R' U' R' F R2 U' R' U' R U R' U R",
            'Ga Perm' => "R2 U R' U R' U' R U' R2 U' D R' U R D'",
            'Gb Perm' => "R' U' R U D' R2 U R' U R U' R U' R2 D",
            'Gc Perm' => "R2 U' R U' R U R' U R2 U D' R U' R' D",
            'Gd Perm' => "R U R' U' D R2 U' R U' R' U R' U R2 D'",
            'H Perm' => 'M2 U M2 U2 M2 U M2',
            'Ja Perm' => "x R2 F R F' R U2 r' U r U2",
            'Jb Perm' => "R U R' F' R U R' U' R' F R2 U' R'",
            'Na Perm' => "R U R' U R U R' F' R U R' U' R' F R2 U' R' U2 R U' R'",
            'Nb Perm' => "R' U R U' R' F' U' F R U R' F R' F' R U' R",
            'Ra Perm' => "R U R' F' R U2 R' U2 R' F R U R U2 R'",
            'Rb Perm' => "R' U2 R U2 R' F R U R' U' R' F' R2",
            'T Perm' => "R U R' U' R' F R2 U' R' U' R U R' F'",
            'Ua Perm' => "R2 U' R' U' R U R U R U' R",
            'Ub Perm' => "R2 U R U R' U' R' U' R' U R'",
            'V Perm' => "R' U R' U' R D' R' D R' U D' R2 U' R2 D R2",
            'Y Perm' => "F R U' R' U' R U R' F' R U R' U' R' F R F'",
            'Z Perm' => "M2 U M2 U M' U2 M2 U2 M'",
        ];

        $ollMovesets = array_map(
            fn (string $algorithm, string $name) => [
                'name' => $name,
                'num_moves' => count(preg_split('/\s+/', trim($algorithm))),
                'description' => "Advanced OLL case {$name}.",
                'algorithm' => $algorithm,
            ],
            $ollAlgorithms,
            array_keys($ollAlgorithms),
        );

        $pllMovesets = array_map(
            fn (string $algorithm, string $name) => [
                'name' => $name,
                'num_moves' => count(preg_split('/\s+/', trim($algorithm))),
                'description' => 'Advanced PLL corner and edge permutation case.',
                'algorithm' => $algorithm,
            ],
            $pllAlgorithms,
            array_keys($pllAlgorithms),
        );

        $movesets = [
            'CFOP - Cross' => [
                [
                    'name' => 'Beginner Cross',
                    'num_moves' => 8,
                    'description' => 'Solve the four white edge pieces around the white centre while matching each edge colour to the side centre.',
                    'algorithm' => 'No fixed algorithm',
                ],
            ],
            'CFOP - F2L' => [
                [
                    'name' => 'F2L Right Insert',
                    'num_moves' => 6,
                    'description' => 'Pair a corner and edge, then insert the pair into the right-front slot.',
                    'algorithm' => "U R U' R'",
                ],
                [
                    'name' => 'F2L Left Insert',
                    'num_moves' => 6,
                    'description' => 'Pair a corner and edge, then insert the pair into the left-front slot.',
                    'algorithm' => "U' L' U L",
                ],
                [
                    'name' => 'F2L Split the Pair',
                    'num_moves' => 8,
                    'description' => 'Separate a corner and edge pair in the top layer, then bring them together and insert.',
                    'algorithm' => "R U R' U' R U R'",
                ],
            ],
            '2-Look OLL' => [
                [
                    'name' => 'Sune',
                    'num_moves' => 7,
                    'description' => 'OLL case with one oriented corner pattern.',
                    'algorithm' => "R U R' U R U2 R'",
                ],
                [
                    'name' => 'Anti-Sune',
                    'num_moves' => 7,
                    'description' => 'OLL case mirrored from Sune.',
                    'algorithm' => "R U2 R' U' R U' R'",
                ],
                [
                    'name' => 'H',
                    'num_moves' => 7,
                    'description' => 'OLL case that orients the top face into a cross pattern.',
                    'algorithm' => "F R U R' U' R U R' U' R U R' U' F'",
                ],
                [
                    'name' => 'Pi',
                    'num_moves' => 10,
                    'description' => 'OLL case that orients the top face into a Pi pattern.',
                    'algorithm' => "R U2 R2 U' R2 U' R2 U2 R",
                ],
                [
                    'name' => 'U',
                    'num_moves' => 9,
                    'description' => 'OLL edge orientation case in the 2-Look OLL set.',
                    'algorithm' => "R2 D R' U2 R D' R' U2 R'",
                ],
                [
                    'name' => 'T',
                    'num_moves' => 9,
                    'description' => 'OLL corner and edge orientation case in the 2-Look OLL set.',
                    'algorithm' => "r U R' U R U2 r'",
                ],
                [
                    'name' => 'L',
                    'num_moves' => 8,
                    'description' => 'OLL corner and edge orientation case in the 2-Look OLL set.',
                    'algorithm' => "r' U2 R U R' U r",
                ],
            ],
            '2-Look PLL' => [
                [
                    'name' => 'Ua Perm',
                    'num_moves' => 11,
                    'description' => 'Permutes three adjacent edge pieces clockwise.',
                    'algorithm' => "R U' R U R U R U' R' U' R2",
                ],
                [
                    'name' => 'Ub Perm',
                    'num_moves' => 11,
                    'description' => 'Permutes three adjacent edge pieces counterclockwise.',
                    'algorithm' => "R2 U R U R' U' R' U' R' U R'",
                ],
                [
                    'name' => 'H Perm',
                    'num_moves' => 7,
                    'description' => 'Swaps opposite edge pairs.',
                    'algorithm' => 'M2 U M2 U2 M2 U M2',
                ],
                [
                    'name' => 'Z Perm',
                    'num_moves' => 9,
                    'description' => 'Permutes opposite edge pairs diagonally.',
                    'algorithm' => "M2 U M2 U M' U2 M2 U2 M'",
                ],
                [
                    'name' => 'Aa Perm',
                    'num_moves' => 9,
                    'description' => 'Permutes two adjacent corners and is used in 2-Look PLL.',
                    'algorithm' => "x L2 D2 L' U' L D2 L' U L'",
                ],
                [
                    'name' => 'Ab Perm',
                    'num_moves' => 9,
                    'description' => 'Permutes two adjacent corners and is used in 2-Look PLL.',
                    'algorithm' => "x' L2 D2 L U L' D2 L U' L",
                ],
                [
                    'name' => 'E Perm',
                    'num_moves' => 15,
                    'description' => 'Permutes opposite corner pieces diagonally.',
                    'algorithm' => "x' R U' R' D R U R' D' R U R' D R U R' D'",
                ],
            ],
            'CFOP - OLL' => $ollMovesets,
            'CFOP - PLL' => $pllMovesets,
        ];

        foreach ($movesets as $methodDescription => $records) {
            $method = Method::where('description', $methodDescription)->firstOrFail();

            foreach ($records as $record) {
                Moveset::updateOrCreate(
                    [
                        'name' => $record['name'],
                        'method_id' => $method->id,
                    ],
                    [
                        ...$record,
                        'is_active' => true,
                    ],
                );
            }
        }
    }
}
