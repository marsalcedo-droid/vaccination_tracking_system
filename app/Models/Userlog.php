<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserLog extends Model {
    protected $table = 'userlogs';
    protected $primaryKey = 'LogID';
    protected $fillable = ['UserID','Action','IP','Details'];

    public function user() {
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }
}
