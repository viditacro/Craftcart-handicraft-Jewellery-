<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Login • CraftCart</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root { --ink:#2a2826; --muted:#6b5e52; --gold:#c6a15b; --gold-deep:#a17a2f; --brown:#5a3f2e; }
    * { box-sizing:border-box; }
    body { margin:0; min-height:100vh; display:flex; justify-content:center; align-items:center; font-family:"Inter", system-ui, Arial, sans-serif; background:url("1.png") no-repeat center center fixed; background-size:cover; color:var(--ink); }
    .card { width:100%; max-width:420px; background:rgba(255,255,255,0.92); border-radius:18px; box-shadow:0 10px 30px rgba(0,0,0,.25); overflow:hidden; }
    .head { padding:1.2rem; border-bottom:1px solid #eee; display:flex; align-items:center; gap:.7rem; }
    .badge { width:36px; height:36px; border-radius:12px; background:conic-gradient(from 180deg,var(--gold),var(--gold-deep)); display:grid; place-items:center; color:#fff; font-weight:700; }
    .title { font-family:"Playfair Display", serif; font-size:1.25rem; color:var(--brown); }
    .form { padding:1.2rem; display:grid; gap:.8rem; }
    .input { padding:.75rem .9rem; border:1px solid #ccc; border-radius:12px; font:inherit; background:#fff; }
    .input:focus { border-color:var(--gold); box-shadow:0 0 0 3px rgba(198,161,91,.35); }
    .row { display:grid; grid-template-columns:1fr 1fr; gap:.6rem; }
    .btn { padding:.8rem 1rem; border-radius:12px; border:1px solid #ccc; background:#fff; cursor:pointer; font-weight:600; transition:all .2s; }
    .btn.primary { background:var(--brown); border-color:var(--brown); color:#fff; }
    .btn.primary:hover { background:#a17a2f; }
    .meta { color:var(--muted); font-size:.85rem; text-align:center; min-height:1.4em; }
    a { color:var(--brown); text-decoration:none; } a:hover { text-decoration:underline; }
    .help { font-size:.8rem; color:var(--muted); }
  </style>
</head>
<body>
  <div class="card">
    <div class="head">
      <div class="badge">CC</div>
      <div class="title">Sign in to CraftCart</div>
    </div>

    <form class="form" id="loginForm" onsubmit="return false;">
      <input class="input" id="name" placeholder="Full Name" required/>
      <input class="input" id="email" placeholder="Email" type="email" required/>

      <!-- OTP field (hidden until after sending) -->
      <div id="otpWrap" style="display:none;">
        <input class="input" id="otp" placeholder="Enter 6-digit OTP"
               inputmode="numeric" pattern="[0-9]{6}" minlength="6" maxlength="6"/>
        <div class="help">OTP is valid for 5 minutes.</div>
      </div>

      <div class="row">
        <button type="button" class="btn" onclick="window.location.href='index.html'">Back</button>
        <button id="actionBtn" class="btn primary" type="button">Get OTP</button>
      </div>

      <div class="meta" id="metaMsg">
        By continuing you agree to our <a href="#">Terms</a> & <a href="#">Privacy</a>.
      </div>
    </form>
  </div>

  <script>
    const $ = sel => document.querySelector(sel);
    const btn = $('#actionBtn');
    const meta = $('#metaMsg');
    const otpWrap = $('#otpWrap');

    function setMsg(text){ meta.textContent = text; }

    async function post(url, data){
      const res = await fetch(url, {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: new URLSearchParams(data)
      });
      const text = await res.text();
      if (!res.ok) throw new Error(text || `HTTP ${res.status}`);
      return text;
    }

    btn.addEventListener('click', async ()=>{
      const name  = $('#name').value.trim();
      const email = $('#email').value.trim();
      if (!name || !email){ alert('Please enter your Name and Email.'); return; }

      const stage = btn.dataset.stage || 'request';

      if (stage === 'request'){
        btn.disabled = true; setMsg('Sending OTP...');
        try{
          const text = await post('request_otp.php', { name, email });
          if (text.toLowerCase().includes('otp sent')){
            otpWrap.style.display = 'block';
            btn.dataset.stage = 'verify';
            btn.textContent = 'Verify OTP';
            setMsg('OTP sent to your email. Check Inbox/Spam.');
            setTimeout(()=>$('#otp').focus(), 80);
          } else {
            alert(text); setMsg(text);
          }
        } catch(err){
          alert(err.message); setMsg(err.message);
        } finally {
          btn.disabled = false;
        }
      } else {
        const otp = $('#otp').value.trim();
        if (!/^\d{6}$/.test(otp)){ alert('Please enter a valid 6-digit OTP.'); return; }
        btn.disabled = true; setMsg('Verifying...');
        try{
          const text = await post('verify_otp.php', { otp });
          if (text.toLowerCase().includes('login successful')){
            localStorage.setItem('cc_user', JSON.stringify({ name, email }));
            window.location.href = 'dashboard.php';
          } else {
            alert(text); setMsg(text);
          }
        } catch(err){
          alert(err.message); setMsg(err.message);
        } finally {
          btn.disabled = false;
        }
      }
    });

    // Safety: warn if opened via Live Server
    if (location.port === "5500"){
      setMsg("Open with XAMPP: http://localhost/Craftcart/login.html (PHP won't run on Live Server).");
      alert("Open with XAMPP: http://localhost/Craftcart/login.html");
    }
  </script>
</body>
</html>
