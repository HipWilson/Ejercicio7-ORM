<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Para que vaya más rápido desactivamos las restricciones temporalmente
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        $this->command->info('Limpiando tablas...');
        DB::table('book_tag')->truncate();
        DB::table('fines')->truncate();
        DB::table('reviews')->truncate();
        DB::table('loans')->truncate();
        DB::table('books')->truncate();
        DB::table('tags')->truncate();
        DB::table('members')->truncate();
        DB::table('employees')->truncate();
        DB::table('categories')->truncate();
        DB::table('authors')->truncate();
        DB::table('publishers')->truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // ── 1. Categorías (10) ─────────────────────────────────────────
        $this->command->info('Creando categorías...');
        $categories = [
            ['name' => 'Novela',           'description' => 'Ficción narrativa larga'],
            ['name' => 'Ciencia Ficción',  'description' => 'Historias futuristas y científicas'],
            ['name' => 'Historia',         'description' => 'Libros de historia y épocas pasadas'],
            ['name' => 'Tecnología',       'description' => 'Programación, redes, sistemas'],
            ['name' => 'Filosofía',        'description' => 'Pensamiento y ética'],
            ['name' => 'Poesía',           'description' => 'Versos y prosa poética'],
            ['name' => 'Infantil',         'description' => 'Literatura para niños y jóvenes'],
            ['name' => 'Biografía',        'description' => 'Vida de personajes reales'],
            ['name' => 'Terror',           'description' => 'Suspenso y miedo'],
            ['name' => 'Economía',         'description' => 'Finanzas y mercados'],
        ];
        DB::table('categories')->insert(array_map(fn($c) => array_merge($c, [
            'created_at' => now(), 'updated_at' => now(),
        ]), $categories));
        $categoryIds = DB::table('categories')->pluck('id')->toArray();

        // ── 2. Autores (200) ───────────────────────────────────────────
        $this->command->info('Creando autores...');
        $nationalities = ['Guatemalteco', 'Mexicano', 'Español', 'Argentino', 'Colombiano', 'Peruano', 'Chileno', 'Americano', 'Francés', 'Inglés'];
        $authorsData = [];
        for ($i = 1; $i <= 200; $i++) {
            $authorsData[] = [
                'name'        => "Autor $i " . fake()->lastName(),
                'nationality' => $nationalities[array_rand($nationalities)],
                'birth_date'  => Carbon::now()->subYears(rand(30, 80))->subDays(rand(0, 365))->toDateString(),
                'bio'         => "Escritor con más de " . rand(1, 30) . " años de experiencia en literatura.",
                'created_at'  => now(),
                'updated_at'  => now(),
            ];
        }
        DB::table('authors')->insert($authorsData);
        $authorIds = DB::table('authors')->pluck('id')->toArray();

        // ── 3. Editoriales (50) ────────────────────────────────────────
        $this->command->info('Creando editoriales...');
        $countries = ['Guatemala', 'México', 'España', 'Argentina', 'Colombia'];
        $publishersData = [];
        for ($i = 1; $i <= 50; $i++) {
            $publishersData[] = [
                'name'       => "Editorial $i " . fake()->company(),
                'country'    => $countries[array_rand($countries)],
                'email'      => "editorial$i@correo.com",
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('publishers')->insert($publishersData);
        $publisherIds = DB::table('publishers')->pluck('id')->toArray();

        // ── 4. Etiquetas (30) ──────────────────────────────────────────
        $this->command->info('Creando etiquetas...');
        $tagNames = [
            'bestseller', 'clásico', 'premiado', 'recomendado', 'nuevo',
            'ilustrado', 'edición especial', 'traducido', 'serie', 'standalone',
            'adulto', 'juvenil', 'académico', 'entretenimiento', 'drama',
            'comedia', 'romance', 'aventura', 'misterio', 'político',
            'social', 'histórico', 'fantástico', 'realismo mágico', 'distópico',
            'utópico', 'psicológico', 'espiritual', 'científico', 'autobiográfico',
        ];
        DB::table('tags')->insert(array_map(fn($name) => [
            'name' => $name, 'created_at' => now(), 'updated_at' => now(),
        ], $tagNames));
        $tagIds = DB::table('tags')->pluck('id')->toArray();

        // ── 5. Libros (2,000) ──────────────────────────────────────────
        $this->command->info('Creando 2,000 libros...');
        $booksData = [];
        for ($i = 1; $i <= 2000; $i++) {
            $booksData[] = [
                'title'          => "Libro Número $i: " . fake()->sentence(3),
                'isbn'           => '978' . str_pad($i, 10, '0', STR_PAD_LEFT),
                'year_published' => rand(1980, 2024),
                'price'          => rand(50, 500) + 0.99,
                'stock'          => rand(0, 20),
                'available'      => rand(0, 1),
                'author_id'      => $authorIds[array_rand($authorIds)],
                'publisher_id'   => $publisherIds[array_rand($publisherIds)],
                'category_id'    => $categoryIds[array_rand($categoryIds)],
                'created_at'     => now(),
                'updated_at'     => now(),
            ];
        }
        // Insertamos de 500 en 500 para no saturar la memoria
        foreach (array_chunk($booksData, 500) as $chunk) {
            DB::table('books')->insert($chunk);
        }
        $bookIds = DB::table('books')->pluck('id')->toArray();

        // ── 6. Relación book_tag (aprox. 6,000 registros) ─────────────
        $this->command->info('Asignando etiquetas a libros...');
        $bookTagData = [];
        $usedPairs   = [];
        foreach ($bookIds as $bookId) {
            // Cada libro recibe entre 2 y 4 etiquetas aleatorias
            $shuffled = $tagIds;
            shuffle($shuffled);
            $selected = array_slice($shuffled, 0, rand(2, 4));
            foreach ($selected as $tagId) {
                $key = "$bookId-$tagId";
                if (!isset($usedPairs[$key])) {
                    $usedPairs[$key] = true;
                    $bookTagData[]   = ['book_id' => $bookId, 'tag_id' => $tagId];
                }
            }
        }
        foreach (array_chunk($bookTagData, 1000) as $chunk) {
            DB::table('book_tag')->insert($chunk);
        }

        // ── 7. Miembros (1,000) ────────────────────────────────────────
        $this->command->info('Creando 1,000 miembros...');
        $membersData = [];
        for ($i = 1; $i <= 1000; $i++) {
            $membersData[] = [
                'name'            => "Miembro $i " . fake()->lastName(),
                'email'           => "miembro$i@biblioteca.com",
                'phone'           => '502' . str_pad($i, 8, '0', STR_PAD_LEFT),
                'membership_date' => Carbon::now()->subDays(rand(1, 1825))->toDateString(),
                'active'          => rand(0, 9) > 1, // 90% activos
                'created_at'      => now(),
                'updated_at'      => now(),
            ];
        }
        foreach (array_chunk($membersData, 500) as $chunk) {
            DB::table('members')->insert($chunk);
        }
        $memberIds = DB::table('members')->pluck('id')->toArray();

        // ── 8. Empleados (30) ──────────────────────────────────────────
        $this->command->info('Creando empleados...');
        $roles = ['librarian', 'admin', 'assistant'];
        $employeesData = [];
        for ($i = 1; $i <= 30; $i++) {
            $employeesData[] = [
                'name'       => "Empleado $i " . fake()->lastName(),
                'email'      => "empleado$i@biblioteca.com",
                'role'       => $roles[array_rand($roles)],
                'hire_date'  => Carbon::now()->subDays(rand(30, 3650))->toDateString(),
                'salary'     => rand(3000, 15000) + 0.00,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('employees')->insert($employeesData);

        // ── 9. Préstamos (5,000) ───────────────────────────────────────
        $this->command->info('Creando 5,000 préstamos...');
        $statuses   = ['active', 'returned', 'overdue'];
        $loansData  = [];
        for ($i = 0; $i < 5000; $i++) {
            $loanDate  = Carbon::now()->subDays(rand(1, 730));
            $dueDate   = (clone $loanDate)->addDays(14);
            $returned  = rand(0, 1);
            $status    = $returned ? 'returned' : ($dueDate->isPast() ? 'overdue' : 'active');

            $loansData[] = [
                'book_id'     => $bookIds[array_rand($bookIds)],
                'member_id'   => $memberIds[array_rand($memberIds)],
                'loan_date'   => $loanDate->toDateString(),
                'due_date'    => $dueDate->toDateString(),
                'return_date' => $returned ? $dueDate->addDays(rand(-5, 10))->toDateString() : null,
                'status'      => $status,
                'created_at'  => now(),
                'updated_at'  => now(),
            ];
        }
        foreach (array_chunk($loansData, 500) as $chunk) {
            DB::table('loans')->insert($chunk);
        }

        // ── 10. Multas para préstamos vencidos ─────────────────────────
        $this->command->info('Creando multas...');
        $overdueLoans = DB::table('loans')->where('status', 'overdue')->pluck('id')->toArray();
        $finesData    = [];
        foreach ($overdueLoans as $loanId) {
            $paid = (bool) rand(0, 1);
            $finesData[] = [
                'loan_id'    => $loanId,
                'amount'     => rand(10, 100) + 0.50,
                'paid'       => $paid,
                'paid_at'    => $paid ? Carbon::now()->subDays(rand(1, 30))->toDateString() : null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        foreach (array_chunk($finesData, 500) as $chunk) {
            DB::table('fines')->insert($chunk);
        }

        // ── 11. Reseñas (3,000) ────────────────────────────────────────
        $this->command->info('Creando 3,000 reseñas...');
        $reviewsData = [];
        $usedRevPairs = [];
        $count = 0;
        while ($count < 3000) {
            $bookId   = $bookIds[array_rand($bookIds)];
            $memberId = $memberIds[array_rand($memberIds)];
            $key      = "$bookId-$memberId";
            if (!isset($usedRevPairs[$key])) {
                $usedRevPairs[$key] = true;
                $reviewsData[] = [
                    'book_id'    => $bookId,
                    'member_id'  => $memberId,
                    'rating'     => rand(1, 5),
                    'comment'    => rand(0, 1) ? "Muy buen libro, lo recomiendo mucho. Calificación: " . rand(1, 5) . "/5" : null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $count++;
            }
        }
        foreach (array_chunk($reviewsData, 500) as $chunk) {
            DB::table('reviews')->insert($chunk);
        }

        $total = 10 + 200 + 50 + 30 + 2000 + count($bookTagData) + 1000 + 30 + 5000 + count($finesData) + 3000;
        $this->command->info("¡Listo! Se crearon aproximadamente $total registros en total.");
    }
}
