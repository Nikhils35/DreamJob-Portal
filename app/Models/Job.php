<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $table="jobs";

    function scopeWithJobnature($query){
        return $query->join('job_nature','jobs.job_nature_id','=','job_nature.id')
        ->select('job_nature.name','jobs.*');
    }
}
