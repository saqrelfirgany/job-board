<x-layout :title="$pageTitle">
    <h2>{{ $post->title }}</h2>
    <p>Published on {{ $post->created_at->format('F j, Y') }}</p>

    <p>{{ $post->content }}</p>
        <hr>
    <h3>Comments</h3>
         <ul>
        @foreach ($post->comments as $comment)
            <li>{{ $comment->content }}, {{ $comment->author }}</li>

        @endforeach
        </ul>
        
</x-layout>