<?php
namespace App\Models;
use Illuminate\support\Arr;

class Post {
    public static function all()
    {
         return [
            [
                'id' => 1,
                'slug' => 'judul-artikel-1',
                'title' => 'Judul Artikel 1',
                'author' => 'Zesica Ronenti Nuril',
                'body' => "Lorem ipsum dolor sit amet, consectetur adipisicing elit. Mollitia ullam possimus quidem reiciendis itaque,
                 distinctio facere! Voluptatem ad minus reprehenderit unde, veritatis sed aliquid iure molestias rerum amet sit praesentium!",
            ],
            [
                'id' => 2,
                'slug' => 'judul-artikel-2',
                'title' => 'Judul Artikel 2',
                'author' => 'Zesica Ronenti Nuril',
                'body' => "Lorem ipsum dolor sit amet, consectetur adipisicing elit. Mollitia ullam possimus quidem reiciendis itaque,
                 distinctio facere! Voluptatem ad minus reprehenderit unde, veritatis sed aliquid iure molestias rerum amet sit praesentium!",
            ]
         ];
    }
}