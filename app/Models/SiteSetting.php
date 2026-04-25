<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    /**
     * @return array<string, mixed>
     */
    public static function defaultAttributes(): array
    {
        return [
            'theme' => config('portfolio.theme_default', 'dark-indigo'),
            'hero_title' => 'Clarity, craft, and calm execution.',
            'hero_subtitle' => 'A minimalist space to explore expertise, career journey, and selected work — without clutter or noise.',
            'page_title' => "Elijah's Portfolio",
            'nav_brand_name' => 'Elijah',
            'nav_home_label' => 'Home',
            'nav_expertise_label' => 'Expertise',
            'nav_journey_label' => 'Journey',
            'nav_showcase_label' => 'Showcase',
            'nav_connect_label' => 'Connect',
            'hero_badge_text' => 'ELIJAH | FULL-STACK DEVELOPER & IoT SPECIALIST',
            'hero_primary_btn_label' => 'VIEW RESUME',
            'hero_secondary_btn_label' => 'EXPLORE JOURNEY',
            'hero_image_placeholder' => 'Add your photo in Site settings',
            'hero_resume_disabled_title' => 'Upload a resume in Site settings',
            'expertise_title' => 'Expertise',
            'expertise_description' => 'Skills grouped by focus area. Depth is shown as a simple proficiency scale.',
            'expertise_empty_text' => 'Skills will appear here once added in the admin panel.',
            'expertise_featured_badge' => 'Featured',
            'expertise_proficiency_suffix' => '% proficiency',
            'journey_title' => 'Journey',
            'journey_description' => 'Swipe or use the arrows to explore each role — credentials and academic context side by side.',
            'journey_empty_text' => 'Experiences will appear here once published from the admin panel.',
            'journey_no_certificate_text' => 'No certificate image for this entry',
            'journey_present_label' => 'Present',
            'journey_prev_aria' => 'Previous experience',
            'journey_next_aria' => 'Next experience',
            'journey_carousel_aria' => 'Experience carousel',
            'showcase_title' => 'Showcase',
            'showcase_description' => 'Selected technical work — architecture, stack, and links to code or live demos. No direct downloads.',
            'showcase_empty_title' => 'Coming soon',
            'showcase_empty_description' => 'Projects will appear here once they are published from the admin panel.',
            'showcase_linkedin_cta' => 'Connect on LinkedIn',
            'project_view_code_label' => 'View Code',
            'project_live_demo_label' => 'Live Demo',
            'project_image_placeholder' => 'Project image',
            'connect_title' => 'Connect',
            'connect_description' => 'Send a short note — your message is stored securely and never displays your address publicly on this page.',
            'connect_linkedin_lead' => 'Prefer a network connection?',
            'connect_linkedin_cta' => 'Open LinkedIn',
            'contact_name_label' => 'Name',
            'contact_email_label' => 'Email',
            'contact_subject_label' => 'Subject',
            'contact_subject_optional_note' => '(optional)',
            'contact_message_label' => 'Message',
            'contact_submit_btn_label' => 'SUBMIT',
            'contact_sending_label' => 'Sending…',
            'contact_success_title' => 'Message sent',
            'contact_success_text' => 'Thank you — I will get back to you as soon as I can.',
            'contact_honeypot_label' => 'Company website',
            'footer_text' => '© 2026 Elijah. All rights reserved.',
            'footer_github_label' => 'GitHub',
            'footer_linkedin_label' => 'LinkedIn',
            'footer_status_text' => 'Available for work',
        ];
    }

    /**
     * @var list<string>
     */
    protected $fillable = [
        'theme',
        'hero_title',
        'hero_subtitle',
        'hero_image_path',
        'resume_path',
        'page_title',
        'nav_brand_name',
        'nav_home_label',
        'nav_expertise_label',
        'nav_journey_label',
        'nav_showcase_label',
        'nav_connect_label',
        'hero_badge_text',
        'hero_primary_btn_label',
        'hero_secondary_btn_label',
        'hero_image_placeholder',
        'hero_resume_disabled_title',
        'expertise_title',
        'expertise_description',
        'expertise_empty_text',
        'expertise_featured_badge',
        'expertise_proficiency_suffix',
        'journey_title',
        'journey_description',
        'journey_empty_text',
        'journey_no_certificate_text',
        'journey_present_label',
        'journey_prev_aria',
        'journey_next_aria',
        'journey_carousel_aria',
        'showcase_title',
        'showcase_description',
        'showcase_empty_title',
        'showcase_empty_description',
        'showcase_linkedin_cta',
        'project_view_code_label',
        'project_live_demo_label',
        'project_image_placeholder',
        'connect_title',
        'connect_description',
        'connect_linkedin_lead',
        'connect_linkedin_cta',
        'contact_name_label',
        'contact_email_label',
        'contact_subject_label',
        'contact_subject_optional_note',
        'contact_message_label',
        'contact_submit_btn_label',
        'contact_sending_label',
        'contact_success_title',
        'contact_success_text',
        'contact_honeypot_label',
        'footer_text',
        'footer_github_label',
        'footer_linkedin_label',
        'footer_status_text',
    ];

    /**
     * Return the single site settings row, creating defaults if missing.
     */
    public static function current(): self
    {
        $existing = static::query()->first();

        if ($existing !== null) {
            return $existing;
        }

        return static::query()->create(array_merge(
            self::defaultAttributes(),
            [
                'hero_image_path' => null,
                'resume_path' => null,
            ],
        ));
    }
}
