<?php

namespace Database\Seeders;

use App\Models;
use Illuminate\Database\Seeder;
use TCG\Voyager\Models\DataRow;
use TCG\Voyager\Models\DataType;
use TCG\Voyager\Models\Menu;
use TCG\Voyager\Models\MenuItem;
use TCG\Voyager\Models\Permission;

class ContentBreadSeeder extends Seeder
{
    private const CHECKBOX = ['on' => 'Active', 'off' => 'Inactive', 'display' => ['width' => '3']];

    /**
     * Admin screens (BREAD) for every content table.
     */
    public function run(): void
    {
        $admin = Menu::where('name', 'admin')->firstOrFail();
        $content = MenuItem::firstOrCreate(
            ['menu_id' => $admin->id, 'title' => 'Content', 'url' => '#'],
            ['target' => '_self', 'icon_class' => 'voyager-edit', 'color' => '#000000', 'parent_id' => null, 'order' => 2]
        );

        $gutenberg = 'Gutenberg textarea';
        $position = 1;

        foreach ([
            ['pages', 'Page', 'Pages', 'voyager-file-text', Models\Page::class, null, [
                'author_id' => 'hidden', 'title' => 'text', 'slug' => 'slug:title', 'excerpt' => 'text_area', 'body' => $gutenberg,
                'image' => 'image', 'mobile_image' => 'image', 'meta_description' => 'text_area', 'meta_keywords' => 'text_area', 'status' => 'page_status',
            ]],
            ['posts', 'Post', 'Posts', 'voyager-news', Models\Post::class, null, [
                'author_id' => 'hidden', 'category_id' => 'number', 'title' => 'text', 'seo_title' => 'text', 'slug' => 'slug:title', 'excerpt' => 'text_area',
                'body' => 'rich_text_box', 'image' => 'image', 'meta_description' => 'text_area', 'meta_keywords' => 'text_area', 'status' => 'post_status', 'featured' => 'checkbox',
            ]],
            ['home_banners', 'Home Banner', 'Home Banners', 'voyager-images', Models\HomeBanner::class, 'order', [
                'title_part1' => 'text', 'title_part2' => 'text', 'subtitle' => 'text', 'description' => 'text_area', 'animated_icon' => 'image',
                'background_image_desktop' => 'image', 'background_image_mobile' => 'image', 'link_text' => 'text', 'link_url' => 'text',
                'featured_banner' => 'checkbox', 'order' => 'number', 'status' => 'checkbox',
            ]],
            ['industries', 'Industry', 'Industries', 'voyager-company', Models\Industry::class, 'home_order', [
                'title' => 'text', 'icon' => 'image', 'home_description' => 'rich_text_box', 'seo_title' => 'text', 'slug' => 'slug:seo_title', 'home_order' => 'number', 'status' => 'checkbox',
            ]],
            ['products', 'Product', 'Products', 'voyager-bag', Models\Product::class, 'order', [
                'title' => 'text', 'slug' => 'slug:title', 'description' => 'rich_text_box', 'features' => $gutenberg, 'image' => 'image',
                'desktop_banner' => 'image', 'mobile_banner' => 'image', 'meta_description' => 'text_area', 'order' => 'number', 'status' => 'checkbox',
            ]],
            ['turnkey_solutions', 'Turnkey Solution', 'Turnkey Solutions', 'voyager-tools', Models\TurnkeySolution::class, 'order', [
                'page_id' => 'number', 'author_id' => 'hidden', 'title' => 'text', 'description' => 'rich_text_box', 'solution' => $gutenberg,
                'image' => 'image', 'video_url' => 'text', 'order' => 'number', 'status' => 'checkbox',
            ]],
            ['domain_solutions', 'Domain Solution', 'Domain Solutions', 'voyager-puzzle', Models\DomainSolution::class, 'order', [
                'page_id' => 'number', 'author_id' => 'hidden', 'title' => 'text', 'solutions' => 'rich_text_box', 'order' => 'number', 'status' => 'checkbox',
            ]],
            ['case_studies', 'Case Study', 'Case Studies', 'voyager-book', Models\CaseStudy::class, 'order', [
                'title' => 'text', 'icon' => 'image', 'image' => 'image', 'scope_of_work' => 'rich_text_box', 'solution' => 'rich_text_box',
                'highlights' => 'rich_text_box', 'key_benefits' => 'rich_text_box', 'order' => 'number', 'status' => 'checkbox',
            ]],
            ['clients', 'Client', 'Clients', 'voyager-smile', Models\Client::class, 'order', [
                'title' => 'text', 'logo' => 'image', 'status' => 'checkbox', 'display_on_home' => 'checkbox', 'order' => 'number',
            ]],
            ['testimonials', 'Testimonial', 'Testimonials', 'voyager-chat', Models\Testimonial::class, 'order', [
                'title' => 'text', 'image' => 'image', 'description' => 'rich_text_box', 'status' => 'checkbox', 'display_on_home' => 'checkbox', 'order' => 'number',
            ]],
            ['awards', 'Award', 'Awards', 'voyager-trophy', Models\Award::class, 'order', [
                'title' => 'text', 'year' => 'text', 'description' => 'text_area', 'image' => 'image', 'order' => 'number', 'status' => 'checkbox',
            ]],
            ['teams', 'Team Member', 'Team', 'voyager-people', Models\Team::class, 'order', [
                'title' => 'text', 'designation' => 'text', 'description' => 'rich_text_box', 'image' => 'image', 'order' => 'number', 'status' => 'checkbox',
            ]],
            ['milestones', 'Milestone', 'Milestones', 'voyager-calendar', Models\Milestone::class, 'order', [
                'title' => 'text', 'year' => 'text', 'description' => 'text_area', 'order' => 'number', 'status' => 'checkbox',
            ]],
            ['leads', 'Lead', 'Leads', 'voyager-mail', Models\Lead::class, null, [
                'firstname' => 'text', 'lastname' => 'text', 'email' => 'text', 'phone' => 'text', 'address' => 'text_area', 'subject' => 'text', 'message' => 'text_area', 'page_url' => 'text',
            ]],
        ] as [$table, $singular, $plural, $icon, $model, $order, $fields]) {
            $this->bread($table, $singular, $plural, $icon, $model, $order, $fields);

            $slug = str_replace('_', '-', $table);
            MenuItem::firstOrCreate(
                ['menu_id' => $admin->id, 'route' => "voyager.{$slug}.index"],
                ['title' => $plural, 'url' => '', 'target' => '_self', 'icon_class' => $icon, 'color' => null, 'parent_id' => $content->id, 'order' => $position++]
            );
        }

        // The application ships its own user controller (password checks on edit/delete).
        DataType::where('name', 'users')->update([
            'controller' => \App\Http\Controllers\Voyager\VoyagerUserController::class,
        ]);

        // The Hooks package is no longer part of the project.
        MenuItem::where('route', 'voyager.hooks')->delete();
    }

    private function bread(string $table, string $singular, string $plural, string $icon, string $model, ?string $order, array $fields): void
    {
        if (DataType::where('name', $table)->exists()) {
            return;
        }

        $type = DataType::create([
            'name' => $table,
            'slug' => str_replace('_', '-', $table),
            'display_name_singular' => $singular,
            'display_name_plural' => $plural,
            'icon' => $icon,
            'model_name' => $model,
            'generate_permissions' => 1,
            'server_side' => $table === 'leads' ? 1 : 0,
            'details' => [
                'order_column' => $order,
                'order_display_column' => $order ? (isset($fields['title']) ? 'title' : 'subtitle') : null,
                'order_direction' => $order ? 'asc' : 'desc',
                'default_search_key' => null,
            ],
        ]);

        $i = 1;
        $this->row($type, 'id', 'text', $i++, [], [false, false, false, false, false], true);

        foreach ($fields as $field => $kind) {
            $details = [];

            if ($kind === 'checkbox') {
                $details = self::CHECKBOX;
            } elseif (str_starts_with($kind, 'slug:')) {
                $details = ['slugify' => ['origin' => substr($kind, 5), 'forceUpdate' => true]];
                $kind = 'text';
            } elseif ($kind === 'page_status') {
                $details = ['default' => 'INACTIVE', 'options' => ['INACTIVE' => 'INACTIVE', 'ACTIVE' => 'ACTIVE']];
                $kind = 'select_dropdown';
            } elseif ($kind === 'post_status') {
                $details = ['default' => 'DRAFT', 'options' => ['PUBLISHED' => 'published', 'DRAFT' => 'draft', 'PENDING' => 'pending']];
                $kind = 'select_dropdown';
            }

            $short = in_array($kind, ['text', 'checkbox', 'image', 'number', 'select_dropdown'], true);
            $visible = $kind !== 'hidden';

            $this->row($type, $field, $kind, $i++, $details, [
                $visible && $short && ! in_array($field, ['link_url', 'link_text', 'page_url', 'mobile_image', 'mobile_banner'], true),
                $visible, $visible, $visible, $visible,
            ]);
        }

        $this->row($type, 'created_at', 'timestamp', $i++, [], [$table === 'leads', true, false, false, false]);
        $this->row($type, 'updated_at', 'timestamp', $i, [], [false, false, false, false, false]);

        Permission::generateFor($table);
    }

    private function row(DataType $type, string $field, string $kind, int $order, array $details, array $flags, bool $required = false): void
    {
        DataRow::create([
            'data_type_id' => $type->id,
            'field' => $field,
            'type' => $kind,
            'display_name' => ucwords(str_replace('_', ' ', $field)),
            'required' => $required ? 1 : 0,
            'browse' => (int) $flags[0],
            'read' => (int) $flags[1],
            'edit' => (int) $flags[2],
            'add' => (int) $flags[3],
            'delete' => (int) $flags[4],
            'details' => $details ?: new \stdClass,
            'order' => $order,
        ]);
    }
}
