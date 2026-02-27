<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    //
    protected $table = 'files';
    protected $fillable = ['title_id','file_path'];

    public function title()
    {
        return $this->belongsTo(Title::class, 'title_id');
    }
}
