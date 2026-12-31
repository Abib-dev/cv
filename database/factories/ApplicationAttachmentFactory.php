<?php

namespace Database\Factories;

use App\Models\Application;
use App\Models\ApplicationAttachment;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ApplicationAttachment> */
class ApplicationAttachmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'application_id' => Application::factory(),
            'type' => 'cover_letter',
            'path' => 'applications/demo.pdf',
            'original_name' => 'cv.pdf',
            'mime_type' => 'application/pdf',
            'size' => 1024,
        ];
    }
}
