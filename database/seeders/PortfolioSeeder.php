<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\Education;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::query()->updateOrCreate(
            ['email' => config('portfolio.admin.email')],
            [
                'name' => config('portfolio.admin.name'),
                'password' => Hash::make(config('portfolio.admin.password')),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        // Profile
        Profile::query()->updateOrCreate(
            ['id' => 1],
            [
                'full_name' => 'Hari Singh Thagunna',
                'brand_name' => 'Hari',
                'headline' => 'Software Developer',
                'availability_badge' => 'Available for Opportunities',
                'typing_titles' => [
                    'Full-Stack Web Developer',
                    'Laravel Developer',
                    'PHP Developer',
                    'Software Developer',
                ],
                'hero_intro' => 'Building modern, responsive, and user-friendly web applications with a passion for solving real-world problems through technology.',
                'hero_tech_badges' => [
                    'PHP',
                    'Laravel',
                    'JavaScript',
                    'MySQL',
                    'HTML & CSS',
                    'Bootstrap',
                ],
                'about_heading' => 'About Me',
                'about_subtitle' => 'Get to Know Me',
                'bio' => "I am Hari Singh Thagunna, a passionate Computer Application student and aspiring Full-Stack Web Developer from Nepal. I enjoy building modern web applications and solving real-world problems through programming.\n\nI have practical experience developing web applications using PHP, Laravel, MySQL, JavaScript, HTML, CSS, and Bootstrap.\n\nI am continuously improving my technical skills, exploring new technologies, and looking for opportunities to contribute to real-world software development projects.",
                'profile_image' => 'images/profile-avatar.svg',
                'cv_path' => null,
                'email' => 'harithagunna829@gmail.com',
                'phone' => '+977-9868715097',
                'location' => 'Bedkot, Kanchanpur, Nepal',
                'meta_title' => 'Hari Singh Thagunna | Junior Full-Stack Web Developer & Laravel Developer',
                'meta_description' => 'Personal portfolio of Hari Singh Thagunna, a Junior Full-Stack Web Developer and BCA student from Nepal specializing in PHP, Laravel, MySQL, JavaScript, and responsive web development.',
            ]
        );

        // Skill Categories & Skills (no invented percentages)
        $categories = [
            [
                'name' => 'Programming Languages',
                'slug' => 'programming-languages',
                'icon' => 'code-2',
                'description' => 'Core languages for web, desktop, and structured systems development.',
                'sort_order' => 1,
                'skills' => [
                    ['name' => 'Java', 'icon_key' => 'java'],
                    ['name' => 'PHP', 'icon_key' => 'php'],
                    ['name' => 'JavaScript', 'icon_key' => 'javascript'],
                    ['name' => 'C', 'icon_key' => 'c'],
                    ['name' => 'C++', 'icon_key' => 'cpp'],
                    ['name' => 'VB.NET', 'icon_key' => 'vbnet'],
                ],
            ],
            [
                'name' => 'Frontend',
                'slug' => 'frontend',
                'icon' => 'layout',
                'description' => 'Crafting accessible, responsive, and modern user interfaces.',
                'sort_order' => 2,
                'skills' => [
                    ['name' => 'HTML5', 'icon_key' => 'html5'],
                    ['name' => 'CSS3', 'icon_key' => 'css3'],
                    ['name' => 'Bootstrap', 'icon_key' => 'bootstrap'],
                    ['name' => 'Responsive Web Design', 'icon_key' => 'responsive'],
                ],
            ],
            [
                'name' => 'Backend',
                'slug' => 'backend',
                'icon' => 'server',
                'description' => 'Building scalable server-side logic, MVC architectures, and APIs.',
                'sort_order' => 3,
                'skills' => [
                    ['name' => 'Laravel', 'icon_key' => 'laravel'],
                    ['name' => 'PHP', 'icon_key' => 'php'],
                    ['name' => 'REST API Development', 'icon_key' => 'api'],
                ],
            ],
            [
                'name' => 'Database',
                'slug' => 'database',
                'icon' => 'database',
                'description' => 'Relational schema design, querying, and structured data management.',
                'sort_order' => 4,
                'skills' => [
                    ['name' => 'MySQL', 'icon_key' => 'mysql'],
                    ['name' => 'SQLite', 'icon_key' => 'sqlite'],
                    ['name' => 'SQL Server', 'icon_key' => 'sqlserver'],
                    ['name' => 'Oracle / PL-SQL', 'icon_key' => 'oracle'],
                ],
            ],
            [
                'name' => 'Development Tools',
                'slug' => 'development-tools',
                'icon' => 'wrench',
                'description' => 'Version control, collaboration workflows, and developer tooling.',
                'sort_order' => 5,
                'skills' => [
                    ['name' => 'Git', 'icon_key' => 'git'],
                    ['name' => 'GitHub', 'icon_key' => 'github'],
                    ['name' => 'Visual Studio Code', 'icon_key' => 'vscode'],
                ],
            ],
            [
                'name' => 'Core Concepts',
                'slug' => 'core-concepts',
                'icon' => 'cpu',
                'description' => 'Software engineering foundations and application design principles.',
                'sort_order' => 6,
                'skills' => [
                    ['name' => 'Object-Oriented Programming', 'icon_key' => 'oop'],
                    ['name' => 'Data Structures', 'icon_key' => 'dsa'],
                    ['name' => 'CRUD Operations', 'icon_key' => 'crud'],
                    ['name' => 'Authentication', 'icon_key' => 'auth'],
                    ['name' => 'API Integration', 'icon_key' => 'integration'],
                    ['name' => 'Database Management', 'icon_key' => 'dbms'],
                    ['name' => 'Software Engineering', 'icon_key' => 'se'],
                ],
            ],
        ];

        foreach ($categories as $categoryData) {
            $skills = $categoryData['skills'];
            unset($categoryData['skills']);

            $category = SkillCategory::query()->updateOrCreate(
                ['slug' => $categoryData['slug']],
                $categoryData
            );

            foreach ($skills as $index => $skillData) {
                Skill::query()->updateOrCreate(
                    [
                        'skill_category_id' => $category->id,
                        'name' => $skillData['name'],
                    ],
                    [
                        'icon_key' => $skillData['icon_key'],
                        'sort_order' => $index + 1,
                    ]
                );
            }
        }

        // Projects (strictly using actual provided data)
        $projects = [
            [
                'title' => 'Nepal Tourism & Local Places Listing System',
                'slug' => 'nepal-tourism-local-places-listing-system',
                'category' => 'Full-Stack Web',
                'short_description' => 'A full-stack web application for discovering and listing popular tourist destinations and local places across Nepal.',
                'features' => [
                    'Place management',
                    'Categories',
                    'Images',
                    'Location information',
                    'CRUD operations',
                    'Responsive interface',
                ],
                'technologies' => ['Laravel', 'PHP', 'MySQL', 'HTML', 'CSS', 'JavaScript', 'Bootstrap'],
                'thumbnail' => 'images/projects/nepal-tourism.svg',
                'github_url' => 'https://github.com/Hari016/turisms',
                'live_demo_url' => null,
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'E-Clothing Store',
                'slug' => 'e-clothing-store',
                'category' => 'Full-Stack Web',
                'short_description' => 'A full-stack e-commerce clothing website with product management and database-driven content.',
                'features' => [
                    'Product management',
                    'Product categories',
                    'Product listings',
                    'Responsive UI',
                    'Database integration',
                ],
                'technologies' => ['Laravel', 'PHP', 'MySQL', 'HTML', 'CSS', 'JavaScript', 'Bootstrap'],
                'thumbnail' => 'images/projects/e-clothing.svg',
                'github_url' => 'https://github.com/Hari016/E-clothing',
                'live_demo_url' => null,
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Real Estate Property Management System',
                'slug' => 'real-estate-property-management-system',
                'category' => 'Full-Stack Web',
                'short_description' => 'A web-based property management system for managing real estate property records.',
                'features' => [
                    'Property CRUD',
                    'Property listings',
                    'Image uploads',
                    'User authentication',
                    'Database integration',
                ],
                'technologies' => ['Core PHP', 'MySQL', 'HTML', 'CSS', 'JavaScript'],
                'thumbnail' => 'images/projects/real-estate.svg',
                'github_url' => null,
                'live_demo_url' => null,
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Library Management System',
                'slug' => 'library-management-system-vbnet',
                'category' => 'Desktop App',
                'short_description' => 'A desktop application for managing books, members, and library transactions.',
                'features' => [
                    'Book management',
                    'Member management',
                    'Book issuing',
                    'Book returning',
                    'Report generation',
                ],
                'technologies' => ['VB.NET', 'SQL Server'],
                'thumbnail' => 'images/projects/library-vbnet.svg',
                'github_url' => 'https://github.com/Hari016/VB.NET-Project',
                'live_demo_url' => null,
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Library Management System',
                'slug' => 'library-management-system-c',
                'category' => 'Console App',
                'short_description' => 'A console-based library management application developed using structured programming.',
                'features' => [
                    'Book records',
                    'Borrowing',
                    'Returning',
                    'File handling',
                ],
                'technologies' => ['C Programming', 'File Handling'],
                'thumbnail' => 'images/projects/library-c.svg',
                'github_url' => 'https://github.com/Hari016/Library-management-system-in-c',
                'live_demo_url' => null,
                'is_featured' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($projects as $projectData) {
            Project::query()->updateOrCreate(
                ['slug' => $projectData['slug']],
                $projectData
            );
        }

        // Education
        $educations = [
            [
                'degree' => 'Bachelor of Computer Application (BCA)',
                'institution' => 'National Academy of Science and Technology College',
                'board_university' => 'Pokhara University',
                'status' => 'Pursuing',
                'gpa' => null,
                'completion_year' => null,
                'highlight' => 'Full Scholarship for BCA from Pokhara University (2022)',
                'description' => 'Focusing on software engineering, web technologies, database management systems, object-oriented programming, and data structures.',
                'sort_order' => 1,
            ],
            [
                'degree' => 'Higher Secondary Education',
                'institution' => 'Little Buddha Academy',
                'board_university' => 'NEB',
                'status' => 'Completed',
                'gpa' => '3.06',
                'completion_year' => '2021',
                'highlight' => null,
                'description' => 'Completed higher secondary education under the National Examinations Board (NEB).',
                'sort_order' => 2,
            ],
            [
                'degree' => 'Secondary Education (SEE)',
                'institution' => 'Sharada Secondary School',
                'board_university' => 'NEB / SEE',
                'status' => 'Completed',
                'gpa' => '2.60',
                'completion_year' => '2019',
                'highlight' => null,
                'description' => 'Completed Secondary Education Examination (SEE).',
                'sort_order' => 3,
            ],
        ];

        foreach ($educations as $educationData) {
            Education::query()->updateOrCreate(
                [
                    'degree' => $educationData['degree'],
                    'institution' => $educationData['institution'],
                ],
                $educationData
            );
        }

        // Achievements
        Achievement::query()->updateOrCreate(
            ['title' => 'Full Scholarship – Pokhara University'],
            [
                'issuer' => 'Pokhara University',
                'year' => '2022',
                'description' => 'Awarded a full scholarship for the Bachelor of Computer Application program in 2022.',
                'badge_text' => 'Merit Scholarship • 2022',
                'sort_order' => 1,
            ]
        );

        // Social Links
        $socialLinks = [
            [
                'platform' => 'GitHub',
                'url' => 'https://github.com/Hari016',
                'icon_key' => 'github',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'platform' => 'LinkedIn',
                'url' => 'https://www.linkedin.com',
                'icon_key' => 'linkedin',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'platform' => 'Instagram',
                'url' => 'https://www.instagram.com',
                'icon_key' => 'instagram',
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($socialLinks as $socialData) {
            SocialLink::query()->updateOrCreate(
                ['platform' => $socialData['platform']],
                $socialData
            );
        }

        // Blog Posts (with full SEO metadata)
        $posts = [
            [
                'title' => 'Structuring Clean Laravel 12 MVC Applications with Repositories',
                'slug' => 'structuring-clean-laravel-12-mvc-applications-with-repositories',
                'category' => 'Laravel',
                'excerpt' => 'Learn how to keep Laravel 12 controllers lean and testable by separating data access behind repository interfaces, FormRequests, and Blade components.',
                'content' => "## Why Clean Architecture Matters in Laravel\n\nWhen a Laravel web application grows beyond a few routes, placing Eloquent queries directly inside controllers makes code harder to maintain and test. Separating responsibilities keeps your application predictable.\n\n### 1. Use FormRequests for Validation\n\nInstead of validating inside controllers, extract dedicated `FormRequest` classes. This keeps validation rules, custom error messages, and authorization logic cleanly isolated.\n\n### 2. Introduce Repository Contracts\n\nBinding an interface like `PortfolioRepositoryInterface` to `EloquentPortfolioRepository` inside `AppServiceProvider` lets your controllers depend on abstractions rather than a single database driver.\n\n### 3. Build Reusable Blade Components\n\nExtracting cards, navigation bars, and forms into Blade components prevents duplicated markup and keeps your UI consistent across pages.",
                'cover_image' => 'images/blog/laravel-mvc.svg',
                'tags' => ['Laravel 12', 'PHP 8.3', 'MVC', 'Clean Architecture'],
                'reading_time_minutes' => 4,
                'is_published' => true,
                'published_at' => now()->subDays(12),
                'meta_title' => 'Clean Laravel 12 MVC Architecture & Repositories | Hari Singh Thagunna',
                'meta_description' => 'Practical guide to structuring maintainable Laravel 12 MVC applications using repository interfaces, FormRequests, and reusable Blade components.',
                'meta_keywords' => 'Laravel 12, PHP MVC, Laravel Repository Pattern, Clean Code, Full-Stack Web Development',
                'canonical_url' => null,
            ],
            [
                'title' => 'Designing Normalized MySQL Schemas for Full-Stack Web Apps',
                'slug' => 'designing-normalized-mysql-schemas-for-full-stack-web-apps',
                'category' => 'Database',
                'excerpt' => 'A practical walkthrough of primary keys, foreign key constraints, composite indexes, and JSON columns in MySQL for fast Laravel applications.',
                'content' => "## Building Reliable Relational Databases\n\nA well-designed MySQL schema is the backbone of any full-stack PHP or Laravel project—whether it is an e-commerce platform, a tourism listing portal, or a property management system.\n\n### Foreign Keys and Referential Integrity\n\nAlways enforce relationships at the database level with `constrained()->cascadeOnDelete()` where child records depend on parent entities, such as skills belonging to skill categories.\n\n### Indexing for Real Queries\n\nIdentify how your application filters and sorts records. Adding a composite index on `['is_published', 'published_at']` or `['is_read', 'created_at']` keeps queries fast as tables grow.\n\n### Choosing Between Normalized Tables and JSON\n\nUse normalized tables for relationships you filter or join frequently, and reserve JSON columns for flexible tag lists or display arrays.",
                'cover_image' => 'images/blog/mysql-indexing.svg',
                'tags' => ['MySQL', 'Database Design', 'Indexing', 'Laravel Migrations'],
                'reading_time_minutes' => 4,
                'is_published' => true,
                'published_at' => now()->subDays(6),
                'meta_title' => 'MySQL Schema Design & Indexing Best Practices | Hari Singh Thagunna',
                'meta_description' => 'Learn how to design normalized MySQL schemas with foreign keys, composite indexes, and Laravel migrations for fast full-stack web apps.',
                'meta_keywords' => 'MySQL, Database Design, Foreign Keys, SQL Indexing, Laravel Migrations',
                'canonical_url' => null,
            ],
            [
                'title' => 'Technical SEO Checklist for Modern Developer Portfolios & Blogs',
                'slug' => 'technical-seo-checklist-for-modern-developer-portfolios-and-blogs',
                'category' => 'Web & SEO',
                'excerpt' => 'Essential technical SEO practices for Laravel websites: semantic HTML, canonical tags, Open Graph metadata, JSON-LD structured data, and XML sitemaps.',
                'content' => "## Making Your Developer Portfolio Discoverable\n\nGreat design and clean backend code shine brightest when search engines and recruiters can easily find and preview your work.\n\n### 1. Semantic HTML & Heading Hierarchy\n\nUse `<header>`, `<nav>`, `<main>`, `<article>`, and `<footer>` landmarks along with a single `<h1>` per page so both crawlers and screen readers understand your page structure.\n\n### 2. Dynamic Meta Tags, Open Graph & Canonical URLs\n\nEvery blog post should generate a unique `<title>`, `<meta name=\"description\">`, `<link rel=\"canonical\">`, and Open Graph `article` tags so shared links render rich previews.\n\n### 3. JSON-LD Structured Data & Sitemaps\n\nAdding `BlogPosting` JSON-LD schema alongside a dynamic `/sitemap.xml` and RSS feed helps search engines index new articles quickly and accurately.",
                'cover_image' => 'images/blog/web-seo.svg',
                'tags' => ['SEO', 'JSON-LD', 'Open Graph', 'Semantic HTML'],
                'reading_time_minutes' => 3,
                'is_published' => true,
                'published_at' => now()->subDays(2),
                'meta_title' => 'Technical SEO Checklist for Laravel Blogs & Portfolios',
                'meta_description' => 'Step-by-step technical SEO checklist for Laravel blogs: canonical tags, Open Graph metadata, JSON-LD BlogPosting schema, and XML sitemaps.',
                'meta_keywords' => 'Technical SEO, Laravel SEO, JSON-LD BlogPosting, Open Graph, XML Sitemap',
                'canonical_url' => null,
            ],
        ];

        foreach ($posts as $postData) {
            Post::query()->updateOrCreate(
                ['slug' => $postData['slug']],
                $postData
            );
        }
    }
}
