<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Categorie;
use App\Models\User;
use App\Models\Tag;

class Link extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['titre', 'url', 'categories_id', 'user_id'];

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categories_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}
