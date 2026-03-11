# 02 - Base de Datos: Modelos, Migraciones y Relaciones

## 🎯 Objetivo de esta Fase

Crear la estructura de la base de datos que soportará todo el sistema MankPC. Aprenderás sobre:
- Modelos Eloquent (ORM de Laravel)
- Migraciones (versionado de base de datos)
- Factories (datos de prueba)
- Seeders (población inicial de datos)
- Relaciones entre tablas

## 📚 Teoría: ¿Qué es Eloquent ORM?

### ORM = Object-Relational Mapping

Eloquent te permite trabajar con bases de datos usando **objetos PHP** en lugar de escribir SQL directamente.

**Sin Eloquent (SQL puro):**
```php
$result = DB::select('SELECT * FROM products WHERE category_id = ?', [1]);
```

**Con Eloquent:**
```php
$products = Product::where('category_id', 1)->get();
```

### Ventajas de Eloquent

✅ Código más legible y mantenible
✅ Protección contra SQL injection
✅ Relaciones entre modelos simplificadas
✅ Mutators y Accessors para transformar datos
✅ Query scopes reutilizables

## 🗃️ ¿Qué es una Migración?

Las **migraciones** son control de versiones para tu base de datos. Permiten:

- Definir estructura de tablas en código PHP
- Compartir esquema con el equipo
- Revertir cambios fácilmente
- Mantener historial de modificaciones

### Ejemplo de Migración

```php
Schema::create('products', function (Blueprint $table) {
    $table->id();                           // PRIMARY KEY auto-incremental
    $table->foreignId('category_id');       // Relación con categories
    $table->string('name');                 // VARCHAR(255)
    $table->decimal('price', 10, 2);        // DECIMAL(10,2)
    $table->integer('stock')->default(0);   // INT con valor por defecto
    $table->timestamps();                   // created_at, updated_at
});
```

## 🏗️ Arquitectura de Datos de MankPC

### Diagrama de Relaciones

```
┌──────────────┐
│  categories  │
│──────────────│
│ id           │
│ name         │
│ slug         │
└──────┬───────┘
       │ 1
       │
       │ many
       ▼
┌──────────────┐
│   products   │
│──────────────│
│ id           │
│ category_id  │◄─ Foreign Key
│ name         │
│ price        │
│ stock        │
└──────────────┘


┌──────────────┐         ┌──────────────┐
│   services   │         │  inquiries   │
│──────────────│         │──────────────│
│ id           │         │ id           │
│ name         │         │ name         │
│ description  │         │ email        │
└──────────────┘         │ message      │
                         │ status       │
                         └──────────────┘
```

## 💻 Práctica: Crear Modelos y Migraciones

### Paso 1: Modelo Category

**Comando a ejecutar:**
```bash
php artisan make:model Category -mfs
```

**¿Qué significa `-mfs`?**
- `-m` = Crear migración
- `-f` = Crear factory
- `-s` = Crear seeder

**¿Qué se crea?**
- `app/Models/Category.php` ← Modelo
- `database/migrations/xxxx_create_categories_table.php` ← Migración
- `database/factories/CategoryFactory.php` ← Factory
- `database/seeders/CategorySeeder.php` ← Seeder

### Paso 2: Modelo Product

```bash
php artisan make:model Product -mfs
```

### Paso 3: Modelo Service

```bash
php artisan make:model Service -mfs
```

### Paso 4: Modelo Inquiry

```bash
php artisan make:model Inquiry -mfs
```

## 📝 Escribir las Migraciones

### 1. Migración de Categories

**Archivo:** `database/migrations/xxxx_create_categories_table.php`

```php
public function up(): void
{
    Schema::create('categories', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('slug')->unique();
        $table->text('description')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}
```

**Explicación:**
- `id()` → Clave primaria auto-incremental
- `string()` → Texto corto (hasta 255 caracteres)
- `unique()` → No permite duplicados
- `text()` → Texto largo sin límite
- `nullable()` → Permite valores NULL (opcional)
- `boolean()` → Verdadero/Falso (1/0)
- `default()` → Valor por defecto
- `timestamps()` → created_at y updated_at automáticos

### 2. Migración de Products

**Archivo:** `database/migrations/xxxx_create_products_table.php`

```php
public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')
              ->constrained()
              ->onDelete('cascade');
        $table->string('name');
        $table->string('slug')->unique();
        $table->text('description')->nullable();
        $table->decimal('price', 10, 2);
        $table->integer('stock')->default(0);
        $table->string('image')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}
```

**Explicación especial:**
- `foreignId()` → Crea columna para foreign key
- `constrained()` → Automáticamente relaciona con `categories.id`
- `onDelete('cascade')` → Si se borra la categoría, se borran sus productos
- `decimal(10, 2)` → Número con 10 dígitos totales, 2 decimales (ej: 12345.67)

### 3. Migración de Services

**Archivo:** `database/migrations/xxxx_create_services_table.php`

```php
public function up(): void
{
    Schema::create('services', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('slug')->unique();
        $table->text('description');
        $table->string('icon')->nullable();
        $table->integer('display_order')->default(0);
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}
```

### 4. Migración de Inquiries

**Archivo:** `database/migrations/xxxx_create_inquiries_table.php`

```php
public function up(): void
{
    Schema::create('inquiries', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email');
        $table->string('phone')->nullable();
        $table->string('subject');
        $table->text('message');
        $table->enum('status', ['new', 'in_progress', 'resolved'])
              ->default('new');
        $table->timestamps();
    });
}
```

**Explicación de `enum()`:**
- Limita valores posibles a los especificados
- Ideal para estados/categorías fijas

## 🔗 Definir Relaciones en Modelos

### Modelo Category

**Archivo:** `app/Models/Category.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
```

**Explicación:**
- `$fillable` → Campos que se pueden asignar masivamente
- `casts()` → Convierte tipos automáticamente
- `hasMany()` → "Una categoría tiene muchos productos"

### Modelo Product

**Archivo:** `app/Models/Product.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
```

**Explicación:**
- `belongsTo()` → "Un producto pertenece a una categoría"
- `'decimal:2'` → Siempre tendrá 2 decimales (12.50)

### Modelo Service

**Archivo:** `app/Models/Service.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'display_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
```

### Modelo Inquiry

**Archivo:** `app/Models/Inquiry.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'status',
    ];
}
```

## 🏭 Crear Factories (Datos de Prueba)

### ¿Por qué Factories?

Los factories generan datos falsos para testing y desarrollo. Son esenciales para:
- Probar funcionalidades sin datos reales
- Poblar la base de datos rápidamente
- Crear escenarios de prueba consistentes

### CategoryFactory

**Archivo:** `database/factories/CategoryFactory.php`

```php
<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->words(2, true);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}
```

### ProductFactory

**Archivo:** `database/factories/ProductFactory.php`

```php
<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->words(3, true);

        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake()->paragraph(),
            'price' => fake()->randomFloat(2, 10, 5000),
            'stock' => fake()->numberBetween(0, 100),
            'image' => null,
            'is_active' => fake()->boolean(90), // 90% activos
        ];
    }
}
```

**Explicación:**
- `Category::factory()` → Crea una categoría automáticamente
- `randomFloat(2, 10, 5000)` → Número decimal entre 10 y 5000
- `boolean(90)` → 90% true, 10% false

### ServiceFactory

**Archivo:** `database/factories/ServiceFactory.php`

```php
<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ServiceFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->words(2, true);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake()->paragraph(),
            'icon' => fake()->randomElement(['wrench', 'computer', 'cog', 'tools']),
            'display_order' => fake()->numberBetween(1, 10),
            'is_active' => true,
        ];
    }
}
```

### InquiryFactory

**Archivo:** `database/factories/InquiryFactory.php`

```php
<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class InquiryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'subject' => fake()->sentence(6),
            'message' => fake()->paragraphs(3, true),
            'status' => fake()->randomElement(['new', 'in_progress', 'resolved']),
        ];
    }
}
```

## 🌱 Crear Seeders (Datos Iniciales)

### DatabaseSeeder Principal

**Archivo:** `database/seeders/DatabaseSeeder.php`

```php
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Crear usuario administrador
        User::factory()->create([
            'name' => 'Admin MankPC',
            'email' => 'admin@mankpc.com',
            'password' => bcrypt('password'),
        ]);

        // Llamar a otros seeders
        $this->call([
            CategorySeeder::class,
            ServiceSeeder::class,
            InquirySeeder::class,
        ]);
    }
}
```

### CategorySeeder

**Archivo:** `database/seeders/CategorySeeder.php`

```php
<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Laptops', 'description' => 'Portátiles para trabajo y gaming'],
            ['name' => 'Periféricos', 'description' => 'Teclados, mouse, monitores'],
            ['name' => 'Componentes', 'description' => 'RAM, discos duros, tarjetas gráficas'],
            ['name' => 'Accesorios', 'description' => 'Cables, mochilas, soportes'],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
                'is_active' => true,
            ]);
        }

        // Crear 10 productos por cada categoría
        Category::all()->each(function ($category) {
            $category->products()->createMany(
                \App\Models\Product::factory(10)->make()->toArray()
            );
        });
    }
}
```

### ServiceSeeder

**Archivo:** `database/seeders/ServiceSeeder.php`

```php
<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Soporte Técnico',
                'description' => 'Asistencia técnica remota y presencial para resolver problemas de hardware y software.',
                'icon' => 'wrench',
                'display_order' => 1,
            ],
            [
                'name' => 'Mantenimiento Preventivo',
                'description' => 'Limpieza, actualización y optimización de equipos de cómputo.',
                'icon' => 'cog',
                'display_order' => 2,
            ],
            [
                'name' => 'Instalación de Redes',
                'description' => 'Configuración de redes empresariales cableadas e inalámbricas.',
                'icon' => 'network-wired',
                'display_order' => 3,
            ],
            [
                'name' => 'Recuperación de Datos',
                'description' => 'Recuperación de información de discos duros y dispositivos dañados.',
                'icon' => 'database',
                'display_order' => 4,
            ],
        ];

        foreach ($services as $service) {
            Service::create([
                'name' => $service['name'],
                'slug' => Str::slug($service['name']),
                'description' => $service['description'],
                'icon' => $service['icon'],
                'display_order' => $service['display_order'],
                'is_active' => true,
            ]);
        }
    }
}
```

### InquirySeeder

**Archivo:** `database/seeders/InquirySeeder.php`

```php
<?php

namespace Database\Seeders;

use App\Models\Inquiry;
use Illuminate\Database\Seeder;

class InquirySeeder extends Seeder
{
    public function run(): void
    {
        Inquiry::factory(20)->create();
    }
}
```

## ▶️ Ejecutar Migraciones y Seeders

### Paso 1: Ejecutar Migraciones

```bash
php artisan migrate
```

**Qué hace:**
- Crea todas las tablas en la base de datos
- Ejecuta en orden cronológico por fecha del archivo

### Paso 2: Poblar con Datos

```bash
php artisan db:seed
```

**O todo en uno:**

```bash
php artisan migrate:fresh --seed
```

**¿Qué hace `migrate:fresh --seed`?**
- Borra todas las tablas
- Ejecuta todas las migraciones
- Ejecuta todos los seeders

⚠️ **NUNCA uses `fresh` en producción**, borra todos los datos.

## ✅ Verificación

### 1. Ver tablas creadas

```bash
php artisan db:show
```

### 2. Contar registros con Tinker

```bash
php artisan tinker
```

Luego dentro de tinker:

```php
Category::count();
Product::count();
Service::count();
Inquiry::count();
User::count();
```

### 3. Probar relaciones

```php
// Obtener una categoría con sus productos
$category = Category::first();
$category->products; // Devuelve colección de productos

// Obtener un producto con su categoría
$product = Product::first();
$product->category->name; // Nombre de la categoría
```

Presiona `Ctrl+D` para salir de tinker.

## 🎓 Conceptos Aprendidos

### 1. **Modelos Eloquent**
   - Representan tablas de la base de datos
   - Permiten interactuar con datos usando PHP orientado a objetos

### 2. **Migraciones**
   - Control de versiones para estructura de BD
   - Permiten colaboración y despliegue consistente

### 3. **Relaciones**
   - `hasMany()` → Uno a muchos (Category → Products)
   - `belongsTo()` → Inversa de uno a muchos (Product → Category)

### 4. **Factories**
   - Generan datos falsos para testing
   - Esenciales para desarrollo y pruebas

### 5. **Seeders**
   - Poblan BD con datos iniciales
   - Útiles para demos y desarrollo

### 6. **Tipos de Columnas**
   - `id()` → Primary key
   - `string()` → Texto corto
   - `text()` → Texto largo
   - `decimal()` → Números con decimales
   - `boolean()` → Verdadero/Falso
   - `enum()` → Lista de valores permitidos
   - `foreignId()` → Foreign key

### 7. **Modificadores**
   - `nullable()` → Permite NULL
   - `default()` → Valor por defecto
   - `unique()` → Sin duplicados
   - `constrained()` → Foreign key constraint

## 💡 Ejercicio para Ti

**Práctica adicional:**

1. Entra a tinker: `php artisan tinker`

2. Crea una categoría manualmente:
```php
$cat = Category::create([
    'name' => 'Gaming',
    'slug' => 'gaming',
    'description' => 'Equipos para gamers',
    'is_active' => true
]);
```

3. Crea un producto en esa categoría:
```php
$cat->products()->create([
    'name' => 'Mouse Gamer RGB',
    'slug' => 'mouse-gamer-rgb',
    'description' => 'Mouse con luces RGB',
    'price' => 599.99,
    'stock' => 15,
    'is_active' => true
]);
```

4. Lista todos los productos de la categoría:
```php
$cat->products;
```

5. Busca productos caros:
```php
Product::where('price', '>', 1000)->get();
```

## 📝 Siguiente Paso

Dirígete a **03-AUTENTICACION.md** donde configuraremos el sistema de login y registro con Laravel Fortify.

---

**¡Excelente trabajo!** Ya tienes la base de datos completamente funcional. 🎉
