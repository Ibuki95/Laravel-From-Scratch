<x-layout title="Home">
    @if (count($tasks))
        <p>Yes, we have some tasks. How many? <?= count($tasks) ?> tasks, in fact!</p>
    @endif

    @unless(count($tasks))
        <p>There are no active tasks.</p>
    @endunless

    @foreach($tasks as $task)
        <li> {{ $task }} </li>
    @endforeach

    </br>

    @forelse($tasks as $task)
        <li> {{ $task }} </li>
    @empty
        <p>There are no active tasks.</p>
    @endforelse

    @can("edit", $post)
        <a href="/post/1/edit">Edit</a>
    @endcan
</x-layout>
