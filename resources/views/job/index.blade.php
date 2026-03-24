<div>
    <h1>Jobs</h1>

    <h2>Welcome {{ $name }}</h2>
    <h3>Recently Added Jobs</h3>

    @foreach ($jobs as $job)
        <div>
            <h2>{{ $job['title'] }}</h2>
            <p>{{ $job['description'] }}</p>
        </div>
    @endforeach

</div>