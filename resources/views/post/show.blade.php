<x-layout :title="$pageTitle">
    <h2>{{ $post->title }}</h2>
    <p>Published on {{ $post->created_at->format('F j, Y') }}</p>

    <p>{{ $post->content }}</p>

</x-layout>