<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

class Cv extends Model
{
    use HasFactory;

    protected $fillable = [
        'candidate_profile_id', 'cv_category_id', 'name', 'target_company', 'target_position',
        'role', 'availability', 'mobility', 'work_schedule', 'qr_code', 'avatar_url',
        'summary', 'settings', 'theme', 'accent', 'language', 'one_page', 'is_favorite',
        'pdf_path', 'preview_path', 'studio_json', 'job_description',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('user_ownership', function (Builder $query): void {
            $query->where('user_id', Auth::id() ?? 0);
        });
    }

    protected function casts(): array
    {
        return [
            'settings' => 'array',
            'studio_json' => 'array',
            'one_page' => 'boolean',
            'is_favorite' => 'boolean',
        ];
    }

    public function candidateProfile(): BelongsTo
    {
        return $this->belongsTo(CandidateProfile::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(CvCategory::class, 'cv_category_id');
    }

    public function highlights(): HasMany
    {
        return $this->hasMany(CvHighlight::class)->orderBy('sort_order');
    }

    public function workExperiences(): BelongsToMany
    {
        return $this->belongsToMany(WorkExperience::class, 'cv_work_experience')->withPivot('sort_order')->orderByPivot('sort_order');
    }

    public function educationEntries(): BelongsToMany
    {
        return $this->belongsToMany(EducationEntry::class, 'cv_education_entry')->withPivot('sort_order')->orderByPivot('sort_order');
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'cv_project')->withPivot('sort_order')->orderByPivot('sort_order');
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'cv_skill')->withPivot(['detail', 'sort_order'])->orderByPivot('sort_order');
    }

    public function spokenLanguages(): BelongsToMany
    {
        return $this->belongsToMany(SpokenLanguage::class, 'cv_spoken_language')->withPivot(['level', 'sort_order'])->orderByPivot('sort_order');
    }

    public function certifications(): BelongsToMany
    {
        return $this->belongsToMany(Certification::class, 'certification_cv')->withPivot('sort_order')->orderByPivot('sort_order');
    }

    public function interests(): BelongsToMany
    {
        return $this->belongsToMany(Interest::class, 'cv_interest')->withPivot('sort_order')->orderByPivot('sort_order');
    }

    public function profileLinks(): BelongsToMany
    {
        return $this->belongsToMany(ProfileLink::class, 'cv_profile_link')->withPivot('sort_order')->orderByPivot('sort_order');
    }

    public function formData(): array
    {
        return self::formDataFor(new Collection([$this]))[$this->getKey()];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function formDataFor(Collection $cvs): array
    {
        $cvs->load([
            'candidateProfile',
            'category',
            'highlights',
            'workExperiences.company',
            'educationEntries',
            'projects.skills',
            'skills',
            'spokenLanguages',
            'certifications',
            'interests',
            'profileLinks',
        ]);

        $result = [];

        foreach ($cvs as $cv) {
            $profile = $cv->candidateProfile;
            $categoryKey = match ($cv->category?->name) {
                'Santé / Médical' => 'sante',
                'Comptabilité / Administratif' => 'compta',
                'Autre / Général' => 'general',
                default => 'info',
            };
            $studioJson = is_array($cv->studio_json) ? $cv->studio_json : [];
            $settings = is_array($cv->settings) ? $cv->settings : [];
            $contact = [
                'location' => $profile?->location,
                'email' => $profile?->email,
                'phone' => $profile?->phone,
            ];
            $contact = array_filter($contact, fn (mixed $value): bool => is_string($value) && $value !== '');

            $data = [
                ...$studioJson,
                ...$settings,
                'theme' => $cv->theme,
                'category' => $categoryKey,
                'lang' => $cv->language,
                'accent' => $cv->accent,
                'onePage' => $cv->one_page,
                'company' => $cv->target_company,
                'position' => $cv->target_position,
                'job_description' => $cv->job_description,
                'role' => $cv->role,
                'availability' => $cv->availability,
                'drivingLicense' => $profile?->driving_license,
                'mobility' => $cv->mobility,
                'qrCode' => $cv->qr_code,
                'workSchedule' => $cv->work_schedule,
                'avatarUrl' => $cv->avatar_url,
                'contact' => $contact,
                'profile' => $cv->summary,
                'stats' => $cv->highlights->map(fn (CvHighlight $item): array => [
                    'value' => $item->value,
                    'label' => $item->label,
                ])->values()->all(),
                'experience' => $cv->workExperiences->map(fn (WorkExperience $item): array => [
                    'date' => $item->date,
                    'title' => $item->title,
                    'org' => $item->organization,
                    'location' => $item->location,
                    'employmentType' => $item->employment_type,
                    'bullets' => $item->bullets ?? [],
                    'technologies' => $item->technologies ?? [],
                ])->values()->all(),
                'projects' => $cv->projects->map(fn (Project $item): array => [
                    'name' => $item->title,
                    'date' => $item->end_date?->format('Y') ?: ($item->start_date?->format('Y') ?: ''),
                    'bullets' => $item->bullets ?? [],
                    'tags' => $item->skills->pluck('name')->values()->all(),
                    'url' => $item->demo_url ?: $item->repository_url,
                    'linkLabel' => $item->link_label,
                ])->values()->all(),
                'skills' => $cv->skills->filter(fn (Skill $item): bool => $item->category->value !== 'soft_skill')
                    ->map(fn (Skill $item): array => [
                        'name' => $item->name,
                        'value' => $item->pivot->detail ?: 'Professional experience',
                    ])->values()->all(),
                'formation' => $cv->educationEntries->map(fn (EducationEntry $item): array => [
                    'year' => $item->year,
                    'title' => $item->title,
                    'school' => $item->school,
                    'startDate' => $item->start_date,
                    'endDate' => $item->end_date,
                ])->values()->all(),
                'softSkills' => $cv->skills->filter(fn (Skill $item): bool => $item->category->value === 'soft_skill')
                    ->pluck('name')->values()->all(),
                'languages' => $cv->spokenLanguages->map(fn (SpokenLanguage $item): array => [
                    'name' => $item->name,
                    'level' => $item->pivot->level,
                ])->values()->all(),
                'certifications' => $cv->certifications->map(fn (Certification $item): array => [
                    'year' => $item->year,
                    'title' => $item->title,
                    'issuer' => $item->issuer,
                ])->values()->all(),
                'interests' => $cv->interests->pluck('name')->values()->all(),
                'extra' => [],
                'links' => $cv->profileLinks->map(fn (ProfileLink $item): array => [
                    'label' => $item->name ?: $item->type,
                    'url' => $item->url,
                ])->values()->all(),
            ];

            $result[(int) $cv->getKey()] = $data;
        }

        return $result;
    }

    public function saveFormData(array $data): void
    {
        $profile = $this->candidateProfile()->firstOrCreate([]);
        $contact = is_array($data['contact'] ?? null) ? $data['contact'] : [];
        $profile->update([
            'location' => $contact['location'] ?? $profile->location,
            'email' => $contact['email'] ?? $profile->email,
            'phone' => $contact['phone'] ?? $profile->phone,
            'driving_license' => $data['drivingLicense'] ?? $profile->driving_license,
        ]);

        $categoryKey = $data['category'] ?? 'general';
        $categoryName = match ($categoryKey) {
            'info' => 'Informatique / Tech',
            'sante' => 'Santé / Médical',
            'compta' => 'Comptabilité / Administratif',
            default => 'Autre / Général',
        };
        $category = CvCategory::query()->firstOrCreate(['name' => $categoryName]);

        $settings = array_intersect_key($data, array_flip([
            'theme', 'lang', 'accent', 'onePage', 'showUrls', 'avatarShape', 'avatarSide',
            'avatarSize', 'avatarZoom', 'avatarPos', 'avatarEdge', 'avatarGap',
            'hide', 'order', 'style', 'letterDesign', 'letter', 'platform',
            'fileCv', 'fileLetter', 'fileBoth',
        ]));

        $studioJson = array_merge(
            is_array($this->studio_json) ? $this->studio_json : [],
            $data,
        );
        $studioJson['job_description'] = array_key_exists('job_description', $data)
            ? $data['job_description']
            : $this->job_description;

        $this->update([
            'candidate_profile_id' => $profile->getKey(),
            'cv_category_id' => $category->getKey(),
            'target_company' => $data['company'] ?? null,
            'target_position' => $data['position'] ?? null,
            'role' => $data['role'] ?? null,
            'availability' => $data['availability'] ?? null,
            'mobility' => $data['mobility'] ?? null,
            'work_schedule' => $data['workSchedule'] ?? null,
            'qr_code' => $data['qrCode'] ?? null,
            'avatar_url' => $data['avatarUrl'] ?? null,
            'summary' => $data['profile'] ?? null,
            'settings' => $settings,
            'studio_json' => $studioJson,
            'job_description' => $studioJson['job_description'] ?? null,
            'theme' => $data['theme'] ?? 'pdf',
            'accent' => $data['accent'] ?? null,
            'language' => $data['lang'] ?? 'fr',
            'one_page' => $data['onePage'] ?? true,
        ]);

        $this->highlights()->delete();
        foreach (array_values(is_array($data['stats'] ?? null) ? $data['stats'] : []) as $index => $item) {
            if (! is_array($item)) {
                continue;
            }
            $this->highlights()->create([
                'value' => (string) ($item['value'] ?? ''),
                'label' => $item['label'] ?? null,
                'sort_order' => $index,
            ]);
        }

        $this->syncWorkExperiences($data['experience'] ?? []);
        $this->syncEducationEntries($data['formation'] ?? []);
        $this->syncProjects($data['projects'] ?? []);
        $this->syncSkills($data['skills'] ?? [], $data['softSkills'] ?? []);
        $this->syncSpokenLanguages($data['languages'] ?? []);
        $this->syncCertifications($data['certifications'] ?? []);
        $this->syncInterests($data['interests'] ?? []);
        $this->syncProfileLinks($data['links'] ?? []);
    }

    private function syncWorkExperiences(array $items): void
    {
        $ids = [];
        foreach (array_values($items) as $index => $item) {
            if (! is_array($item)) {
                continue;
            }
            $experience = WorkExperience::query()->firstOrCreate(
                [
                    'title' => $item['title'] ?? '',
                    'organization' => $item['org'] ?? null,
                ],
                [
                    'date' => $item['date'] ?? null,
                    'location' => $item['location'] ?? null,
                    'employment_type' => $item['employmentType'] ?? null,
                    'bullets' => $item['bullets'] ?? [],
                    'technologies' => $item['technologies'] ?? ($item['tags'] ?? []),
                ],
            );
            $ids[$experience->id] = ['sort_order' => $index];
        }
        $this->workExperiences()->sync($ids);
    }

    private function syncEducationEntries(array $items): void
    {
        $ids = [];
        foreach (array_values($items) as $index => $item) {
            if (! is_array($item)) {
                continue;
            }
            $entry = EducationEntry::query()->firstOrCreate(
                ['title' => $item['title'] ?? '', 'school' => $item['school'] ?? null],
                [
                    'year' => $item['year'] ?? null,
                    'start_date' => $item['startDate'] ?? null,
                    'end_date' => $item['endDate'] ?? null,
                ],
            );
            $ids[$entry->id] = ['sort_order' => $index];
        }
        $this->educationEntries()->sync($ids);
    }

    private function syncProjects(array $items): void
    {
        $ids = [];
        foreach (array_values($items) as $index => $item) {
            if (! is_array($item)) {
                continue;
            }
            $project = Project::query()->firstOrCreate(
                ['title' => $item['name'] ?? 'Projet'],
                [
                    'description' => null,
                    'bullets' => $item['bullets'] ?? [],
                    'repository_url' => null,
                    'demo_url' => $item['url'] ?? null,
                    'link_label' => $item['linkLabel'] ?? null,
                ],
            );
            $project->technologies = implode(', ', $item['tags'] ?? []);
            $project->save();
            foreach (array_values($item['tags'] ?? []) as $skillIndex => $skillName) {
                $skill = Skill::query()->firstOrCreate(
                    ['name' => $skillName],
                    ['category' => 'technical'],
                );
                $project->skills()->syncWithoutDetaching([
                    $skill->id => ['sort_order' => $skillIndex],
                ]);
            }
            $ids[$project->id] = ['sort_order' => $index];
        }
        $this->projects()->sync($ids);
    }

    private function syncSkills(array $technical, array $soft): void
    {
        $ids = [];
        foreach (array_values($technical) as $index => $item) {
            if (! is_array($item)) {
                continue;
            }
            $skill = Skill::query()->firstOrCreate(
                ['name' => $item['name'] ?? 'Skill'],
                ['category' => 'technical'],
            );
            $ids[$skill->id] = ['detail' => $item['value'] ?? null, 'sort_order' => $index];
        }
        foreach (array_values($soft) as $index => $name) {
            if (! is_string($name) || trim($name) === '') {
                continue;
            }
            $skill = Skill::query()->firstOrCreate(
                ['name' => trim($name)],
                ['category' => 'soft_skill'],
            );
            $ids[$skill->id] = ['detail' => null, 'sort_order' => 100 + $index];
        }
        $this->skills()->sync($ids);
    }

    private function syncSpokenLanguages(array $items): void
    {
        $ids = [];
        foreach (array_values($items) as $index => $item) {
            if (! is_array($item) || trim((string) ($item['name'] ?? '')) === '') {
                continue;
            }
            $language = SpokenLanguage::query()->firstOrCreate(['name' => trim((string) $item['name'])]);
            $ids[$language->id] = ['level' => $item['level'] ?? null, 'sort_order' => $index];
        }
        $this->spokenLanguages()->sync($ids);
    }

    private function syncCertifications(array $items): void
    {
        $ids = [];
        foreach (array_values($items) as $index => $item) {
            if (! is_array($item)) {
                continue;
            }
            $certification = Certification::query()->firstOrCreate(
                ['title' => $item['title'] ?? '', 'issuer' => $item['issuer'] ?? null],
                ['year' => $item['year'] ?? null],
            );
            $ids[$certification->id] = ['sort_order' => $index];
        }
        $this->certifications()->sync($ids);
    }

    private function syncInterests(array $items): void
    {
        $ids = [];
        foreach (array_values($items) as $index => $name) {
            if (! is_string($name) || trim($name) === '') {
                continue;
            }
            $interest = Interest::query()->firstOrCreate(['name' => trim($name)]);
            $ids[$interest->id] = ['sort_order' => $index];
        }
        $this->interests()->sync($ids);
    }

    private function syncProfileLinks(array $items): void
    {
        $ids = [];
        foreach (array_values($items) as $index => $item) {
            if (! is_array($item) || trim((string) ($item['url'] ?? '')) === '') {
                continue;
            }
            $link = ProfileLink::query()->firstOrCreate(
                ['url' => trim((string) $item['url'])],
                [
                    'type' => 'other',
                    'name' => $item['label'] ?? null,
                ],
            );
            $ids[$link->id] = ['sort_order' => $index];
        }
        $this->profileLinks()->sync($ids);
    }
}
