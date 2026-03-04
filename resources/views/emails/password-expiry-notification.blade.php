<h2>Security Reminder</h2>
<p>The following password(s) are older than 60 days and should be updated for security purposes:</p>

<ul>
    @foreach($expiredPasswords as $password)
        <li>{{ $password->title }} - Last changed: {{ $password->last_changed_at ?? $password->created_at->format('d M, Y') }}</li>
    @endforeach
</ul>

<p>Please log in to your account and update these passwords as soon as possible.</p>
