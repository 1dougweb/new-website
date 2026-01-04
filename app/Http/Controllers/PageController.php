<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function home(): Response
    {
        return Inertia::render('Home');
    }

    public function wordpress(): Response
    {
        return Inertia::render('Services/WordPress');
    }

    public function laravel(): Response
    {
        return Inertia::render('Services/Laravel');
    }

    public function vuejs(): Response
    {
        return Inertia::render('Services/Vuejs');
    }

    public function nuxtjs(): Response
    {
        return Inertia::render('Services/Nuxtjs');
    }

    public function blogs(): Response
    {
        return Inertia::render('Services/Blogs');
    }

    public function ecommerce(): Response
    {
        return Inertia::render('Services/Ecommerce');
    }

    public function blogIndex(): Response
    {
        return Inertia::render('Blog/Index');
    }

    public function blogShow(string $slug): Response
    {
        return Inertia::render('Blog/Show', [
            'slug' => $slug,
        ]);
    }

    public function circuitDev(): Response
    {
        return Inertia::render('Dev/Circuit');
    }

    public function sobre(): Response
    {
        return Inertia::render('Sobre');
    }

    public function showcase(): Response
    {
        return Inertia::render('Showcase');
    }

    public function contato(): Response
    {
        return Inertia::render('Contato');
    }
}

