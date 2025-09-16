<x-layout>
    <x-slot:header>{{ $header }}</x-slot:header>
    <x-slot:title>{{ $title }}</x-slot:title>


    <!-- <section class="bg-white dark:bg-gray-900"> -->
        <div class="max-w-screen-xl px-4 mx-auto lg:py-5 lg:px-6">
            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)

                    <article
                        class="p-6 bg-white border border-gray-200 rounded-lg shadow-md dark:bg-gray-800 dark:border-gray-700">
                        <div class="flex items-center justify-between mb-5 text-gray-500">
                            <a href="/categories/{{ $post->category->slug }}"
                                class="bg-{{ $post->category->color }}-100 text-primary-800 text-xs font-medium inline-flex items-center px-2.5 py-0.5 rounded dark:bg-primary-200 dark:text-primary-800">
                                {{ $post->category->name }}
                            </a>
                            <span class="text-sm">{{ $post->created_at->diffForHumans() }}</span>
                        </div>
                        <a href="/posts/{{ $post->slug }}">
                            <h2 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
                                {{ Str::limit($post->title, 25) }}
                            </h2>
                        </a>
                        <p class="mb-5 font-normal text-gray-500 dark:text-gray-400">
                            {{ Str::limit($post->body, 100) }}
                        </p>
                        <div class="flex items-center justify-between">
                            <a href="/authors/{{ $post->author->username}}">
                                <div class="flex items-center space-x-3">
                                    <img class="rounded-full w-7 h-7"
                                        src="https://flowbite.s3.amazonaws.com/blocks/marketing-ui/avatars/jese-leos.png"
                                        alt="{{$post->author->name}}" />
                                    <span class="text-sm font-medium dark:text-white">
                                        {{$post->author->name}}
                                    </span>
                                </div>
                            </a>
                            <a href="/posts/{{ $post['slug'] }}"
                                class="inline-flex items-center text-sm font-medium text-primary-600 dark:text-primary-500 hover:underline">
                                Read More &raquo;
                            </a>
                        </div>
                    </article>

                @endforeach
            </div>
        </div>
    <!-- </section> -->
</x-layout>
