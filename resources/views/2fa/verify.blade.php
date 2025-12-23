<form method="POST" action="/2fa">
@csrf
<input name="code" placeholder="Authenticator code">
<button>Verify</button>
</form>
