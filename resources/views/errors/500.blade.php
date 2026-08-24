@php // отправим уведомление разработчику
	try {
		$dev = App\Models\User::find(1);
		if ($dev) {
			$userId = Auth::user()->id ?? null;
			$text = 'Error 500! Check logs! 
	UserID='.$userId.'
	Current URL='.url()->current();
			$dev->notify(new App\Notifications\CommonNotification($text));
		}
	} catch (\Throwable $e) {
		\Log::error('Failed to notify developer about 500 error: '.$e->getMessage());
	}
@endphp

@extends('layout')
@section('content')
	<h1>Сталася помилка</h1>

	<a href="/">← На головну</a>
@endsection
