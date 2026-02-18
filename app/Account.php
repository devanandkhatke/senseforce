<?php

namespace App;

use App\Traits\ByRoleScope;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use ByRoleScope;
    protected $table="accounts";
    protected $guarded =[];

    public function contacts()
    {
        return $this->hasMany(\App\Contact::class, 'account_id');
    }

    public function oppts()
    {
        return $this->hasMany(\App\Opportunities::class, 'account_id');
    }
    public function quotes()
    {
        return $this->hasMany(\App\Quotation::class, 'account_id');
    }
    public function owner()
    {
        return $this->belongsTo(\App\User::class, 'created_by');
    }


    public function modefied_by()
    {
        return $this->belongsTo(\App\User::class, 'updated_by');
    }
}
