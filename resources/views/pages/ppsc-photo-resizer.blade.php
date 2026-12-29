@extends('layouts.app')
@section('content')
@include('partials.application-image-tool', ['toolTitle' => 'PPSC Photo Resizer', 'toolSlug' => 'ppsc-photo-resizer', 'width' => 420, 'height' => 540, 'limit' => 50])
@endsection
@push('scripts')<script src="{{ asset('js/application-image.js') }}?v=2" defer></script>@endpush
