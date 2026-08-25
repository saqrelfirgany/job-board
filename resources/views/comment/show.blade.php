<x-layout :title="$pageTitle">
    <h2>Commented by {{ $comment->author }}</h2>
    <p>{{ $comment->content }}</p>

    @if ($comment->post)
        <h3>Related Post</h3>
    
        <ul>
            <li><strong>Title:</strong> {{ $comment->post->title }}</li>
            <li><strong>Content:</strong> {{ $comment->post->content }}</li>
        </ul>
    @endif

</x-layout>
