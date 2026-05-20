<x-layout :title="$pageTitle">
    <h2>Blog</h2>

    @foreach ($posts as $post)
        <div class="post">
            <h3>{{ $post->title }}</h3>
            <p>{{ $post->content }}</p>
        </div>

    @endforeach
</x-layout>