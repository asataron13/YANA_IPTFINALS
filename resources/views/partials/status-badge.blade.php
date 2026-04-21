@php
    $classes = [
        'pending' => 'warning text-dark',
        'approved' => 'success',
        'rejected' => 'danger',
    ];
@endphp

<span class="badge bg-{{ $classes[$status] ?? 'secondary' }} badge-status text-uppercase">{{ $status }}</span>
