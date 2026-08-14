<x-layout :title="$pageTitle">
    <h2>Comments</h2>

    @foreach ($comments as $comment)
        <div class="post">
            <h3>{{ $comment->author }}</h3>
            <p>{{ $comment->content }}</p>
            <a class="btn btn-primary" href="/blog/{{ $comment->post->id }}">{{ $comment->post->title }}</a>
        </div>
        <hr>


    @endforeach
</x-layout>