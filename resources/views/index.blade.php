<h1>All Articles List</h1>

{{-- Loop through each item in the $articles Collection --}}
@foreach ($articles as $article)
    
    {{-- Display the Article Name --}}
    <h2>{{ $article->name }}</h2>
    {{-- Display the Article Details/Description --}}
    <p>{{ $article->details }}</p>

    {{-- Access the Comments related to this Article --}}
    @if ($article->comments->isNotEmpty())
        {{-- Display the total count of comments --}}
        <h4>Comments ({{ $article->comments->count() }}):</h4>
        <ul>
            {{-- Loop through each comment for the current article --}}
            @foreach ($article->comments as $comment)
                <li>
                    {{-- Display the commenter's name and comment details --}}
                    <strong>{{ $comment->name }}:</strong> 
                    {{ $comment->details ?? 'No details available' }} 
                </li>
            @endforeach
        </ul>
    @else
        {{-- Message if no comments exist for the article --}}
        <p>There are no comments for this article.</p>
    @endif
    
    {{-- Separator line between articles --}}
    <hr>
    
@endforeach