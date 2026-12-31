<?php

namespace Tests\Feature;

use App\Models\Cv;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CvStudioControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_new_editor_uses_the_canonical_cv_model(): void
    {
        $this->app['config']->set('app.env', 'local');
        $user = User::factory()->create();
        $this->actingAs($user)
            ->get(route('cv-studio.new'))
            ->assertOk()
            ->assertSee('cvCategoryList')
            ->assertDontSee('presetSel');
    }

    public function test_store_creates_a_canonical_cv(): void
    {
        $this->app['config']->set('app.env', 'local');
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

        $response = $this->actingAs($user)->postJson(route('cv-studio.store'), [
            'data' => json_encode($data, JSON_THROW_ON_ERROR),
        ]);

        $response->assertCreated()->assertJsonStructure(['saveUrl', 'exportUrl']);
        $cv = Cv::query()->latest('id')->firstOrFail();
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
        Storage::fake('s3');
        $cv = Cv::factory()->create(['name' => 'Export test CV']);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('cv-studio.export', $cv), [
            'data' => json_encode([
                'theme' => 'pdf',
                'category' => 'info',
                'lang' => 'fr',
                'company' => 'Example',
                'position' => 'Engineer',
                'contact' => ['location' => 'Lyon', 'phone' => '+33 6 12 34 56 78', 'email' => 'candidate@example.test'],
            ], JSON_THROW_ON_ERROR),
            'pdf' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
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
}
