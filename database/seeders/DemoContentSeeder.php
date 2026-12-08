<?php

namespace Database\Seeders;

use App\Models\{Award, CaseStudy, Client, DomainSolution, HomeBanner, Industry, Lead, Menu, MenuItem, Milestone, Page, Post, Product, Team, Testimonial, TurnkeySolution, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use TCG\Voyager\Models\Category;
use TCG\Voyager\Models\Setting;

/**
 * Placeholder content so the whole site can be browsed without production data.
 * Page structure mirrors the live site; text, people, awards and case studies are dummy.
 */
class DemoContentSeeder extends Seeder
{
    private int $author;

    public function run(): void
    {
        if (Page::count() > 0) {
            $this->command?->error('Pages already exist - demo content skipped.');

            return;
        }

        $this->author = User::query()->orderBy('id')->firstOrFail()->id;

        activity()->withoutLogging(function () {
            $this->pages();
            $this->home();
            $this->catalogue();
            $this->company();
            $this->menu();
        });

        Setting::where('key', 'site.footer_logo')->update(['value' => $this->image('footer-logo.png')]);
    }

    private function pages(): void
    {
        // PageController attaches dynamic blocks by id: 5, 6, 7, 11, 13, 22 and 23 are fixed.
        $pages = [
            [1, 'The Company', 'the-company', 'the-companybanner.jpg', true],
            [2, 'Turnkey Solutions', 'turnkey-solutions', 'turnkey-bg.png', true],
            [3, 'Services', 'services', 'services-banner.png', true],
            [4, 'Our Technologies', 'our-technologies', 'technologies-banner.png', true],
            [5, 'Our Clientele', 'our-clientele', 'clientbanner.jpg', false],
            [6, 'Awards And Recognition', 'awards-and-recognition', 'awards-bg.png', false],
            [7, 'Our Team', 'our-team', 'uor-teambneer.jpg', false],
            [8, 'Geo Presence', 'geo-presence', 'geo-banner.png', true],
            [9, 'Fully Automated', 'fully-automated', 'fullyAutomated-bg.png', false],
            [10, 'Semi Automated', 'semi-automated', 'semiAutomated-bg.png', false],
            [11, 'Contact Us', 'contact-us', 'contactus-banner.png', false],
            [13, 'Products', 'products', 'products-banner.png', false],
            [14, 'Automotive Industry', 'automotive-industry', 'industries-banner.png', false],
            [15, 'Off Highway', 'off-highway', 'industries-banner.png', false],
            [16, 'Pharmaceuticals', 'pharmaceuticals', 'industries-banner.png', false],
            [17, 'FMCG', 'fmcg', 'industries-banner.png', false],
            [18, 'Industrial', 'industrial', 'industries-banner.png', false],
            [19, 'Life Sciences', 'life-sciences', 'industries-banner.png', false],
            [20, 'Energy', 'energy', 'industries-banner.png', false],
            [21, 'Aerospace', 'aerospace', 'industries-banner.png', false],
            [22, 'Milestones', 'milestones', 'milestonesbanner.png', false],
            [23, 'Case Studies', 'case-studies', 'detail-banner.jpg', false],
        ];

        foreach ($pages as [$id, $title, $slug, $banner, $body]) {
            Page::create([
                'id' => $id,
                'author_id' => $this->author,
                'title' => $title,
                'excerpt' => "<p>{$this->text($title)}</p>",
                'body' => $body ? $this->blocks($title, $slug) : '',
                'image' => $this->image($banner),
                'mobile_image' => $this->image($banner),
                'slug' => $slug,
                'meta_description' => "{$title} - SS Automation Solutions",
                'meta_keywords' => strtolower($title),
                'status' => Page::STATUS_ACTIVE,
            ]);
        }
    }

    private function home(): void
    {
        HomeBanner::unguarded(function () {
            HomeBanner::create(['title_part1' => 'AUTO', 'title_part2' => 'MATE', 'subtitle' => 'Your Reality', 'description' => 'Robotics &amp; Automation solutions that can transform business possibilities', 'animated_icon' => $this->image('gear.png'), 'link_text' => 'Explore Further', 'link_url' => '/turnkey-solutions', 'featured_banner' => 1, 'order' => 1, 'status' => 1]);
            HomeBanner::create(['title_part1' => 'Sample banner', 'subtitle' => 'Products', 'description' => 'Placeholder text for a secondary banner', 'background_image_desktop' => $this->image('taurusBanner.png'), 'background_image_mobile' => $this->image('taurusBanner.png'), 'link_text' => 'Know more', 'link_url' => '/products', 'featured_banner' => 0, 'order' => 2, 'status' => 1]);
            HomeBanner::create(['title_part1' => 'Sample banner', 'subtitle' => 'Services', 'description' => 'Placeholder text for a secondary banner', 'background_image_desktop' => $this->image('assemblyBanner.png'), 'background_image_mobile' => $this->image('assemblyBanner.png'), 'link_text' => 'Know more', 'link_url' => '/services', 'featured_banner' => 0, 'order' => 3, 'status' => 1]);
        });

        foreach ([
            ['Automotive', 'automotive-industry', 'car.png', 'Drive Head<br>Rear Hub<br>Front Axle Assembly<br>Rear Axle Assembly'],
            ['Off Highway', 'off-highway', 'motorway.png', 'Zone conveyors<br>Lift and transfer<br>Gantries of high speed<br>Gantries of high precision'],
            ['Pharmaceuticals', 'pharmaceuticals', 'pharmaceutical.png', 'Autonomous Vehicle<br>Cell culture and process<br>EOL for CKU to SKU'],
            ['FMCG', 'fmcg', 'salad.png', 'Process automation for production<br>Fully automated case erectors<br>Fully automated case sealers'],
            ['Industrial', 'industrial', 'factory.png', 'Quenching Solutions<br>Hydraulic presses<br>Washing solutions<br>Servo presses'],
            ['Life Sciences', 'life-sciences', 'kid.png', 'Bottle wash<br>Bottle Handling<br>Bottle pack<br>Bottle inspection'],
            ['Energy', 'energy', 'thunderbolt.png', 'Coating robot<br>Cleaning robot<br>Part identification<br>Orientation identification'],
            ['Aerospace', 'aerospace', 'areoplan.jpg', 'Robotic polishing machines<br>Robotic deburring machine<br>Contour measurement system'],
        ] as $i => [$title, $slug, $icon, $text]) {
            Industry::unguarded(fn () => Industry::create(['title' => $title, 'seo_title' => $title, 'slug' => $slug, 'icon' => $this->image($icon), 'home_description' => $text, 'home_order' => $i + 1, 'status' => 1]));
        }

        foreach (['Tata' => 'tata.png', 'Honda' => 'honda.png', 'Mercedes-Benz' => 'mercedes.png', 'Asian Paints' => 'asian-paints.png', 'Gleason' => 'gleason.png', 'Bosch' => 'Bosch.png', 'Bajaj' => 'bajaj.png', 'Mahindra' => 'mahindra.png', 'Nissan' => 'Nissan.png', 'Toyota' => 'toyota.png'] as $title => $logo) {
            static $order = 0;
            $order++;
            Client::unguarded(fn () => Client::create(['title' => $title, 'logo' => $this->image($logo), 'display_on_home' => 1, 'order' => $order, 'status' => 1]));
        }

        foreach ([1, 2, 3] as $i) {
            Testimonial::unguarded(fn () => Testimonial::create(['title' => "Sample Client {$i}", 'image' => $this->image('img1bg.png'), 'description' => '<p>Placeholder testimonial. Replace this text in the admin panel.</p>', 'display_on_home' => 1, 'order' => $i, 'status' => 1]));
        }
    }

    private function catalogue(): void
    {
        foreach ([
            ['Vision System', 'vision-system', 'product1.png'],
            ['Telescopic Belt Conveyor', 'telescopic-belt-conveyor', 'product2.png'],
            ['Press', 'press', 'product3.png'],
            ['Robotic Deburring', 'robotic-deburring', 'product1.png'],
            ['Quench Press Assembly', 'quench-press-assembly', 'product2.png'],
            ['Taurus', 'taurus', 'taurus.png'],
            ['Multi Axes Gantry', 'multi-axes-gantry', 'product3.png'],
        ] as $i => [$title, $slug, $image]) {
            Product::create([
                'title' => $title, 'slug' => $slug, 'description' => "<p>{$this->text($title)}</p>", 'features' => $this->blocks($title, $slug),
                'image' => $this->image($image), 'desktop_banner' => $this->image('taurusBanner.png'), 'mobile_banner' => $this->image('taurusBanner.png'),
                'meta_description' => "{$title} - SS Automation Solutions", 'order' => $i + 1, 'status' => 1,
            ]);
        }

        foreach ([9 => 'fuly-automated-0', 10 => 'semi-automated-0'] as $page => $prefix) {
            foreach ([1, 2, 3] as $i) {
                TurnkeySolution::unguarded(fn () => TurnkeySolution::create([
                    'page_id' => $page, 'author_id' => $this->author, 'title' => "Sample Solution {$i}", 'description' => $this->text('This solution'),
                    'solution' => "<!-- wp:paragraph --><p>{$this->text('This solution')}</p><!-- /wp:paragraph -->", 'image' => $this->image("{$prefix}{$i}.png"), 'order' => $i, 'status' => 1,
                ]));
            }
        }

        foreach (range(14, 21) as $page) {
            foreach (['Assembly', 'Material Handling', 'Inspection', 'Testing'] as $i => $title) {
                DomainSolution::unguarded(fn () => DomainSolution::create(['page_id' => $page, 'author_id' => $this->author, 'title' => $title, 'solutions' => "<ul><li>Sample {$title} item one</li><li>Sample {$title} item two</li></ul>", 'order' => $i + 1, 'status' => 1]));
            }
        }

        foreach ([1, 2, 3, 4] as $i) {
            CaseStudy::unguarded(fn () => CaseStudy::create(['title' => "Sample Case Study {$i}", 'icon' => $this->image('automation-icon.png'), 'image' => $this->image('detailimg.jpg'), 'scope_of_work' => '<p>Placeholder scope of work.</p>', 'solution' => '<p>Placeholder solution.</p>', 'highlights' => '<ul><li>Placeholder highlight</li></ul>', 'key_benefits' => '<ul><li>Placeholder benefit</li></ul>', 'order' => $i, 'status' => 1]));
        }
    }

    private function company(): void
    {
        foreach ([1, 2, 3, 4, 5, 6] as $i) {
            Team::unguarded(fn () => Team::create(['title' => "Team Member {$i}", 'designation' => 'Designation', 'description' => '<p>Placeholder profile.</p>', 'image' => $this->image('users/default.png', 'storage'), 'order' => $i, 'status' => 1]));
            Milestone::unguarded(fn () => Milestone::create(['title' => "Sample Milestone {$i}", 'year' => (string) (2014 + $i), 'description' => 'Placeholder milestone.', 'order' => $i, 'status' => 1]));
        }

        foreach ([1, 2, 3] as $i) {
            Award::unguarded(fn () => Award::create(['title' => "Sample Award {$i}", 'year' => (string) (2019 + $i), 'description' => 'Placeholder award.', 'image' => $this->image('award-trophy.png'), 'order' => $i, 'status' => 1]));
            Post::create(['author_id' => $this->author, 'category_id' => Category::query()->value('id'), 'title' => "Sample Post {$i}", 'slug' => "sample-post-{$i}", 'excerpt' => 'Placeholder', 'body' => '<p>Placeholder post.</p>', 'image' => $this->image('blogbanner.jpg'), 'status' => Post::PUBLISHED, 'featured' => 0]);
        }

        Lead::unguarded(fn () => Lead::create(['firstname' => 'Sample', 'lastname' => 'Lead', 'email' => 'lead@example.com', 'phone' => '0000000000', 'subject' => 'Sample', 'message' => 'Placeholder enquiry.', 'page_url' => '/contact-us']));
    }

    private function menu(): void
    {
        $menu = Menu::firstOrCreate(['name' => 'main_menu']);
        $tree = [
            ['Company', null, 'col-items', ['The Company' => 'the-company', 'Our Team' => 'our-team', 'Milestones' => 'milestones', 'Awards And Recognition' => 'awards-and-recognition', 'Geo Presence' => 'geo-presence', 'Our Clientele' => 'our-clientele', 'Case Studies' => 'case-studies']],
            ['Offerings', null, 'col-items', ['Products' => 'products', 'Turnkey Solutions' => 'turnkey-solutions', 'Fully Automated' => 'fully-automated', 'Semi Automated' => 'semi-automated', 'Services' => 'services', 'Our Technologies' => 'our-technologies']],
            ['Industries', null, 'col-items', ['Automotive' => 'automotive-industry', 'Off Highway' => 'off-highway', 'Pharmaceuticals' => 'pharmaceuticals', 'FMCG' => 'fmcg', 'Industrial' => 'industrial', 'Life Sciences' => 'life-sciences', 'Energy' => 'energy', 'Aerospace' => 'aerospace']],
            ['Contact Us', 'contact-us', null, []],
        ];

        foreach ($tree as $i => [$title, $slug, $icon, $children]) {
            $parent = $this->menuItem($menu->id, $title, $slug, $i + 1, null, $icon);
            $order = 1;
            foreach ($children as $childTitle => $childSlug) {
                $this->menuItem($menu->id, $childTitle, $childSlug, $order++, $parent->id);
            }
        }
    }

    private function menuItem(int $menu, string $title, ?string $slug, int $order, ?int $parent, ?string $icon = null): MenuItem
    {
        return MenuItem::create([
            'menu_id' => $menu, 'title' => $title, 'url' => $slug ? '' : '#', 'target' => '_self', 'icon_class' => $icon, 'color' => null,
            'parent_id' => $parent, 'order' => $order, 'route' => $slug ? 'page' : null, 'parameters' => $slug ? ['page' => $slug] : null,
        ]);
    }

    private function text(string $subject): string
    {
        return "{$subject}: placeholder text used until the real content is imported. It can be edited from the admin panel.";
    }

    private function blocks(string $title, string $slug): string
    {
        return <<<HTML
<!-- wp:group {"className":"container"} -->
<div class="wp-block-group container"><div class="wp-block-group__inner-container"><!-- wp:heading -->
<h2>{$title}</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>{$this->text($title)}</p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:group -->
HTML;
    }

    /**
     * Copies a bundled image onto the disk Voyager uses and returns its path there.
     */
    private function image(string $file, string $from = 'assets'): string
    {
        $source = $from === 'storage' ? storage_path("app/public/{$file}") : public_path("assets/images/{$file}");

        if (! is_file($source)) {
            $source = public_path('assets/images/logo.png');
        }

        $target = 'demo/'.basename($file);
        $disk = Storage::disk(config('voyager.storage.disk'));

        if (! $disk->exists($target)) {
            $disk->put($target, file_get_contents($source), 'public');
        }

        return $target;
    }
}
