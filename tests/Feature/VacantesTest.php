<?php

use App\Enums\EstadoUsuario;
use App\Enums\EstadoVacante;
use App\Enums\Rol;
use App\Models\Categoria;
use App\Models\User;
use App\Models\Vacante;
use App\Models\Zona;
use Database\Seeders\CatalogosSeeder;

function crearUsuario(Rol $rol, string $email): User
{
    return User::create([
        'nombre' => 'Prueba', 'apellido_paterno' => 'Uno', 'email' => $email,
        'password' => 'secreto-123', 'rol' => $rol, 'estado' => EstadoUsuario::Activo,
    ]);
}

function crearVacante(User $empleador, array $cambios = []): Vacante
{
    $vacante = new Vacante(array_merge([
        'categoria_id' => Categoria::first()->id, 'zona_id' => Zona::first()->id,
        'titulo' => 'Albañil para barda', 'descripcion' => 'Levantar barda', 'pago' => 450,
        'tipo_pago' => 'dia', 'puestos' => 1, 'estado' => EstadoVacante::Abierta,
    ], $cambios));
    $vacante->empleador_id = $empleador->id;
    $vacante->save();

    return $vacante;
}

beforeEach(fn () => $this->seed(CatalogosSeeder::class));

test('el público ve el inicio y el listado con vacantes abiertas', function () {
    $empleador = crearUsuario(Rol::Empleador, 'e@prueba.test');
    crearVacante($empleador, ['titulo' => 'Visible']);
    crearVacante($empleador, ['titulo' => 'Oculta', 'estado' => EstadoVacante::Suspendida]);

    $this->get('/')->assertOk()->assertSee('Visible');
    $this->get('/vacantes')->assertOk()->assertSee('Visible')->assertDontSee('Oculta');
});

test('una vacante suspendida no se puede abrir', function () {
    $vacante = crearVacante(crearUsuario(Rol::Empleador, 'e@prueba.test'), ['estado' => EstadoVacante::Suspendida]);

    $this->get(route('vacantes.show', $vacante))->assertNotFound();
});

test('el login se bloquea después de 5 intentos fallidos (RN-07)', function () {
    crearUsuario(Rol::Empleador, 'e@prueba.test');

    foreach (range(1, 5) as $i) {
        $this->post('/entrar', ['email' => 'e@prueba.test', 'password' => 'mala']);
    }

    // Aunque la contraseña ya sea correcta, el sexto intento se rechaza.
    $this->post('/entrar', ['email' => 'e@prueba.test', 'password' => 'secreto-123'])
        ->assertSessionHasErrors('email');
    expect(session('errors')->first('email'))->toContain('muchos intentos');
    $this->assertGuest();
});

test('el empleador publica una vacante', function () {
    $empleador = crearUsuario(Rol::Empleador, 'e@prueba.test');

    $this->actingAs($empleador)->post(route('empleador.vacantes.store'), [
        'titulo' => 'Pintor', 'categoria_id' => Categoria::first()->id, 'zona_id' => Zona::first()->id,
        'descripcion' => 'Pintar dos cuartos', 'pago' => 2200, 'tipo_pago' => 'trabajo', 'puestos' => 1,
    ])->assertRedirect(route('empleador.vacantes.index'));

    expect($empleador->vacantes()->where('titulo', 'Pintor')->exists())->toBeTrue();
});

test('un empleador no puede editar ni borrar la vacante de otro (RN-23)', function () {
    $duena = crearUsuario(Rol::Empleador, 'a@prueba.test');
    $otro = crearUsuario(Rol::Empleador, 'b@prueba.test');
    $vacante = crearVacante($duena);

    $this->actingAs($otro)->get(route('empleador.vacantes.edit', $vacante))->assertForbidden();
    $this->actingAs($otro)->delete(route('empleador.vacantes.destroy', $vacante))->assertForbidden();
    expect($vacante->fresh())->not->toBeNull();
});

test('solo el administrador entra al panel de administración', function () {
    $this->get('/admin')->assertRedirect(route('entrar'));
    $this->actingAs(crearUsuario(Rol::Empleador, 'e@prueba.test'))->get('/admin')->assertForbidden();
    $this->actingAs(crearUsuario(Rol::Administrador, 'admin@prueba.test'))->get('/admin')->assertOk();
});

test('el administrador suspende y reactiva una vacante', function () {
    $admin = crearUsuario(Rol::Administrador, 'admin@prueba.test');
    $vacante = crearVacante(crearUsuario(Rol::Empleador, 'e@prueba.test'));

    $this->actingAs($admin)->patch(route('admin.vacantes.suspender', $vacante), ['motivo_suspension' => 'Pide dinero por adelantado']);
    expect($vacante->fresh()->estado)->toBe(EstadoVacante::Suspendida);

    $this->actingAs($admin)->patch(route('admin.vacantes.reactivar', $vacante));
    expect($vacante->fresh()->estado)->toBe(EstadoVacante::Abierta);
});
