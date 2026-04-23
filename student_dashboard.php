<?php
require_once 'db.php';
need_student();
$conn = db();
$sid  = $_SESSION['sid'];

// GPA
$gpa = calc_gpa($sid, $conn);
[$gpa_label, $gpa_color] = gpa_label($gpa);

// Enrollments with per-course details
$enroll = $conn->query("SELECT e.id eid,e.grade,e.grade_points,c.id cid,c.code,c.title,c.credits,t.name tname FROM enrollments e JOIN courses c ON e.course_id=c.id LEFT JOIN teachers t ON c.teacher_id=t.id WHERE e.student_id=$sid");
$enroll_arr=[]; while($r=$enroll->fetch_assoc()) $enroll_arr[]=$r;
$enrolled_count=count($enroll_arr);

// Total credits earned
$total_credits = array_sum(array_map(fn($r)=>$r['grade']!='N/A'?$r['credits']:0, $enroll_arr));

// Attendance overall %
$att_pct = attendance_pct($sid, 0, $conn);

// Per-course attendance
$att_per = [];
foreach($enroll_arr as $e){
    $att_per[$e['cid']] = attendance_pct($sid, $e['cid'], $conn);
}

// Fee vouchers
$fees = $conn->query("SELECT * FROM fee_vouchers WHERE student_id=$sid ORDER BY issued_at DESC");

// Notifications (for this student or all students)
$notifs = $conn->query("SELECT * FROM notifications WHERE target_student_id=$sid OR target_student_id IS NULL ORDER BY created_at DESC LIMIT 20");
$notif_arr=[]; $unread_count=0;
while($n=$notifs->fetch_assoc()){
    $ids = array_filter(explode(',',$n['is_read_by']));
    $n['read'] = in_array($sid, $ids);
    if(!$n['read']) $unread_count++;
    $notif_arr[]=$n;
}

// All courses for browse
$all_courses = $conn->query("SELECT c.*,t.name tname FROM courses c LEFT JOIN teachers t ON c.teacher_id=t.id ORDER BY c.department");
$conn->close();

// Recent attendance records
$conn2=db();
$my_att=$conn2->query("SELECT a.*,c.title ctitle,c.code FROM attendance a JOIN courses c ON a.course_id=c.id WHERE a.student_id=$sid ORDER BY a.date DESC LIMIT 20");
$conn2->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard — CampusCore</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--dark:#080e1f;--b:#2563eb;--g:#10b981;--gold:#f59e0b;--r:#ef4444;--sb:252px}
body{font-family:'Poppins',sans-serif;background:#f1f5f9;display:flex;min-height:100vh}
.sidebar{width:var(--sb);background:var(--dark);color:#fff;display:flex;flex-direction:column;position:fixed;height:100vh;overflow-y:auto;z-index:50}
.sb-logo{padding:22px 18px;border-bottom:1px solid rgba(255,255,255,.07)}.sb-logo h2{font-size:1.15rem;font-weight:800;color:var(--gold)}.sb-logo p{font-size:.65rem;color:rgba(255,255,255,.28);margin-top:2px}
.sb-user{padding:14px 18px;border-bottom:1px solid rgba(255,255,255,.07);display:flex;align-items:center;gap:9px}
.av{width:36px;height:36px;border-radius:50%;background:var(--b);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.85rem;flex-shrink:0}
.un{font-size:.82rem;font-weight:600}.ur{font-size:.65rem;color:rgba(255,255,255,.35)}
.sb-nav{flex:1;padding:12px 8px}
.ns{font-size:.58rem;text-transform:uppercase;letter-spacing:.12em;color:rgba(255,255,255,.27);padding:11px 10px 4px}
.ni{display:flex;align-items:center;gap:9px;padding:9px 10px;border-radius:8px;color:rgba(255,255,255,.55);font-size:.81rem;transition:.2s;margin-bottom:1px;cursor:pointer;border:none;background:transparent;width:100%;font-family:'Poppins',sans-serif;position:relative}
.ni:hover,.ni.on{background:var(--b);color:#fff}
.ni i{width:15px;text-align:center}
.nbdg{position:absolute;right:10px;background:var(--r);color:#fff;border-radius:20px;padding:1px 6px;font-size:.62rem;font-weight:700}
.sb-out{margin:10px;padding:10px;background:rgba(255,255,255,.05);border:none;border-radius:8px;color:rgba(255,255,255,.5);font-family:'Poppins',sans-serif;font-size:.8rem;cursor:pointer;display:flex;align-items:center;gap:8px;width:calc(100% - 20px);transition:.2s}
.sb-out:hover{background:rgba(239,68,68,.18);color:#fff}
.main{margin-left:var(--sb);flex:1;padding:26px}
.topbar{margin-bottom:20px}.topbar h1{font-size:1.32rem;font-weight:800;color:#0b1120}.topbar p{font-size:.79rem;color:#64748b;margin-top:2px}
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(145px,1fr));gap:14px;margin-bottom:20px}
.stat{background:#fff;border-radius:12px;padding:16px;display:flex;align-items:center;gap:12px;box-shadow:0 1px 8px rgba(0,0,0,.06);transition:.3s}
.stat:hover{transform:translateY(-3px);box-shadow:0 6px 18px rgba(0,0,0,.1)}
.sic{width:42px;height:42px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0}
.s1 .sic{background:#dbeafe;color:var(--b)}.s2 .sic{background:#d1fae5;color:var(--g)}.s3 .sic{background:#fef3c7;color:#d97706}.s4 .sic{background:#ede9fe;color:#7c3aed}.s5 .sic{background:#fee2e2;color:var(--r)}
.sv{font-size:1.3rem;font-weight:800;color:#0b1120}.sl{font-size:.67rem;color:#64748b}
.panel{background:#fff;border-radius:12px;padding:20px;margin-bottom:16px;box-shadow:0 1px 8px rgba(0,0,0,.06);display:none}
.panel.on{display:block}
.ph{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;flex-wrap:wrap;gap:8px}
.ph h3{font-size:.95rem;font-weight:700;color:#0b1120}
table{width:100%;border-collapse:collapse}
th{text-align:left;padding:8px 11px;font-size:.67rem;text-transform:uppercase;letter-spacing:.05em;color:#64748b;background:#f8fafc}
td{padding:10px 11px;font-size:.81rem;border-bottom:1px solid #f1f5f9;vertical-align:middle}
tr:last-child td{border-bottom:none}tr:hover td{background:#f8fafc}
.pill{padding:2px 9px;border-radius:20px;font-size:.7rem;font-weight:600}
.pA{background:#d1fae5;color:#065f46}.pB{background:#dbeafe;color:#1d4ed8}.pC{background:#fef3c7;color:#92400e}.pF{background:#fee2e2;color:#991b1b}.pN{background:#f1f5f9;color:#94a3b8}
.p-present{background:#d1fae5;color:#065f46}.p-absent{background:#fee2e2;color:#991b1b}.p-late{background:#fef3c7;color:#92400e}
.p-paid{background:#d1fae5;color:#065f46}.p-unpaid{background:#fef3c7;color:#92400e}.p-overdue{background:#fee2e2;color:#991b1b}
/* GPA card */
.gpa-card{background:linear-gradient(135deg,#1e3a5f,#0f2040);border-radius:14px;padding:24px;display:flex;align-items:center;gap:24px;margin-bottom:20px;box-shadow:0 4px 20px rgba(0,0,0,.15)}
.gpa-circle{width:90px;height:90px;border-radius:50%;border:4px solid var(--gold);display:flex;flex-direction:column;align-items:center;justify-content:center;flex-shrink:0;background:rgba(255,255,255,.05)}
.gpa-num{font-size:1.6rem;font-weight:800;color:var(--gold);line-height:1}
.gpa-lbl{font-size:.6rem;color:rgba(255,255,255,.5);margin-top:2px}
.gpa-info h3{font-size:1.1rem;font-weight:700;color:#fff;margin-bottom:4px}
.gpa-info p{font-size:.8rem;color:rgba(255,255,255,.55);margin-bottom:10px}
.gpa-bars{display:flex;flex-direction:column;gap:6px}
.gbar-row{display:flex;align-items:center;gap:8px}
.gbar-lbl{font-size:.72rem;color:rgba(255,255,255,.5);width:60px}
.gbar-track{flex:1;height:6px;background:rgba(255,255,255,.1);border-radius:10px;overflow:hidden}
.gbar-fill{height:100%;border-radius:10px;background:var(--gold);transition:width .6s}
.gbar-val{font-size:.72rem;color:rgba(255,255,255,.7);font-weight:600;width:30px;text-align:right}
/* notification cards */
.notif-list{display:flex;flex-direction:column;gap:10px}
.ncard{border-radius:10px;padding:14px 16px;border-left:4px solid #e2e8f0;background:#f8fafc;cursor:pointer;transition:.2s}
.ncard:hover{background:#f1f5f9}
.ncard.unread{background:#eff6ff;border-left-color:var(--b)}
.ncard.fee{border-left-color:var(--r);background:#fff5f5}
.ncard.festival{border-left-color:var(--gold);background:#fffbeb}
.ncard.urgent{border-left-color:var(--r);background:#fff5f5}
.nt{font-size:.87rem;font-weight:700;color:#0b1120;margin-bottom:3px}
.nm{font-size:.78rem;color:#64748b;line-height:1.5}
.nd{font-size:.7rem;color:#94a3b8;margin-top:5px}
.ntype-badge{font-size:.65rem;font-weight:700;padding:2px 7px;border-radius:20px;margin-left:8px;vertical-align:middle}
.tb-fee{background:#fee2e2;color:var(--r)}.tb-fest{background:#fef3c7;color:#92400e}.tb-gen{background:#dbeafe;color:var(--b)}.tb-urg{background:#fee2e2;color:var(--r)}
/* fee voucher */
.fcard{border:1.5px solid #e2e8f0;border-radius:10px;padding:16px;margin-bottom:10px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px}
.fcard.overdue{border-color:var(--r);background:#fff5f5}
.fcard.unpaid{border-color:var(--gold)}
.fcard.paid{border-color:var(--g);background:#f0fdf4}
.f-title{font-size:.87rem;font-weight:700;color:#0b1120}
.f-meta{font-size:.75rem;color:#64748b;margin-top:3px}
.f-amount{font-size:1.2rem;font-weight:800;color:#0b1120}
/* att bar */
.att-bar{flex:1;height:7px;background:#f1f5f9;border-radius:10px;overflow:hidden;min-width:80px}
.att-fill{height:100%;border-radius:10px;transition:width .5s}
/* course cards */
.cg{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:14px}
.cc{border:1.5px solid #e2e8f0;border-radius:11px;padding:16px;transition:.2s}
.cc:hover{border-color:var(--b);box-shadow:0 4px 14px rgba(37,99,235,.1)}
.cc-code{font-size:.67rem;font-weight:700;color:var(--b);text-transform:uppercase;letter-spacing:.07em}
.cc-title{font-size:.9rem;font-weight:700;color:#0b1120;margin:4px 0 6px}
.cc-meta{font-size:.73rem;color:#64748b;margin-bottom:2px}
.ebtn{margin-top:10px;width:100%;padding:8px;background:var(--b);color:#fff;border:none;border-radius:7px;font-family:'Poppins',sans-serif;font-size:.78rem;font-weight:600;cursor:pointer;transition:.2s}
.ebtn:hover{background:#1d4ed8}.ebtn.done{background:var(--g);cursor:default}
#toast{position:fixed;bottom:18px;right:18px;background:#0b1120;color:#fff;padding:11px 16px;border-radius:9px;font-size:.82rem;z-index:999;display:none;box-shadow:0 6px 18px rgba(0,0,0,.2)}
#toast.ok{border-left:4px solid var(--g)}#toast.err{border-left:4px solid var(--r)}
.empty{text-align:center;padding:36px;color:#94a3b8;font-size:.86rem}
</style>
</head>
<body>
<aside class="sidebar">
  <div class="sb-logo"><h2>🎓 CampusCore</h2><p>Student Dashboard</p></div>
  <div class="sb-user">
    <div class="av"><?=strtoupper(substr($_SESSION['sname'],0,1))?></div>
    <div><div class="un"><?=htmlspecialchars($_SESSION['sname'])?></div><div class="ur"><?=htmlspecialchars($_SESSION['sroll'])?></div></div>
  </div>
  <div class="sb-nav">
    <div class="ns">Dashboard</div>
    <button class="ni on" onclick="show('home')"><i class="fa fa-home"></i> Overview</button>
    <button class="ni" onclick="show('notifs')"><i class="fa fa-bell"></i> Notifications<?php if($unread_count>0):?><span class="nbdg"><?=$unread_count?></span><?php endif;?></button>
    <div class="ns">Academics</div>
    <button class="ni" onclick="show('gpa')"><i class="fa fa-graduation-cap"></i> GPA & Grades</button>
    <button class="ni" onclick="show('att')"><i class="fa fa-calendar-check"></i> Attendance</button>
    <button class="ni" onclick="show('courses')"><i class="fa fa-book-open"></i> Courses</button>
    <div class="ns">Finance</div>
    <button class="ni" onclick="show('fees')"><i class="fa fa-file-invoice-dollar"></i> Fee Vouchers</button>
  </div>
  <button class="sb-out" id="outBtn"><i class="fa fa-sign-out-alt"></i> Logout</button>
</aside>

<main class="main">
  <div class="topbar">
    <h1>Welcome back, <?=htmlspecialchars(explode(' ',$_SESSION['sname'])[0])?>! 👋</h1>
    <p><?=date('l, F j, Y')?> &nbsp;·&nbsp; <?=htmlspecialchars($_SESSION['sdept'])?> &nbsp;·&nbsp; Semester <?=$_SESSION['ssem']?></p>
  </div>

  <!-- STATS ROW -->
  <div class="stats">
    <div class="stat s1"><div class="sic"><i class="fa fa-book"></i></div><div><div class="sv"><?=$enrolled_count?></div><div class="sl">Enrolled</div></div></div>
    <div class="stat s2"><div class="sic"><i class="fa fa-graduation-cap"></i></div><div><div class="sv"><?=$gpa?></div><div class="sl">CGPA</div></div></div>
    <div class="stat s3"><div class="sic"><i class="fa fa-calendar-check"></i></div><div><div class="sv"><?=$att_pct?>%</div><div class="sl">Attendance</div></div></div>
    <div class="stat s4"><div class="sic"><i class="fa fa-layer-group"></i></div><div><div class="sv"><?=$total_credits?></div><div class="sl">Credits</div></div></div>
    <div class="stat s5"><div class="sic"><i class="fa fa-bell"></i></div><div><div class="sv"><?=$unread_count?></div><div class="sl">Notifications</div></div></div>
  </div>

  <!-- HOME OVERVIEW -->
  <div class="panel on" id="panel-home">
    <div class="ph"><h3>📋 My Enrolled Courses</h3><span style="font-size:.76rem;color:#64748b"><?=$enrolled_count?> course(s)</span></div>
    <?php if(empty($enroll_arr)): ?>
      <div class="empty"><i class="fa fa-inbox fa-2x" style="display:block;margin-bottom:8px"></i>Not enrolled in any courses yet.</div>
    <?php else: ?>
    <table>
      <thead><tr><th>Code</th><th>Course</th><th>Teacher</th><th>Credits</th><th>Grade</th><th>Attendance</th></tr></thead>
      <tbody>
      <?php foreach($enroll_arr as $e):
        $g=$e['grade']; $gc=($g[0]==='A')?'pA':(($g[0]==='B')?'pB':(($g[0]==='C'||$g[0]==='D')?'pC':(($g==='F')?'pF':'pN')));
        $ap=$att_per[$e['cid']]??0; $aclr=$ap>=75?'#10b981':($ap>=50?'#f59e0b':'#ef4444');
      ?>
      <tr>
        <td><b><?=$e['code']?></b></td>
        <td><?=htmlspecialchars($e['title'])?></td>
        <td><?=htmlspecialchars($e['tname']??'—')?></td>
        <td><?=$e['credits']?></td>
        <td><span class="pill <?=$gc?>"><?=$g?></span></td>
        <td style="display:flex;align-items:center;gap:8px">
          <div class="att-bar"><div class="att-fill" style="width:<?=$ap?>%;background:<?=$aclr?>"></div></div>
          <span style="font-size:.75rem;font-weight:600;color:<?=$aclr?>"><?=$ap?>%</span>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>

  <!-- NOTIFICATIONS -->
  <div class="panel" id="panel-notifs">
    <div class="ph"><h3>🔔 Notifications</h3><span style="font-size:.76rem;color:#64748b"><?=$unread_count?> unread</span></div>
    <?php if(empty($notif_arr)): ?>
      <div class="empty">No notifications yet.</div>
    <?php else: ?>
    <div class="notif-list">
      <?php foreach($notif_arr as $n):
        $tc=['fee'=>'tb-fee fee','festival'=>'tb-fest festival','urgent'=>'tb-urg urgent','general'=>'tb-gen'][$n['type']]??'tb-gen';
        $tcl=explode(' ',$tc)[0]; $nc=$n['read']?'ncard':'ncard unread'; $nc.=' '.$n['type'];
      ?>
      <div class="<?=$nc?>" id="ncard-<?=$n['id']?>" onclick="markNotif(<?=$n['id']?>)">
        <div class="nt"><?=htmlspecialchars($n['title'])?><span class="ntype-badge <?=$tcl?>"><?=ucfirst($n['type'])?></span></div>
        <div class="nm"><?=htmlspecialchars($n['message'])?></div>
        <div class="nd"><i class="fa fa-clock"></i> <?=date('M d, Y H:i',strtotime($n['created_at']))?></div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <!-- GPA & GRADES -->
  <div class="panel" id="panel-gpa">
    <div class="ph"><h3>🎓 GPA & Grade Report</h3></div>
    <!-- GPA Card -->
    <div class="gpa-card">
      <div class="gpa-circle"><div class="gpa-num"><?=$gpa?></div><div class="gpa-lbl">CGPA</div></div>
      <div class="gpa-info" style="flex:1">
        <h3>Current Standing: <span style="color:<?=$gpa_color?>"><?=$gpa_label?></span></h3>
        <p><?=$enrolled_count?> courses enrolled · <?=$total_credits?> total credits</p>
        <div class="gpa-bars">
          <div class="gbar-row"><div class="gbar-lbl">CGPA</div><div class="gbar-track"><div class="gbar-fill" style="width:<?=($gpa/4)*100?>%"></div></div><div class="gbar-val"><?=$gpa?>/4.0</div></div>
          <div class="gbar-row"><div class="gbar-lbl">Attend.</div><div class="gbar-track"><div class="gbar-fill" style="width:<?=$att_pct?>%;background:var(--g)"></div></div><div class="gbar-val"><?=$att_pct?>%</div></div>
        </div>
      </div>
    </div>
    <!-- Grade Table -->
    <?php if(empty($enroll_arr)): ?>
      <div class="empty">No grades yet.</div>
    <?php else: ?>
    <table>
      <thead><tr><th>Course</th><th>Credits</th><th>Grade</th><th>Points</th><th>Weighted</th></tr></thead>
      <tbody>
      <?php foreach($enroll_arr as $e):
        $pts=grade_to_points($e['grade']);$wt=$pts*$e['credits'];
        $gc=($e['grade'][0]==='A')?'pA':(($e['grade'][0]==='B')?'pB':(($e['grade'][0]==='C'||$e['grade'][0]==='D')?'pC':(($e['grade']==='F')?'pF':'pN')));
      ?>
      <tr>
        <td><b><?=$e['code']?></b> <?=htmlspecialchars($e['title'])?></td>
        <td><?=$e['credits']?></td>
        <td><span class="pill <?=$gc?>"><?=$e['grade']?></span></td>
        <td><?=$pts?></td>
        <td><?=round($wt,2)?></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
      <tfoot><tr style="background:#f8fafc"><td colspan="3" style="text-align:right;font-weight:700;padding:10px 11px;font-size:.82rem">CGPA =</td><td colspan="2" style="font-weight:800;color:var(--b);padding:10px 11px;font-size:.95rem"><?=$gpa?> / 4.00</td></tr></tfoot>
    </table>
    <div style="background:#f0f9ff;border:1px solid #bae6fd;border-radius:8px;padding:12px 14px;margin-top:14px;font-size:.78rem;color:#0369a1">
      <b>GPA Scale:</b> A+/A = 4.00 &nbsp;·&nbsp; A- = 3.67 &nbsp;·&nbsp; B+ = 3.33 &nbsp;·&nbsp; B = 3.00 &nbsp;·&nbsp; B- = 2.67 &nbsp;·&nbsp; C+ = 2.33 &nbsp;·&nbsp; C = 2.00 &nbsp;·&nbsp; D = 1.00 &nbsp;·&nbsp; F = 0.00
    </div>
    <?php endif; ?>
  </div>

  <!-- ATTENDANCE -->
  <div class="panel" id="panel-att">
    <div class="ph"><h3>📅 My Attendance Records</h3><span style="font-size:.76rem;color:#64748b">Overall: <?=$att_pct?>%</span></div>
    <?php if($my_att->num_rows===0): ?>
      <div class="empty">No attendance records yet.</div>
    <?php else: ?>
    <table>
      <thead><tr><th>Date</th><th>Course</th><th>Status</th></tr></thead>
      <tbody>
      <?php while($a=$my_att->fetch_assoc()): ?>
      <tr>
        <td><?=date('D, M d Y',strtotime($a['date']))?></td>
        <td><b><?=$a['code']?></b> <?=htmlspecialchars($a['ctitle'])?></td>
        <td><span class="pill p-<?=$a['status']?>"><?=ucfirst($a['status'])?></span></td>
      </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>

  <!-- COURSES -->
  <div class="panel" id="panel-courses">
    <div class="ph"><h3>📚 Available Courses</h3></div>
    <div class="cg">
    <?php while($c=$all_courses->fetch_assoc()): ?>
    <div class="cc">
      <div class="cc-code"><?=$c['code']?></div>
      <div class="cc-title"><?=htmlspecialchars($c['title'])?></div>
      <div class="cc-meta"><i class="fa fa-user"></i> <?=htmlspecialchars($c['tname']??'TBA')?></div>
      <div class="cc-meta"><i class="fa fa-layer-group"></i> <?=$c['credits']?> credits · <?=$c['department']?></div>
      <button class="ebtn" data-id="<?=$c['id']?>"><i class="fa fa-plus"></i> Enroll</button>
    </div>
    <?php endwhile; ?>
    </div>
  </div>

  <!-- FEE VOUCHERS -->
  <div class="panel" id="panel-fees">
    <div class="ph"><h3>💳 Fee Vouchers</h3></div>
    <?php if($fees->num_rows===0): ?>
      <div class="empty"><i class="fa fa-check-circle fa-2x" style="display:block;margin-bottom:8px;color:var(--g)"></i>No fee vouchers issued.</div>
    <?php else: ?>
    <?php while($f=$fees->fetch_assoc()): ?>
    <div class="fcard <?=$f['status']?>">
      <div>
        <div class="f-title"><i class="fa fa-file-invoice-dollar"></i> <?=htmlspecialchars($f['description'])?></div>
        <div class="f-meta">Semester <?=$f['semester']?> &nbsp;·&nbsp; Due: <b><?=date('M d, Y',strtotime($f['due_date']))?></b> &nbsp;·&nbsp; Issued: <?=date('M d, Y',strtotime($f['issued_at']))?></div>
      </div>
      <div style="text-align:right">
        <div class="f-amount">Rs. <?=number_format($f['amount'],2)?></div>
        <span class="pill p-<?=$f['status']?>" style="margin-top:4px;display:inline-block"><?=ucfirst($f['status'])?></span>
      </div>
    </div>
    <?php endwhile; ?>
    <?php endif; ?>
  </div>
</main>

<div id="toast"></div>

<script>
function show(p){$('.panel').removeClass('on');$('.ni').removeClass('on');$('#panel-'+p).addClass('on');event.currentTarget.classList.add('on');}
function toast(m,t='ok'){$('#toast').removeClass('ok err').addClass(t).text(m).fadeIn(200);setTimeout(()=>$('#toast').fadeOut(),2500);}

$('#outBtn').on('click',function(){$.post('actions.php',{action:'logout'},function(r){location.href=r.url;},'json');});

$('.ebtn').on('click',function(){
  const btn=$(this),cid=btn.data('id');
  $.post('actions.php',{action:'enroll',course_id:cid},function(r){
    if(r.ok){btn.html('✓ Enrolled').addClass('done').prop('disabled',true);toast(r.msg);}
    else toast(r.msg,'err');
  },'json');
});

function markNotif(nid){
  $.post('actions.php',{action:'mark_notification',nid:nid},function(r){
    if(r.ok){$('#ncard-'+nid).removeClass('unread');}
  },'json');
}
</script>
</body>
</html>
