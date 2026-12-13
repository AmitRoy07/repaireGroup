<ol class="space-y-3">
    @forelse($history as $change)
        <li>
            <time datetime="{{ $change->created_at->toIso8601String() }}">{{ $change->created_at->format('d M Y, H:i') }}</time>
            <div>{{ $change->from_status ? $change->from_status.' → ' : '' }}{{ $change->to_status }}</div>
            <div>{{ $change->user?->name ?? 'System' }}</div>
        </li>
    @empty
        <li>No status changes recorded.</li>
    @endforelse
</ol>
