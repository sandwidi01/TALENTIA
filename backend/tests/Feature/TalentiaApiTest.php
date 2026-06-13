<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TalentiaApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_visiteur_peut_s_inscrire_comme_client(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Alice',
            'email' => 'alice@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertCreated()->assertJsonPath('data.role', 'client');
        $this->assertDatabaseHas('users', ['email' => 'alice@example.com', 'role' => 'client']);
    }

    public function test_un_client_peut_se_connecter_et_lire_son_profil(): void
    {
        User::factory()->create([
            'email' => 'bob@example.com',
            'password' => 'password123',
        ]);

        $this->postJson('/api/login', [
            'email' => 'bob@example.com',
            'password' => 'password123',
        ])->assertOk()->assertJsonPath('data.email', 'bob@example.com');

        $this->getJson('/api/user')->assertOk()->assertJsonPath('data.email', 'bob@example.com');
    }

    public function test_route_protegee_refuse_les_visiteurs(): void
    {
        $this->getJson('/api/user')->assertUnauthorized();
        $this->getJson('/api/documents')->assertUnauthorized();
    }

    public function test_un_client_gere_uniquement_ses_propres_documents(): void
    {
        $client = User::factory()->create(['role' => 'client']);

        $created = $this->actingAs($client)->postJson('/api/documents', [
            'title' => 'Mon CV',
            'content' => ['nom' => 'Bob'],
        ])->assertCreated()->json('data.id');

        $this->actingAs($client)->getJson('/api/documents')
            ->assertOk()->assertJsonCount(1, 'data');

        $this->actingAs($client)->putJson("/api/documents/{$created}", [
            'title' => 'Mon CV mis à jour',
        ])->assertOk()->assertJsonPath('data.title', 'Mon CV mis à jour');

        $this->actingAs($client)->deleteJson("/api/documents/{$created}")->assertOk();
        $this->assertDatabaseMissing('documents', ['id' => $created]);
    }

    public function test_un_client_ne_peut_pas_acceder_au_document_d_un_autre(): void
    {
        $owner = User::factory()->create(['role' => 'client']);
        $intruder = User::factory()->create(['role' => 'client']);
        $doc = Document::create([
            'user_id' => $owner->id,
            'title' => 'Privé',
            'content' => [],
        ]);

        $this->actingAs($intruder)->getJson("/api/documents/{$doc->id}")->assertForbidden();
        $this->actingAs($intruder)->deleteJson("/api/documents/{$doc->id}")->assertForbidden();
    }

    public function test_les_routes_admin_sont_reservees_aux_admins(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($client)->getJson('/api/admin/users')->assertForbidden();
        $this->actingAs($admin)->getJson('/api/admin/users')->assertOk();
    }

    public function test_le_catalogue_public_ne_montre_que_les_modeles_publies(): void
    {
        Template::create(['name' => 'Publié', 'slug' => 'publie', 'type' => 'cv', 'is_published' => true]);
        Template::create(['name' => 'Brouillon', 'slug' => 'brouillon', 'type' => 'cv', 'is_published' => false]);

        $this->getJson('/api/templates')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'publie');
    }

    public function test_un_admin_peut_creer_un_modele(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->postJson('/api/admin/templates', [
            'name' => 'Nouveau modèle',
            'type' => 'cv',
            'is_published' => true,
        ])->assertCreated()->assertJsonPath('data.slug', 'nouveau-modele');
    }

    public function test_le_formulaire_de_contact_enregistre_un_message(): void
    {
        $this->postJson('/api/contact', [
            'name' => 'Visiteur',
            'email' => 'visiteur@example.com',
            'message' => 'Bonjour, super outil !',
        ])->assertCreated();

        $this->assertDatabaseHas('contact_messages', ['email' => 'visiteur@example.com']);
    }
}
