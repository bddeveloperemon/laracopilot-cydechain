<?php

namespace Database\Seeders;

use App\Models\AboutSection;
use App\Models\ContactSection;
use App\Models\Experience;
use App\Models\HeroSection;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        // Hero Section
        HeroSection::create([
            'name' => 'John Developer',
            'job_title' => 'Full Stack Developer & UI/UX Designer',
            'description' => 'Crafting innovative digital experiences with modern technologies. Passionate about creating scalable solutions that make a difference.',
            'primary_button_text' => 'View My Work',
            'primary_button_url' => '#projects',
            'secondary_button_text' => 'Get In Touch',
            'secondary_button_url' => '#contact',
            'is_active' => true,
        ]);

        // About Section
        AboutSection::create([
            'title' => 'About Me',
            'description' => 'I am a passionate full-stack developer with over 5 years of experience creating web applications and user interfaces. I love solving complex problems and turning ideas into beautiful, functional digital products.',
            'stats' => [
                ['label' => 'Years Experience', 'value' => '5+'],
                ['label' => 'Projects Completed', 'value' => '150+'],
                ['label' => 'Happy Clients', 'value' => '50+'],
                ['label' => 'Awards Won', 'value' => '10+'],
            ],
            'is_active' => true,
        ]);

        // Skills
        $skills = [
            ['name' => 'Laravel', 'category' => 'Backend', 'proficiency' => 95],
            ['name' => 'PHP', 'category' => 'Backend', 'proficiency' => 90],
            ['name' => 'JavaScript', 'category' => 'Frontend', 'proficiency' => 88],
            ['name' => 'Vue.js', 'category' => 'Frontend', 'proficiency' => 85],
            ['name' => 'React', 'category' => 'Frontend', 'proficiency' => 82],
            ['name' => 'MySQL', 'category' => 'Database', 'proficiency' => 85],
            ['name' => 'Docker', 'category' => 'DevOps', 'proficiency' => 75],
            ['name' => 'AWS', 'category' => 'DevOps', 'proficiency' => 70],
        ];

        foreach ($skills as $index => $skill) {
            Skill::create(array_merge($skill, [
                'order' => $index + 1,
                'is_active' => true,
            ]));
        }

        // Projects
        $projects = [
            [
                'title' => 'E-Commerce Platform',
                'description' => 'A full-featured e-commerce platform with payment integration, inventory management, and admin dashboard.',
                'technologies' => ['Laravel', 'Vue.js', 'MySQL', 'Stripe'],
                'category' => 'Web Application',
                'featured' => true,
                'order' => 1,
            ],
            [
                'title' => 'Task Management App',
                'description' => 'A collaborative task management application with real-time updates and team collaboration features.',
                'technologies' => ['React', 'Node.js', 'MongoDB', 'Socket.io'],
                'category' => 'Web Application',
                'featured' => true,
                'order' => 2,
            ],
            [
                'title' => 'Portfolio Website',
                'description' => 'A responsive portfolio website with dynamic content management using Filament.',
                'technologies' => ['Laravel', 'Filament', 'Tailwind CSS'],
                'category' => 'Website',
                'featured' => false,
                'order' => 3,
            ],
        ];

        foreach ($projects as $project) {
            Project::create(array_merge($project, ['is_active' => true]));
        }

        // Experiences
        $experiences = [
            [
                'company' => 'Tech Innovations Inc.',
                'position' => 'Senior Full Stack Developer',
                'description' => 'Led development of multiple web applications using Laravel and Vue.js. Mentored junior developers and implemented best practices.',
                'start_date' => '2022-01-01',
                'end_date' => null,
                'location' => 'San Francisco, CA',
                'technologies' => ['Laravel', 'Vue.js', 'MySQL', 'AWS'],
                'is_current' => true,
                'order' => 1,
            ],
            [
                'company' => 'Digital Solutions Ltd.',
                'position' => 'Full Stack Developer',
                'description' => 'Developed and maintained various web applications. Worked closely with clients to understand requirements and deliver solutions.',
                'start_date' => '2020-06-01',
                'end_date' => '2021-12-31',
                'location' => 'Remote',
                'technologies' => ['PHP', 'JavaScript', 'PostgreSQL'],
                'is_current' => false,
                'order' => 2,
            ],
        ];

        foreach ($experiences as $experience) {
            Experience::create(array_merge($experience, ['is_active' => true]));
        }

        // Testimonials
        $testimonials = [
            [
                'name' => 'Sarah Johnson',
                'position' => 'Project Manager',
                'company' => 'Tech Innovations Inc.',
                'content' => 'John is an exceptional developer who consistently delivers high-quality work. His attention to detail and problem-solving skills are outstanding.',
                'rating' => 5,
                'order' => 1,
            ],
            [
                'name' => 'Mike Chen',
                'position' => 'CEO',
                'company' => 'StartupXYZ',
                'content' => 'Working with John was a great experience. He understood our requirements perfectly and delivered exactly what we needed.',
                'rating' => 5,
                'order' => 2,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create(array_merge($testimonial, ['is_active' => true]));
        }

        // Services
        $services = [
            [
                'title' => 'Web Development',
                'description' => 'Custom web applications built with modern technologies and best practices.',
                'features' => ['Responsive Design', 'API Integration', 'Database Design', 'Testing'],
                'price' => 5000.00,
                'price_type' => 'starting from',
                'order' => 1,
            ],
            [
                'title' => 'UI/UX Design',
                'description' => 'User-centered design solutions that provide excellent user experiences.',
                'features' => ['User Research', 'Wireframing', 'Prototyping', 'Visual Design'],
                'price' => 2500.00,
                'price_type' => 'starting from',
                'order' => 2,
            ],
        ];

        foreach ($services as $service) {
            Service::create(array_merge($service, ['is_active' => true]));
        }

        // Contact Section
        ContactSection::create([
            'title' => 'Get In Touch',
            'description' => 'Have a project in mind? Let\'s discuss how we can work together to bring your ideas to life.',
            'email' => 'john@developer.com',
            'phone' => '+1 (555) 123-4567',
            'address' => 'San Francisco, CA',
            'social_links' => [
                ['platform' => 'GitHub', 'url' => 'https://github.com/johndeveloper'],
                ['platform' => 'LinkedIn', 'url' => 'https://linkedin.com/in/johndeveloper'],
                ['platform' => 'Twitter', 'url' => 'https://twitter.com/johndeveloper'],
            ],
            'contact_form_enabled' => true,
            'is_active' => true,
        ]);
    }
}