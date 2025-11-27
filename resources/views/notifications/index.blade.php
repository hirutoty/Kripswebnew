@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-0">Notifikasi</h1>
            <p class="text-muted">Anda memiliki {{ $notifications->count() }} notifikasi belum dibaca.</p>
        </div>
        <form id="clear-all-form" action="{{ route('notifications.clear') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger" {{ $notifications->isEmpty() ? 'disabled' : '' }}>
                <i class="bi bi-trash me-2"></i>Bersihkan Semua
            </button>
        </form>
    </div>

    <form id="delete-selected-form" action="{{ route('notifications.delete') }}" method="POST">
        @csrf
        <div class="d-flex justify-content-end align-items-center mb-3">
            <div class="form-check me-3">
                <input class="form-check-input" type="checkbox" id="select-all-checkbox">
                <label class="form-check-label" for="select-all-checkbox">Pilih Semua</label>
            </div>
            <button type="submit" id="delete-selected-btn" class="btn btn-danger" style="display: none;">
                Hapus yang Dipilih
            </button>
        </div>

        <div class="list-group">
            @if($notifications->isEmpty())
                <div class="text-center py-5 border rounded bg-light">
                    <i class="bi bi-bell-slash" style="font-size: 4rem;"></i>
                    <h4 class="mt-3">Tidak ada notifikasi</h4>
                    <p class="text-muted">Semua aktivitas Anda akan muncul di sini.</p>
                </div>
            @else
                @foreach($notifications as $key => $notification)
                    @php
                        $typeClass = '';
                        $icon = 'bi-info-circle-fill';
                        switch ($notification['type']) {
                            case 'success':
                                $typeClass = 'border-success';
                                $icon = 'bi-check-circle-fill text-success';
                                break;
                            case 'error':
                                $typeClass = 'border-danger';
                                $icon = 'bi-x-circle-fill text-danger';
                                break;
                            default:
                                $typeClass = 'border-info';
                                $icon = 'bi-info-circle-fill text-info';
                                break;
                        }
                    @endphp
                    <label class="list-group-item list-group-item-action d-flex align-items-center border-start-0 border-end-0 border-top-0 border-3 {{ $typeClass }}" for="notif-check-{{$key}}">
                        <i class="bi {{ $icon }} fs-4 me-3"></i>
                        <div class="flex-grow-1">
                            {{ $notification['message'] }}
                            @if(isset($notification['time']))
                                <small class="text-muted d-block">{{ \Carbon\Carbon::parse($notification['time'])->diffForHumans() }}</small>
                            @endif
                        </div>
                        <input class="form-check-input notification-checkbox" type="checkbox" name="notification_ids[]" value="{{ $key }}" id="notif-check-{{$key}}">
                    </label>
                @endforeach
            @endif
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAllCheckbox = document.getElementById('select-all-checkbox');
        const deleteSelectedBtn = document.getElementById('delete-selected-btn');
        const notificationCheckboxes = document.querySelectorAll('.notification-checkbox');

        function toggleDeleteButton() {
            const anyChecked = Array.from(notificationCheckboxes).some(cb => cb.checked);
            deleteSelectedBtn.style.display = anyChecked ? 'block' : 'none';
        }

        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                notificationCheckboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
                toggleDeleteButton();
            });
        }

        notificationCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                if (!this.checked) {
                    selectAllCheckbox.checked = false;
                }
                toggleDeleteButton();
            });
        });

        // Initial check
        toggleDeleteButton();
    });
</script>
@endpush