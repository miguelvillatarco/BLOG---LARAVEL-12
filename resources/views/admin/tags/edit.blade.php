<x-layouts.app>

    <flux:breadcrumbs class="mb-4">
            <flux:breadcrumbs.item :href="route('dashboard')">Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item :href="route('admin.tags.index')">Etiquetass</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Editar</flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <div class="card mt-4">
        <form action="{{route('admin.tags.update',$tag)}}" method="POST">
            @csrf
            @method('PUT')
                <flux:input name="name" value="{{old('name', $tag->name)}}" label="Nombre"  placeholder="Escribe el nombre de la etiqueta" />
                <div class="flex justify-end mt-4">
                    <flux:button variant="primary" type="submit"> Enviar</flux:button>
                </div>


        </form>
    </div>

</x-layouts.app>
