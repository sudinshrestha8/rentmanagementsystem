<?php

namespace Database\Factories;

use App\Enums\PropertyStatus;
use App\Enums\PropertyType;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Property>
 */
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
        return [
            'landlord_id' => User::factory()->landlord(),
            'property_name' => $this->faker->randomElement(self::$nepaliPropertyNames),
            'property_type' => $this->faker->randomElement(PropertyType::values()),
            'description' => $this->faker->optional(0.8)->paragraph(),
            'address' => $this->faker->randomElement(self::$nepaliStreets),
            'city' => $this->faker->randomElement(self::$nepaliCities),
            'state' => $this->faker->randomElement(self::$nepaliProvinces),
            'country' => 'Nepal',
            'postal_code' => $this->faker->optional()->numerify('#####'),
            'latitude' => $this->faker->optional(0.7)->latitude(26.3, 30.4),
            'longitude' => $this->faker->optional(0.7)->longitude(80.0, 88.2),
            'total_units' => $this->faker->numberBetween(1, 20),
            'status' => PropertyStatus::Active->value,
        ];
    }

    public function active(): static
    {
        return $this->state(fn () => ['status' => PropertyStatus::Active->value]);
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['status' => PropertyStatus::Inactive->value]);
    }

    public function forLandlord(User $landlord): static
    {
        return $this->state(fn () => [
            'landlord_id' => $landlord->id,
        ]);
    }

    public function ofType(PropertyType $type): static
    {
        return $this->state(fn () => [
            'property_type' => $type->value,
        ]);
    }
}
