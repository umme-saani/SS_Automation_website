<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use TCG\Voyager\Models\Setting;

class SiteSettingsSeeder extends Seeder
{
    /**
     * Settings read by the public templates. Existing values are never overwritten.
     */
    public function run(): void
    {
        $settings = [
            ['site.footer_address', 'Footer Address', '<p>Company address goes here</p>', 'rich_text_box'],
            ['site.footer_contact', 'Footer Contact', '+91 00000 00000', 'text'],
            ['site.footer_email', 'Footer Email', 'info@example.com', 'text'],
            ['site.social_youtube', 'YouTube URL', '#', 'text'],
            ['site.social_linkedin', 'LinkedIn URL', '#', 'text'],
            ['site.footer_logo', 'Footer Logo', '', 'image'],
            ['site.footer_copyright', 'Footer Copyright', 'Copyright &copy; SS Automation Solutions Pvt. Ltd. All rights reserved.', 'text_area'],
            ['site.get_in_touch_message', 'Get In Touch Message', 'Thank you for contacting us. We will get back to you shortly.', 'text'],
            ['site.google_analytics', 'Google Analytics Code', '', 'code_editor'],
            ['admin.bg_color', 'Admin Background Color', '', 'text'],
        ];

        foreach ($settings as $i => [$key, $name, $value, $type]) {
            Setting::firstOrCreate(['key' => $key], [
                'display_name' => $name,
                'value' => $value,
                'details' => '',
                'type' => $type,
                'order' => 20 + $i,
                'group' => str_starts_with($key, 'admin.') ? 'Admin' : 'Site',
            ]);
        }

        $replaceDefault = [
            'site.title' => ['Site Title', 'SS Automation Solutions'],
            'site.description' => ['Site Description', 'Industrial automation and robotic solutions'],
            'admin.title' => ['Voyager', 'SS Automation'],
            'admin.description' => ['Welcome to Voyager. The Missing Admin for Laravel', 'Website administration'],
        ];

        foreach ($replaceDefault as $key => [$default, $value]) {
            Setting::where('key', $key)->where('value', $default)->update(['value' => $value]);
        }
    }
}
