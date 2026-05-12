<?php

// ============================================================
// CONSULTAS ELOQUENT - Sistema de Biblioteca
// ============================================================
// Para probar estas consultas puedes ejecutarlas en:
//   php artisan tinker
// ============================================================

use App\Models\Book;
use App\Models\Author;
use App\Models\Member;
use App\Models\Loan;
use App\Models\Fine;
use App\Models\Category;

// ──────────────────────────────────────────────────────────────
// CONSULTA 1
// Libros de una categoría específica, ordenados por precio (desc)
// Uso: quiero ver qué libros de Ciencia Ficción son los más caros
// ──────────────────────────────────────────────────────────────
$librosCaros = Book::whereHas('category', function ($query) {
        $query->where('name', 'Ciencia Ficción');
    })
    ->where('available', true)
    ->orderBy('price', 'desc')
    ->take(10)
    ->get();

echo "Libros de Ciencia Ficción más caros:\n";
foreach ($librosCaros as $libro) {
    echo "  - {$libro->title} → Q{$libro->price}\n";
}

// ──────────────────────────────────────────────────────────────
// CONSULTA 2
// Miembros con préstamos vencidos que aún no han devuelto el libro
// ──────────────────────────────────────────────────────────────
$miembrosConDeuda = Member::whereHas('loans', function ($query) {
        $query->where('status', 'overdue');
    })
    ->where('active', true)
    ->orderBy('name')
    ->get();

echo "\nMiembros con préstamos vencidos:\n";
foreach ($miembrosConDeuda as $miembro) {
    echo "  - {$miembro->name} ({$miembro->email})\n";
}

// ──────────────────────────────────────────────────────────────
// CONSULTA 3
// Autores con más de 5 libros publicados, ordenados por cantidad
// ──────────────────────────────────────────────────────────────
$autoresProductivos = Author::withCount('books')
    ->having('books_count', '>', 5)
    ->orderBy('books_count', 'desc')
    ->get();

echo "\nAutores con más de 5 libros:\n";
foreach ($autoresProductivos as $autor) {
    echo "  - {$autor->name}: {$autor->books_count} libros\n";
}

// ──────────────────────────────────────────────────────────────
// CONSULTA 4
// Libros con promedio de calificación mayor a 4, con sus reseñas
// Filtro: solo libros publicados después del 2000
// ──────────────────────────────────────────────────────────────
$librosBienCalificados = Book::withAvg('reviews', 'rating')
    ->having('reviews_avg_rating', '>', 4)
    ->where('year_published', '>', 2000)
    ->orderBy('reviews_avg_rating', 'desc')
    ->take(5)
    ->get();

echo "\nLibros mejor calificados (promedio > 4):\n";
foreach ($librosBienCalificados as $libro) {
    $prom = number_format($libro->reviews_avg_rating, 2);
    echo "  - {$libro->title} → Promedio: {$prom}\n";
}

// ──────────────────────────────────────────────────────────────
// CONSULTA 5 — EAGER LOADING (evita el problema N+1)
//
// Queremos mostrar todos los préstamos activos con el nombre del
// libro y del miembro que lo tiene.
//
// SIN eager loading, si hacemos Loan::all() y luego accedemos
// a $loan->book y $loan->member dentro del foreach, Laravel
// haría UNA consulta extra por cada préstamo (N+1 queries).
// Con with(['book', 'member']) cargamos todo en 3 consultas
// sin importar cuántos préstamos haya.
// ──────────────────────────────────────────────────────────────
$prestamosActivos = Loan::with(['book', 'member'])   // <-- Eager Loading aquí
    ->where('status', 'active')
    ->orderBy('due_date')
    ->take(20)
    ->get();

echo "\nPréstamos activos (próximos a vencer):\n";
foreach ($prestamosActivos as $prestamo) {
    // book y member ya están cargados, no genera queries extra
    echo "  - [{$prestamo->due_date}] {$prestamo->book->title} → {$prestamo->member->name}\n";
}

// ──────────────────────────────────────────────────────────────
// CONSULTA 6 (BONUS)
// Multas sin pagar con el miembro responsable
// Usamos Eager Loading anidado: fine → loan → member
// ──────────────────────────────────────────────────────────────
$multasPendientes = Fine::with(['loan.member', 'loan.book'])
    ->where('paid', false)
    ->orderBy('amount', 'desc')
    ->take(10)
    ->get();

echo "\nMultas pendientes más altas:\n";
foreach ($multasPendientes as $multa) {
    $miembro = $multa->loan->member->name;
    $libro   = $multa->loan->book->title;
    echo "  - Q{$multa->amount} | Miembro: {$miembro} | Libro: {$libro}\n";
}
