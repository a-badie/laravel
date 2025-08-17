
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>edit user</title>
  <style>
    :root{
      --bg1:#0f172a;
      --bg2:#1e293b;
      --card:#0b1220cc;
      --muted:#94a3b8;
      --text:#e2e8f0;
      --primary:#6366f1;
      --primary-2:#8b5cf6;
      --ring:#a5b4fc;
      --danger:#ef4444;
      --ok:#10b981;
    }
    *{box-sizing:border-box}
    body{
      margin:0; min-height:100svh; display:grid; place-items:center;
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Noto Kufi Arabic", "Cairo", sans-serif;
      color:var(--text);
      background:
        radial-gradient(1200px 600px at 10% -10%, #1f2937 0%, transparent 60%),
        radial-gradient(1000px 600px at 110% 110%, #111827 0%, transparent 60%),
        linear-gradient(135deg, var(--bg1), var(--bg2));
    }
    .wrap{
      width:min(92vw, 420px);
    }
    .brand{
      display:flex; align-items:center; gap:.8rem; margin-bottom:1.2rem;
      justify-content:center;
    }
    .logo{
      width:42px; height:42px; border-radius:12px;
      background: conic-gradient(from 180deg, var(--primary), var(--primary-2), var(--primary));
      box-shadow:0 10px 30px #00000044, inset 0 0 20px #ffffff12;
    }
    .title{
      font-weight:800; letter-spacing:.3px; font-size:1.05rem; color:#c7d2fe;
    }
    .card{
      background: var(--card);
      backdrop-filter: blur(12px);
      border:1px solid #ffffff14;
      border-radius:20px;
      padding:22px;
      box-shadow:
        0 20px 60px #00000066,
        inset 0 1px 0 #ffffff16;
    }
    form{ display:grid; gap:14px; }
    label{
      display:block; font-size:.88rem; color:#cbd5e1; margin-bottom:6px;
    }
    .field{
      position:relative;
    }
    input{
      width:100%; padding:14px 14px; padding-left:44px;
      border-radius:14px; border:1px solid #ffffff1a;
      background:#0b1220aa; color:var(--text);
      outline:none; transition:.2s border-color, .2s box-shadow;
      caret-color: var(--ring);
    }
    input::placeholder{ color:#94a3b87f }
    input:focus{
      border-color:var(--ring);
      box-shadow:0 0 0 4px #6366f11f, 0 0 0 1px #a5b4fc40 inset;
    }
    .submit{
      appearance:none; border:none; cursor:pointer; width:100%;
      padding:14px 16px; border-radius:14px;
      font-weight:700; letter-spacing:.2px;
      background: linear-gradient(135deg, var(--primary), var(--primary-2));
      color:white; box-shadow: 0 10px 30px #00000055;
      transition: transform .06s ease, filter .2s ease;
    }
    .submit:active{ transform: translateY(1px) }
    @media (prefers-reduced-motion:no-preference){
      .card{ animation: pop .35s ease both }
      @keyframes pop{ from{ transform: translateY(6px) scale(.98); opacity:.0 } to{ transform:none; opacity:1 } }
    }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="brand">
      <div class="logo" aria-hidden="true"></div>
      <div class="title">edit user</div>
    </div>

    <div class="card">

      <form method="POST" action="{{ route('register.update',$dataID->id) }}" >
        @csrf
        @method('put')
        <!-- الاسم -->
        <div>
          <label for="name">الاسم</label>
          <div class="field">
            <input id="name" name="name" value="{{$dataID->name}}" type="text"/>
          </div>
        </div>

        <!-- البريد الإلكتروني -->
        <div>
          <label for="email">البريد الإلكتروني</label>
          <div class="field">
            <input id="email" name="email" value="{{$dataID->email}}" type="email" inputmode="email" />
          </div>
        </div>

        <!-- كلمة المرور -->
        <div>
          <label for="password">كلمة المرور</label>
          <div class="field">
            <input id="password" name="password" type="password" />
          </div>
        </div>

        <div>
          <button type="submit" class="submit">Update</button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
