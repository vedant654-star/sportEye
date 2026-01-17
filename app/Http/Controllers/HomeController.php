<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Homepage
     */
    public function index()
    {
        $carouselImages = [
            'images/sports/football.jpg',
            'images/sports/cricket.jpg',
            'images/sports/basketball.jpg',
            'images/sports/tennis.jpg',
            'images/sports/swimming.jpg',
        ];

        $sports = [
            [
                'name' => 'Football',
                'image' => 'images/sports/football.jpg',
                'description' => 'Advanced football coaching and tactical analysis.',
            ],
            [
                'name' => 'Cricket',
                'image' => 'images/sports/cricket.jpg',
                'description' => 'Professional cricket training and performance insights.',
            ],
            [
                'name' => 'Basketball',
                'image' => 'images/sports/basketball.jpg',
                'description' => 'Elite basketball skill development programs.',
            ],
            [
                'name' => 'Tennis',
                'image' => 'images/sports/tennis.jpg',
                'description' => 'Precision tennis coaching and match strategies.',
            ],
            [
                'name' => 'Swimming',
                'image' => 'images/sports/swimming.jpg',
                'description' => 'Professional swimming techniques and endurance training.',
            ],
            [
                'name' => 'Athletics',
                'image' => 'images/sports/athletics.jpg',
                'description' => 'Speed, strength, and conditioning for athletes.',
            ],
        ];

        return view('home', compact('carouselImages', 'sports'));
    }

    
}
