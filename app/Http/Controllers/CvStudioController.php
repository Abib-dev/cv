<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use stdClass;

class CvStudioController extends Controller
{
    public function create(): View
    {
        return $this->editor(new Cv, route('cv-studio.store', absolute: false));
    }

    public function edit(Cv $cv): View
    {
        abort_unless(Gate::allows('update', $cv), 404);

        return $this->editor($cv, route('cv-studio.update', $cv, absolute: false));
    }

    public function store(Request $request): JsonResponse
    {
        $attributes = $this->validateData($request);
        $user = $request->user();
        if (! $user instanceof User) {
            abort(401);
        }

        $cv = DB::transaction(function () use ($attributes, $user): Cv {
            $cv = $user->cvs()->create([
                'name' => $this->nameFrom($attributes),
            ]);
            $cv->saveFormData($attributes);

            return $cv;
        });

        return response()->json([
            'saveUrl' => route('cv-studio.update', $cv, absolute: false),
            'exportUrl' => route('cv-studio.export', $cv, absolute: false),
        ], 201);
    }

    public function update(Request $request, Cv $cv): Response
    {
        abort_unless(Gate::allows('update', $cv), 404);

        DB::transaction(function () use ($request, $cv): void {
            $attributes = $this->validateData($request);
            $cv->name = $this->nameFrom($attributes);
            $cv->saveFormData($attributes);
        });

        return response()->noContent();
    }

    public function exportCv(Request $request, Cv $cv): JsonResponse
    {
        abort_unless(Gate::allows('update', $cv), 404);

        $request->validate([
            'data' => ['required', 'string'],
            'pdf' => ['required', 'file', 'mimes:pdf', 'max:20480'],
            'preview' => ['required', 'file', 'mimes:png', 'max:10240'],
        ]);

        $attributes = $this->validateData($request->merge([
            'data' => $request->string('data')->toString(),
        ]));
        DB::transaction(function () use ($request, $cv, $attributes): void {
            $cv->saveFormData($attributes);
            $cv->update(['name' => $this->nameFrom($attributes)]);

            $basePath = 'cvs/'.$cv->getKey().'/'.Str::uuid();
            Storage::disk('s3')->putFileAs($basePath, $request->file('pdf'), 'cv.pdf', ['visibility' => 'private']);
            Storage::disk('s3')->putFileAs($basePath, $request->file('preview'), 'preview.png', ['visibility' => 'private']);

            $oldPdf = $cv->getRawOriginal('pdf_path');
            $oldPreview = $cv->getRawOriginal('preview_path');
            $disk = Storage::disk('s3');
            if (is_string($oldPdf) && $oldPdf !== $basePath.'/cv.pdf') {
                $disk->delete($oldPdf);
            }
            if (is_string($oldPreview) && $oldPreview !== $basePath.'/preview.png') {
                $disk->delete($oldPreview);
            }

            $cv->update([
                'pdf_path' => $basePath.'/cv.pdf',
                'preview_path' => $basePath.'/preview.png',
            ]);
        });

        $pdfPath = $cv->pdf_path;
        $previewPath = $cv->preview_path;

        return response()->json([
            'id' => $cv->getKey(),
            'pdfPath' => $pdfPath,
            'previewPath' => $previewPath,
            'pdfUrl' => route('cvs.pdf', $cv, absolute: false),
            'previewUrl' => route('cvs.preview', $cv, absolute: false),
        ], 201);
    }

    public function libraryItem(Cv $cv): JsonResponse
    {
        abort_unless(Gate::allows('view', $cv), 404);

        return response()->json([
            'id' => $cv->getKey(),
            'name' => $cv->name,
            'data' => $cv->formData(),
        ]);
    }

    private function editor(Cv $cv, string $saveUrl): View
    {
        $requiredContact = [];
        $candidateProfile = $cv->candidateProfile;
        if ($candidateProfile) {
            foreach ([
                'location' => $candidateProfile->location,
                'phone' => $candidateProfile->phone,
                'email' => $candidateProfile->email,
            ] as $key => $value) {
                if (is_string($value) && trim($value) !== '') {
                    $requiredContact[$key] = trim($value);
                }
            }
        }

        $cvCategories = $this->ownedCvs()
            ->where('is_favorite', true)
            ->with('category')
            ->get()
            ->sortBy('name')
            ->groupBy(fn (Cv $item): int => (int) $item->category?->getKey())
            ->map(fn ($cvs, int $categoryId): array => [
                'id' => $categoryId,
                'name' => $cvs->first()->category?->name ?? 'Senza categoria',
                'cvs' => $cvs->map(fn (Cv $item): array => [
                    'id' => (int) $item->getKey(),
                    'name' => $item->name,
                    'dataUrl' => route('cv-studio.library-item', $item->getKey(), absolute: false),
                ])->values()->all(),
            ])
            ->sortBy('name')
            ->values()
            ->all();

        $initialCv = $cv->exists
            ? $cv
            : $this->ownedCvs()->with([
                'candidateProfile',
                'category',
                'highlights',
                'workExperiences',
                'educationEntries',
                'projects.skills',
                'skills',
                'spokenLanguages',
                'certifications',
                'interests',
                'profileLinks',
            ])->orderByDesc('is_favorite')->orderBy('id')->first();

        $initialData = $initialCv ? $initialCv->formData() : [
            'theme' => 'pdf',
            'category' => 'general',
            'lang' => 'fr',
            'onePage' => true,
        ];

        return view('cv-studio.editor', [
            'studioCv' => $cv,
            'data' => json_encode($initialData, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'cvCategories' => $cvCategories,
            'currentCvId' => $initialCv?->getKey(),
            'currentCvName' => $initialCv?->name,
            'saveUrl' => $saveUrl,
            'exportUrl' => $cv->exists ? route('cv-studio.export', $cv, absolute: false) : null,
            'requiredContact' => $requiredContact,
            'fullName' => $initialCv?->candidateProfile?->full_name ?: 'Alex Martin',
            'skillOptions' => Skill::query()
                ->where('category', 'technical')
                ->orderBy('name')
                ->pluck('name')
                ->values()
                ->all(),
            'databaseSuggestions' => $this->databaseSuggestions(),
            'documentStyles' => [
                file_get_contents(resource_path('css/cv-studio/templates/cv.css')),
                file_get_contents(resource_path('css/cv-studio/templates/cover-letter.css')),
            ],
        ]);
    }

    private function databaseSuggestions(): array
    {
        $sections = [
            'identity', 'contact', 'profile', 'stats', 'experience', 'projects', 'skills',
            'formation', 'softSkills', 'languages', 'certifications', 'interests', 'links',
        ];
        $suggestions = array_fill_keys($sections, []);

        $cvs = $this->ownedCvs()->with([
            'candidateProfile',
            'category',
            'highlights',
            'workExperiences',
            'educationEntries',
            'projects.skills',
            'skills',
            'spokenLanguages',
            'certifications',
            'interests',
            'profileLinks',
        ])->get();

        foreach (Cv::formDataFor($cvs) as $data) {
            foreach ($sections as $section) {
                $items = $data[$section] ?? null;
                if ($section === 'identity') {
                    $identity = array_intersect_key($data, array_flip(['position', 'company', 'role', 'availability']));
                    $identity = array_filter($identity, fn (mixed $value): bool => is_string($value) && trim($value) !== '');
                    if ($identity !== []) {
                        $this->addSuggestion($suggestions['identity'], implode(' · ', array_values($identity)), $identity);
                    }

                    continue;
                }
                if ($section === 'contact' && is_array($items) && $items !== []) {
                    $this->addSuggestion($suggestions['contact'], implode(' · ', array_filter($items, fn (mixed $value): bool => is_string($value) && trim($value) !== '')), $items);

                    continue;
                }
                if ($section === 'profile' && is_string($items) && trim($items) !== '') {
                    $this->addSuggestion($suggestions['profile'], Str::limit($items, 70), $items);

                    continue;
                }
                if (! is_array($items)) {
                    continue;
                }
                foreach ($items as $item) {
                    if (! is_array($item) && ! is_string($item)) {
                        continue;
                    }
                    if ($item === '' || $item === []) {
                        continue;
                    }
                    $this->addSuggestion(
                        $suggestions[$section],
                        $this->suggestionDescription($section, $item),
                        $item,
                    );
                }
            }
        }

        return $suggestions;
    }

    private function ownedCvs(): Builder
    {
        return Cv::query()->where('user_id', auth()->id() ?? 0);
    }

    /**
     * @param  list<array{label: string, value: mixed}>  $options
     */
    private function addSuggestion(array &$options, string $label, mixed $value): void
    {
        if (collect($options)->contains(fn (array $option): bool => $option['value'] === $value)) {
            return;
        }
        $options[] = ['label' => Str::limit(trim($label), 110), 'value' => $value];
    }

    private function suggestionDescription(string $section, array|string $item): string
    {
        if (is_string($item)) {
            return Str::limit($item, 70);
        }
        $fields = match ($section) {
            'stats' => ['value', 'label'],
            'experience' => ['title', 'date'],
            'projects' => ['name', 'date'],
            'formation' => ['title', 'year'],
            'languages' => ['name', 'level'],
            'certifications' => ['title', 'year'],
            'links' => ['label', 'url'],
            default => ['name', 'title', 'label'],
        };
        $description = collect($fields)
            ->map(fn (string $field): mixed => $item[$field] ?? null)
            ->filter(fn (mixed $value): bool => is_string($value) && trim($value) !== '')
            ->implode(' · ');

        return Str::limit($description ?: ucfirst($section), 70);
    }

    private function validateData(Request $request): array
    {
        $json = $request->validate([
            'data' => ['required', 'json', 'max:1000000'],
        ])['data'];
        $document = json_decode($json);

        if (! $document instanceof stdClass) {
            throw ValidationException::withMessages([
                'data' => __('The data field must be a JSON object.'),
            ]);
        }

        $data = json_decode($json, true, flags: JSON_THROW_ON_ERROR);

        foreach ([
            'stats', 'experience', 'projects', 'skills', 'formation',
            'softSkills', 'languages', 'certifications', 'interests', 'links',
        ] as $section) {
            if (property_exists($document, $section)
                && (! is_array($document->{$section}) || ! array_is_list($document->{$section}))) {
                throw ValidationException::withMessages([
                    'data' => __('Each repeatable CV section must be a JSON array.'),
                ]);
            }
        }

        if (property_exists($document, 'contact')
            && $document->contact !== null
            && ! $document->contact instanceof stdClass) {
            throw ValidationException::withMessages([
                'data' => __('The contact section must be a JSON object.'),
            ]);
        }

        return $data;
    }

    private function nameFrom(array $data): string
    {
        $company = trim((string) ($data['company'] ?? ''));
        $position = trim((string) ($data['position'] ?? ''));
        $base = trim(implode(' - ', array_filter([$company, $position])));

        return $base !== '' ? $base : 'CV '.now()->format('d/m/Y H:i');
    }
}
