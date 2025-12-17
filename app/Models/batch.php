<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Batch extends Model
{
    use HasFactory;

    // ✅ Table name
    protected $table = 'batches';

    // ✅ Primary key
    protected $primaryKey = 'BatchID';

    // ✅ Fillable fields
    protected $fillable = [
        'BatchCode',
        'VaccineType',
        'Quantity',
        'ArrivalDate',
        'ExpiryDate',
    ];

    // ✅ Casts para sa tamang data types
    protected $casts = [
        'ArrivalDate' => 'date',
        'ExpiryDate'  => 'date',
        'Quantity'    => 'integer',
    ];

    // ✅ Kung walang created_at/updated_at sa migration, i-disable timestamps
    public $timestamps = true; // set to false kung wala sa table

    // ✅ Example relationship: isang batch maraming vaccinations
    public function vaccinations()
    {
        return $this->hasMany(Vaccination::class, 'BatchID');
    }
}
