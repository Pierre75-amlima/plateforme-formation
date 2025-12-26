<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Quiz;
use App\Models\Cours;
use App\Models\Module;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Spatie\Permission\Models\Role;
use PHPUnit\Framework\Attributes\Test;

class QuizAdminControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $formateur;
    protected $admin;
    protected $cours;
    protected $module;

    protected function setUp(): void
    {
        parent::setUp();

        // Créer les rôles
        Role::create(['name' => 'Formateur']);
        Role::create(['name' => 'Administrateur']);

        // Créer un formateur
        $this->formateur = User::factory()->create();
        $this->formateur->assignRole('Formateur');

        // Créer un admin
        $this->admin = User::factory()->create();
        $this->admin->assignRole('Administrateur');

        // Créer un cours pour le formateur
        $this->cours = Cours::factory()->create([
            'user_id' => $this->formateur->id,
            'is_published' => true
        ]);

        // Créer un module pour le cours
        $this->module = Module::factory()->create([
            'cour_id' => $this->cours->id
        ]);
    }

    #[Test]
    public function formateur_can_access_quiz_index()
    {
        $response = $this->actingAs($this->formateur)
            ->get(route('admin.quizzes.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.quizzes.index');
    }

    #[Test]
    public function non_formateur_cannot_access_quiz_index()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get(route('admin.quizzes.index'));

        $response->assertStatus(403);
    }

    #[Test]
    public function formateur_can_create_quiz()
    {
        $quizData = [
            'question' => 'Quelle est la capitale de la France?',
            'options' => [
                'Paris',
                'Lyon',
                'Marseille',
                'Toulouse'
            ],
            'correct_answers' => [0], // Paris
            'cour_id' => $this->cours->id,
            'time_limit' => 30,
            'passing_score' => 70,
            'max_attempts' => 3,
            'is_active' => true
        ];

        $response = $this->actingAs($this->formateur)
            ->post(route('admin.quizzes.store'), $quizData);

        $response->assertRedirect(route('admin.quizzes.index'));
        $this->assertDatabaseHas('quizzes', [
            'question' => $quizData['question'],
            'cour_id' => $this->cours->id,
            'time_limit' => 30,
            'passing_score' => 70,
            'max_attempts' => 3,
            'is_active' => true
        ]);
    }

    #[Test]
    public function formateur_cannot_create_quiz_for_other_formateur_course()
    {
        $otherFormateur = User::factory()->create();
        $otherFormateur->assignRole('Formateur');
        $otherCours = Cours::factory()->create([
            'user_id' => $otherFormateur->id,
            'is_published' => true
        ]);

        $quizData = [
            'question' => 'Test question',
            'options' => ['A', 'B', 'C'],
            'correct_answers' => [0],
            'cour_id' => $otherCours->id,
        ];

        $response = $this->actingAs($this->formateur)
            ->post(route('admin.quizzes.store'), $quizData);

        $response->assertStatus(403);
    }

    #[Test]
    public function formateur_can_update_own_quiz()
    {
        $quiz = Quiz::factory()->create([
            'cour_id' => $this->cours->id,
            'question' => 'Original question',
            'options' => json_encode(['A', 'B', 'C']),
            'correct_answers' => json_encode([0])
        ]);

        $updateData = [
            'question' => 'Updated question',
            'options' => ['X', 'Y', 'Z'],
            'correct_answers' => [1],
            'cour_id' => $this->cours->id,
            'time_limit' => 45,
            'passing_score' => 80,
            'max_attempts' => 5,
            'is_active' => false
        ];

        $response = $this->actingAs($this->formateur)
            ->put(route('admin.quizzes.update', $quiz->id), $updateData);

        $response->assertRedirect(route('admin.quizzes.index'));
        $this->assertDatabaseHas('quizzes', [
            'id' => $quiz->id,
            'question' => 'Updated question',
            'time_limit' => 45,
            'passing_score' => 80,
            'max_attempts' => 5,
            'is_active' => false
        ]);
    }

    #[Test]
    public function formateur_cannot_update_other_formateur_quiz()
    {
        $otherFormateur = User::factory()->create();
        $otherFormateur->assignRole('Formateur');
        $otherCours = Cours::factory()->create([
            'user_id' => $otherFormateur->id,
            'is_published' => true
        ]);
        $quiz = Quiz::factory()->create([
            'cour_id' => $otherCours->id
        ]);

        $response = $this->actingAs($this->formateur)
            ->put(route('admin.quizzes.update', $quiz->id), [
                'question' => 'Updated',
                'options' => ['A', 'B'],
                'correct_answers' => [0],
                'cour_id' => $this->cours->id
            ]);

        $response->assertStatus(403);
    }

    #[Test]
    public function formateur_can_delete_own_quiz()
    {
        $quiz = Quiz::factory()->create([
            'cour_id' => $this->cours->id
        ]);

        $response = $this->actingAs($this->formateur)
            ->delete(route('admin.quizzes.destroy', $quiz->id));

        $response->assertRedirect(route('admin.quizzes.index'));
        $this->assertDatabaseMissing('quizzes', ['id' => $quiz->id]);
    }

    #[Test]
    public function formateur_can_toggle_quiz_active_status()
    {
        $quiz = Quiz::factory()->create([
            'cour_id' => $this->cours->id,
            'is_active' => false
        ]);

        $response = $this->actingAs($this->formateur)
            ->patch(route('admin.quizzes.toggle', $quiz->id));

        $response->assertRedirect();
        $this->assertDatabaseHas('quizzes', [
            'id' => $quiz->id,
            'is_active' => true
        ]);
    }

    #[Test]
    public function validation_fails_with_insufficient_options()
    {
        $quizData = [
            'question' => 'Test question',
            'options' => ['Only one option'],
            'correct_answers' => [0],
            'cour_id' => $this->cours->id,
        ];

        $response = $this->actingAs($this->formateur)
            ->post(route('admin.quizzes.store'), $quizData);

        $response->assertSessionHasErrors('options');
    }

    #[Test]
    public function validation_fails_without_correct_answers()
    {
        $quizData = [
            'question' => 'Test question',
            'options' => ['A', 'B', 'C'],
            'correct_answers' => [],
            'cour_id' => $this->cours->id,
        ];

        $response = $this->actingAs($this->formateur)
            ->post(route('admin.quizzes.store'), $quizData);

        $response->assertSessionHasErrors('correct_answers');
    }

    #[Test]
    public function formateur_can_view_quiz_details()
    {
        $quiz = Quiz::factory()->create([
            'cour_id' => $this->cours->id
        ]);

        $response = $this->actingAs($this->formateur)
            ->get(route('admin.quizzes.show', $quiz->id));

        $response->assertStatus(200);
        $response->assertViewIs('admin.quizzes.show');
        $response->assertViewHas('quiz');
    }

    #[Test]
    public function formateur_can_access_edit_form()
    {
        $quiz = Quiz::factory()->create([
            'cour_id' => $this->cours->id
        ]);

        $response = $this->actingAs($this->formateur)
            ->get(route('admin.quizzes.edit', $quiz->id));

        $response->assertStatus(200);
        $response->assertViewIs('admin.quizzes.edit');
        $response->assertViewHas(['quiz', 'cours']);
    }
}
