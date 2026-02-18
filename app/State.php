<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    protected $table="ms_states";
    protected $fillable = ['fk_country_id','name'];

    public static function stateData(){
        return collect(
            [
                ['id' => '1','name' => 'Andaman and Nicobar Islands','fk_country_id' => '101'],
                ['id' => '2','name' => 'Andhra Pradesh','fk_country_id' => '101'],
                ['id' => '3','name' => 'Arunachal Pradesh','fk_country_id' => '101'],
                ['id' => '4','name' => 'Assam','fk_country_id' => '101'],
                ['id' => '5','name' => 'Bihar','fk_country_id' => '101'],
                ['id' => '6','name' => 'Chandigarh','fk_country_id' => '101'],
                ['id' => '7','name' => 'Chhattisgarh','fk_country_id' => '101'],
                ['id' => '8','name' => 'Dadra and Nagar Haveli','fk_country_id' => '101'],
                ['id' => '9','name' => 'Daman and Diu','fk_country_id' => '101'],
                ['id' => '10','name' => 'Delhi','fk_country_id' => '101'],
                ['id' => '11','name' => 'Goa','fk_country_id' => '101'],
                ['id' => '12','name' => 'Gujarat','fk_country_id' => '101'],
                ['id' => '13','name' => 'Haryana','fk_country_id' => '101'],
                ['id' => '14','name' => 'Himachal Pradesh','fk_country_id' => '101'],
                ['id' => '15','name' => 'Jammu and Kashmir','fk_country_id' => '101'],
                ['id' => '16','name' => 'Jharkhand','fk_country_id' => '101'],
                ['id' => '17','name' => 'Karnataka','fk_country_id' => '101'],
                ['id' => '18','name' => 'Kenmore','fk_country_id' => '101'],
                ['id' => '19','name' => 'Kerala','fk_country_id' => '101'],
                ['id' => '20','name' => 'Lakshadweep','fk_country_id' => '101'],
                ['id' => '21','name' => 'Madhya Pradesh','fk_country_id' => '101'],
                ['id' => '22','name' => 'Maharashtra','fk_country_id' => '101'],
                ['id' => '23','name' => 'Manipur','fk_country_id' => '101'],
                ['id' => '24','name' => 'Meghalaya','fk_country_id' => '101'],
                ['id' => '25','name' => 'Mizoram','fk_country_id' => '101'],
                ['id' => '26','name' => 'Nagaland','fk_country_id' => '101'],
                ['id' => '27','name' => 'Narora','fk_country_id' => '101'],
                ['id' => '28','name' => 'Natwar','fk_country_id' => '101'],
                ['id' => '29','name' => 'Odisha','fk_country_id' => '101'],
                ['id' => '30','name' => 'Paschim Medinipur','fk_country_id' => '101'],
                ['id' => '31','name' => 'Pondicherry','fk_country_id' => '101'],
                ['id' => '32','name' => 'Punjab','fk_country_id' => '101'],
                ['id' => '33','name' => 'Rajasthan','fk_country_id' => '101'],
                ['id' => '34','name' => 'Sikkim','fk_country_id' => '101'],
                ['id' => '35','name' => 'Tamil Nadu','fk_country_id' => '101'],
                ['id' => '36','name' => 'Telangana','fk_country_id' => '101'],
                ['id' => '37','name' => 'Tripura','fk_country_id' => '101'],
                ['id' => '38','name' => 'Uttar Pradesh','fk_country_id' => '101'],
                ['id' => '39','name' => 'Uttarakhand','fk_country_id' => '101'],
                ['id' => '40','name' => 'Vaishali','fk_country_id' => '101'],
                ['id' => '41','name' => 'West Bengal','fk_country_id' => '101'],
            ]);
    }

}
