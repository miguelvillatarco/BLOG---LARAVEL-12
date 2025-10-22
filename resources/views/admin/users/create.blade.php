<x-layouts.app>

    <flux:breadcrumbs class="mb-4">
            <flux:breadcrumbs.item :href="route('dashboard')">Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item :href="route('admin.users.index')">Usuarios</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Nuevo</flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <div class="card mt-4">
        <form action="{{route('admin.users.store')}}" method="POST">
            @csrf

                <flux:input label="Nombre" name="name" value="{{old('name')}}" placeholder="Escriba el nombre del usuario" class="mb-2"/>
                <flux:input type="email" label="Email" name="email" value="{{old('email')}}" placeholder="Escriba el email del usuario" class="mb-2"/>

                <flux:input type="password" label="Contraseña" name="password"  placeholder="Escriba la contraseña del usuario" class="mb-2"/>
                <flux:input type="password" label="Confirmar Contraseña" name="password_confirmation"  placeholder="Confirme la contraseña del usuario" />

                <div class="text-sm font-medium mb-1 mt-2">
                    <p>
                        Roles
                    </p>

                    <ul>
                        @foreach ($roles as $role)
                            <li>
                                <label class="flex items-center">
                                    <input
                                       type="checkbox"
                                       name="roles[]"
                                       value="{{$role->id}}"
                                       @checked(in_array($role->id, old('roles', [])))>
                                    <span class="ml-2">
                                        {{$role->name}}
                                    </span>
                                </label>
                            </li>

                        @endforeach
                    </ul>
                </div>

                <div class="flex justify-end mt-4">
                    <flux:button variant="primary" type="submit"> Enviar</flux:button>
                </div>


        </form>
    </div>

</x-layouts.app>
