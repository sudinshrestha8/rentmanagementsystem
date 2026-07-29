<?php

namespace Database\Factories;

use App\Enums\TenantGender;
use App\Enums\TenantStatus;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TenantFactory extends Factory
{
    protected $model = Tenant::class;

    private static array $nepaliOccupations = [
        'Shikshak', 'Byapaari', 'Doctor', 'Engineer', 'Karmachari',
        'Sarkari Karmachari', 'Sena', 'Praहari', 'Kisaan', 'Chalak',
        'Mistri', 'Electrician', 'Plumber', 'Nurse', 'Pharmacist',
    ];

    private static array $nepaliCompanies = [
        'Nepal Telecom', 'Ncell Pvt. Ltd.', 'Rastriya Banijya Bank',
        'Nepal Investment Bank', 'Himalayan Bank', 'NIC Asia Bank',
        'Nabil Bank', 'Nepal Airlines', 'Yeti Airlines', 'Buddha Air',
        'Civil Mall Pvt. Ltd.', 'Bhatbhateni Superstore', 'Shangrila Development Bank',
    ];

    private static array $nepaliAddresses = [
        'Thamel, Kathmandu', 'Baneshwor, Kathmandu', 'Lalitpur, Patan',
        'Bhaktapur Durbar Marg', 'Pokhara, Gandaki', 'Butwal, Rupandehi',
        'Biratnagar, Morang', 'Dharan, Sunsari', 'Hetauda, Makwanpur',
        'Chitwan, Bharatpur', 'Itahari, Sunsari', 'Nepalgunj, Banke',
        'Dhangadhi, Kailali', 'Birtamod, Jhapa', 'Narayanghat, Chitwan',
    ];

    private static array $nepaliFirstNames = [
        'Aarav', 'Bikash', 'Dipesh', 'Gaurav', 'Hari',
        'Binita', 'Champa', 'Dipa', 'Gita', 'Kabita',
        'Laxmi', 'Mina', 'Nisha', 'Puja', 'Sarita',
    ];

    private static array $nepaliLastNames = [
        'Adhikari', 'Bhattarai', 'Chaudhary', 'Ghimire', 'Karki',
        'Shrestha', 'Tamang', 'Thapa', 'Poudel', 'Basnet',
    ];

    public function definition(): array
    {
        $emergencyFirstName = $this->faker->randomElement(self::$nepaliFirstNames);
        $emergencyLastName = $this->faker->randomElement(self::$nepaliLastNames);

        return [
            'user_id' => null,
            'landlord_id' => User::factory()->landlord(),
            'first_name' => $this->faker->randomElement(self::$nepaliFirstNames),
            'last_name' => $this->faker->randomElement(self::$nepaliLastNames),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => '+977-98'.$this->faker->unique()->numerify('########'),
            'citizenship_number' => $this->faker->optional()->bothify('C########'),
            'date_of_birth' => $this->faker->dateTimeBetween('-50 years', '-20 years')->format('Y-m-d'),
            'gender' => $this->faker->randomElement(TenantGender::cases()),
            'occupation' => $this->faker->randomElement(self::$nepaliOccupations),
            'company' => $this->faker->optional()->randomElement(self::$nepaliCompanies),
            'permanent_address' => $this->faker->randomElement(self::$nepaliAddresses),
            'emergency_contact_name' => $emergencyFirstName.' '.$emergencyLastName,
            'emergency_contact_phone' => '+977-98'.$this->faker->numerify('########'),
            'profile_photo' => null,
            'notes' => $this->faker->optional()->sentence(),
            'status' => TenantStatus::Active,
        ];
    }

    public function forLandlord(User $landlord): static
    {
        return $this->state(fn (): array => ['landlord_id' => $landlord->getKey()]);
    }

    public function withLogin(User $user): static
    {
        return $this->state(fn (): array => ['user_id' => $user->getKey()]);
    }

    public function withStatus(TenantStatus $status): static
    {
        return $this->state(fn (): array => ['status' => $status]);
    }
}
