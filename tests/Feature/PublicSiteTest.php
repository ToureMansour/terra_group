<?php

namespace Tests\Feature;

use App\Models\Department;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_load_in_french_and_english(): void
    {
        $paths = [
            '', 'about', 'team', 'services', 'trainings', 'projects', 'contact',
        ];

        foreach (['fr', 'en'] as $locale) {
            foreach ($paths as $path) {
                $this->get("/{$locale}".($path !== '' ? "/{$path}" : ''))
                    ->assertOk()
                    ->assertSee('TERRA Group', false);
            }
        }
    }

    public function test_root_redirects_to_french_home(): void
    {
        $this->get('/')->assertRedirect('/fr');
    }

    public function test_sitemap_returns_xml(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('content-type', 'application/xml; charset=UTF-8');
        $response->assertSee('<urlset', false);
    }

    public function test_department_choices_show_localized_names(): void
    {
        Department::create([
            'slug' => 'developpement-web',
            'name_fr' => 'Développement Web',
            'name_en' => 'Web Development',
            'description_fr' => 'Description',
            'description_en' => 'Description',
            'mission_fr' => 'Mission',
            'mission_en' => 'Mission',
        ]);

        foreach (['contact', 'services', 'trainings', 'projects'] as $path) {
            $this->get("/fr/{$path}")->assertOk()->assertSee('Développement Web');
            $this->get("/en/{$path}")->assertOk()->assertSee('Web Development');
        }
    }

    public function test_contact_form_validates_required_fields(): void
    {
        $this->post('/fr/contact', [])
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message', 'privacy_consent']);
    }

    public function test_contact_form_stores_message(): void
    {
        $this->post('/fr/contact', [
            'name' => 'Test Contact',
            'email' => 'contact@example.com',
            'phone' => '+000000000',
            'subject' => 'Demande de test',
            'message' => 'Message de test',
            'privacy_consent' => '1',
        ])->assertRedirect('/fr/contact');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Test Contact',
            'email' => 'contact@example.com',
            'subject' => 'Demande de test',
            'status' => 'new',
        ]);
    }
}
