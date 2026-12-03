@php($other = app()->isLocale('ar') ? 'fr' : 'ar')
<a href="{{ route('locale', $other) }}" class="{{ $class }}" lang="{{ $other }}">{{ $other === 'ar' ? 'العربية' : 'Français' }}</a>
