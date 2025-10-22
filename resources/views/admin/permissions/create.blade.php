<x-layouts.app>

    <flux:breadcrumbs class="mb-4">
            <flux:breadcrumbs.item :href="route('dashboard')">Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item :href="route('admin.permissions.index')">Permisos</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Nuevo</flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <div class="card mt-4">
        <form action="{{route('admin.permissions.store')}}" method="POST">
            @csrf

                <flux:input label="Nombre" name="name" value="{{old('name')}}" placeholder="Escriba el nombre del permiso" />
                <div class="flex justify-end mt-4">
                    <flux:button variant="primary" type="submit"> Enviar</flux:button>
                </div>


        </form>
    </div>

</x-layouts.app>
