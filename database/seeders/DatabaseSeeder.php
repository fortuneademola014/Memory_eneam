<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Favorite;
use App\Models\Filiere;
use App\Models\Memoir;
use App\Models\MemoirKeyword;
use App\Models\MemoirNotification;
use App\Models\ReadingHistory;
use App\Models\StudentRegistry;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $filieres = collect([
            'Gestion des Ressources Humaines',
            'Gestion Financière et Comptable',
            'Gestion des Banques et Assurances',
            'Gestion des Transports et Logistique',
            'Planification',
            'Statistique',
            'Informatique de Gestion',
        ])->mapWithKeys(function (string $name): array {
            $filiere = Filiere::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );

            return [$name => $filiere];
        });
        Filiere::whereNotIn('slug', $filieres->map(fn (Filiere $filiere): string => $filiere->slug)->all())->delete();

        $yearLabels = ['2025–2026', '2024–2025', '2023–2024', '2022–2023', '2021–2022'];
        $years = collect($yearLabels)->mapWithKeys(function (string $label): array {
            $year = AcademicYear::updateOrCreate(
                ['label' => $label],
                ['is_current' => $label === '2025–2026']
            );

            return [$label => $year];
        });

        $assignedFilieres = $filieres->keys()->all();
        shuffle($assignedFilieres);

        $currentStudents = [
            ['DEGUI', 'Ségolène', '10545625', 'segolenedegui9@gmail.com'],
            ['GOUDJANOU HONTONKAN', 'PRIMUS Martial', '10006325', 'hontonkangoudjanou@gmail.com'],
            ['ZOSSOUNGBO', 'Gracia Ariane Maximilia', '11331725', 'zossoungbogracia@gmail.com'],
            ['SOKOKA', 'Credo', '11656925', 'credokoka@gmail.com'],
            ['BRISSO B. S.', 'Kalimatou', '11113225', 'brissokalimatou@gmail.com'],
            ['ASSOSSOU S.B.', 'Parménas', '11178825', 'parmenasa61@gmail.com'],
            ['KAKPO', 'Honoré', '10989025', 'honorekakpo67@gmail.com'],
            ['ADONON', 'Eunice', '10308725', 'euniceadonon26@gmail.com'],
            ['ATTINKANME', 'Deg Eriel Scarlet', '11439925', 'eriel6000@gmail.com'],
            ['TALABI A. S.', 'Hans', '10445025', 'limossenakpon@gmail.com'],
            ['HOUNKPE', 'Keryann', '10496025', 'princebradley.hounkpe@gmail.com'],
            ['ADENLE', 'Rayaan', '11328325', 'adenlerayaan@gmail.com'],
            ['TINKOU', 'Mahuto Judicaël', '10011525', 'judicaellechandelier@gmail.com'],
            ['OGOUDARE', 'Abèni Flora', '14742724', 'floraogoudare@gmail.com'],
            ['MAHUGBE', 'Obèdine S.', '11654125', 'omahugbe@gmail.com'],
            ['MIGNANWANDE', 'Magnificat', '11074125', 'senamag2007@gmail.com'],
            ['ANATO', 'Joanel', '11658525', 'joanelanato2006@gmail.com'],
            ['AMOUSSOU', 'Purgis', '12441524', 'amoussoupurgis11@gmail.com'],
            ['NACHIROU', 'Rayane', '11697325', 'rayannenenachirou@gmail.com'],
            ['TCHIBOZO GAGA', 'Christellia', '14743924', 'amancetchibozo@gmail.com'],
            ['ATCHOKOSSI', 'Freddy', '10268125', 'fatchokossi@gmail.com'],
            ['ZINSOU', 'Ebenezer', '10324525', 'ebenshama79@gmail.com'],
            ['GBO A. V.', 'Emmanuella G.', '11722225', 'gboanianouemmanuellagrace@gmail.com'],
            ['HOUENOU', 'Juliette Deo-Gracias', '11719825', 'houenoujuliette07@gmail.com'],
            ['SEHOMI', 'Arinesse Belvida', '11409725', 'arinessesehomi@gmail.com'],
            ['DOSSOU-YOVO', 'Gracia', '10278625', 'dossouyovogracia@gmail.com'],
            ['SINDEDJI', 'Marie Josée', '11714825', 'sindedjibidossessi2@gmail.com'],
            ['NOBIME', 'Fradel', '10169225', 'afradel.nobime@gmail.com'],
            ['FIODEKANHOUN', 'Belmonde', '10584925', 'belmondefio@gmail.com'],
            ['MIGAN', 'Issa', '10117025', 'miganissa334@gmail.com'],
            ['AKONDE', 'Daniel', '11147925', 'akondedaniel@gmail.com'],
            ['SAVOEDO', 'Miracle', '10034525', 'miraclesavoedo@gmail.com'],
        ];

        ReadingHistory::query()->delete();
        Favorite::query()->delete();
        MemoirNotification::query()->delete();
        MemoirKeyword::query()->delete();
        Memoir::query()->delete();
        StudentRegistry::query()->delete();
        User::query()->delete();
        DB::table('memoir_sequences')->delete();
        foreach ([
            'memoirs/demo-1.pdf',
            'memoirs/demo-2.pdf',
            'memoirs/demo-3.pdf',
            'memoirs/demo-4.pdf',
            'memoirs/demo-5.pdf',
            'memoirs/demo-6.pdf',
            'memoirs/demo-7.pdf',
            'memoirs/demo-8.pdf',
        ] as $oldPdf) {
            Storage::disk('local')->delete($oldPdf);
        }

        $admin = User::create([
            'name' => 'Administrateur ENEAM',
            'email' => 'admin@eneam.bj',
            'matricule' => null,
            'role' => 'admin',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $librarian = User::create([
            'name' => 'Bibliothécaire ENEAM',
            'email' => 'bibliothecaire@eneam.bj',
            'matricule' => null,
            'role' => 'bibliothecaire',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $currentUsers = [];
        foreach ($currentStudents as $index => [$nom, $prenoms, $matricule, $email]) {
            $filiereName = $assignedFilieres[$index % count($assignedFilieres)];

            StudentRegistry::create([
                'matricule' => $matricule,
                'nom' => $nom,
                'prenoms' => $prenoms,
                'filiere' => $filiereName,
            ]);

            $currentUsers[] = User::create([
                'name' => $prenoms.' '.$nom,
                'email' => mb_strtolower($email),
                'matricule' => $matricule,
                'role' => 'etudiant',
                'filiere_id' => $filieres[$filiereName]->id,
                'password' => Hash::make('password'),
                'is_active' => true,
            ]);
        }

        $fakePeople = [
            ['KOUASSI', 'Amandine', '20210001'], ['AGBODJAN', 'Mireille', '20210002'],
            ['HOUNKPE', 'Brice', '20210003'], ['SOSSOU', 'Landry', '20210004'],
            ['DOSSOU', 'Clarisse', '20210005'], ['TOSSOU', 'Cédric', '20210006'],
            ['AHOUANDOGBO', 'Rosine', '20210007'], ['GBAGUIDI', 'Jordan', '20210008'],
            ['SANTOS', 'Bénédicte', '20210009'], ['TONOUKOUIN', 'Kevin', '20210010'],
            ['ZANNOU', 'Prisca', '20210011'], ['AKOTENOU', 'Stéphane', '20210012'],
            ['DANDJINOU', 'Lydie', '20210013'], ['AFFO', 'Marc', '20210014'],
            ['GOUNOU', 'Nathalie', '20210015'], ['KPELOVI', 'Fabrice', '20210016'],
            ['HOUSSOU', 'Audrey', '20210017'], ['ADJAHO', 'Marius', '20210018'],
            ['SEWA', 'Blandine', '20210019'], ['MONTCHO', 'Sébastien', '20210020'],
            ['TOKPLO', 'Estelle', '20210021'], ['WASSI', 'Jonathan', '20210022'],
            ['AZON', 'Merveille', '20210023'], ['NOUKPO', 'Cyrille', '20210024'],
            ['ADOGNIN', 'Mariam', '20210025'], ['DANSOU', 'Térence', '20210026'],
            ['KANOU', 'Patience', '20210027'], ['SOHOU', 'Arnaud', '20210028'],
        ];

        $fakeUsers = [];
        foreach ($fakePeople as $index => [$nom, $prenoms, $matricule]) {
            $filiereName = $assignedFilieres[$index % count($assignedFilieres)];
            $email = 'fictif'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT).'@eneam.bj';

            StudentRegistry::create([
                'matricule' => $matricule,
                'nom' => $nom,
                'prenoms' => $prenoms,
                'filiere' => $filiereName,
            ]);

            $fakeUsers[] = [
                'user' => User::create([
                    'name' => $prenoms.' '.$nom,
                    'email' => $email,
                    'matricule' => $matricule,
                    'role' => 'etudiant',
                    'filiere_id' => $filieres[$filiereName]->id,
                    'password' => Hash::make('password'),
                    'is_active' => true,
                ]),
                'filiere' => $filiereName,
            ];
        }

        $memoirTitles = [
            'Gestion des Ressources Humaines' => [
                'Amélioration du climat social dans les entreprises publiques',
                'Impact de la formation professionnelle sur la performance des agents',
                'Évaluation des pratiques de fidélisation des cadres',
                'Gestion prévisionnelle des emplois et des compétences',
            ],
            'Gestion Financière et Comptable' => [
                'Analyse de la rentabilité des PME béninoises',
                'Amélioration du contrôle de gestion dans les collectivités',
                'Étude de la performance financière des institutions locales',
                'Fiabilité des états financiers dans le secteur bancaire',
            ],
            'Gestion des Banques et Assurances' => [
                'Évaluation du risque de crédit dans les banques commerciales',
                'Digitalisation des services bancaires et satisfaction clients',
                'Gestion du risque assurantiel au sein des compagnies locales',
                'Impact des technologies financières sur les services bancaires',
            ],
            'Gestion des Transports et Logistique' => [
                'Optimisation de la chaîne logistique du secteur agricole',
                'Organisation du transport urbain dans les grandes villes',
                'Gestion des stocks dans les entreprises de distribution',
                'Évaluation des plateformes de transport multimodal',
            ],
            'Planification' => [
                'Planification territoriale et développement local',
                'Évaluation des programmes publics de développement',
                'Analyse des indicateurs de suivi des projets communautaires',
                'Méthodes de priorisation des investissements publics',
            ],
            'Statistique' => [
                'Analyse statistique des indicateurs socio-économiques',
                'Prédiction de la demande locale par modèles statistiques',
                'Évaluation des enquêtes sur les conditions de vie',
                'Modélisation des fluctuations économiques régionales',
            ],
            'Informatique de Gestion' => [
                'Conception d’une plateforme de gestion académique',
                'Sécurisation des données dans les systèmes d’information',
                'Automatisation des processus administratifs publics',
                'Architecture numérique pour la gestion des mémoires',
            ],
        ];

        $supervisors = [
            'Pr. Éric AKOWANOU',
            'Dr. Christine HOUNTON',
            'Pr. Sètondji ADANHOUNME',
            'Dr. Nadège MONTCHO',
        ];
        $keywordsByFiliere = [
            'Gestion des Ressources Humaines' => ['RH', 'management', 'performance'],
            'Gestion Financière et Comptable' => ['finance', 'comptabilité', 'performance'],
            'Gestion des Banques et Assurances' => ['banques', 'assurance', 'risque'],
            'Gestion des Transports et Logistique' => ['logistique', 'transport', 'optimisation'],
            'Planification' => ['planification', 'développement', 'projets'],
            'Statistique' => ['statistique', 'données', 'modélisation'],
            'Informatique de Gestion' => ['informatique', 'digitalisation', 'sécurité'],
        ];

        $previousYears = ['2024–2025', '2023–2024', '2022–2023', '2021–2022'];
        foreach ($fakeUsers as $fakeIndex => $fake) {
            $yearIndex = $fakeIndex % count($previousYears);
            $yearLabel = $previousYears[$yearIndex];
            $filiereName = $fake['filiere'];
            $titleIndex = (($yearIndex + intdiv($fakeIndex, 4)) % 4);
            $title = $memoirTitles[$filiereName][$titleIndex];

            $memoir = Memoir::create([
                'reference' => sprintf('MEM-%d-%05d', 2025 - $yearIndex, $fakeIndex + 1),
                'author_id' => $fake['user']->id,
                'depositor_id' => $fake['user']->id,
                'filiere_id' => $filieres[$filiereName]->id,
                'academic_year_id' => $years[$yearLabel]->id,
                'title' => $title,
                'abstract' => 'Ce mémoire de démonstration a été créé pour illustrer une publication en '.$filiereName.'. Il présente une analyse académique structurée, une problématique explicite et des recommandations adaptées au contexte béninois.',
                'supervisor_name' => $supervisors[($fakeIndex + $yearIndex) % count($supervisors)],
                'pages' => 65 + (($fakeIndex * 7 + $yearIndex * 11) % 55),
                'status' => 'valide',
                'submitted_at' => now()->subMonths(($yearIndex + 1) * 3),
                'validated_at' => now()->subMonths($yearIndex + 1),
                'published_at' => now()->subMonths($yearIndex),
                'status_changed_by' => $librarian->id,
                'status_changed_at' => now()->subMonths($yearIndex),
                'reads_count' => 35 + (($fakeIndex + 1) * (17 + $yearIndex * 9)),
                'download_disabled' => false,
            ]);

            foreach ($keywordsByFiliere[$filiereName] as $keyword) {
                $memoir->keywords()->create(['keyword' => $keyword]);
            }

            $pdfPath = 'memoirs/fictif-'.$memoir->id.'.pdf';
            Storage::disk('local')->put(
                $pdfPath,
                Pdf::loadView('memoirs.sample-pdf', compact('memoir'))->output()
            );
            $memoir->update(['pdf_path' => $pdfPath]);
        }

        foreach ($fakeUsers as $index => $fake) {
            if ($index % 4 === 0) {
                $memoir = Memoir::published()->skip($index)->first();
                if ($memoir) {
                    Favorite::firstOrCreate([
                        'user_id' => $fake['user']->id,
                        'memoir_id' => $memoir->id,
                    ]);
                }
            }
        }

        $admin->forceFill(['is_active' => true])->save();
        $librarian->forceFill(['is_active' => true])->save();
    }
}
