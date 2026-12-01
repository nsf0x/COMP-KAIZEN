<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model {
    protected $fillable = ['name', 'email', 'phone', 'subject', 'message', 'event_date', 'event_location', 'is_read'];
    protected $casts = ['event_date' => 'date', 'is_read' => 'boolean'];
}
