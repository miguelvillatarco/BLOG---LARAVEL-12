<x-layouts.app>

    <flux:breadcrumbs class="mb-4">
            <flux:breadcrumbs.item :href="route('dashboard')">Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item :href="route('admin.categories.index')">Categorías</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Editar</flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <div class="card mt-4">
        <form action="{{route('admin.categories.update',$category)}}" method="POST">
            @csrf
            @method('PUT')
                <flux:input name="name" value="{{old('name', $category->name)}}" label="Nombre"  placeholder="Escribe el nombre" />
                <div class="flex justify-end mt-4">
                    <flux:button variant="primary" type="submit"> Enviar</flux:button>
                </div>


        </form>
    </div>

</x-layouts.app>
