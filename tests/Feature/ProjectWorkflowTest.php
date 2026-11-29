<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Filiere;
use App\Models\Memoir;
use App\Models\MemoirNotification;
use App\Models\StudentRegistry;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProjectWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_registration_requires_a_registry_matricule_and_uses_registry_identity(): void
    {
        $this->post(route('register.store'), [
            'matricule' => 'ENEAM-2026-9000',
            'email' => 'new.student@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('matricule');

        $this->assertDatabaseMissing('users', ['email' => 'new.student@example.test']);

        StudentRegistry::create([
            'matricule' => 'ENEAM-2026-0001',
            'nom' => 'ADJOVI',
            'prenoms' => 'Aline',
            'filiere' => 'Finance',
        ]);
        $filiere = Filiere::create(['name' => 'Finance', 'slug' => 'finance']);

        $this->post(route('register.store'), [
            'matricule' => 'eneam-2026-0001',
            'email' => 'ALINE@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('catalogue'));

        $this->assertDatabaseHas('users', [
            'name' => 'Aline ADJOVI',
            'email' => 'aline@example.test',
            'matricule' => 'ENEAM-2026-0001',
            'role' => 'etudiant',
            'filiere_id' => $filiere->id,
            'is_active' => true,
        ]);
        $this->assertAuthenticated();
    }

    public function test_public_catalogue_shows_only_theme_fields_and_details_require_authentication(): void
    {
        [$student, $filiere, $year] = $this->createStudentAndReferences();
        $memoir = $this->createPublishedMemoir($student, $filiere, $year);

        $this->get(route('catalogue'))
            ->assertOk()
            ->assertSee($memoir->title)
            ->assertSee($filiere->name)
            ->assertSee($year->label)
            ->assertDontSee($student->name);

        $this->get(route('memoires.show', $memoir))->assertRedirect(route('login'));
        $this->actingAs($student)->get(route('memoires.show', $memoir))->assertOk()->assertSee($student->name);
        $this->actingAs($student)->get(route('validation.index'))->assertForbidden();
    }

    public function test_student_deposit_receipt_and_rejection_workflow_enforces_status_transitions(): void
    {
        Storage::fake('local');
        [$student, $filiere, $year] = $this->createStudentAndReferences();
        $librarian = $this->createUser('Bibliothécaire', 'bibliothecaire@example.test', 'bibliothecaire');
        $pdf = Pdf::loadHTML('<h1>Document de test</h1>')->output();

        $this->actingAs($student)->post(route('deposits.store'), [
            'title' => 'Étude des pratiques de gestion financière',
            'abstract' => str_repeat('Résumé de démonstration et méthodologie de recherche. ', 2),
            'keywords' => 'finance, gestion',
            'filiere_id' => $filiere->id,
            'academic_year_id' => $year->id,
            'supervisor_name' => 'Dr. Exemple',
            'pdf' => UploadedFile::fake()->createWithContent('memoire.pdf', $pdf),
            'certify' => '1',
        ])->assertRedirect();

        $memoir = Memoir::where('title', 'Étude des pratiques de gestion financière')->firstOrFail();
        $this->assertMatchesRegularExpression('/^MEM-\d{4}-\d{5}$/', $memoir->reference);
        $this->assertSame('soumis', $memoir->status);
        Storage::disk('local')->assertExists($memoir->pdf_path);
        $this->get(route('deposits.receipt', $memoir))->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->actingAs($librarian)->get(route('validation.file', $memoir))->assertOk()->assertHeader('content-type', 'application/pdf');

        $this->post(route('validation.start', $memoir))->assertRedirect();
        $this->assertDatabaseHas('memoirs', ['id' => $memoir->id, 'status' => 'en_verification']);
        $this->post(route('validation.decide', $memoir), ['decision' => 'rejeter'])->assertSessionHasErrors('rejection_reason');
        $this->assertDatabaseHas('memoirs', ['id' => $memoir->id, 'status' => 'en_verification']);

        $this->post(route('validation.decide', $memoir), [
            'decision' => 'rejeter',
            'rejection_reason' => 'La page de garde doit être corrigée.',
        ])->assertRedirect(route('validation.index'));
        $this->assertDatabaseHas('memoirs', [
            'id' => $memoir->id,
            'status' => 'rejete',
            'rejection_reason' => 'La page de garde doit être corrigée.',
        ]);
        $this->assertSame(3, MemoirNotification::where('user_id', $student->id)->count());
        $this->actingAs($student)->get(route('deposits.index'))->assertOk()->assertSee('La page de garde doit être corrigée.');
        $this->get(route('deposits.receipt', $memoir))->assertOk();
    }

    public function test_only_administrators_can_publish_direct_deposits_and_other_roles_are_forbidden(): void
    {
        Storage::fake('local');
        [$student, $filiere, $year] = $this->createStudentAndReferences();
        $admin = $this->createUser('Administrateur', 'admin@example.test', 'admin');
        $pdf = Pdf::loadHTML('<h1>Document administrateur</h1>')->output();

        $this->actingAs($student)->get(route('admin.index'))->assertForbidden();
        $this->actingAs($admin)->post(route('admin.memoirs.store'), [
            'author_name' => 'Auteur externe',
            'title' => 'Mémoire ancien ajouté par administration',
            'abstract' => str_repeat('Résumé d’un mémoire préexistant ajouté directement. ', 2),
            'keywords' => 'archives, économie',
            'filiere_id' => $filiere->id,
            'academic_year_id' => $year->id,
            'supervisor_name' => 'Pr. Exemple',
            'pdf' => UploadedFile::fake()->createWithContent('ancien.pdf', $pdf),
        ])->assertRedirect();

        $memoir = Memoir::where('title', 'Mémoire ancien ajouté par administration')->firstOrFail();
        $this->assertSame('valide', $memoir->status);
        $this->assertNull($memoir->depositor_id);
        $this->assertNull($memoir->author_id);
        $this->assertSame('Auteur externe', $memoir->authorDisplayName());
        $this->assertSame(0, MemoirNotification::where('memoir_id', $memoir->id)->count());
    }

    public function test_administrator_can_import_csv_with_semicolon_delimiter(): void
    {
        $admin = $this->createUser('Administrateur', 'admin@example.test', 'admin');

        $this->actingAs($admin)->post(route('admin.registry.import'), [
            'registry' => UploadedFile::fake()->createWithContent(
                'etudiants.csv',
                "matricule;nom;prenoms;filiere\nENEAM-2026-4321;HOUNKPÈ;Aïcha;Finance\n"
            ),
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertDatabaseHas('student_registry', [
            'matricule' => 'ENEAM-2026-4321',
            'nom' => 'HOUNKPÈ',
            'prenoms' => 'Aïcha',
            'filiere' => 'Finance',
        ]);
    }

    public function test_administration_separates_students_and_validators_and_never_changes_student_roles(): void
    {
        $admin = $this->createUser('Administrateur', 'admin@example.test', 'admin');
        $student = $this->createUser('Étudiante Base', 'student@example.test', 'etudiant', '10545625');
        $validator = $this->createUser('Valideuse', 'validator@example.test', 'bibliothecaire');

        $this->actingAs($admin)
            ->get(route('admin.index', ['tab' => 'utilisateurs']))
            ->assertOk()
            ->assertSee('Étudiants')
            ->assertSee('Validateurs')
            ->assertSee($student->name)
            ->assertSee($validator->name);

        $this->actingAs($admin)
            ->put(route('admin.users.role', $student), ['role' => 'bibliothecaire'])
            ->assertSessionHasErrors('role');

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'role' => 'etudiant',
        ]);
    }

    public function test_administrator_can_import_numeric_matricules(): void
    {
        $admin = $this->createUser('Administrateur', 'admin@example.test', 'admin');

        $this->actingAs($admin)->post(route('admin.registry.import'), [
            'registry' => UploadedFile::fake()->createWithContent(
                'etudiants.csv',
                "matricule;nom;prenoms;filiere\n10545625;DEGUI;Ségolène;Informatique de Gestion\n"
            ),
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertDatabaseHas('student_registry', [
            'matricule' => '10545625',
            'nom' => 'DEGUI',
            'prenoms' => 'Ségolène',
            'filiere' => 'Informatique de Gestion',
        ]);
    }

    private function createStudentAndReferences(): array
    {
        $filiere = Filiere::create(['name' => 'Finance', 'slug' => 'finance']);
        $year = AcademicYear::create(['label' => '2025–2026', 'is_current' => true]);
        $student = $this->createUser('Étudiante Test', 'etudiante@example.test', 'etudiant', 'ENEAM-2025-0001');

        return [$student, $filiere, $year];
    }

    private function createUser(string $name, string $email, string $role, ?string $matricule = null): User
    {
        return User::create([
            'name' => $name,
            'email' => $email,
            'matricule' => $matricule,
            'role' => $role,
            'password' => 'password123',
            'is_active' => true,
        ]);
    }

    private function createPublishedMemoir(User $student, Filiere $filiere, AcademicYear $year): Memoir
    {
        return Memoir::create([
            'author_id' => $student->id,
            'depositor_id' => $student->id,
            'filiere_id' => $filiere->id,
            'academic_year_id' => $year->id,
            'title' => 'Mémoire privé de test',
            'abstract' => 'Résumé de test réservé aux étudiants connectés.',
            'status' => 'valide',
            'published_at' => now(),
            'download_disabled' => false,
        ]);
    }
}
