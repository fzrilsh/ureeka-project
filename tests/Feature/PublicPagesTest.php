<?php

namespace Tests\Feature;

use App\Enums\AchievementLevel;
use App\Enums\NewsStatus;
use App\Models\Achievement;
use App\Models\Division;
use App\Models\Member;
use App\Models\News;
use App\Models\NewsCategory;
use App\Models\Partner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_active_and_published_content_only(): void
    {
        Partner::create([
            'name' => 'Active Partner',
            'logo_path' => 'partners-logo/active.png',
            'partnership_start' => now()->subMonth(),
            'is_active' => true,
        ]);

        Partner::create([
            'name' => 'Inactive Partner',
            'logo_path' => 'partners-logo/inactive.png',
            'partnership_start' => now()->subYear(),
            'is_active' => false,
        ]);

        $division = Division::create([
            'name' => 'Software Development',
            'level' => 1,
        ]);

        $member = Member::create([
            'division_id' => $division->id,
            'name' => 'Jane Doe',
            'role' => 'Lead Developer',
            'is_leader' => true,
            'is_active' => true,
            'join_date' => now()->subMonth(),
        ]);

        Member::create([
            'division_id' => $division->id,
            'name' => 'Inactive Member',
            'role' => 'Former Member',
            'is_leader' => false,
            'is_active' => false,
            'join_date' => now()->subYear(),
        ]);

        $achievement = Achievement::create([
            'title' => 'National Coding Challenge',
            'level' => AchievementLevel::NATIONAL,
            'performance' => 'First Place',
            'date' => '2026-05-10',
            'organizer' => 'BINUS University',
        ]);
        $achievement->members()->attach($member);

        $category = NewsCategory::create([
            'title' => 'Engineering',
            'slug' => 'engineering',
        ]);

        $published = News::create([
            'category_id' => $category->id,
            'title' => 'Published Community Update',
            'slug' => 'published-community-update',
            'content' => '<p>Details about the release.</p>',
            'status' => NewsStatus::PUBLISHED,
        ]);
        $published->authors()->attach($member);

        News::create([
            'category_id' => $category->id,
            'title' => 'Hidden Draft Article',
            'slug' => 'hidden-draft-article',
            'content' => '<p>Draft body.</p>',
            'status' => NewsStatus::DRAFT,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee(route('news.index'), false)
            ->assertSee(route('members.index'), false)
            ->assertSee(route('achievements.index'), false)
            ->assertSee('Active Partner')
            ->assertDontSee('Inactive Partner')
            ->assertSee('Jane Doe')
            ->assertDontSee('Inactive Member')
            ->assertSee('National Coding Challenge')
            ->assertSee('Published Community Update')
            ->assertDontSee('Hidden Draft Article');
    }

    public function test_members_page_supports_search_and_division_filters(): void
    {
        $engineering = Division::create([
            'name' => 'Software Development',
            'level' => 1,
        ]);

        $design = Division::create([
            'name' => 'UI/UX Design',
            'level' => 2,
        ]);

        Member::create([
            'division_id' => $engineering->id,
            'name' => 'Jane Doe',
            'role' => 'Lead Developer',
            'is_leader' => true,
            'is_active' => true,
            'join_date' => now()->subMonth(),
        ]);

        Member::create([
            'division_id' => $design->id,
            'name' => 'Sam Taylor',
            'role' => 'Product Designer',
            'is_leader' => false,
            'is_active' => true,
            'join_date' => now()->subMonth(),
        ]);

        Member::create([
            'division_id' => $engineering->id,
            'name' => 'Inactive Member',
            'role' => 'Former Member',
            'is_leader' => false,
            'is_active' => false,
            'join_date' => now()->subYear(),
        ]);

        $this->get('/members')
            ->assertOk()
            ->assertSee('Jane Doe')
            ->assertSee('Sam Taylor')
            ->assertDontSee('Inactive Member');

        $this->get("/members?search=Jane&division={$engineering->id}")
            ->assertOk()
            ->assertSee('Jane Doe')
            ->assertDontSee('Sam Taylor');
    }

    public function test_achievements_page_supports_search_level_and_year_filters(): void
    {
        $member = Member::create([
            'name' => 'Alex Rivera',
            'role' => 'Backend Engineer',
            'is_active' => true,
            'join_date' => now()->subYear(),
        ]);

        $match = Achievement::create([
            'title' => 'Asia Pacific Hackathon',
            'level' => AchievementLevel::INTERNATIONAL,
            'performance' => 'Gold Medalist',
            'date' => '2026-03-15',
            'organizer' => 'Tech Association',
            'description' => 'Built a distributed queue inspector.',
        ]);
        $match->members()->attach($member);

        Achievement::create([
            'title' => 'Campus Design Jam',
            'level' => AchievementLevel::LOCAL,
            'performance' => 'Finalist',
            'date' => '2025-11-01',
            'organizer' => 'Student Club',
            'description' => 'Interface prototype.',
        ]);

        $this->get('/achievements')
            ->assertOk()
            ->assertSee('Asia Pacific Hackathon')
            ->assertSee('Campus Design Jam');

        $this->get('/achievements?search=Alex&level=international&year=2026')
            ->assertOk()
            ->assertSee('Asia Pacific Hackathon')
            ->assertDontSee('Campus Design Jam');
    }

    public function test_news_index_and_detail_routes_filter_and_restrict_to_published(): void
    {
        $engineering = NewsCategory::create([
            'title' => 'Engineering',
            'slug' => 'engineering',
        ]);

        $events = NewsCategory::create([
            'title' => 'Events',
            'slug' => 'events',
        ]);

        $published = News::create([
            'category_id' => $engineering->id,
            'title' => 'Laravel Architecture Notes',
            'slug' => 'laravel-architecture-notes',
            'content' => '<p>Structured application layers.</p>',
            'status' => NewsStatus::PUBLISHED,
        ]);

        News::create([
            'category_id' => $events->id,
            'title' => 'Annual Tech Talk',
            'slug' => 'annual-tech-talk',
            'content' => '<p>Campus session summary.</p>',
            'status' => NewsStatus::PUBLISHED,
        ]);

        $draft = News::create([
            'category_id' => $engineering->id,
            'title' => 'Unpublished Draft',
            'slug' => 'unpublished-draft',
            'content' => '<p>Work in progress.</p>',
            'status' => NewsStatus::DRAFT,
        ]);

        $this->get('/news?search=Laravel&category=engineering')
            ->assertOk()
            ->assertSee('Laravel Architecture Notes')
            ->assertDontSee('Annual Tech Talk')
            ->assertDontSee('Unpublished Draft');

        $this->get("/news/{$published->slug}")
            ->assertOk()
            ->assertSee('Laravel Architecture Notes');

        $this->get("/news/{$draft->slug}")
            ->assertNotFound();
    }
}
