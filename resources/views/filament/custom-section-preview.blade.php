@php
  $type = $type ?? null;
  $imagePath = 'assets/images/admin-guidelines/Type';
@endphp

@if ($type)
  <div>
    <p>
      Template Preview — {{ "Type $type" }}
    </p>
    <img
      src="{{ asset($imagePath . $type . '.png') }}"
      alt="Template Type {{ $type }} Preview"
    >
  </div>
@endif
