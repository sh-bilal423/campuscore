<?php
require_once 'db.php';
if (!empty($_SESSION['sid'])) go(BASE_URL.'/student_dashboard.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>CampusCore — Smart University Portal</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--d:#080e1f;--b:#2563eb;--g:#10b981;--gold:#f59e0b;--r:#ef4444;--w:#fff}
body{font-family:'Poppins',sans-serif;background:var(--d);color:var(--w);min-height:100vh}
nav{position:fixed;top:0;left:0;right:0;z-index:100;background:rgba(8,14,31,.93);backdrop-filter:blur(10px);border-bottom:1px solid rgba(255,255,255,.07);padding:0 6%}
.nav-in{display:flex;align-items:center;justify-content:space-between;height:64px}
.logo{font-size:1.25rem;font-weight:800;color:var(--gold);text-decoration:none}
.nav-links{display:flex;gap:22px;list-style:none}
.nav-links a{color:rgba(255,255,255,.6);text-decoration:none;font-size:.85rem;font-weight:500;transition:.2s}
.nav-links a:hover{color:var(--gold)}
.nav-btns{display:flex;gap:8px}
.nb{padding:7px 18px;border-radius:7px;font-size:.82rem;font-weight:600;text-decoration:none;transition:.2s;cursor:pointer;border:none;font-family:'Poppins',sans-serif;color:var(--w)}
.nb-o{background:transparent;border:1.5px solid rgba(255,255,255,.2)}.nb-o:hover{border-color:var(--gold);color:var(--gold)}
.nb-s{background:var(--b)}.nb-s:hover{background:#1d4ed8}
.hero{min-height:100vh;display:flex;align-items:center;padding:100px 6% 60px;position:relative;overflow:hidden}
.hero::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse at 65% 45%,rgba(37,99,235,.22),transparent 60%),radial-gradient(ellipse at 20% 80%,rgba(16,185,129,.1),transparent 50%)}
.hg{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center;max-width:1200px;margin:0 auto;width:100%;position:relative}
.htag{display:inline-block;background:rgba(245,158,11,.12);border:1px solid rgba(245,158,11,.25);color:var(--gold);padding:5px 13px;border-radius:20px;font-size:.7rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;margin-bottom:16px}
.hero h1{font-size:2.8rem;font-weight:800;line-height:1.15;margin-bottom:14px}
.hero h1 span{color:var(--gold)}
.hero p{color:rgba(255,255,255,.52);line-height:1.8;font-size:.95rem;margin-bottom:26px}
.hbtns{display:flex;gap:10px;flex-wrap:wrap}
.hbp{background:var(--b);color:#fff;padding:11px 24px;border-radius:8px;font-size:.88rem;font-weight:600;text-decoration:none;transition:.2s;border:none;cursor:pointer;font-family:'Poppins',sans-serif}
.hbp:hover{background:#1d4ed8}
.hbs{background:transparent;border:1.5px solid rgba(255,255,255,.22);color:rgba(255,255,255,.7);padding:11px 24px;border-radius:8px;font-size:.88rem;text-decoration:none;transition:.2s}
.hbs:hover{border-color:#fff;color:#fff}
.hstats{display:flex;gap:24px;margin-top:32px}
.hn{font-size:1.6rem;font-weight:800;color:var(--gold)}.hl{font-size:.7rem;color:rgba(255,255,255,.42);margin-top:1px}
/* features badges */
.hfeats{display:flex;flex-wrap:wrap;gap:8px;margin-top:20px}
.hfeat{background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:20px;padding:5px 12px;font-size:.72rem;color:rgba(255,255,255,.6);display:flex;align-items:center;gap:5px}
.hfeat i{color:var(--g)}
/* auth card */
.ac{background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:20px;padding:30px;backdrop-filter:blur(8px)}
.tabs{display:flex;border-radius:8px;overflow:hidden;border:1px solid rgba(255,255,255,.1);margin-bottom:22px}
.tab{flex:1;padding:9px;text-align:center;font-size:.83rem;font-weight:600;cursor:pointer;color:rgba(255,255,255,.45);background:transparent;border:none;font-family:'Poppins',sans-serif;transition:.2s}
.tab.on{background:var(--b);color:#fff}
.fg{margin-bottom:12px}
.fg label{display:block;font-size:.73rem;font-weight:500;color:rgba(255,255,255,.55);margin-bottom:4px}
.fc{width:100%;padding:10px 12px;background:rgba(255,255,255,.07);border:1.5px solid rgba(255,255,255,.1);border-radius:8px;color:#fff;font-family:'Poppins',sans-serif;font-size:.85rem;transition:.2s}
.fc:focus{outline:none;border-color:var(--b)}.fc::placeholder{color:rgba(255,255,255,.28)}.fc option{background:#080e1f}
.frow{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.sbtn{width:100%;padding:11px;background:var(--b);color:#fff;border:none;border-radius:8px;font-family:'Poppins',sans-serif;font-size:.88rem;font-weight:700;cursor:pointer;transition:.2s;margin-top:2px}
.sbtn:hover{background:#1d4ed8}.sbtn:disabled{opacity:.6;cursor:not-allowed}
.amsg{padding:9px 12px;border-radius:8px;font-size:.78rem;margin-bottom:12px;display:none}
.aok{background:rgba(16,185,129,.15);border:1px solid rgba(16,185,129,.3);color:#6ee7b7}
.aerr{background:rgba(239,68,68,.15);border:1px solid rgba(239,68,68,.3);color:#fca5a5}
.ferr{font-size:.7rem;color:#fca5a5;margin-top:2px;display:none}
.fc.bad{border-color:var(--r)}
.hint{font-size:.72rem;color:rgba(255,255,255,.32);text-align:center;margin-bottom:11px}.hint b{color:rgba(255,255,255,.62)}
.plinks{display:flex;gap:8px;justify-content:center;margin-top:14px;flex-wrap:wrap}
.plink{font-size:.72rem;color:rgba(255,255,255,.32);text-decoration:none;transition:.2s}.plink:hover{color:var(--gold)}
/* features section */
.feats{padding:80px 6%;background:rgba(255,255,255,.02)}
.st{text-align:center;font-size:1.9rem;font-weight:800;margin-bottom:6px}
.ss{text-align:center;color:rgba(255,255,255,.4);font-size:.88rem;margin-bottom:44px}
.fg2{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:18px;max-width:1100px;margin:0 auto}
.fc2{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.07);border-radius:14px;padding:22px;transition:.3s}
.fc2:hover{border-color:rgba(37,99,235,.4);transform:translateY(-4px)}
.fci{width:44px;height:44px;border-radius:11px;background:rgba(37,99,235,.15);display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:var(--b);margin-bottom:14px}
.fc2 h4{font-size:.93rem;font-weight:700;margin-bottom:7px}.fc2 p{font-size:.8rem;color:rgba(255,255,255,.45);line-height:1.7}
/* contact */
.cont{padding:80px 6%}
.cg{display:grid;grid-template-columns:1fr 1.4fr;gap:50px;max-width:940px;margin:0 auto;align-items:start}
.citem{display:flex;gap:12px;margin-bottom:18px;align-items:flex-start}
.cico{width:38px;height:38px;border-radius:9px;background:rgba(37,99,235,.15);display:flex;align-items:center;justify-content:center;color:var(--b);flex-shrink:0;font-size:.9rem}
.ctxt strong{display:block;font-size:.83rem;margin-bottom:1px}.ctxt span{font-size:.77rem;color:rgba(255,255,255,.42)}
.cform{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:16px;padding:28px}
.cform .fc{background:rgba(255,255,255,.06)}
.cbtn{background:var(--b);color:#fff;padding:11px 26px;border:none;border-radius:8px;font-family:'Poppins',sans-serif;font-weight:700;font-size:.88rem;cursor:pointer;transition:.2s}.cbtn:hover{background:#1d4ed8}
footer{background:rgba(0,0,0,.3);border-top:1px solid rgba(255,255,255,.06);text-align:center;padding:22px;font-size:.78rem;color:rgba(255,255,255,.32)}
footer b{color:var(--gold)}
@media(max-width:768px){.hg{grid-template-columns:1fr}.hero h1{font-size:2rem}.cg{grid-template-columns:1fr}.frow{grid-template-columns:1fr}.nav-links{display:none}}
</style>
</head>
<body>
<nav><div class="nav-in">
  <a href="#" class="logo">🎓 CampusCore</a>
  <ul class="nav-links"><li><a href="#home">Home</a></li><li><a href="#features">Features</a></li><li><a href="#contact">Contact</a></li></ul>
  <div class="nav-btns">
    <button class="nb nb-o" onclick="switchTab('login')">Login</button>
    <button class="nb nb-s" onclick="switchTab('register')">Register</button>
  </div>
</div></nav>

<section class="hero" id="home">
<div class="hg">
  <div>
    <div class="htag">🏛️ Advanced University Management</div>
    <h1>Smart Campus.<br><span>Smarter Future.</span></h1>
    <p>CampusCore unifies courses, GPA tracking, attendance, fee management and real-time notifications in one powerful platform.</p>
    <div class="hbtns">
      <button class="hbp" onclick="switchTab('register')">Get Started</button>
      <a href="#features" class="hbs">See Features</a>
    </div>
    <div class="hstats">
      <div><div class="hn">500+</div><div class="hl">Students</div></div>
      <div><div class="hn">80+</div><div class="hl">Courses</div></div>
      <div><div class="hn">3</div><div class="hl">Portals</div></div>
    </div>
    <div class="hfeats">
      <span class="hfeat"><i class="fa fa-check"></i> Auto GPA Calculator</span>
      <span class="hfeat"><i class="fa fa-check"></i> Attendance Tracking</span>
      <span class="hfeat"><i class="fa fa-check"></i> Fee Vouchers</span>
      <span class="hfeat"><i class="fa fa-check"></i> Live Notifications</span>
    </div>
  </div>

  <div class="ac">
    <div class="tabs">
      <button class="tab on" id="t-l" onclick="switchTab('login')">Login</button>
      <button class="tab"    id="t-r" onclick="switchTab('register')">Register</button>
    </div>
    <div class="amsg aok"  id="aok"></div>
    <div class="amsg aerr" id="aerr"></div>

    <!-- LOGIN -->
    <form id="loginForm">
      <div class="hint">Demo: <b>ali@campuscore.com</b> / <b>student123</b></div>
      <div class="fg"><label>Email</label><input type="email" class="fc" name="email" id="le" placeholder="your@email.com"><div class="ferr" id="leErr">Enter valid email.</div></div>
      <div class="fg"><label>Password</label><input type="password" class="fc" name="password" id="lp" placeholder="Password"><div class="ferr" id="lpErr">Password required.</div></div>
      <button type="submit" class="sbtn" id="lBtn">Login →</button>
    </form>

    <!-- REGISTER -->
    <form id="regForm" style="display:none">
      <div class="frow">
        <div class="fg"><label>Full Name</label><input type="text" class="fc" name="name" id="rn" placeholder="Your name"><div class="ferr" id="rnErr">Required.</div></div>
        <div class="fg"><label>Roll Number</label><input type="text" class="fc" name="roll_no" id="rr" placeholder="2024-CS-001"><div class="ferr" id="rrErr">Required.</div></div>
      </div>
      <div class="fg"><label>Email</label><input type="email" class="fc" name="email" id="re" placeholder="your@email.com"><div class="ferr" id="reErr">Valid email required.</div></div>
      <div class="frow">
        <div class="fg"><label>Department</label>
          <select class="fc" name="department" id="rd">
            <option value="">— Select —</option>
            <option>Computer Science</option><option>Mathematics</option><option>Physics</option><option>Electrical Engineering</option><option>Business Administration</option>
          </select><div class="ferr" id="rdErr">Required.</div>
        </div>
        <div class="fg"><label>Semester</label>
          <select class="fc" name="semester"><?php for($i=1;$i<=8;$i++) echo "<option value='$i'>Semester $i</option>";?></select>
        </div>
      </div>
      <div class="frow">
        <div class="fg"><label>Password</label><input type="password" class="fc" name="password" id="rp" placeholder="Min 6 chars"><div class="ferr" id="rpErr">Min 6 chars.</div></div>
        <div class="fg"><label>Confirm</label><input type="password" class="fc" name="confirm" id="rc" placeholder="Repeat"><div class="ferr" id="rcErr">No match.</div></div>
      </div>
      <button type="submit" class="sbtn" id="rBtn">Create Account →</button>
    </form>
    <div class="plinks">
      <a href="admin/login.php"   class="plink">🔴 Admin Panel</a>
      <span style="color:rgba(255,255,255,.18)">|</span>
      <a href="teacher/login.php" class="plink">🟢 Teacher Portal</a>
    </div>
  </div>
</div>
</section>

<section class="feats" id="features">
  <h2 class="st">Everything In One Place</h2>
  <p class="ss">Built for students, teachers and administrators.</p>
  <div class="fg2">
    <div class="fc2"><div class="fci"><i class="fa fa-calculator"></i></div><h4>Auto GPA Calculator</h4><p>Grades are automatically converted to GPA points. See your CGPA live on your dashboard.</p></div>
    <div class="fc2"><div class="fci"><i class="fa fa-calendar-check"></i></div><h4>Attendance Tracking</h4><p>Teachers and admins mark daily attendance. Students see their percentage per course.</p></div>
    <div class="fc2"><div class="fci"><i class="fa fa-file-invoice-dollar"></i></div><h4>Fee Vouchers</h4><p>Admin sends fee vouchers directly to students. Track paid, unpaid and overdue status.</p></div>
    <div class="fc2"><div class="fci"><i class="fa fa-bell"></i></div><h4>Live Notifications</h4><p>Get notified about festivals, fee dues, exams and important announcements instantly.</p></div>
    <div class="fc2"><div class="fci"><i class="fa fa-chalkboard-teacher"></i></div><h4>Teacher Portal</h4><p>Teachers manage their courses, update grades and mark student attendance all in one place.</p></div>
    <div class="fc2"><div class="fci"><i class="fa fa-shield-halved"></i></div><h4>Secure & Role-Based</h4><p>Three separate portals with bcrypt passwords, prepared SQL statements and session guards.</p></div>
  </div>
</section>

<section class="cont" id="contact">
  <h2 class="st">Contact Us</h2>
  <p class="ss">Questions? Our team is happy to help.</p>
  <div class="cg">
    <div>
      <div class="citem"><div class="cico"><i class="fa fa-location-dot"></i></div><div class="ctxt"><strong>Campus</strong><span>Main Block, Sahiwal, Punjab, Pakistan</span></div></div>
      <div class="citem"><div class="cico"><i class="fa fa-phone"></i></div><div class="ctxt"><strong>Phone</strong><span>+92-300-0000000</span></div></div>
      <div class="citem"><div class="cico"><i class="fa fa-envelope"></i></div><div class="ctxt"><strong>Email</strong><span>support@campuscore.edu.pk</span></div></div>
    </div>
    <div class="cform">
      <div class="amsg aok"  id="cok"></div>
      <div class="amsg aerr" id="cerr"></div>
      <form id="contactForm">
        <div class="frow">
          <div class="fg"><label>Name</label><input type="text" class="fc" name="name" id="cn" placeholder="Your name"><div class="ferr" id="cnErr">Required.</div></div>
          <div class="fg"><label>Email</label><input type="email" class="fc" name="email" id="ce" placeholder="your@email.com"><div class="ferr" id="ceErr">Valid email.</div></div>
        </div>
        <div class="fg"><label>Subject</label><input type="text" class="fc" name="subject" id="cs" placeholder="Subject"><div class="ferr" id="csErr">Required.</div></div>
        <div class="fg"><label>Message</label><textarea class="fc" name="message" id="cm" rows="4" placeholder="Your message..."></textarea><div class="ferr" id="cmErr">Min 10 chars.</div></div>
        <button type="submit" class="cbtn">Send Message <i class="fa fa-paper-plane"></i></button>
      </form>
    </div>
  </div>
</section>
<footer><p>© 2024 <b>CampusCore</b> — Advanced University Management System | PHP · MySQL · jQuery · XAMPP</p></footer>

<script>
const eRe=/^[^\s@]+@[^\s@]+\.[^\s@]+$/;
function switchTab(t){
  if(t==='login'){$('#loginForm').show();$('#regForm').hide();$('#t-l').addClass('on');$('#t-r').removeClass('on');}
  else{$('#regForm').show();$('#loginForm').hide();$('#t-r').addClass('on');$('#t-l').removeClass('on');}
  $('#aok,#aerr').hide();
}
function showMsg(ok,m){$('#aok,#aerr').hide();ok?$('#aok').html(m).show():$('#aerr').html(m).show();}
function clr(ids){ids.forEach(id=>{$('#'+id).removeClass('bad');$('#'+id+'Err').hide();});}
function setE(id,m){$('#'+id).addClass('bad');$('#'+id+'Err').text(m).show();}

$('#loginForm').on('submit',function(e){
  e.preventDefault();clr(['le','lp']);
  const em=$('#le').val().trim(),pw=$('#lp').val();let ok=true;
  if(!eRe.test(em)){setE('le','Valid email required.');ok=false;}
  if(!pw){setE('lp','Password required.');ok=false;}
  if(!ok)return;
  const btn=$('#lBtn');btn.prop('disabled',true).text('Logging in...');
  $.post('actions.php',{action:'login',email:em,password:pw},function(r){
    if(r.ok){showMsg(true,'✓ '+r.msg);setTimeout(()=>location.href=r.url,500);}
    else{showMsg(false,r.msg);btn.prop('disabled',false).text('Login →');}
  },'json').fail(()=>{showMsg(false,'Server error. Is XAMPP running?');btn.prop('disabled',false).text('Login →');});
});

$('#regForm').on('submit',function(e){
  e.preventDefault();clr(['rn','rr','re','rd','rp','rc']);
  const n=$('#rn').val().trim(),r=$('#rr').val().trim(),em=$('#re').val().trim(),d=$('#rd').val(),p=$('#rp').val(),c=$('#rc').val();
  let ok=true;
  if(!n){setE('rn','Required.');ok=false;}if(!r){setE('rr','Required.');ok=false;}
  if(!eRe.test(em)){setE('re','Valid email required.');ok=false;}if(!d){setE('rd','Required.');ok=false;}
  if(p.length<6){setE('rp','Min 6 chars.');ok=false;}if(p!==c){setE('rc','No match.');ok=false;}
  if(!ok)return;
  const btn=$('#rBtn');btn.prop('disabled',true).text('Creating...');
  $.post('actions.php',$(this).serialize()+'&action=register',function(r){
    if(r.ok){showMsg(true,'✓ '+r.msg);setTimeout(()=>switchTab('login'),1800);}
    else showMsg(false,r.msg);
    btn.prop('disabled',false).text('Create Account →');
  },'json').fail(()=>{showMsg(false,'Server error.');btn.prop('disabled',false).text('Create Account →');});
});

$('#contactForm').on('submit',function(e){
  e.preventDefault();clr(['cn','ce','cs','cm']);
  const n=$('#cn').val().trim(),em=$('#ce').val().trim(),s=$('#cs').val().trim(),m=$('#cm').val().trim();
  let ok=true;
  if(!n){setE('cn','Required.');ok=false;}if(!eRe.test(em)){setE('ce','Valid email.');ok=false;}
  if(!s){setE('cs','Required.');ok=false;}if(m.length<10){setE('cm','Min 10 chars.');ok=false;}
  if(!ok)return;
  $.post('actions.php',$(this).serialize()+'&action=contact',function(r){
    if(r.ok){$('#cok').html('✓ '+r.msg).show();$('#cerr').hide();$('#contactForm')[0].reset();}
    else{$('#cerr').html(r.msg).show();$('#cok').hide();}
  },'json');
});
$('a[href^="#"]').on('click',function(e){const t=$($(this).attr('href'));if(t.length){e.preventDefault();$('html,body').animate({scrollTop:t.offset().top-64},400);}});
</script>
</body></html>
