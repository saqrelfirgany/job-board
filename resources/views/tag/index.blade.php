<x-layout :title="$pageTitle">
    <h2>Tags</h2>

    @foreach ($tags as $tag)
        <div class="post">
            <h3>{{ $tag->title }}</h3>
        </div>
        <hr>

    @endforeach
</x-layout>