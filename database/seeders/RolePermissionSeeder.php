<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {

        // Lista de permisos del sistema
        $permisos = [

            'ver proyecto',
            'crear proyecto',
            'editar proyecto',
            'eliminar proyecto',

            'gestionar miembros',

            'crear tarea',
            'editar tarea',
            'eliminar tarea',

            'comentar',

            'gestionar usuarios'

        ];


        // Crear permisos evitando duplicados
        foreach ($permisos as $permiso) {

            Permission::firstOrCreate([
                'name'=>$permiso
            ]);

        }


        // Crear roles

        $admin = Role::firstOrCreate([
            'name'=>'admin'
        ]);


        $lider = Role::firstOrCreate([
            'name'=>'lider'
        ]);


        $colaborador = Role::firstOrCreate([
            'name'=>'colaborador'
        ]);


        $invitado = Role::firstOrCreate([
            'name'=>'invitado'
        ]);



        // Asignar permisos al administrador

        $admin->givePermissionTo(
            Permission::all()
        );



        // Permisos del líder

        $lider->givePermissionTo([

            'crear proyecto',
            'editar proyecto',
            'gestionar miembros',
            'crear tarea',
            'editar tarea',
            'comentar'

        ]);



        // Colaborador

        $colaborador->givePermissionTo([

            'ver proyecto',
            'crear tarea',
            'editar tarea',
            'comentar'

        ]);



        // Invitado

        $invitado->givePermissionTo([

            'ver proyecto',
            'comentar'

        ]);

    }
}