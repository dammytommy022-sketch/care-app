<h2>Welcome to the Care System</h2>

<p>Hello {{ $user->name }},</p>

<p>Your account has been created.</p>

<p><strong>Email:</strong> {{ $user->email }}</p>
<p><strong>Temporary Password:</strong> {{ $password }}</p>

<p>
Click below to complete your profile:
</p>

<p>
<a href="{{ $url }}">{{ $url }}</a>
</p>

<p>This link will expire in 24 hours.</p>

<p>Please login and change your password immediately.</p>
