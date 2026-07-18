<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PropertyFactory extends Factory
{
    protected $model = Property::class;

    private static array $nepaliPropertyNames = [
        'Shrestha Bhavan', 'Himalaya Aawas', 'Everest Niwas', 'Sagarmatha Griha',
        'Annapurna Bhavan', 'Lumbini Niwas', 'Pashupatinath Aawas', 'Machhapuchhre Griha',
        'Manakamana Bhavan', 'Swargadwari Niwas', 'Boudha Aawas', 'Swayambhu Bhavan',
        'Bagmati Niwas', 'Gandaki Griha', 'Koshi Bhavan',
    ];

    private static array $nepaliCities = [
        'Kathmandu', 'Lalitpur', 'Bhaktapur', 'Pokhara', 'Biratnagar',
        'Butwal', 'Dharan', 'Hetauda', 'Chitwan', 'Nepalgunj',
        'Dhangadhi', 'Itahari', 'Birtamod', 'Narayanghat', 'Janakpur',
    ];

    private static array $nepaliProvinces = [
        'Koshi Pradesh', 'Madhesh Pradesh', 'Bagmati Pradesh',
        'Gandaki Pradesh', 'Lumbini Pradesh', 'Karnali Pradesh', 'Sudurpashchim Pradesh',
    ];

    private static array $nepaliStreets = [
        'Thamel Marg', 'Kantipath', 'New Road', 'Baneshwor Chowk',
        'Chabahil Chowk', 'Koteshwor Marg', 'Kalanki Chowk', 'Baluwatar Road',
        'Lazimpat Road', 'Maharajgunj Marg', 'Kupondole Height', 'Jawalakhel Chowk',
        'Pulchowk Road', 'Tripureshwor Marg', 'Putalisadak Road',
    ];

    public function definition(): array
    {
        $landlord = User::query()->where('role', 'LANDLORD')->inRandomOrder()->first();

        return [
            'landlord_id'   => $landlord?->id ?? User::factory()->create(['role' => 'LANDLORD'])->id,
            'property_name' => $this->faker->randomElement(self::$nepaliPropertyNames),
            'property_type' => $this->faker->randomElement(['HOUSE', 'APARTMENT', 'COMMERCIAL', 'HOSTEL', 'OFFICE', 'SHOP']),
            'description'   => $this->faker->paragraph(),
            'address'       => $this->faker->randomElement(self::$nepaliStreets),
            'city'          => $this->faker->randomElement(self::$nepaliCities),
            'state'         => $this->faker->randomElement(self::$nepaliProvinces),
            'country'       => 'Nepal',
            'postal_code'   => $this->faker->numerify('#####'),
            'latitude'      => $this->faker->latitude(26.3, 30.4),
            'longitude'     => $this->faker->longitude(80.0, 88.2),
            'total_units'   => $this->faker->numberBetween(1, 10),
            'status'        => $this->faker->randomElement(['ACTIVE', 'INACTIVE']),
        ];
    }
}
