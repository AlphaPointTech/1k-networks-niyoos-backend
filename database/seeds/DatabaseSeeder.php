<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\App as Laravel;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        DB::unprepared(file_get_contents('database/seeds/data/countries.sql'));

        $this->setDefaultBrand();
        $this->setDefaultCategory();
        $this->setRoles();
        $chain = $this->setDefaultChain();
        $this->setDefaultStore($chain);
        $this->setDefaultVendor($chain);
        $this->setTaxes();
        $this->setAdmin($chain);

        // Data only for non production environments
        if(!Laravel::environment('production')) {
            $this->addDummyCustomers();
        }
    }

    private function setRoles()
    {
        $roles = ['admin', 'manager', 'staff'];
        foreach($roles as $role) {
            App\Models\Role::updateOrCreate(['name' => $role]);
        }
    }

    private function setAdmin($chain)
    {
        if(! App\Models\User::count()) {
            $role = App\Models\Role::where('name','admin')->first();

            $user = new App\Models\User();
            $user->chain_id = $chain->id;
            $user->name='Admin';
            $user->email='tech@niyotail.com';
            $user->password=bcrypt('tech@niyoOS');
            $user->save();

            $user->roles()->attach($role);
            $user->save();
        }
    }

    private function setDefaultCategory()
    {
        $category = new App\Models\Category();
        $category->name = "Default";
        $category->save();
    }

    private function setDefaultBrand()
    {
        $brand = new App\Models\Brand();
        $brand->name = "Default";
        $brand->save();
    }

    private function setDefaultChain()
    {
        $chain = new App\Models\Chain();
        $chain->company_name = "Odicea Distribution Technologies Private Limited";
        $chain->city = "Gurugram";
        $chain->pincode = "122004";
        $chain->state = "Haryana";
        $chain->country_id = 101;
        $chain->save();
        return $chain;
    }

    private function setDefaultStore()
    {
        $store = new App\Models\Store();
        $store->name = "Default Store";
        $store->city = "Gurugram";
        $store->pincode = "122004";
        $store->state = "Haryana";
        $store->chain_id = 1;
        $store->save();
    }


    private function setDefaultVendor($chain)
    {
        $vendor = new App\Models\Vendor();
        $vendor->chain_id = $chain->id;
        $vendor->name = "Odicea Distribution Technologies Private Limited";
        $vendor->code = "NOTL";
        $vendor->company_name = "Odicea Distribution Technologies Private Limited";
        $vendor->contact_name = "Sachin";
        $vendor->contact_email = "sachin@niyotail.com";
        $vendor->contact_mobile = "+919930707485";
        $vendor->address = "Khasra No 213, Mustil No 31, Kila No 8, Sihi Village";
        $vendor->city = "Gurugram";
        $vendor->state = "Haryana";
        $vendor->pincode = "122004";
        $vendor->country_id = 101;
        $vendor->gstin = "06AACCO8394A1ZH";
        $vendor->save();
    }

    private function setTaxes()
    {
        $taxes = [0, 5, 12, 18, 28];
        foreach($taxes as $tax) {
            $taxGroup = new App\Models\TaxGroup();
            $taxGroup->name = "GST $tax";
            $taxGroup->status = "1";
            $taxGroup->save();

            if($tax !=0){
                $taxGroup->taxes()->saveMany([
                    new App\Models\Tax(['name' => 'CGST', 'percentage' => ($tax/2)]),
                    new App\Models\Tax(['name' => 'SGST', 'percentage' => ($tax/2)])
                ]);
            }
        }

        //Tax for Aerated Beverages
        $taxGroup = new App\Models\TaxGroup();
        $taxGroup->name = "GST Aerated Beverages";
        $taxGroup->status = "1";
        $taxGroup->save();
        $taxGroup->taxes()->saveMany([
            new App\Models\Tax(['name' => 'CGST', 'percentage' => 14]),
            new App\Models\Tax(['name' => 'SGST', 'percentage' => 14]),
            new App\Models\Tax(['name' => 'CESS', 'percentage' => 12])
        ]);
    }

    private function addDummyCustomers()
    {
        $count = 1;
        $faker = Faker\Factory::create();
        while($count <= 10) {
            $customer = new App\Models\Customer();
            $customer->id = \Ramsey\Uuid\Uuid::uuid4();
            $customer->chain_id = 1;
            $customer->first_name = $faker->firstName;
            $customer->last_name = $faker->lastName;
            $customer->email = $faker->email;
            $customer->mobile = "+91".rand(8000000000,9999999999);
            $customer->save();
            $count++;
        }
    }
}
