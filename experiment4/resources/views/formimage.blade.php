<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Simple Contact Form</title>
  <style>
    :root{
      --bg: #f5f7fb;
      --card: #ffffff;
      --accent: #4f46e5;
      --muted: #6b7280;
      --success: #10b981;
      --radius: 12px;
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    }

    html,body{height:100%;}
    body{
      margin:0;
      background:linear-gradient(180deg,var(--bg),#eef2ff 60%);
      display:flex;
      align-items:center;
      justify-content:center;
      padding:32px;
      color:#111827;
    }

    .card{
      width:100%;
      max-width:520px;
      background:var(--card);
      border-radius:var(--radius);
      box-shadow:0 8px 30px rgba(17,24,39,0.06);
      padding:28px;
    }

    h1{
      margin:0 0 8px 0;
      font-size:20px;
      letter-spacing:-0.2px;
    }
    p.lead{
      margin:0 0 18px 0;
      color:var(--muted);
      font-size:14px;
    }

    form{
      display:grid;
      gap:12px;
    }

    .field{
      display:flex;
      flex-direction:column;
    }
    label{
      font-size:13px;
      margin-bottom:6px;
      color:#374151;
    }

    input[type="text"], 
    input[type="email"], 
    input[type="file"],
    textarea{
      padding:12px 14px;
      border-radius:10px;
      border:1px solid #e6e9ef;
      background:linear-gradient(180deg,#fff,#fbfdff);
      outline:none;
      font-size:14px;
      transition:box-shadow .15s ease, border-color .15s ease;
    }
    input:focus, textarea:focus{
      border-color: rgba(79,70,229,0.9);
      box-shadow:0 6px 18px rgba(79,70,229,0.08);
    }

    .actions{
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:12px;
      margin-top:6px;
    }

    button{
      background:var(--accent);
      color:white;
      padding:10px 14px;
      border-radius:10px;
      border:0;
      font-weight:600;
      cursor:pointer;
      box-shadow:0 6px 18px rgba(79,70,229,0.12);
    }
    button:active{transform:translateY(1px)}

    .note{font-size:13px;color:var(--muted)}

    /* small responsive tweak */
    @media (max-width:420px){
      .card{padding:18px}
      button{width:100%}
      .actions{flex-direction:column;align-items:stretch}
    }
  </style>
</head>
<body>
  <main class="card" role="main">
    <h1>Contact Us</h1>
  
@if(session('success'))
  <div style="color:green; margin-bottom:10px;">
      {{ session('success') }}
  </div>
@endif

    <form id="contactForm" action="{{route('form.submit')}}" method="post" enctype="multipart/form-data">
     @csrf
      <div class="field">
        <label for="name">Full name</label>
        <input id="name" name="name" type="text" placeholder="Your full name" required />
      </div>

      <div class="field">
        <label for="email">Email address</label>
        <input id="email" name="email" type="email" placeholder="you@example.com" required />
      </div>

      <div class="field">
        <label for="message">Message (optional)</label>
        <textarea id="message" name="message" rows="4" placeholder="Say hi..."></textarea>
      </div>

      <!-- New image upload field -->
      <div class="field">
        <label for="image">Upload an image (optional)</label>
        <input id="image" name="image" type="file" accept="image/*" />
      </div>

      <div class="actions">
        <button type="submit">Send message</button>
        <p class="note">We'll never share your info.</p>
      </div>
    </form>
  </main>
</body>
</html>
