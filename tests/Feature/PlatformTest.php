<?php

namespace Tests\Feature;

use App\Models\DemandeSeance;
use App\Models\Matiere;
use App\Models\Seance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class PlatformTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['demo.admin' => Str::random(32), 'demo.student' => Str::random(32)]);
        $this->seed();
    }

    public function test_students_only_see_and_cancel_their_own_pending_requests(): void
    {
        $item = DemandeSeance::firstOrFail();
        $other = User::where('role', 'etudiant')->where('id', '!=', $item->user_id)->firstOrFail();
        $this->actingAs($other)->get('/demandes')->assertOk()->assertDontSee($item->sujet);
        $this->delete("/demandes/$item->id")->assertForbidden();
        $this->assertModelExists($item);
        $this->actingAs($item->user)->delete("/demandes/$item->id")->assertRedirect();
        $this->assertModelMissing($item);
        $accepted = DemandeSeance::where('statut_demande', 'acceptee')->firstOrFail();
        $this->actingAs($accepted->user)->delete("/demandes/$accepted->id")->assertForbidden();
    }

    public function test_admin_routes_and_session_deletion_are_protected(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/admin/dashboard')->assertForbidden();
        $this->patch('/admin/demandes/1', ['statut_demande' => 'acceptee'])->assertForbidden();
        $this->delete('/seances/'.Seance::firstOrFail()->id)->assertForbidden();
        $this->actingAs(User::where('role', 'admin')->firstOrFail())->get('/admin/dashboard')->assertOk();
    }

    public function test_video_urls_require_web_protocols(): void
    {
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
        $data = ['titre' => 'Cours', 'matiere_id' => Matiere::firstOrFail()->id];
        $this->post('/admin/liens-videos', $data + ['lien' => 'file:///demo'])->assertInvalid('lien');
        $this->post('/admin/liens-videos', $data + ['lien' => 'https://example.test/video'])->assertValid();
        $this->assertDatabaseCount('liens_videos', 1);
    }

    public function test_session_ownership_and_status_are_set_by_server(): void
    {
        $student = User::factory()->create();
        $data = [
            'titre' => 'Atelier', 'description' => 'Exercices', 'matiere_id' => Matiere::firstOrFail()->id,
            'date_seance' => today()->addDay()->toDateString(), 'duree' => 60, 'lieu' => 'Salle A',
            'user_id' => 1, 'statut' => 'annulee',
        ];
        $this->actingAs($student)->post('/seances', $data + ['heure_seance' => '25:99'])->assertInvalid('heure_seance');
        $this->post('/seances', $data + ['heure_seance' => '14:00'])->assertValid();
        $this->assertDatabaseHas('seances', ['titre' => 'Atelier', 'user_id' => $student->id, 'statut' => 'active']);
    }
}
