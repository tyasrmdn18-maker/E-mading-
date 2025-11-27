<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    protected $table = 'artikels';
    protected $primaryKey = 'id_artikel';
    protected $fillable = ['judul', 'isi', 'tanggal', 'id_kategori', 'id_user', 'foto', 'status', 'likes'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function komentar()
    {
        return $this->hasMany(Komentar::class, 'id_artikel');
    }

    public function userLikes()
    {
        return $this->belongsToMany(User::class, 'likes', 'id_artikel', 'id_user')->withTimestamps();
    }

    public function getLikesCountAttribute()
    {
        return $this->hasMany(\App\Models\Like::class, 'id_artikel', 'id_artikel')->count();
    }

    public function likes()
    {
        return $this->hasMany(\App\Models\Like::class, 'id_artikel', 'id_artikel');
    }
}
