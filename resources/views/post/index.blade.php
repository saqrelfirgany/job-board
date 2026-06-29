<x-layout :title="$pageTitle">
    <h2>Blog</h2>

    @foreach ($posts as $post)
    <div class="post">

        <a class="btn btn-primary" href="/blog/{{ $post->id }}">{{ $post->title }}</a>
        <h3>{{ $post->title }}</h3>
        <h3>Published on {{ $post->created_at->format('F j, Y') }}</h3>
        <h3>Updated on {{ $post->updated_at->format('F j, Y') }}</h3>
        <p>{{ $post->body }}</p>


        <h2>{{ $post->author }}</h2>

    </div>
    <hr>
    @endforeach

    {{ $posts->links() }}
</x-layout>