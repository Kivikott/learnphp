<?php

namespace App\Controllers;


use App\Models\Article;
use App\Models\User;

class PublicController
{
    public function index()
    {
        
        $articles = Article::all();
        $title = 'World';
        view('index', compact('title', 'articles'));
    }

    public function us()
    {
        $articles = Article::all();
        $title = 'U.S';
        view('us', compact('title', 'articles'));
    }

    public function tech()
    {
        $title = 'Technology';
        $posts = [
            [
                'title' => 'Some Tech title 1',
                'content' => 'Some Tech content 1',
                'date' => 'March 3, 2024',
                'author' => 'Mirell'
            ],
            [
                'title' => 'Some Tech title 2',
                'content' => 'Some Tech content 2',
                'date' => 'June 14, 2024',
                'author' => 'Mirell'
            ],
            [
                'title' => 'Some Tech title 3',
                'content' => 'Some Tech content 3',
                'date' => 'October 9, 2024',
                'author' => 'Mirell'
            ],
        ];
        view('tech', compact('title', 'posts'));
    }

    public function forms()
    {
        view('forms');
    }

    public function answer()
    {
        dump($_GET);
        dump($_POST);
    }
}