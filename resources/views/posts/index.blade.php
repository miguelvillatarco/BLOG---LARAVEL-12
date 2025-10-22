<x-layouts.public>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 px-4">
        <ul class="space-y-6 mb-4">
        @foreach ($posts as $post)

        <li>
            <article class="bg-white rounded shadow-lg">

               <img class="h-85 w-full object-cover object-center" src="{{$post->image}}" alt="">

                <div class="px-6 py-2">
                    <h1 class="font-semibold text-2xl mb-2">
                        <a href="{{route('posts.show', $post)}}">
                            {{ $post->title }}
                        </a>
                    </h1>
                    <div>
                        {{ $post->excerpt }}
                    </div>
                </div>

            </article>
        </li>

        @endforeach
    </ul>
    </div>


    <div>
        {{ $posts->links() }}
    </div>
</x-layouts.public>
