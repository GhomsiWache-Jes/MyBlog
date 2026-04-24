@extends('Layout')

@section('title', 'Posts')

@section('content')
    <div class="max-w-3xl mx-auto p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Posts</h1>
            <a href="{{ route('posts.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Create New Post</a>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif

        @forelse($posts as $post)
            <article class="mb-8 p-6 border rounded-lg shadow-sm">
                <header class="mb-4">
                    <h2 class="text-xl font-semibold">{{ $post->title }}</h2>
                    <p class="text-sm text-gray-600">by {{ $post->user->name }} · {{ $post->created_at->diffForHumans() }}</p>
                </header>

                <div class="mb-4 text-gray-800">{{ $post->content }}</div>

                <div class="flex flex-wrap gap-3 items-center mb-4">
                    <span class="text-sm text-gray-600">{{ $post->comments->count() }} comment(s)</span>
                    <span class="text-sm text-gray-600">{{ $post->userliked->count() }} like(s)</span>
                </div>

                <div class="flex flex-wrap gap-3 items-center">
                    <form action="{{ route('posts.like', $post) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded">
                            @if($post->userliked->contains(auth()->id()))
                                Unlike
                            @else
                                Like
                            @endif
                        </button>
                    </form>
                </div>

                <div class="mt-6 border-t pt-4">
                    <h3 class="font-semibold mb-2">Comments</h3>
                    @if($post->comments->isEmpty())
                        <p class="text-sm text-gray-600">No comments yet.</p>
                    @else
                        <ul class="space-y-3">
                            @foreach($post->comments as $comment)
                                <li class="p-3 bg-gray-50 rounded">
                                    <p class="text-sm text-gray-800">{{ $comment->comment }}</p>
                                    <p class="text-xs text-gray-500">by {{ $comment->user->name }} · {{ $comment->created_at->diffForHumans() }}</p>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <form action="{{ route('posts.comments.store', $post) }}" method="POST" class="mt-4">
                        @csrf
                        <textarea name="comment" rows="3" class="w-full border rounded p-2" placeholder="Write a comment..."></textarea>
                        @error('comment')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <button type="submit" class="mt-2 px-4 py-2 bg-green-600 text-white rounded">Post Comment</button>
                    </form>
                </div>
            </article>
        @empty
            <p>No posts yet. Create the first one.</p>
        @endforelse
    </div>
@endsection