<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Issue extends Model
{
    protected $table = 'issues';
    protected $guarded = [];

    public function contact()
    {
        return $this->belongsTo(\App\Contact::class, 'contact_id');
    }

    public function account()
    {
        return $this->belongsTo(\App\Account::class, 'account_id');
    }

    public function assignee()
    {
        return $this->belongsToMany(\App\User::class, 'case_assignee', 'issue_id', 'user_id')->withPivot('approve', 'reason')->withTimestamps();
    }

    public function reports()
    {
        return $this->hasMany(\App\ServiceReport::class, 'issue_id');
    }
    public function activities()
    {
        return $this->hasMany(\App\IssueActivity::class, 'issue_id');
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
