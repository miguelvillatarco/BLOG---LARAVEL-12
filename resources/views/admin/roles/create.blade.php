<x-layouts.app>

    <flux:breadcrumbs class="mb-4">
            <flux:breadcrumbs.item :href="route('dashboard')">Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item :href="route('admin.roles.index')">Roles</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Nuevo</flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <div class="card mt-4">
        <form action="{{route('admin.roles.store')}}" method="POST">
            @csrf

                <flux:input label="Nombre" name="name" value="{{old('name')}}" placeholder="Escriba el nombre del rol" />

                <div class="text-sm font-medium mb-1 mt-2">
                    <p>
                        Permisos
                    </p>

                    <ul>
                        @foreach ($permissions as $permission)
                            <li>
                                <label class="flex items-center">
                                    <input
                                       type="checkbox"
                                       name="permissions[]"
                                       value="{{$permission->id}}"
                                       @checked(in_array($permission->id, old('permissions', [])))>
                                    <span class="ml-2">
                                        {{$permission->name}}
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
