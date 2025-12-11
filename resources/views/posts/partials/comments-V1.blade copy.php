<div class="border p-3 rounded mb-3">
    <h2>Comments</h2>
    
    <div class="mt-3 d-flex gap-2">

        <!--Add Comment  -->
        <form action="{{ route('comments.store', $post->id) }}" 
                method="POST" 
                style=" margin-top:10px">
                @csrf
                <textarea name="comment" rows="2" placeholder="Add a comment..." required></textarea>
                <button type="submit">Add Comment</button>
        </form>

        <!-- show Comments -->
        @forelse($comments as $comment)
            <!-- <div style="margin-left: {{ $level * 25 }}px; margin-top:15px;"> -->
                <p>
                    <strong>By:</strong> 
                        {{ $comment->user->name?? 'guest'}} 
                </p>
                <p>{{ $comment->comment }}</p>
                <button onclick="document.getElementById('edit-{{ $comment->id }}').style.display='block'">
                    Edit
                </button>

                {{-- Edit Comments --}}
            <form action="{{ route('comments.update', $comment->id) }}"
                method="POST"
                id="edit-{{ $comment->id}}"
                style="display:none;">
                @csrf
                @method('PUT')
                <textarea name="comment" rows="2" value="comment" required></textarea>
                    <button type="submit" class="btn btn-danger btn-sm">save</button>
                </form>

                {{-- Delete Comments --}}
                <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" style="display:inline-block;">
                @csrf
                @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>

                <!--Reply button  -->
                <button onclick="document.getElementById('reply-{{ $comment->id }}').style.display='block'">
                    Reply
                </button>

                <!-- Add Reply   -->
                <form action="{{ route('comments.store', $comment->post_id) }}" 
                    method="POST" 
                    id="reply-{{ $comment->id }}" 
                    style=" display:none; margin-top:10px">
                    @csrf
                    <textarea name="comment" rows="2" required></textarea>
                    <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                    <button type="submit">Add Reply</button>
                </form>
            
                {{-- Show Replies --}}
                @forelse ($comment->replies as $reply)
                    {{-- @include('posts.partials.comment', ['comment' => $reply]) --}}
                    <p>
                    <strong>By:</strong> 
                        {{ $reply->user->name?? 'guest'}} 
                    </p>
                    
                    <p>{{ $reply->comment }}</p>
                    <button onclick="document.getElementById('editReply-{{ $comment->id }}').style.display='block'">
                    Edit
                    </button>
                    
                    <form action="{{ route('comments.update', $reply->id) }}"
                        method="POST" 
                        id="editReply-{{ $comment->id }}"
                        style="display:none;">
                        @csrf
                        <textarea name="comment" rows="2" required></textarea>
                        @method('PUT')
                            <button type="submit" class="btn btn-danger btn-sm">save</button>
                        </form>
                        <form action="{{ route('comments.destroy', $reply->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                @empty
                    <p  style=" display:none; margin-top:10px"> No replies yet!</p>
                @endforelse
            @empty
                    <p> No Comments yet!</p>
            <!-- </div> -->
        @endforelse
    </div>
</div>
