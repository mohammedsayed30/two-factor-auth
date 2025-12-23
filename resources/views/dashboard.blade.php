<h1>Dashboard</h1>

@if(!auth()->user()->google2fa_enabled)
    <a href="/2fa/enable">Enable 2FA</a>
@endif

<form method="POST" action="/logout">
@csrf
<button>Logout</button>
</form>
