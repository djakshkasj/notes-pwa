<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Admin Dashboard</title>

	<style>
		:root {
			--bg: #e9edf2;
			--surface: rgba(255, 255, 255, 0.92);
			--panel: rgba(255, 255, 255, 0.72);
			--text: #1f2631;
			--muted: #667085;
			--primary: #0f9d58;
			--accent-hue: 200; /* pick a single hue (change this number to adjust color) */
			--danger: #d92f2f;
			--shadow: 0 18px 40px rgba(15, 27, 79, 0.14);
		}

		* {
			box-sizing: border-box;
		}

		body {
			margin: 0;
			min-height: 100vh;
			font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
			background: radial-gradient(circle at top left, rgba(33, 83, 255, 0.25), transparent 52%),
						linear-gradient(180deg, #f3f8ff 0%, #e9edf2 45%, #f7f9fb 100%);
			display: flex;
			justify-content: center;
			align-items: center;
			padding: 24px;
			color: var(--text);
		}

		.dashboard {
			width: min(520px, 100%);
			background: var(--surface);
			border-radius: 28px;
			box-shadow: var(--shadow);
			overflow: hidden;
		}

		.dashboard__header {
			padding: 20px 24px;
			display: flex;
			justify-content: space-between;
			align-items: center;
			background: linear-gradient(90deg, hsl(var(--accent-hue), 85%, 62%), hsl(var(--accent-hue), 75%, 52%));
			border-bottom: 1px solid rgba(255,255,255,0.08);
			color: #ffffff;
		}

		.dashboard__header h1 {
			margin: 0;
			font-size: 1.1rem;
			font-weight: 700;
			color: #ffffff;
		}

		.dashboard__header small {
			display: block;
			color: rgba(255,255,255,0.9);
			margin-top: 2px;
			font-weight: 500;
		}

		.logout {
			border: 0;
			background: transparent;
			cursor: pointer;
			padding: 8px;
			border-radius: 14px;
			transition: background 150ms ease;
		}

		.logout:hover {
			background: var(--danger);
			color: #fff;
		}

		.card {
			padding: 20px 20px 22px;
			margin: 18px;
			border-radius: 20px;
			background: var(--panel);
			box-shadow: 0 15px 34px rgba(15, 27, 79, 0.12);
		}

		.field {
			display: flex;
			flex-direction: column;
			gap: 10px;
			margin-bottom: 14px;
		}

		.field input,
		.field textarea {
			width: 100%;
			padding: 12px 14px;
			border-radius: 18px;
			border: 1px solid rgba(102, 112, 133, 0.22);
			background: rgba(255, 255, 255, 0.84);
			font-size: 0.95rem;
			color: var(--text);
			outline: none;
			resize: vertical;
			transition: border-color 150ms ease, box-shadow 150ms ease;
		}

		.field input:focus,
		.field textarea:focus {
			border-color: rgba(15, 157, 88, 0.65);
			box-shadow: 0 0 0 3px rgba(15, 157, 88, 0.18);
		}

		textarea {
			min-height: 80px;
		}

		.btn {
			width: 100%;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 10px;
			padding: 13px 16px;
			border: none;
			border-radius: 18px;
			background: linear-gradient(90deg, var(--primary), #0f8b4f);
			color: white;
			font-weight: 600;
			font-size: 1rem;
			cursor: pointer;
			transition: transform 160ms ease, filter 160ms ease;
		}

		.btn:hover {
			transform: translateY(-1px);
			filter: brightness(1.05);
		}

		.btn--danger {
			background: rgba(217, 47, 47, 0.9);
		}

		.btn--danger:hover {
			filter: brightness(1.08);
		}

		.note_card {
			padding: 16px 16px 14px;
			border-radius: 18px;
			background: linear-gradient(180deg, rgba(255,255,255,0.95), rgba(255,255,255,0.9));
			box-shadow: 0 10px 30px rgba(15, 27, 79, 0.08);
			border-left: 6px solid hsla(var(--accent-hue), 80%, 50%, 0.18);
		}

		.note_card h2 {
			margin: 0 0 8px;
			font-size: 1rem;
			color: #1c2430;
		}

		.note_card p {
			margin: 0 0 14px;
			color: #3e4b5c;
			line-height: 1.4;
			font-size: 0.95rem;
		}

		.note_card form button {
			width: 100%;
		}

		.notes {
			padding: 0 18px 20px;
			display: grid;
			gap: 16px;
		}

		.note {
			padding: 16px 16px 14px;
			border-radius: 18px;
			background: rgba(255, 255, 255, 0.75);
			box-shadow: 0 10px 30px rgba(15, 27, 79, 0.08);
		}

		.note__header {
			display: flex;
			justify-content: space-between;
			align-items: flex-start;
			gap: 16px;
			margin-bottom: 10px;
		}

		.note__header h2 {
			margin: 0;
			font-size: 1rem;
			color: #1c2430;
		}

		.note__header button {
			border: none;
			border-radius: 14px;
			padding: 8px 10px;
			background: rgba(217, 47, 47, 0.1);
			color: var(--danger);
			cursor: pointer;
			font-weight: 600;
			font-size: 0.85rem;
			transition: background 120ms ease;
		}

		.note__header button:hover {
			background: rgba(217, 47, 47, 0.18);
		}

		.note p {
			margin: 0;
			color: #3e4b5c;
			line-height: 1.4;
			font-size: 0.95rem;
		}

		@media (max-width: 500px) {
			.dashboard {
				width: 100%;
				margin: 0;
			}

			.card {
				margin: 14px;
			}

			.dashboard__header {
				padding: 16px 18px;
			}
		}
	</style>
</head>
<body>
	<div class="dashboard">
		<header class="dashboard__header">
			<div>
				@php $user = auth()->user(); @endphp
				<h1>
					Hello, {{ $user?->name }}, these are all the notes and their authors
				</h1>
				<small>Quickly add or review notes.</small>
			</div>

			<form action="{{ route('logout') }}" method="POST">
				@csrf
				<button type="submit" class="logout" aria-label="Logout">Logout</button>
			</form>
		</header>

		@if(isset($notes) && count($notes) > 0)
			<div class="notes">
			@foreach($notes as $note)
				<div class="note_card">
						<h2>{{ $note->title }}</h2>
						<p>{{ $note->content }}</p>

						<small class="text-dark"><strong>Author:</strong> {{ $note->user->name ?? 'Unknown' }}</small>
				</div>
			@endforeach
			</div>
		@else
			<p style="padding:18px">No notes found.</p>
		@endif
	</div>
</body>
</html>
