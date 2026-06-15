<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User; // User modelini tanıyabilmesi için ekledik

class Appointment extends Model
{
 protected $fillable = [
        'client_id',
        'psychologist_id',
        'appointment_date',
        'message',
        'status',
        'notes', 
        'specialty', 
        'bio',       
    ];


public function psychologist()
{
    // Randevu tablosundaki 'psychologist_id' sütununu kullanarak User modeline bağlanır
    return $this->belongsTo(\App\Models\User::class, 'psychologist_id');
}

    /**
     * Randevuyu alan danışan (User) ile ilişki kurar.
     */
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }
} // Sınıfın bittiği yer burası olmalı