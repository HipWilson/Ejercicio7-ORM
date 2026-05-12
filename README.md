# Ejercicio 7 – ORM con Laravel y Eloquent

**Dominio elegido:** Sistema de Biblioteca

Se modeló una biblioteca que gestiona libros, autores, editoriales, categorías, miembros, préstamos, multas, reseñas, empleados y etiquetas.

---

## Requisitos previos

- PHP 8.2+
- Composer
- MySQL o MariaDB
- Laravel 11

---

## Instrucciones para correr el proyecto

### 1. Clonar el repositorio

```bash
git clone <https://github.com/HipWilson/Ejercicio7-ORM.git>
cd ejercicio7-orm
```

### 2. Instalar dependencias

```bash
composer install
```

### 3. Configurar el archivo `.env`

```bash
cp .env.example .env
```

Edita el archivo `.env` con tus datos de base de datos:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=biblioteca
DB_USERNAME=root
DB_PASSWORD=tu_password
```

### 4. Generar la clave de la aplicación

```bash
php artisan key:generate
```

### 5. Correr las migraciones

```bash
php artisan migrate
```

Esto crea las 10 tablas en la base de datos:

| Tabla | Descripción |
|---|---|
| `categories` | Géneros o tipos de libro |
| `authors` | Autores de los libros |
| `publishers` | Editoriales |
| `books` | Catálogo de libros |
| `members` | Miembros de la biblioteca |
| `loans` | Préstamos de libros |
| `reviews` | Reseñas de libros por miembros |
| `employees` | Empleados de la biblioteca |
| `fines` | Multas por préstamos vencidos |
| `tags` + `book_tag` | Etiquetas (relación muchos a muchos) |

### 6. Correr el seeder

```bash
php artisan db:seed
```

Esto genera más de **10,000 registros** distribuidos así:

- 10 categorías
- 200 autores
- 50 editoriales
- 30 etiquetas
- 2,000 libros
- ~6,000 relaciones libro-etiqueta
- 1,000 miembros
- 30 empleados
- 5,000 préstamos
- ~multas automáticas para préstamos vencidos
- 3,000 reseñas

> Si quieres borrar todo y volver a empezar:
> ```bash
> php artisan migrate:fresh --seed
> ```

---

## Relaciones implementadas

| Relación | Modelos |
|---|---|
| `hasMany` / `belongsTo` | Author → Book |
| `hasMany` / `belongsTo` | Publisher → Book |
| `hasMany` / `belongsTo` | Category → Book |
| `hasMany` / `belongsTo` | Book → Loan |
| `hasMany` / `belongsTo` | Member → Loan |
| `hasMany` / `belongsTo` | Book → Review |
| `hasMany` / `belongsTo` | Member → Review |
| `hasOne` / `belongsTo` | Loan → Fine |
| `belongsToMany` | Book ↔ Tag |

---

## Consultas Eloquent

Las consultas están en `app/queries.php`. Para probarlas:

```bash
php artisan tinker
```

Y pega cada consulta del archivo. Las consultas incluyen:

1. Libros de una categoría con filtro y orden
2. Miembros con préstamos vencidos
3. Autores con cantidad de libros (`withCount`)
4. Libros mejor calificados (`withAvg`)
5. **Eager Loading** – préstamos activos con libro y miembro
6. Multas con relaciones anidadas (`loan.member`, `loan.book`)

### ¿Por qué Eager Loading en la consulta 5?

Sin `with(['book', 'member'])`, al recorrer 20 préstamos se ejecutarían **41 consultas** (1 para los préstamos + 20 para libros + 20 para miembros). Con Eager Loading se ejecutan solo **3 consultas** sin importar cuántos préstamos haya. Esto es fundamental para el rendimiento cuando los datos crecen.

---

## Estructura del proyecto

```
app/
  Models/
    Author.php
    Book.php
    Category.php
    Employee.php
    Fine.php
    Loan.php
    Member.php
    Publisher.php
    Review.php
    Tag.php
  queries.php          ← consultas de ejemplo
database/
  migrations/          ← 10 archivos de migración
  seeders/
    DatabaseSeeder.php ← genera 10,000+ registros
```
