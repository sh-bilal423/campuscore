<?php require_once '../db.php'; if(!empty($_SESSION['tid'])) go(BASE_URL.'/teacher/dashboard.php'); ?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Teacher Login — CampusCore</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Poppins',sans-serif;background:#051c14;min-height:100vh;display:flex;align-items:center;justify-content:center}
body::before{content:'';position:fixed;inset:0;background:radial-gradient(ellipse at 30% 40%,rgba(16,185,129,.18),transparent 60%);pointer-events:none}
.card{background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:22px;padding:44px 38px;width:400px;max-width:95vw;position:relative;z-index:1}
.logo{text-align:center;margin-bottom:28px}
.badge{display:inline-block;background:rgba(16,185,129,.15);border:1px solid rgba(16,185,129,.3);color:#6ee7b7;padding:5px 13px;border-radius:20px;font-size:.7rem;font-weight:600;text-transform:uppercase;letter-spacing:.1em;margin-bottom:12px}
.logo h1{font-size:1.45rem;font-weight:800;color:#fff}.logo p{color:rgba(255,255,255,.38);font-size:.8rem;margin-top:2px}
.hint{background:rgba(255,255,255,.04);border-radius:7px;padding:8px 12px;font-size:.73rem;color:rgba(255,255,255,.4);text-align:center;margin-bottom:16px}.hint b{color:rgba(255,255,255,.7)}
.fg{margin-bottom:14px}.fg label{display:block;font-size:.74rem;color:rgba(255,255,255,.52);margin-bottom:4px}
.fc{width:100%;padding:10px 12px;background:rgba(255,255,255,.07);border:1.5px solid rgba(255,255,255,.1);border-radius:8px;color:#fff;font-family:'Poppins',sans-serif;font-size:.87rem;transition:.2s}
.fc:focus{outline:none;border-color:#10b981}.fc::placeholder{color:rgba(255,255,255,.26)}
.btn{width:100%;padding:12px;background:#10b981;color:#fff;border:none;border-radius:8px;font-family:'Poppins',sans-serif;font-size:.9rem;font-weight:700;cursor:pointer;transition:.2s}.btn:hover{background:#059669}.btn:disabled{opacity:.6;cursor:not-allowed}
.msg{padding:9px 12px;border-radius:8px;font-size:.78rem;margin-bottom:12px;display:none}
.aok{background:rgba(16,185,129,.15);border:1px solid rgba(16,185,129,.3);color:#6ee7b7}
.aerr{background:rgba(239,68,68,.15);border:1px solid rgba(239,68,68,.3);color:#fca5a5}
.back{display:block;text-align:center;margin-top:16px;color:rgba(255,255,255,.32);font-size:.77rem;text-decoration:none;transition:.2s}.back:hover{color:rgba(255,255,255,.65)}
</style></head><body>
<div class="card">
  <div class="logo"><div class="badge"><i class="fa fa-chalkboard-teacher"></i> Teacher Portal</div><h1>🎓 CampusCore</h1><p>Faculty Management System</p></div>
  <div class="hint">Demo: <b>ahmed@campuscore.com</b> / <b>teacher123</b></div>
  <div class="msg aok" id="ok"></div><div class="msg aerr" id="err"></div>
  <form id="frm">
    <div class="fg"><label>Teacher Email</label><input type="email" class="fc" name="email" placeholder="teacher@campuscore.com" required></div>
    <div class="fg"><label>Password</label><input type="password" class="fc" name="password" placeholder="Password" required></div>
    <button type="submit" class="btn" id="btn"><i class="fa fa-sign-in-alt"></i> Login as Teacher</button>
  </form>
  <a href="<?=BASE_URL?>/index.php" class="back">← Back to Student Portal</a>
</div>
<script>
$('#frm').on('submit',function(e){
  e.preventDefault();const btn=$('#btn');
  btn.prop('disabled',true).html('<i class="fa fa-spinner fa-spin"></i> Logging in...');
  $.post('actions.php',$(this).serialize()+'&action=login',function(r){
    if(r.ok){$('#ok').html('✓ '+r.msg).show();setTimeout(()=>location.href=r.url,500);}
    else{$('#err').html(r.msg).show();btn.prop('disabled',false).html('<i class="fa fa-sign-in-alt"></i> Login as Teacher');}
  },'json').fail(()=>{$('#err').html('Server error. Is XAMPP running?').show();btn.prop('disabled',false).html('<i class="fa fa-sign-in-alt"></i> Login as Teacher');});
});
</script></body></html>
