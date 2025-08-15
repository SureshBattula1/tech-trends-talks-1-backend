<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Blog;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        // Create Categories
        $technology = Category::create([
            'name' => 'Technology',
            'slug' => 'technology',
            'description' => 'Latest technology trends, programming, and digital innovation',
            'image' => '/storage/images/category/technology.jpg',
            'is_active' => true,
        ]);

        $lifestyle = Category::create([
            'name' => 'Lifestyle',
            'slug' => 'lifestyle',
            'description' => 'Health, wellness, and life improvement tips',
            'is_active' => true,
        ]);

        $business = Category::create([
            'name' => 'Business',
            'slug' => 'business',
            'description' => 'Business strategies, entrepreneurship, and market insights',
            'is_active' => true,
        ]);

        $travel = Category::create([
            'name' => 'Travel',
            'slug' => 'travel',
            'description' => 'Travel guides, destinations, and adventure stories',
            'is_active' => true,
        ]);

        // Create Subcategories
        $webDev = Subcategory::create([
            'name' => 'Web Development',
            'slug' => 'web-development',
            'description' => 'Frontend, backend, and full-stack development',
            'category_id' => $technology->id,
            'is_active' => true,
        ]);

        $mobileDev = Subcategory::create([
            'name' => 'Mobile Development',
            'slug' => 'mobile-development',
            'description' => 'iOS, Android, and cross-platform development',
            'category_id' => $technology->id,
            'is_active' => true,
        ]);

        $ai = Subcategory::create([
            'name' => 'Artificial Intelligence',
            'slug' => 'artificial-intelligence',
            'description' => 'Machine learning, AI trends, and automation',
            'category_id' => $technology->id,
            'is_active' => true,
        ]);

        $health = Subcategory::create([
            'name' => 'Health & Wellness',
            'slug' => 'health-wellness',
            'description' => 'Physical and mental health tips',
            'category_id' => $lifestyle->id,
            'is_active' => true,
        ]);

        $fitness = Subcategory::create([
            'name' => 'Fitness',
            'slug' => 'fitness',
            'description' => 'Exercise routines and fitness advice',
            'category_id' => $lifestyle->id,
            'is_active' => true,
        ]);

        $startup = Subcategory::create([
            'name' => 'Startups',
            'slug' => 'startups',
            'description' => 'Startup advice and entrepreneurship',
            'category_id' => $business->id,
            'is_active' => true,
        ]);

        $marketing = Subcategory::create([
            'name' => 'Digital Marketing',
            'slug' => 'digital-marketing',
            'description' => 'SEO, social media, and online marketing',
            'category_id' => $business->id,
            'is_active' => true,
        ]);

        $europe = Subcategory::create([
            'name' => 'Europe',
            'slug' => 'europe',
            'description' => 'European destinations and culture',
            'category_id' => $travel->id,
            'is_active' => true,
        ]);

        $asia = Subcategory::create([
            'name' => 'Asia',
            'slug' => 'asia',
            'description' => 'Asian travel experiences and destinations',
            'category_id' => $travel->id,
            'is_active' => true,
        ]);

        // Create Blogs
        $blogs = [
            [
                'title' => 'Getting Started with Angular 18: A Complete Guide',
                'excerpt' => 'Learn the fundamentals of Angular 18 and build modern web applications with the latest features.',
                'content' => '<h2>Introduction to Angular 18</h2><p>Angular 18 brings exciting new features and improvements to the popular web framework...</p><h3>Key Features</h3><ul><li>Improved performance</li><li>Better developer experience</li><li>Enhanced testing capabilities</li></ul>',
                'featured_image' => '/storage/images/blog/angular-18-guide.jpg',
                'category_id' => $technology->id,
                'subcategory_id' => $webDev->id,
                'author' => 'John Developer',
                'is_published' => true,
                'is_featured' => true,
                'tags' => ['angular', 'typescript', 'web development'],
                'published_at' => now()->subDays(1),
            ],
            [
                'title' => 'The Future of Artificial Intelligence in 2024',
                'excerpt' => 'Exploring the latest trends and developments in AI technology and their impact on various industries.',
                'content' => '<h2>AI Trends for 2024</h2><p>Artificial Intelligence continues to evolve rapidly...</p>',
                'category_id' => $technology->id,
                'subcategory_id' => $ai->id,
                'author' => 'Sarah AI Expert',
                'is_published' => true,
                'is_featured' => true,
                'tags' => ['ai', 'machine learning', 'technology'],
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Building Responsive Mobile Apps with Flutter',
                'excerpt' => 'A comprehensive guide to creating beautiful, responsive mobile applications using Flutter framework.',
                'content' => '<h2>Flutter Development</h2><p>Flutter has revolutionized cross-platform mobile development...</p>',
                'category_id' => $technology->id,
                'subcategory_id' => $mobileDev->id,
                'author' => 'Mike Mobile',
                'is_published' => true,
                'is_featured' => false,
                'tags' => ['flutter', 'mobile', 'cross-platform'],
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => '10 Healthy Habits for a Better Life',
                'excerpt' => 'Simple yet effective habits that can transform your health and overall well-being.',
                'content' => '<h2>Transform Your Life</h2><p>Small changes can lead to big improvements in your health...</p>',
                'category_id' => $lifestyle->id,
                'subcategory_id' => $health->id,
                'author' => 'Dr. Wellness',
                'is_published' => true,
                'is_featured' => true,
                'tags' => ['health', 'wellness', 'lifestyle'],
                'published_at' => now()->subDays(4),
            ],
            [
                'title' => 'The Ultimate Guide to Home Workouts',
                'excerpt' => 'Stay fit and healthy with these effective home workout routines that require no equipment.',
                'content' => '<h2>Home Fitness Revolution</h2><p>You don\'t need a gym to stay in shape...</p>',
                'category_id' => $lifestyle->id,
                'subcategory_id' => $fitness->id,
                'author' => 'Fitness Coach',
                'is_published' => true,
                'is_featured' => false,
                'tags' => ['fitness', 'home workout', 'exercise'],
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'How to Launch a Successful Startup in 2024',
                'excerpt' => 'Essential steps and strategies for turning your business idea into a thriving startup.',
                'content' => '<h2>Startup Success</h2><p>Launching a startup requires careful planning and execution...</p>',
                'category_id' => $business->id,
                'subcategory_id' => $startup->id,
                'author' => 'Entrepreneur Pro',
                'is_published' => true,
                'is_featured' => true,
                'tags' => ['startup', 'business', 'entrepreneurship'],
                'published_at' => now()->subDays(6),
            ],
            [
                'title' => 'Digital Marketing Trends That Will Dominate 2024',
                'excerpt' => 'Stay ahead of the competition with these emerging digital marketing strategies and trends.',
                'content' => '<h2>Marketing Evolution</h2><p>Digital marketing continues to evolve at a rapid pace...</p>',
                'category_id' => $business->id,
                'subcategory_id' => $marketing->id,
                'author' => 'Marketing Guru',
                'is_published' => true,
                'is_featured' => false,
                'tags' => ['marketing', 'digital', 'trends'],
                'published_at' => now()->subDays(7),
            ],
            [
                'title' => 'Exploring the Hidden Gems of Eastern Europe',
                'excerpt' => 'Discover breathtaking destinations in Eastern Europe that are off the beaten path.',
                'content' => '<h2>European Adventures</h2><p>Eastern Europe offers incredible experiences for adventurous travelers...</p>',
                'category_id' => $travel->id,
                'subcategory_id' => $europe->id,
                'author' => 'Travel Enthusiast',
                'is_published' => true,
                'is_featured' => false,
                'tags' => ['travel', 'europe', 'adventure'],
                'published_at' => now()->subDays(8),
            ],
            [
                'title' => 'A Cultural Journey Through Southeast Asia',
                'excerpt' => 'Immerse yourself in the rich cultures and traditions of Southeast Asian countries.',
                'content' => '<h2>Cultural Exploration</h2><p>Southeast Asia is a treasure trove of diverse cultures...</p>',
                'category_id' => $travel->id,
                'subcategory_id' => $asia->id,
                'author' => 'Culture Explorer',
                'is_published' => true,
                'is_featured' => true,
                'tags' => ['travel', 'asia', 'culture'],
                'published_at' => now()->subDays(9),
            ],
            [
                'title' => 'Laravel vs Other PHP Frameworks: A Comprehensive Comparison',
                'excerpt' => 'An in-depth analysis of Laravel compared to other popular PHP frameworks.',
                'content' => '<h2>Framework Comparison</h2><p>Choosing the right PHP framework is crucial for project success...</p>',
                'category_id' => $technology->id,
                'subcategory_id' => $webDev->id,
                'author' => 'PHP Expert',
                'is_published' => true,
                'is_featured' => false,
                'tags' => ['laravel', 'php', 'framework'],
                'published_at' => now()->subDays(10),
            ],
        ];

        foreach ($blogs as $blogData) {
            $blog = Blog::create([
                'title' => $blogData['title'],
                'slug' => Str::slug($blogData['title']),
                'excerpt' => $blogData['excerpt'],
                'content' => $blogData['content'],
                'category_id' => $blogData['category_id'],
                'subcategory_id' => $blogData['subcategory_id'],
                'author' => $blogData['author'],
                'is_published' => $blogData['is_published'],
                'is_featured' => $blogData['is_featured'],
                'views' => rand(50, 1000),
                'tags' => $blogData['tags'],
                'published_at' => $blogData['published_at'],
            ]);
        }

        $this->command->info('Blog data seeded successfully!');
    }
}