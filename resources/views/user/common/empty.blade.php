{{-- resources/views/user/common/empty.blade.php --}}
<div class="card">
    <div class="card-body">
        <div class="empty p-0">
            <div class="empty-img">
                <svg xmlns="http://www.w3.org/2000/svg" style="width: 100px; height: 100px" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" class="icon icons-tabler-filled icon-tabler-mood-empty">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                    <path d="M17 3.34a10 10 0 1 1 -14.995 8.984l-.005 -.324l.005 -.324a10 10 0 0 1 14.995 -8.336zm-2 10.66h-6l-.117 .007a1 1 0 0 0 0 1.986l.117 .007h6l.117 -.007a1 1 0 0 0 0 -1.986l-.117 -.007zm-5.99 -5l-.127 .007a1 1 0 0 0 0 1.986l.117 .007l.127 -.007a1 1 0 0 0 0 -1.986l-.117 -.007zm6 0l-.127 .007a1 1 0 0 0 0 1.986l.117 .007l.127 -.007a1 1 0 0 0 0 -1.986l-.117 -.007z"></path>
                </svg>
            </div>
            <p class="empty-title">{{ $title ?? 'Không có dữ liệu' }}</p>
            @if(isset($description))
                <p class="empty-subtitle text-secondary">
                    {{ $description }}
                </p>
            @endif
            @if(isset($button) && isset($href))
                <div class="empty-action">
                    <a href="{{ $href }}" class="btn btn-success">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        {{ $button }}
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>