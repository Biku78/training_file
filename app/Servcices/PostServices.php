<?php

namespace App\Servcices;

use App\Interfaces\PostInterface;
use App\Models\Post;

class PostServices implements PostInterface
{

    public function  getAll() {

        return  Post::latest()->get();
    }
}
