<?php

namespace Tests\Feature;

use App\Models\Cv;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CvFormDataSnapshotTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_form_data_signature_is_stable_and_returns_array_for_all_cvs(): void
    {
        $method = new \ReflectionMethod(Cv::class, 'formDataFor');

        $this->assertSame('array', (string) $method->getReturnType());
        $parameters = $method->getParameters();
        $this->assertCount(1, $parameters);
        $this->assertSame('Illuminate\Database\Eloquent\Collection', (string) $parameters[0]->getType());

        $cvs = Cv::query()->orderBy('id')->get();
        $output = Cv::formDataFor($cvs);

        $this->assertCount($cvs->count(), $output);
        foreach ($output as $data) {
            $this->assertIsArray($data);
        }
    }
}
