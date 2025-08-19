<?php

namespace App\Http\Controllers;

use App\Models\AboutSection;
use App\Models\ContactSection;
use App\Models\Experience;
use App\Models\HeroSection;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $data = [
            'hero' => HeroSection::active()->first(),
            'about' => AboutSection::active()->first(),
            'projects' => Project::active()->ordered()->get(),
            'skills' => Skill::active()->ordered()->get(),
            'experiences' => Experience::active()->ordered()->get(),
            'testimonials' => Testimonial::active()->ordered()->get(),
            'services' => Service::active()->ordered()->get(),
            'contact' => ContactSection::active()->first(),
        ];

        return view('welcome', $data);
    }
}