<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Concerns\InteractsWithFormActions;
use Filament\Pages\Page;

class ManageSiteSettings extends Page
{
    use InteractsWithFormActions;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string $view = 'filament.pages.manage-site-settings';

    protected static ?string $navigationLabel = 'Site settings';

    protected static ?string $title = 'Site settings';

    protected static ?string $navigationGroup = 'Portfolio';

    protected static ?int $navigationSort = 0;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $settings = SiteSetting::current();

        $this->form->fill(
            $settings->only($settings->getFillable())
        );
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('content')
                    ->tabs([
                        Tab::make('Hero')
                            ->icon('heroicon-o-sparkles')
                            ->schema([
                                Forms\Components\Select::make('theme')
                                    ->label('Color theme (public site)')
                                    ->options(
                                        collect(config('themes', []))
                                            ->mapWithKeys(fn (array $theme, string $key): array => [$key => $theme['label']])
                                            ->all()
                                    )
                                    ->required()
                                    ->native(false)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('page_title')
                                    ->label('Page title (browser tab)')
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('hero_badge_text')
                                    ->label('Hero badge (upper line)')
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('hero_title')
                                    ->label('Headline')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('hero_subtitle')
                                    ->rows(4)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('hero_primary_btn_label')
                                    ->label('Primary CTA (resume) label')
                                    ->maxLength(100)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('hero_secondary_btn_label')
                                    ->label('Secondary CTA label')
                                    ->maxLength(100)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('hero_image_placeholder')
                                    ->label('Placeholder when no hero photo')
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('hero_resume_disabled_title')
                                    ->label('Tooltip: resume missing')
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                                Forms\Components\FileUpload::make('hero_image_path')
                                    ->label('Hero photo')
                                    ->image()
                                    ->imageEditor()
                                    ->disk('public')
                                    ->directory('hero')
                                    ->maxSize(5120)
                                    ->columnSpanFull(),
                                Forms\Components\FileUpload::make('resume_path')
                                    ->label('Resume file (PDF)')
                                    ->disk('public')
                                    ->directory('resumes')
                                    ->acceptedFileTypes(['application/pdf'])
                                    ->maxSize(10240)
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Expertise')
                            ->icon('heroicon-o-wrench-screwdriver')
                            ->schema([
                                Forms\Components\TextInput::make('expertise_title')
                                    ->maxLength(120)
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('expertise_description')
                                    ->rows(3)
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('expertise_empty_text')
                                    ->label('Empty state (no skills)')
                                    ->rows(2)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('expertise_featured_badge')
                                    ->label('“Featured” badge on skill card')
                                    ->maxLength(60)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('expertise_proficiency_suffix')
                                    ->label('Proficiency line suffix (after number, e.g. “% proficiency”)')
                                    ->maxLength(40)
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Journey')
                            ->icon('heroicon-o-academic-cap')
                            ->schema([
                                Forms\Components\TextInput::make('journey_title')
                                    ->maxLength(120)
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('journey_description')
                                    ->rows(3)
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('journey_empty_text')
                                    ->label('Empty state (no experiences)')
                                    ->rows(2)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('journey_no_certificate_text')
                                    ->label('When an experience has no image')
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('journey_present_label')
                                    ->label('Ongoing date label (instead of end date)')
                                    ->maxLength(40)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('journey_prev_aria')
                                    ->label('Previous control (ARIA / accessibility)')
                                    ->maxLength(120)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('journey_next_aria')
                                    ->label('Next control (ARIA)')
                                    ->maxLength(120)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('journey_carousel_aria')
                                    ->label('Carousel region label (ARIA)')
                                    ->maxLength(120)
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Showcase')
                            ->icon('heroicon-o-rectangle-group')
                            ->schema([
                                Forms\Components\TextInput::make('showcase_title')
                                    ->maxLength(120)
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('showcase_description')
                                    ->rows(3)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('showcase_empty_title')
                                    ->maxLength(120)
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('showcase_empty_description')
                                    ->rows(2)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('showcase_linkedin_cta')
                                    ->label('LinkedIn CTA (below grid)')
                                    ->maxLength(120)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('project_view_code_label')
                                    ->maxLength(60)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('project_live_demo_label')
                                    ->maxLength(60)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('project_image_placeholder')
                                    ->label('When project has no image')
                                    ->maxLength(120)
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Connect & footer')
                            ->icon('heroicon-o-chat-bubble-left-right')
                            ->schema([
                                Forms\Components\TextInput::make('nav_brand_name')
                                    ->label('Nav / header brand name')
                                    ->maxLength(80)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('nav_home_label')
                                    ->maxLength(40)
                                    ->columnSpan(1),
                                Forms\Components\TextInput::make('nav_expertise_label')
                                    ->maxLength(40)
                                    ->columnSpan(1),
                                Forms\Components\TextInput::make('nav_journey_label')
                                    ->maxLength(40)
                                    ->columnSpan(1),
                                Forms\Components\TextInput::make('nav_showcase_label')
                                    ->maxLength(40)
                                    ->columnSpan(1),
                                Forms\Components\TextInput::make('nav_connect_label')
                                    ->maxLength(40)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('connect_title')
                                    ->maxLength(120)
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('connect_description')
                                    ->rows(3)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('connect_linkedin_lead')
                                    ->label('LinkedIn line (before link)')
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('connect_linkedin_cta')
                                    ->label('LinkedIn link text')
                                    ->maxLength(80)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('contact_name_label')
                                    ->maxLength(60)
                                    ->columnSpan(1),
                                Forms\Components\TextInput::make('contact_email_label')
                                    ->maxLength(60)
                                    ->columnSpan(1),
                                Forms\Components\TextInput::make('contact_subject_label')
                                    ->maxLength(60)
                                    ->columnSpan(1),
                                Forms\Components\TextInput::make('contact_subject_optional_note')
                                    ->label('Subject optional note (e.g. “(optional)”)')
                                    ->maxLength(40)
                                    ->columnSpan(1),
                                Forms\Components\TextInput::make('contact_message_label')
                                    ->maxLength(60)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('contact_submit_btn_label')
                                    ->label('Submit button')
                                    ->maxLength(40)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('contact_sending_label')
                                    ->maxLength(40)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('contact_success_title')
                                    ->maxLength(120)
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('contact_success_text')
                                    ->rows(2)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('contact_honeypot_label')
                                    ->label('Honeypot field (hidden, anti-spam)')
                                    ->maxLength(120)
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('footer_text')
                                    ->label('Footer: left column (e.g. copyright line)')
                                    ->rows(2)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('footer_github_label')
                                    ->maxLength(40)
                                    ->columnSpan(1),
                                Forms\Components\TextInput::make('footer_linkedin_label')
                                    ->maxLength(40)
                                    ->columnSpan(1),
                                Forms\Components\TextInput::make('footer_status_text')
                                    ->label('“Available for work” line')
                                    ->maxLength(120)
                                    ->columnSpanFull(),
                            ]),
                    ])
                    ->columnSpanFull()
                    ->persistTabInQueryString('tab'),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        SiteSetting::current()->update($data);

        Notification::make()
            ->title('Settings saved')
            ->success()
            ->send();
    }

    /**
     * @return array<Action>
     */
    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save changes')
                ->submit('save'),
        ];
    }
}
