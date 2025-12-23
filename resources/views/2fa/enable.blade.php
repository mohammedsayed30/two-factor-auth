<h1>Enable Two-Factor Authentication</h1>

@if(isset($qrCode))
    <p>Scan this QR code with your TOTP Authenticator app (Google Authenticator, Authy, etc.)</p>
    <img src="{{ $qrCode }}" alt="Scan QR Code">

    <p>Or enter this secret manually in your app: <strong>{{ $secret }}</strong></p>

    <form method="POST" action="/2fa/confirm">
        @csrf
        <input type="text" name="code" placeholder="Enter 6-digit code" required>
        <button type="submit">Confirm</button>
    </form>
@else
    <form method="POST" action="/2fa/enable">
        @csrf
        <button type="submit">Enable 2FA</button>
    </form>
@endif
