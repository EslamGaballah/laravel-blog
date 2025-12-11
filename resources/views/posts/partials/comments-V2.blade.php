<div class="border p-3 rounded mb-3">
   
    @php
    //  Default level = 0 
        $level = $level ?? 0;
    @endphp

    <div style="margin-left: {{ $level * 20 }}px; margin-top:15px;">
        <p>
            <strong>By: {{ $comment->user->name?? 'guest'}} </strong> 
                <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>   
        </p>
        <p>{{ $comment->comment }}</p>

        {{-- Edit Comments --}}
        <button onclick="document.getElementById('edit-{{ $comment->id }}').style.display='block'">
            Edit
        </button>

    <form action="{{ route('comments.update', $comment->id) }}"
        method="POST"
        id="edit-{{ $comment->id}}"
            style="display:none;">
        @csrf
        @method('PUT')
        <textarea name="comment" rows="2" value="comment" required>{{ $comment->comment }}</textarea>
            <button type="submit" >Save</button>
        </form>

        {{-- Delete Comments --}}
        <form action="{{ route('comments.destroy', $comment->id) }}"
                method="POST" 
                style="display:inline-block;">
        @csrf
        @method('DELETE')
            <button type="submit" >Delete</button>
        </form>

        <!--Reply button  -->
        <button onclick="document.getElementById('reply-{{ $comment->id }}').style.display='block'">
            Reply
        </button>

        <!-- Add Reply   -->
        <form action="{{ route('comments.store', $comment->post_id) }}" 
            method="POST" 
            id="reply-{{ $comment->id }}" 
            style="display:none;">
            @csrf
            <textarea name="comment" rows="2" required></textarea>
            <input type="hidden" name="parent_id" value="{{ $comment->id }}">
            {{-- for nested comments --}}
                <input type="hidden" name="post_id" value="{{ $comment->post_id }}">
            <button type="submit">Add Reply</button>
        </form>
    
        {{-- Show Nested Replies --}}
        @foreach ($comment->replies as $reply)
            @include('posts.partials.comments-V2', [
                'comment' => $reply,
                'level' => $level + 1
                ]) 
        @endforeach   
        
               
</div>
