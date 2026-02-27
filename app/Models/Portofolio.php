<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portofolio extends Model
{
   public static function allDummy() {
    return [
        [
            'title' => 'Web Company Profile',
            'slug' => 'web-company-profile',
            'thumbnail' => 'assets/hero/web2.jpg',
            'category' => 'Company Website',
            'short_description' => 'Website profile perusahaan modern.',
            'description' => 'Project ini dibuat untuk menampilkan profil perusahaan secara profesional dan modern.',
            'features' => [
                'Responsive Design',
                'Admin Dashboard',
                'Contact Form',
                'SEO Friendly'
            ],
            'images' => [
                'assets/hero/web.jpg',
                'assets/hero/web2.jpg',
                'assets/hero/web3.jpg',
                'assets/hero/web4.jpg'
            ],
            'client' => 'PT Maju Jaya',
            'year' => '2026',
            'tech_stack' => ['HTML', 'CSS', 'Laravel'],
            'url' => 'https://example.com'
        ],
        [
            'title' => 'Web Company Profile',
            'slug' => 'web-company-profile',
            'thumbnail' => 'assets/hero/web2.jpg',
            'category' => 'Company Website',
            'short_description' => 'Website profile perusahaan modern.',
            'description' => 'Project ini dibuat untuk menampilkan profil perusahaan secara profesional dan modern.',
            'features' => [
                'Responsive Design',
                'Admin Dashboard',
                'Contact Form',
                'SEO Friendly'
            ],
            'images' => [
                'assets/hero/web.jpg',
                'assets/hero/web2.jpg',
                'assets/hero/web3.jpg',
                'assets/hero/web4.jpg'
            ],
            'client' => 'PT Maju Jaya',
            'year' => '2026',
            'tech_stack' => ['HTML', 'CSS', 'Laravel'],
            'url' => 'https://example.com'
        ],
        [
            'title' => 'Web Company Profile',
            'slug' => 'web-company-profile',
            'thumbnail' => 'assets/hero/web2.jpg',
            'category' => 'Company Website',
            'short_description' => 'Website profile perusahaan modern.',
            'description' => 'Project ini dibuat untuk menampilkan profil perusahaan secara profesional dan modern.',
            'features' => [
                'Responsive Design',
                'Admin Dashboard',
                'Contact Form',
                'SEO Friendly'
            ],
            'images' => [
                'assets/hero/web.jpg',
                'assets/hero/web2.jpg',
                'assets/hero/web3.jpg',
                'assets/hero/web4.jpg'
            ],
            'client' => 'PT Maju Jaya',
            'year' => '2026',
            'tech_stack' => ['HTML', 'CSS', 'Laravel'],
            'url' => 'https://example.com'
        ]
    ];
}

    public static function findBySlug($slug) {
        return collect(self::allDummy())->firstWhere('slug', $slug);
    }
}