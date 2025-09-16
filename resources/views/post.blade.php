<x-layout>
    <x-slot:header>{{ $header }}</x-slot:header>
    <x-slot:title>{{ $title }}</x-slot:title>

    <main class="pt-8 pb-16 antialiased bg-white lg:pt-6 lg:pb-24 dark:bg-gray-900">
        <div class="max-w-screen-xl px-4 mx-auto">
            <article
                class="w-full max-w-4xl p-6 mx-auto bg-white shadow-md dark:bg-gray-800 lg:p-10 rounded-xl lg:shadow-lg">

                <!-- Author Info -->
                <header class="mb-6">
                    <div class="flex items-center mb-4">
                        <img class="w-16 h-16 mr-4 rounded-full shadow-sm"
                            src="https://flowbite.com/docs/images/people/profile-picture-2.jpg" alt="Jese Leos">
                        <div>
                            <a href="/authors/{{ $post->author->username}}" rel="author"
                                class="text-xl font-bold text-gray-900 dark:text-white hover:underline">
                                {{ $post->author->name }}
                            </a>
                            <div class="flex items-center justify-between py-2 mb-5 text-gray-500">
                                <a href="/categories/{{ $post->category->slug }}"
                                    class="bg-{{ $post->category->color }}-100 text-primary-800 text-xs font-medium inline-flex items-center px-2.5 py-0.5 rounded dark:bg-primary-200 dark:text-primary-800">
                                    {{ $post->category->name }}
                                </a>
                                <span class="px-3 text-sm">{{ $post->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>

                    <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white lg:text-4xl">
                        {{ $post->title }}
                    </h1>

                </header>

                <!-- Post Content -->
                <div class="prose prose-lg dark:prose-invert">
                    <p class="lead">
                        {{ $post->body }}
                    </p>
                </div>

                <!-- Read More / Navigation -->
                <footer class="flex items-center justify-between mt-10">
                    <a href="/posts"
                        class="inline-flex items-center font-medium text-primary-600 dark:text-primary-500 hover:underline">
                        &larr; Back to all posts
                    </a>
                </footer>
            </article>
        </div>
    </main>


</x-layout>
