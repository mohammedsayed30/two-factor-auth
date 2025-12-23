<form method="POST" action="/register">
@csrf
<input name="name" placeholder="Name">
<input name="email" placeholder="Email">
<input name="password" type="password">
<input name="password_confirmation" type="password">
<button>Register</button>
</form>
