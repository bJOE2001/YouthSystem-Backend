<?php

namespace Database\Seeders;

use App\Models\Barangay;
use App\Models\Purok;
use Illuminate\Database\Seeder;
use RuntimeException;

class LibraryPuroksSeeder extends Seeder
{
    /**
     * Authoritative list of puroks per Tagum City barangay.
     *
     * @return array<string, list<string>>
     */
    public static function puroksByBarangay(): array
    {
        return [
            'Apokon' => [
                '1', '1-A', '1-B', '1-C', '1-D', '1-E',
                '2', '2-A',
                '3', '3-A', '3-B', '3-C', '3-D', '3-E', '3-F', '3-G',
                '4', '4A', '4B', '4C', '4D', '4E', '4F', '4G', '4H',
                '5', '5A',
                '6', '6A', '6B',
                '7',
            ],
            'Bincungan' => [
                'Daisy', 'Diamante', 'Everlasting', 'Euphorbia', 'Gumamela',
                'Ilang-ilang', 'Mangga', 'Orchids', 'Rosal', 'Rose',
                'Sampaguita', 'Santan', 'Sunflower', 'Talaba', 'Waling-waling',
            ],
            'Busaon' => [
                '1', '2', '3', '4', '5', '6',
            ],
            'Canocotan' => [
                '1-Rizal', '1-A', '1-B',
                '2-Tandang Sora', '2-A',
                '3-Dagohoy', '3-A',
                '4-Lapu-Lapu', '4-A',
                '5-Mabini', '5-A',
                '6-Burgos', '6-A',
            ],
            'Cuambogan' => [
                'Sto. Niño', 'Pagkakaisa', 'Humabon', 'Mercury', 'Bagani',
                'Caimito', 'Saturn', 'Namnama', 'Liwliwa', 'San Antonio',
                'Maharlika', 'Narra', 'Olaño', 'Sacred Heart', 'Sta. Teresa',
            ],
            'La Filipina' => [
                '1', '2A', '2B', '3', '3A', '4', '5', '5A', '6', '7', '8', '9', '10',
            ],
            'Liboganon' => [
                '1-Bangus', '2-Sugpo', '3-Alimango', '4-Lambay', '5-Tamban', '6-Hijo',
            ],
            'Madaum' => [
                '1', '1-A', '1-B', '1-C', '1-D',
                '2', '3', '4', '5', '6', '7', '8', '9', '10',
                '11', '12', '13', '14', '15', '16', '17',
                '18-A', '18-B',
                '19', '20', '21', '22', '23', '24', '25', '26', '27',
                '28-A', '28-B', '28-C',
                '29',
            ],
            'Magdum' => [
                '1', '1A', '2', '2A', '3', '4', '4A', '5', '5A',
                '6', '6A', '7', '8', '8A', '8B', '8C', '9', '10',
            ],
            'Magugpo East' => [
                'Barabad', 'Catiben', 'Cherry Blossom', 'Daneco Village', 'Doctolero',
                'Durian', 'Ferraren', 'Liwayway', 'Lorenzo Village', 'Maharlika',
                'Malinawon II', 'Malinawon Homes', 'Melendres', 'Mencidor Village', 'Mencidor',
                'Nangka', 'Narra', 'Popular', 'Rambutan', 'RJP II',
                'Rupenta I', 'Rupenta II', 'Talisay 55', 'Talisay 56', 'Talisay Zafra', 'Tipaz',
            ],
            'Magugpo North' => [
                'Purok Gumamela', 'Santan', 'Orchids', 'Durian', 'Delfina',
                'Camia', 'Diamond 2', 'Diamond 1', 'Suaybaguio-B', 'Suaybaguio-A',
                'Talisay', 'Suaybaguio-C', 'Kalamboan', 'Bulaklak 1', 'Bulaklak 2',
                'Bulaklak 3', 'Bulaklak 4', 'Pine Tree', 'Matinabangon', 'Bougainvilla',
                'Sampaguita', 'Poinsettia', 'Everlasting',
            ],
            'Magugpo Poblacion' => [
                'Arellano', 'Calachuchi', 'Cristo Rey', 'Dagohoy', 'Kayumanggi',
                'Marilag I', 'Lapu-Lapu', 'Malinawon', 'Marilag II', 'Orchids',
                'Paraiso', 'Talisay', 'Sampaguita', 'Sulgreg', 'Sunflower',
                'Tandang Sora', 'Gumamela',
            ],
            'Magugpo South' => [
                'Almasiga', 'Castrence', 'Cervantes', 'Durian 205', 'Emil-Sison',
                'Exodus', 'Kalayaan', 'Katuparan', 'Liwayway', 'Luzvimin',
                'Maalam', 'Malinawon', 'Malinis', 'Marangal', 'Mauswagon',
                'Orange Valley', 'Pag-asa', 'Pag-ibig I', 'Pag-ibig II', 'Rafael',
                'Sunflower', 'Villa Rosal',
            ],
            'Magugpo West' => [
                'Bayanihan', 'Bagong Lipunan', 'Busilak', 'Cristo Rey IA', 'Cristo Rey IB',
                'Cristo Rey II', 'De Oro', 'Durian-B', 'Gulayan', 'Kaunlaran',
                'Kawayan', 'Liwanag', 'Mahusay', 'Malipayon', 'Mansanitas',
                'Masagana', 'Pag-asa', 'Pagkakaisa', 'Panabang', 'Pamulinawen',
                'Sampaguita', 'Talisay Seminary', 'Vipatil', 'Visayas', 'Waling-waling',
            ],
            'Mankilam' => [
                'Aala/Margarita', 'Abaca', 'Banana', 'Bautista', 'Cabanisas',
                'Caimito', 'Capitol', 'Carig', 'Country Homes', 'De La Cruz',
                'Durian', 'Galingan', 'Garcia', 'Garciaville 1, 2, 3', 'Gulayan',
                'Greenland', 'Ilocandia', 'Kalubiran', 'Lemonsito 1 & 2', 'Lumboy',
                'Magkidong', 'Magsanoc', 'Maligaya', 'Malitalisay', 'Mangga',
                'Margarita 1', 'Maximo/Union Village 1', 'Orchids', 'Pag-ibig', 'Papaya',
                'Pioneer', 'Tadena', 'Union Village 2', 'Uraya 1 & 2', 'Villa Cacacho',
                'Villa Magsanoc 1 & 2', 'Villa Patricia', 'LynVille', 'Fe Village',
            ],
            'New Balamban' => [
                '1-Mangga', '2-Mansanitas', '3-Nangka', '4-Bayabas', '5-Lanzones', '6-Durian', '7-Sambag',
            ],
            'Nueva Fuerza' => [
                '1', '2', '3', '4',
            ],
            'Pagsabangan' => [
                'Alvarida', 'Bayanihan', 'Bagong Silang', 'Farm-3', 'Ilvi',
                'Kalubihan', 'Maduaw', 'Mangga', 'Pagkakaisa', 'Rancho',
                'San Isidro', 'Sta. Cruz', 'Sto. Niño',
            ],
            'Pandapan' => [
                'Durian', 'Lanzones', 'Lemon', 'Marang', 'Mangga', 'Nangka', 'Santol',
            ],
            'San Agustin' => [
                'Dancing Lady', 'Gumamela', 'Ipil-ipil', 'Rosal', 'Waling-waling', 'Mangga', 'Ilang-ilang',
            ],
            'San Isidro' => [
                '1- Makabayan Village', '2- Makabayan Village', '3- Makabayan Village',
                '4- Makabayan Village', '5- Makabayan Village', 'Alambre', '15- Panaghiusa',
                'Bantacan', 'Baluno', 'Bangag', 'Cabadiangan', 'Durian', 'Tulay',
                'Panitan', 'Poblacion', 'Sinalikway', 'Wakan',
            ],
            'San Miguel' => [
                '1', '1-A', '1-B Narisma Compound', '2', '2-A Suico Compound',
                '3-A Erlynville Subd.', '3-B North Eagle Homes II', '3-C Villa Verde Subd.',
                '3-D Abatayo/Domingo Compound', '3-Durian East', '3-Durian West',
                '4-Bliss', '5', '5-A', '5-B North Eagle Homes 4',
                '6', '6-A Estabillo Homes', '7', '8', '8-A Laureta Homes',
                '9', '10', '10-A', '11 Tierra Grande Subd.', '11-A', '11-B', '11-C Tinago',
                '12', '13', '13-A', '14',
            ],
            'Visayan Village' => [
                'Anahaw', 'Aquarius', 'Basakan', 'Bayabas', 'Bayanihan',
                'Budiongan', 'Buli', 'Bunga', 'Cabilto', 'Cacao',
                'Cadena De Amor', 'Cafe', 'Caimeto', 'Cattleya', 'Calachuchi',
                'Capagngan', 'Ce. Maurillo', 'Cebole', 'Cogon', 'Dahlia',
                'Daisy', 'Dara', 'Dreamville', 'Durian', 'Everlasting',
                'Gabayan 1', 'Gabayan 2', 'Gementiza', 'Ilang-Ilang', 'Ipil-Ipil',
                'Jalandoni', 'Jeth Village', 'Kahayag', 'Kalipay', 'Landing',
                'Lanzones', 'Libra', 'Macopa', 'Maharlika', 'Mahogany',
                'Malinawon', 'Margarette', 'N.E. Baysa', 'Narra', 'Nazareno',
                'North Eagle 1', 'Orchids', 'Pag-asa', 'Pagbati', 'Pag-ibig 1',
                'Pag-ibig 2', 'Pagkakaisa', 'Paglaum', 'Pagmamahal', 'Pahiyum',
                'Palmera', 'Pinya', 'Pioneer', 'Rambutan', 'Renzo',
                'Rosal', 'Saging', 'Sambag', 'Sampaguita 1', 'Sampaguita 2 (Villa Apura)',
                'San Roque', 'Santan', 'St. Therese', 'Sto. Nino', 'Sudlon',
                'Sunshine 1 (J Village)', 'Sunshine 2', 'Talisay 1', 'Talisay 2', 'Timog',
                'Villa Paraiso', 'Waling-Waling', 'White Dove', 'Anika Homes',
            ],
        ];
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Barangay::count() === 0) {
            $this->call(LibraryBarangaysSeeder::class);
        }

        $barangayMap = Barangay::all()
            ->keyBy(fn (Barangay $b): string => strtolower(trim($b->name)));

        foreach (self::puroksByBarangay() as $barangayName => $purokNames) {
            $barangayModel = $barangayMap->get(strtolower(trim($barangayName)));

            if (! $barangayModel) {
                throw new RuntimeException("Canonical barangay '{$barangayName}' not found in barangays table.");
            }

            foreach (array_values(array_unique(array_map('trim', $purokNames))) as $purokName) {
                if ($purokName === '') {
                    continue;
                }

                Purok::updateOrCreate(
                    [
                        'barangay' => $barangayModel->name,
                        'name' => $purokName,
                    ],
                    [
                        'barangay_id' => $barangayModel->id,
                    ]
                );
            }
        }
    }
}
