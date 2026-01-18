{{-- <div class="container-xl mt-2"> --}}
    {{-- @foreach($alerts->where('is_pin', true) as $alert) --}}
        {{-- <div class="alert alert-azure" style="color:#0d3d9e"> --}}
            {{-- <ul class="list-unstyled"> --}}
                {{-- <li class="list-alerts"><span class="status-dot status-dot-animated status-teal"></span> {!! $alert->content !!}</li> --}}
            {{-- </ul> --}}
        {{-- </div> --}}
    {{-- @endforeach --}}
{{-- </div> --}}
{{-- Modal Notifications --}}
@foreach($alerts->where('is_pin', true) as $alert)
    <div class="modal modal-blur fade" id="modal-notification-{{ $alert->id }}" tabindex="-1" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="modal-status bg-azure"></div>
                <div class="modal-body text-center py-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-azure icon-lg" width="48" height="48" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M10 5a2 2 0 0 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6"></path>
                        <path d="M9 17v1a3 3 0 0 0 6 0v-1"></path>
                    </svg>
                    
                    <h3 class="text-azure">Thông báo quan trọng</h3>
                    
                    <div class="text-start mt-3" style="color:#0d3d9e">
                        <div class="d-flex align-items-start">
                            <span class="status-dot status-dot-animated bg-teal me-2 mt-1"></span>
                            <div class="flex-fill">{!! $alert->content !!}</div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn" data-bs-dismiss="modal">Đóng</button>
                    <button type="button" class="btn btn-azure" data-bs-dismiss="modal">Đã hiểu</button>
                </div>
            </div>
        </div>
    </div>
@endforeach
{{-- @push('scripts') --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Đảm bảo Bootstrap đã load xong
        if (typeof bootstrap === 'undefined') {
            //console.error('Bootstrap chưa được load!');
            return;
        }
        
        function hasSeenNotification(alertId) {
            const seenTime = localStorage.getItem('notification_seen_' + alertId);
            if (!seenTime) return false;
            
            const currentTime = new Date().getTime();
            const timeDiff = currentTime - parseInt(seenTime);
            const twoHours = 2 * 60 * 60 * 1000; 
            
            if (timeDiff > twoHours) {
                localStorage.removeItem('notification_seen_' + alertId);
                return false;
            }
            
            return true;
        }
        
        function markNotificationAsSeen(alertId) {
            const currentTime = new Date().getTime();
            localStorage.setItem('notification_seen_' + alertId, currentTime.toString());
        }
        
        // Thu thập danh sách các alert chưa xem
        const unseenAlerts = [];
        @foreach($alerts->where('is_pin', true) as $alert)
            if (!hasSeenNotification({{ $alert->id }})) {
                const element = document.getElementById('modal-notification-{{ $alert->id }}');
                if (element) {
                    unseenAlerts.push({
                        id: {{ $alert->id }},
                        element: element
                    });
                }
            }
        @endforeach
        
        // Debug: Xem có bao nhiêu modal chưa xem
        //console.log('Số modal chưa xem:', unseenAlerts.length);
        
        // Hiển thị modal tuần tự
        let currentIndex = 0;
        let currentModal = null;
        
        function showNextModal() {
            if (currentIndex >= unseenAlerts.length) {
                //console.log('Đã hiển thị hết modal');
                return; // Đã hiển thị hết
            }
            
            const alert = unseenAlerts[currentIndex];
            //console.log('Hiển thị modal ID:', alert.id);
            
            // Đợi một chút trước khi hiển thị modal tiếp theo
            setTimeout(function() {
                currentModal = new bootstrap.Modal(alert.element, {
                    backdrop: 'static', // Không cho đóng khi click backdrop
                    keyboard: false // Không cho đóng bằng ESC
                });
                
                // Lắng nghe sự kiện đóng modal
                alert.element.addEventListener('hidden.bs.modal', function() {
                    //console.log('Đã đóng modal ID:', alert.id);
                    markNotificationAsSeen(alert.id);
                    currentModal = null;
                    currentIndex++;
                    showNextModal(); // Hiển thị modal tiếp theo
                }, { once: true }); // Chỉ lắng nghe 1 lần
                
                currentModal.show();
            }, 80); // Delay 80ms giữa các modal
        }
        
        // Bắt đầu hiển thị modal đầu tiên
        if (unseenAlerts.length > 0) {
            showNextModal();
        }
    });
</script>
{{-- @endpush --}}