<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Verify Login - CyberShield</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}body{font-family:Arial,Helvetica,sans-serif;background:#f4f7fb;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}.container{width:100%;max-width:430px}.card{background:#fff;border-radius:18px;padding:30px 25px;box-shadow:0 10px 35px rgba(0,0,0,.10);text-align:center}.logo{width:65px;height:65px;margin:0 auto 18px;border-radius:16px;background:#1e3a8a;color:#fff;display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:bold}h1{font-size:24px;color:#172033;margin-bottom:8px}.subtitle{color:#64748b;font-size:14px;line-height:1.6;margin-bottom:25px}.login-box{background:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;padding:18px;text-align:left;margin-bottom:22px}.login-box h2{font-size:14px;color:#475569;margin-bottom:15px}.detail{margin-bottom:12px}.detail:last-child{margin-bottom:0}.label{display:block;font-size:11px;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px}.value{font-size:14px;color:#1e293b;font-weight:600;word-break:break-word}.role-badge{display:inline-block;padding:5px 10px;border-radius:999px;background:#dbeafe;color:#1d4ed8;font-size:12px;font-weight:700}.warning{background:#fff7ed;border:1px solid #fed7aa;color:#9a3412;border-radius:12px;padding:13px;font-size:13px;line-height:1.5;margin-bottom:20px;text-align:left}.approve-btn{width:100%;border:none;border-radius:12px;background:#1e3a8a;color:#fff;padding:14px;font-size:15px;font-weight:700;cursor:pointer}.approve-btn:hover{background:#172f70}.approve-btn:disabled{background:#94a3b8;cursor:not-allowed}.cancel-link{display:block;margin-top:15px;color:#64748b;font-size:13px;text-decoration:none}.cancel-link:hover{color:#1e3a8a}.error-box{background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;border-radius:12px;padding:15px;font-size:14px;line-height:1.5;text-align:left}.security-note{margin-top:20px;color:#94a3b8;font-size:11px;line-height:1.5}
</style>
</head><body><div class="container"><div class="card"><div class="logo">CS</div>
@if(isset($error) && $error)
<h1>QR Verification</h1><div class="error-box">{{ $error }}</div><div class="security-note">For your security, this QR verification request cannot be reused.</div>
@else
<h1>Verify Your Account</h1><p class="subtitle">Please check the account information below. Only continue if these details belong to you and you initiated this CyberShield login.</p>
<div class="login-box"><h2>Account Information</h2>
<div class="detail"><span class="label">Full Name</span><span class="value">{{ $user->name }}</span></div>
<div class="detail"><span class="label">Email Address</span><span class="value">{{ $user->email }}</span></div>
<div class="detail"><span class="label">Role</span><span class="role-badge">{{ $user->role === 'admin' ? 'Administrator' : 'Employee' }}</span></div>
<div class="detail"><span class="label">Verification</span><span class="value">First-time account ownership verification</span></div>
<div class="detail"><span class="label">Requested</span><span class="value">{{ $challenge->created_at->format('d M Y, h:i A') }}</span></div>
</div>
<div class="warning"><strong>Security check:</strong><br>Press Verify only if you are currently signing in to CyberShield on the computer that displayed this QR code.</div>
<form method="POST" action="{{ route('qr.approve', $challenge->token) }}" id="approveForm">@csrf<button type="submit" class="approve-btn" id="approveButton">Verify Account</button></form>
<a href="{{ route('login') }}" class="cancel-link">Cancel</a><div class="security-note">This verification request is temporary and can only be used once.</div>
@endif
</div></div><script>const f=document.getElementById('approveForm');const b=document.getElementById('approveButton');if(f&&b){f.addEventListener('submit',()=>{b.disabled=true;b.textContent='Verifying...';});}</script></body></html>
