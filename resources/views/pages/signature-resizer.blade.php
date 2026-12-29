@extends('layouts.app')
@section('content')
@include('partials.application-image-tool', ['toolTitle' => 'Signature Resizer', 'toolSlug' => 'signature-resizer', 'width' => 600, 'height' => 200, 'limit' => 20])
@endsection
@push('scripts')<script src="{{ asset('js/application-image.js') }}?v=2" defer></script>@endpush
