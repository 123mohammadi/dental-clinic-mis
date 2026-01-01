<?php  
namespace Database\Seeders;  
  
use Illuminate\Database\Seeder;  
  
class DatabaseSeeder extends Seeder  
{  
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            UserSeeder::class,
            TreatmentTypeSeeder::class,
            SpecificPatientSeeder::class,
            PatientReviewSeeder::class,
            PatientLoyaltySeeder::class,
            TreatmentSeeder::class,
        ]);
    }
}