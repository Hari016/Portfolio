<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\User;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PortfolioSeeder::class);
    }

    public function test_homepage_renders_seeded_portfolio_content_accurately(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Hari Singh Thagunna');
        $response->assertSee('Available for Opportunities');
        $response->assertSee('Software');
        $response->assertSee('Developer');
        $response->assertSee('Nepal Tourism &amp; Local Places Listing System', false);
        $response->assertSee('https://github.com/Hari016/turisms');
        $response->assertSee('E-Clothing Store');
        $response->assertSee('https://github.com/Hari016/E-clothing');
        $response->assertSee('Real Estate Property Management System');
        $response->assertSee('https://github.com/Hari016/VB.NET-Project');
        $response->assertSee('https://github.com/Hari016/Library-management-system-in-c');
        $response->assertSee('Full Scholarship – Pokhara University');
        $response->assertSee('harithagunna829@gmail.com');
        $response->assertSee('+977-9868715097');
        $response->assertDontSee('Live Demo'); // No real demo URLs provided for seeded projects
    }

    public function test_cv_download_and_sitemap_work(): void
    {
        $this->get(route('cv.download'))->assertOk();

        $sitemap = $this->get(route('sitemap'));
        $sitemap->assertOk();
        $sitemap->assertHeader('Content-Type', 'application/xml; charset=utf-8');
        $sitemap->assertSee('<urlset', false);
    }

    public function test_contact_form_validates_and_stores_message_via_ajax(): void
    {
        $invalid = $this->postJson(route('contact.store'), [
            'name' => 'A',
            'email' => 'not-an-email',
            'subject' => 'Hi',
            'message' => 'Too short',
        ]);
        $invalid->assertStatus(422);

        $spam = $this->postJson(route('contact.store'), [
            'name' => 'Bot User',
            'email' => 'bot@example.com',
            'subject' => 'Spam subject',
            'message' => 'This is spam content triggered by honeypot.',
            'contact_hp_token' => 'http://spam.example.com',
        ]);
        $spam->assertStatus(422);

        $valid = $this->postJson(route('contact.store'), [
            'name' => 'Recruiter Jane',
            'email' => 'jane@techcompany.com',
            'subject' => 'Junior Laravel Developer Interview',
            'message' => 'Hello Hari, we reviewed your portfolio and would like to schedule an interview.',
            'contact_hp_token' => '',
        ]);
        $valid->assertCreated()
            ->assertJson([
                'status' => 'success',
            ]);

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Recruiter Jane',
            'email' => 'jane@techcompany.com',
            'subject' => 'Junior Laravel Developer Interview',
            'is_read' => false,
        ]);
    }

    public function test_admin_routes_require_authenticated_admin_user(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));

        $nonAdmin = User::query()->create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => Hash::make('Password123!'),
            'is_admin' => false,
        ]);

        $this->actingAs($nonAdmin)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_login_and_perform_crud_operations(): void
    {
        $admin = User::query()->where('is_admin', true)->firstOrFail();

        $this->post(route('admin.login.attempt'), [
            'email' => $admin->email,
            'password' => config('portfolio.admin.password'),
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertOk();

        // Create Project
        $this->post(route('admin.projects.store'), [
            'title' => 'Test Portfolio API Project',
            'category' => 'Backend API',
            'short_description' => 'A test project verifying CRUD operations.',
            'technologies_text' => 'Laravel, MySQL, PHP',
            'features_text' => "REST API\nAuthentication",
            'github_url' => 'https://github.com/Hari016/test-repo',
            'live_demo_url' => 'https://demo.example.com',
            'sort_order' => 10,
            'is_featured' => 1,
        ])->assertRedirect(route('admin.projects.index'));

        $project = Project::query()->where('title', 'Test Portfolio API Project')->firstOrFail();
        $this->assertSame(['Laravel', 'MySQL', 'PHP'], $project->technologies);

        // Homepage now shows the real Live Demo button for this new project
        $this->get(route('home'))->assertSee('Live Demo')->assertSee('https://demo.example.com');

        // Delete Project
        $this->delete(route('admin.projects.destroy', $project))
            ->assertRedirect(route('admin.projects.index'));
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);

        // Add & Delete Skill
        $category = SkillCategory::query()->firstOrFail();
        $this->post(route('admin.skills.store'), [
            'skill_category_id' => $category->id,
            'name' => 'Tailwind CSS',
            'icon_key' => 'css3',
            'sort_order' => 99,
        ])->assertRedirect(route('admin.skills.index'));

        $skill = Skill::query()->where('name', 'Tailwind CSS')->firstOrFail();
        $this->delete(route('admin.skills.destroy', $skill))
            ->assertRedirect(route('admin.skills.index'));

        // Message Read Toggle & Delete
        $msg = ContactMessage::query()->create([
            'name' => 'Client Test',
            'email' => 'client@example.com',
            'subject' => 'Project Inquiry',
            'message' => 'Interested in working together on a Laravel website.',
            'is_read' => false,
        ]);

        $this->get(route('admin.messages.show', $msg))->assertOk();
        $this->assertTrue($msg->fresh()->is_read);

        $this->patch(route('admin.messages.toggle-read', $msg))->assertRedirect();
        $this->assertFalse($msg->fresh()->is_read);

        $this->delete(route('admin.messages.destroy', $msg))
            ->assertRedirect(route('admin.messages.index'));
        $this->assertDatabaseMissing('contact_messages', ['id' => $msg->id]);
    }

    public function test_admin_can_update_profile_education_achievements_and_social_links(): void
    {
        $admin = User::query()->where('is_admin', true)->firstOrFail();
        $this->actingAs($admin);

        // Update Profile
        $this->put(route('admin.profile.update'), [
            'full_name' => 'Hari Singh Thagunna',
            'brand_name' => 'Hari',
            'headline' => 'Software Developer',
            'availability_badge' => 'Available for Opportunities',
            'typing_titles_text' => "Full-Stack Web Developer\nLaravel Developer",
            'hero_intro' => 'Building modern, responsive web applications.',
            'hero_tech_badges_text' => 'PHP, Laravel, MySQL',
            'about_heading' => 'About Me',
            'about_subtitle' => 'Get to Know Me',
            'bio' => 'Updated bio paragraph.',
            'email' => 'harithagunna829@gmail.com',
            'phone' => '+977-9868715097',
            'location' => 'Bedkot, Kanchanpur, Nepal',
        ])->assertRedirect(route('admin.profile.edit'));

        $this->assertDatabaseHas('profiles', ['bio' => 'Updated bio paragraph.']);

        // Education CRUD
        $this->post(route('admin.education.store'), [
            'degree' => 'Certificate in Web Engineering',
            'institution' => 'Tech Institute',
            'board_university' => 'Pokhara University',
            'status' => 'Completed',
            'completion_year' => '2024',
            'sort_order' => 5,
        ])->assertRedirect(route('admin.education.index'));

        $this->assertDatabaseHas('education', ['degree' => 'Certificate in Web Engineering']);

        // Achievement CRUD
        $this->post(route('admin.achievements.store'), [
            'title' => 'Dean List Honor',
            'issuer' => 'NAST College',
            'year' => '2024',
            'description' => 'Academic excellence award.',
            'sort_order' => 2,
        ])->assertRedirect(route('admin.education.index'));

        $this->assertDatabaseHas('achievements', ['title' => 'Dean List Honor']);

        // Social Link CRUD
        $this->post(route('admin.social-links.store'), [
            'platform' => 'X',
            'url' => 'https://x.com/hari016',
            'icon_key' => 'globe',
            'is_active' => 1,
        ])->assertRedirect(route('admin.profile.edit'));

        $this->assertDatabaseHas('social_links', ['platform' => 'X']);
    }

    public function test_favicon_and_seo_blog_features_work(): void
    {
        $home = $this->get(route('home'));
        $home->assertOk();
        $home->assertSee('favicon.svg', false);
        $home->assertSee('apple-touch-icon.png', false);
        $home->assertSee('Latest from the Blog');

        // Blog index & search/category filtering
        $blogIndex = $this->get(route('blog.index', ['category' => 'Laravel']));
        $blogIndex->assertOk();
        $blogIndex->assertSee('Structuring Clean Laravel 12 MVC Applications with Repositories');

        // Single blog post & full SEO metadata + JSON-LD
        $post = Post::query()->published()->firstOrFail();
        $show = $this->get(route('blog.show', $post->slug));
        $show->assertOk();
        $show->assertSee('<meta property="og:type" content="article">', false);
        $show->assertSee('"@type":"BlogPosting"', false);
        $show->assertSee('"@type":"BreadcrumbList"', false);
        $show->assertSee('<link rel="canonical" href="' . route('blog.show', $post->slug) . '">', false);

        // Sitemap & RSS include published post
        $this->get(route('sitemap'))
            ->assertOk()
            ->assertSee(route('blog.show', $post->slug));

        $this->get(route('blog.feed'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/rss+xml; charset=utf-8')
            ->assertSee($post->title);

        // Admin Blog CRUD + draft protection
        $admin = User::query()->where('is_admin', true)->firstOrFail();
        $this->actingAs($admin);

        $this->post(route('admin.posts.store'), [
            'title' => 'Draft SEO Article',
            'category' => 'PHP',
            'excerpt' => 'A draft article excerpt for testing SEO controls.',
            'content' => "## Draft Heading\n\nSome markdown body text for reading time.",
            'tags_text' => 'PHP, Draft',
            'meta_title' => 'Custom SEO Title',
            'meta_description' => 'Custom SEO Description for search engines.',
            'meta_keywords' => 'PHP, Draft, Testing',
            'is_published' => 0,
        ])->assertRedirect(route('admin.posts.index'));

        $draft = Post::query()->where('title', 'Draft SEO Article')->firstOrFail();
        $this->assertFalse($draft->is_published);

        // Guest cannot view draft post
        auth()->logout();
        $this->get(route('blog.show', $draft->slug))->assertNotFound();

        // Admin can delete post
        $this->actingAs($admin);
        $this->delete(route('admin.posts.destroy', $draft))
            ->assertRedirect(route('admin.posts.index'));
        $this->assertDatabaseMissing('posts', ['id' => $draft->id]);
    }
}
