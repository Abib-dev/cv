<?php

namespace Tests\Feature;

use App\Filament\Resources\Cvs\CvResource;
use App\Filament\Resources\Cvs\Pages\ListCvs;
use App\Models\Cv;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class CvStudioControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_new_editor_uses_the_canonical_cv_model(): void
    {
        $this->app['config']->set('app.env', 'local');
        $this->app['config']->set('app.url', 'https://app.production.test');
        $this->app['url']->forceRootUrl('https://app.production.test');
        $user = User::factory()->create();
        $favoriteCv = Cv::factory()->for($user)->create(['is_favorite' => true]);

        $response = $this->actingAs($user)->get('/admin/cv-studio/new/editor');

        $response
            ->assertOk()
            ->assertSee('cvCategoryList')
            ->assertDontSee('presetSel');
        $content = str_replace(['\\\\/', '\\/'], '/', $response->getContent());
        $this->assertStringContainsString(route('cv-studio.store', absolute: false), $content);
        $this->assertStringContainsString(route('cv-studio.library-item', $favoriteCv->getKey(), absolute: false), $content);
        $this->assertStringNotContainsString('https://app.production.test/admin/cv-studio', $content);
    }

    public function test_store_creates_a_canonical_cv(): void
    {
        $this->app['config']->set('app.env', 'local');
        $this->app['config']->set('app.url', 'https://app.production.test');
        $this->app['url']->forceRootUrl('https://app.production.test');
        $user = User::factory()->create();
        $data = [
            'theme' => 'pdf',
            'category' => 'info',
            'lang' => 'fr',
            'company' => 'Example Company',
            'position' => 'Backend Engineer',
            'job_description' => "Les missions du poste\nMaintenir les API",
            'role' => 'Backend developer',
            'availability' => 'Immediately',
            'drivingLicense' => 'B',
            'mobility' => 'Lyon',
            'workSchedule' => 'Full time',
            'qrCode' => '',
            'contact' => ['location' => 'Lyon', 'email' => 'candidate@example.test', 'phone' => '+33 6 12 34 56 78'],
            'profile' => 'Backend profile',
            'stats' => [],
            'experience' => [['date' => '2023 - 2026', 'title' => 'Backend Developer', 'org' => 'Example', 'bullets' => ['Built APIs'], 'technologies' => ['PHP']]],
            'projects' => [],
            'skills' => [['name' => 'PHP', 'value' => 'Advanced']],
            'formation' => [],
            'softSkills' => ['Autonomie'],
            'languages' => [['name' => 'Français', 'level' => 'Native']],
            'certifications' => [],
            'interests' => ['Randonnée'],
            'links' => [],
        ];

        $response = $this->actingAs($user)->postJson('/admin/cv-studio', [
            'data' => json_encode($data, JSON_THROW_ON_ERROR),
        ]);

        $cv = Cv::query()->latest('id')->firstOrFail();
        $response->assertCreated()->assertJsonStructure(['saveUrl', 'exportUrl']);
        $response->assertJsonPath('saveUrl', route('cv-studio.update', $cv, absolute: false));
        $response->assertJsonPath('exportUrl', route('cv-studio.export', $cv, absolute: false));
        $this->assertSame($user->getKey(), $cv->user_id);
        $this->assertSame('Example Company', $cv->target_company);
        $this->assertSame('Backend Engineer', $cv->target_position);
        $this->assertSame('B', $cv->candidateProfile->driving_license);
        $this->assertSame('fr', $cv->language);
        $this->assertSame("Les missions du poste\nMaintenir les API", $cv->job_description);
        $this->assertSame("Les missions du poste\nMaintenir les API", $cv->studio_json['job_description']);
    }

    public function test_pdf_export_updates_the_canonical_cv(): void
    {
        $this->app['config']->set('app.env', 'local');
        $this->app['config']->set('app.url', 'https://app.production.test');
        $this->app['url']->forceRootUrl('https://app.production.test');
        Storage::fake('s3');
        $user = User::factory()->create();
        $cv = Cv::factory()->for($user)->create(['name' => 'Export test CV']);

        $editorResponse = $this->actingAs($user)->get('/admin/cv-studio/'.$cv->getKey().'/editor');
        $editorResponse->assertOk();
        $editorContent = str_replace(['\\\\/', '\\/'], '/', $editorResponse->getContent());
        $this->assertStringContainsString(route('cv-studio.export', $cv, absolute: false), $editorContent);
        $this->assertStringNotContainsString('https://app.production.test/admin/cv-studio/'.$cv->getKey().'/export', $editorContent);

        $response = $this->actingAs($user)->postJson('/admin/cv-studio/'.$cv->getKey().'/export', [
            'data' => json_encode([
                'theme' => 'pdf',
                'category' => 'info',
                'lang' => 'fr',
                'company' => 'Example',
                'position' => 'Engineer',
                'contact' => ['location' => 'Lyon', 'phone' => '+33 6 12 34 56 78', 'email' => 'candidate@example.test'],
            ], JSON_THROW_ON_ERROR),
            'pdf' => UploadedFile::fake()->createWithContent('cv.pdf', '%PDF-1.4 test document'),
            'preview' => UploadedFile::fake()->image('preview.png', 210, 297),
        ]);

        $response->assertCreated()->assertJsonStructure(['id', 'pdfPath', 'previewPath']);
        $this->assertDatabaseHas('cvs', [
            'id' => $response->json('id'),
            'pdf_path' => $cv->fresh()->pdf_path,
        ]);
        $this->assertSame('private', Storage::disk('s3')->getVisibility($cv->fresh()->pdf_path));
        $this->assertSame('private', Storage::disk('s3')->getVisibility($cv->fresh()->preview_path));
        $response->assertJsonPath('pdfUrl', route('cvs.pdf', $cv, absolute: false));
        $response->assertJsonPath('previewUrl', route('cvs.preview', $cv, absolute: false));
        $pdfResponse = $this->get($response->json('pdfUrl'));
        $pdfResponse->assertOk();
        $this->assertSame('application/pdf', $pdfResponse->headers->get('Content-Type'));
        $this->assertStringContainsString('attachment', $pdfResponse->headers->get('Content-Disposition'));
        $this->assertStringContainsString('filename=cv.pdf', $pdfResponse->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('%PDF-', $pdfResponse->streamedContent());
        $this->get($response->json('previewUrl'))->assertOk();
    }

    public function test_anonymous_users_cannot_read_private_cv_files(): void
    {
        Storage::fake('s3');
        $cv = Cv::factory()->create([
            'pdf_path' => 'cvs/1/cv.pdf',
            'preview_path' => 'cvs/1/preview.png',
        ]);
        Storage::disk('s3')->put($cv->pdf_path, 'pdf');
        Storage::disk('s3')->put($cv->preview_path, 'preview');

        $this->get(route('cvs.pdf', $cv))->assertRedirect(route('filament.admin.auth.login'));
        $this->get(route('cvs.preview', $cv))->assertRedirect(route('filament.admin.auth.login'));
    }

    public function test_users_cannot_access_another_users_cv_or_files(): void
    {
        $this->app['config']->set('app.env', 'local');
        Storage::fake('s3');
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $cv = Cv::factory()->for($owner)->create([
            'name' => 'Private CV',
            'pdf_path' => 'cvs/private/cv.pdf',
            'preview_path' => 'cvs/private/preview.png',
        ]);
        Storage::disk('s3')->put($cv->pdf_path, 'pdf');
        Storage::disk('s3')->put($cv->preview_path, 'preview');

        $this->actingAs($otherUser)
            ->get(route('cv-studio.editor', $cv))
            ->assertNotFound();
        $this->getJson(route('cv-studio.library-item', $cv))->assertNotFound();
        $this->putJson(route('cv-studio.update', $cv), [
            'data' => json_encode(['company' => 'Hijacked'], JSON_THROW_ON_ERROR),
        ])->assertNotFound();
        $this->postJson(route('cv-studio.export', $cv), [
            'data' => json_encode(['company' => 'Hijacked'], JSON_THROW_ON_ERROR),
            'pdf' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
            'preview' => UploadedFile::fake()->image('preview.png', 210, 297),
        ])->assertNotFound();
        $this->get(route('cvs.pdf', $cv))->assertNotFound();
        $this->get(route('cvs.preview', $cv))->assertNotFound();

        $this->assertDatabaseHas('cvs', [
            'id' => $cv->getKey(),
            'name' => 'Private CV',
            'user_id' => $owner->getKey(),
        ]);
    }

    public function test_cv_library_and_filament_list_only_show_the_authenticated_users_cvs(): void
    {
        $this->app['config']->set('app.env', 'local');
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $ownedCv = Cv::factory()->for($user)->create(['name' => 'Owned CV', 'is_favorite' => true]);
        $foreignCv = Cv::factory()->for($otherUser)->create([
            'name' => 'Foreign Private CV',
            'summary' => 'FOREIGN_ONLY_PROFILE',
            'is_favorite' => true,
        ]);

        $this->actingAs($user)
            ->get(route('cv-studio.new'))
            ->assertOk()
            ->assertSee('Owned CV')
            ->assertDontSee('Foreign Private CV')
            ->assertDontSee('FOREIGN_ONLY_PROFILE');
        $this->get(CvResource::getUrl('index'))->assertOk();
        Livewire::test(ListCvs::class)
            ->assertCanSeeTableRecords([$ownedCv])
            ->assertCanNotSeeTableRecords([$foreignCv]);
    }
}
