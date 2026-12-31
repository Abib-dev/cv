<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CanonicalSchemaTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_fresh_schema_contains_canonical_tables_and_not_old_tables(): void
    {
        foreach ([
            'candidate_profiles', 'cv_categories', 'cvs',
            'work_experiences', 'education_entries', 'spoken_languages',
            'certifications', 'interests', 'cv_highlights', 'projects',
            'skills', 'profile_links', 'company_contacts',
            'company_contact_channels', 'application_attachments',
            'application_questions', 'prepared_answers', 'submitted_answers',
            'cv_work_experience', 'cv_education_entry', 'cv_project',
            'cv_skill', 'cv_spoken_language', 'certification_cv',
            'cv_interest', 'cv_profile_link',
            'project_skill',
        ] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Missing table: {$table}");
        }

        foreach ([
            'studio_cvs', 'studio_cv_identities', 'studio_cv_contacts',
            'studio_cv_profiles', 'studio_cv_projects', 'studio_cv_skills',
            'studio_cv_soft_skills', 'studio_cv_formation', 'studio_cv_languages',
            'studio_cv_certifications', 'studio_cv_interests', 'studio_cv_extra',
            'studio_cv_links', 'studio_cv_contact_items', 'portfolio_projects',
            'contacts', 'contact_methods', 'attachments', 'questions',
            'answers', 'application_answers',
        ] as $table) {
            $this->assertFalse(Schema::hasTable($table), "Obsolete table still exists: {$table}");
        }
    }

    public function test_applications_use_cv_id(): void
    {
        $this->assertFalse(Schema::hasTable('cv_versions'));
        $this->assertTrue(Schema::hasColumn('applications', 'cv_id'));
        $this->assertFalse(Schema::hasColumn('applications', 'cv_version_id'));
        $this->assertFalse(Schema::hasColumn('applications', 'studio_cv_id'));
    }

    public function test_spoken_language_level_is_in_pivot_and_project_has_bullets(): void
    {
        $this->assertTrue(Schema::hasColumn('cv_spoken_language', 'level'));
        $this->assertFalse(Schema::hasColumn('spoken_languages', 'level'));
        $this->assertTrue(Schema::hasColumn('projects', 'bullets'));
        $this->assertTrue(Schema::hasColumn('projects', 'link_label'));
    }
}
